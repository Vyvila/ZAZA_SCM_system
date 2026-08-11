<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use App\Models\GoodsReceipt;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\Role;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BusinessRulesTest extends TestCase
{
    use RefreshDatabase;

    protected function createRole(string $name): Role
    {
        return Role::create(['role_name' => $name]);
    }

    protected function createUser(string $name, string $email, string $roleName): User
    {
        $role = Role::where('role_name', $roleName)->firstOrFail();

        return User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('password'),
            'role_id' => $role->role_id,
            'status' => 'Active',
        ]);
    }

    protected function createCategory(string $name): Category
    {
        return Category::create(['category_name' => $name]);
    }

    protected function createSupplier(User $user, string $company): Supplier
    {
        return Supplier::create([
            'user_id' => $user->user_id,
            'company_name' => $company,
            'phone' => '0123456789',
            'email' => $user->email,
        ]);
    }

    protected function createProduct(string $name, int $stock, int $reorderPoint, int $categoryId, int $supplierId, ?int $maxStockCapacity = null): Product
    {
        return Product::create([
            'category_id' => $categoryId,
            'supplier_id' => $supplierId,
            'name' => $name,
            'stock' => $stock,
            'reorder_point' => $reorderPoint,
            'max_stock_capacity' => $maxStockCapacity,
            'unit_price' => 100000,
            'status' => 'Active',
        ]);
    }

    public function test_role_based_access_is_enforced_for_each_role(): void
    {
        $this->createRole('Admin');
        $this->createRole('Warehouse Staff');
        $this->createRole('Procurement & Finance Officer');
        $this->createRole('Supplier');

        $admin = $this->createUser('Admin User', 'admin@example.com', 'Admin');
        $warehouse = $this->createUser('Warehouse User', 'warehouse@example.com', 'Warehouse Staff');
        $procurement = $this->createUser('Procurement User', 'procurement@example.com', 'Procurement & Finance Officer');
        $supplier = $this->createUser('Supplier User', 'supplier@example.com', 'Supplier');

        $this->actingAs($admin)->get('/purchase-orders')->assertStatus(200);
        $this->actingAs($admin)->get('/shipments')->assertStatus(200);
        $this->actingAs($warehouse)->get('/purchase-requests/create')->assertStatus(200);
        $this->actingAs($warehouse)->get('/goods-receipts')->assertStatus(200);
        $this->actingAs($procurement)->get('/budgets')->assertStatus(200);
        $this->actingAs($procurement)->get('/purchase-requests/create')->assertStatus(403);
        $this->actingAs($supplier)->get('/purchase-orders')->assertStatus(200);
        $this->actingAs($supplier)->get('/goods-receipts')->assertStatus(403);
    }

    public function test_br01_stock_cannot_go_negative_when_shipment_quantity_exceeds_stock(): void
    {
        $this->createRole('Warehouse Staff');
        $warehouse = $this->createUser('Warehouse User', 'warehouse-br01@example.com', 'Warehouse Staff');
        $category = $this->createCategory('Apparel');
        $supplier = $this->createSupplier($warehouse, 'Demo Supplier');
        $product = $this->createProduct('T-Shirt', 3, 1, $category->category_id, $supplier->supplier_id);

        $this->actingAs($warehouse);

        $response = $this->post('/shipments', [
            'items' => [
                ['product_id' => $product->product_id, 'quantity' => 5],
            ],
        ]);

        $response->assertRedirect(route('shipments.index'));
        $response->assertSessionHas('warning');

        $product->refresh();
        $this->assertSame(3, $product->stock);
        $this->assertDatabaseHas('shipments', ['status' => 'Rejected']);
    }

    public function test_br02_only_warehouse_staff_can_create_purchase_requests(): void
    {
        $this->createRole('Warehouse Staff');
        $this->createRole('Procurement & Finance Officer');
        $warehouse = $this->createUser('Warehouse User', 'warehouse-br02@example.com', 'Warehouse Staff');
        $procurement = $this->createUser('Procurement User', 'procurement-br02@example.com', 'Procurement & Finance Officer');
        $category = $this->createCategory('Apparel');
        $supplier = $this->createSupplier($warehouse, 'Demo Supplier 2');
        $this->createProduct('Hat', 5, 2, $category->category_id, $supplier->supplier_id);

        $this->actingAs($warehouse)->get('/purchase-requests/create')->assertStatus(200);
        $this->actingAs($procurement)->get('/purchase-requests/create')->assertStatus(403);
    }

    public function test_br03_purchase_order_must_be_approved_before_it_can_be_sent(): void
    {
        $this->createRole('Admin');
        $this->createRole('Procurement & Finance Officer');
        $this->createRole('Warehouse Staff');
        $warehouse = $this->createUser('Warehouse User', 'warehouse-br03@example.com', 'Warehouse Staff');
        $procurement = $this->createUser('Procurement User', 'procurement-br03@example.com', 'Procurement & Finance Officer');
        $category = $this->createCategory('Apparel');
        $supplier = $this->createSupplier($warehouse, 'Demo Supplier 3');
        $product = $this->createProduct('Sweater', 10, 3, $category->category_id, $supplier->supplier_id);

        $request = PurchaseRequest::create([
            'requested_by' => $warehouse->user_id,
            'request_date' => now(),
            'status' => 'Reviewed',
        ]);
        $request->items()->create(['product_id' => $product->product_id, 'quantity' => 2]);

        $po = PurchaseOrder::create([
            'request_id' => $request->request_id,
            'approved_by' => $procurement->user_id,
            'budget' => 1000000,
            'status' => 'Draft',
        ]);

        $this->actingAs($procurement)->post(route('purchase-orders.send', $po))->assertSessionHasErrors(['status']);
    }

    public function test_br04_purchase_order_cannot_be_approved_when_budget_is_insufficient(): void
    {
        $this->createRole('Admin');
        $this->createRole('Procurement & Finance Officer');
        $this->createRole('Warehouse Staff');
        $warehouse = $this->createUser('Warehouse User', 'warehouse-br04@example.com', 'Warehouse Staff');
        $procurement = $this->createUser('Procurement User', 'procurement-br04@example.com', 'Procurement & Finance Officer');
        $category = $this->createCategory('Apparel');
        $supplier = $this->createSupplier($warehouse, 'Demo Supplier 4');
        $product = $this->createProduct('Jacket', 10, 3, $category->category_id, $supplier->supplier_id);

        Budget::create(['period' => now()->format('Y-m'), 'allocated_amount' => 1000, 'used_amount' => 900, 'status' => 'Active']);

        $request = PurchaseRequest::create([
            'requested_by' => $warehouse->user_id,
            'request_date' => now(),
            'status' => 'Reviewed',
        ]);
        $request->items()->create(['product_id' => $product->product_id, 'quantity' => 2]);

        $po = PurchaseOrder::create([
            'request_id' => $request->request_id,
            'approved_by' => $procurement->user_id,
            'budget' => 2000,
            'status' => 'PendingApproval',
        ]);

        $this->actingAs($procurement)->post(route('purchase-orders.approve', $po))->assertSessionHasErrors(['budget']);
    }

    public function test_br05_goods_receipt_cannot_be_created_for_unconfirmed_purchase_order(): void
    {
        $this->createRole('Warehouse Staff');
        $warehouse = $this->createUser('Warehouse User', 'warehouse-br05@example.com', 'Warehouse Staff');
        $category = $this->createCategory('Apparel');
        $supplier = $this->createSupplier($warehouse, 'Demo Supplier 5');
        $product = $this->createProduct('Shorts', 5, 2, $category->category_id, $supplier->supplier_id);

        $request = PurchaseRequest::create([
            'requested_by' => $warehouse->user_id,
            'request_date' => now(),
            'status' => 'Reviewed',
        ]);
        $request->items()->create(['product_id' => $product->product_id, 'quantity' => 2]);

        $po = PurchaseOrder::create([
            'request_id' => $request->request_id,
            'approved_by' => $warehouse->user_id,
            'budget' => 1000000,
            'status' => 'Sent',
        ]);

        $this->actingAs($warehouse)->get(route('goods-receipts.create', $po))->assertSessionHasErrors(['purchase_order']);
    }

    public function test_br06_stock_increases_when_goods_receipt_is_recorded(): void
    {
        $this->createRole('Warehouse Staff');
        $warehouse = $this->createUser('Warehouse User', 'warehouse-br06@example.com', 'Warehouse Staff');
        $category = $this->createCategory('Apparel');
        $supplier = $this->createSupplier($warehouse, 'Demo Supplier 6');
        $product = $this->createProduct('Pants', 5, 2, $category->category_id, $supplier->supplier_id);

        $request = PurchaseRequest::create([
            'requested_by' => $warehouse->user_id,
            'request_date' => now(),
            'status' => 'Reviewed',
        ]);
        $request->items()->create(['product_id' => $product->product_id, 'quantity' => 2]);

        $po = PurchaseOrder::create([
            'request_id' => $request->request_id,
            'approved_by' => $warehouse->user_id,
            'budget' => 1000000,
            'status' => 'Confirmed',
        ]);

        $this->actingAs($warehouse);
        $response = $this->post(route('goods-receipts.store', $po), [
            'items' => [
                ['product_id' => $product->product_id, 'quantity' => 2],
            ],
        ]);

        $response->assertRedirect(route('goods-receipts.index'));
        $this->assertSame(7, $product->fresh()->stock);
        $this->assertDatabaseHas('goods_receipts', ['po_id' => $po->po_id]);
    }

    public function test_br07_stock_decreases_when_shipment_is_created(): void
    {
        $this->createRole('Warehouse Staff');
        $warehouse = $this->createUser('Warehouse User', 'warehouse-br07@example.com', 'Warehouse Staff');
        $category = $this->createCategory('Apparel');
        $supplier = $this->createSupplier($warehouse, 'Demo Supplier 7');
        $product = $this->createProduct('Dress', 10, 2, $category->category_id, $supplier->supplier_id);

        $this->actingAs($warehouse);
        $this->post('/shipments', [
            'items' => [
                ['product_id' => $product->product_id, 'quantity' => 3],
            ],
        ]);

        $this->assertSame(7, $product->fresh()->stock);
    }

    public function test_br08_low_stock_alert_is_shown_when_stock_is_at_or_below_reorder_point(): void
    {
        $this->createRole('Warehouse Staff');
        $warehouse = $this->createUser('Warehouse User', 'warehouse-br08@example.com', 'Warehouse Staff');
        $category = $this->createCategory('Apparel');
        $supplier = $this->createSupplier($warehouse, 'Demo Supplier 8');
        $this->createProduct('Boots', 2, 3, $category->category_id, $supplier->supplier_id);

        $this->actingAs($warehouse);
        $response = $this->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Boots');
    }

    public function test_br10_overstock_alert_is_shown_when_stock_exceeds_max_stock_capacity(): void
    {
        $this->createRole('Warehouse Staff');
        $warehouse = $this->createUser('Warehouse User', 'warehouse-br10@example.com', 'Warehouse Staff');
        $category = $this->createCategory('Apparel');
        $supplier = $this->createSupplier($warehouse, 'Demo Supplier 10');
        $this->createProduct('Oversized Jacket', 20, 5, $category->category_id, $supplier->supplier_id, 15);

        $this->actingAs($warehouse);
        $response = $this->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Overstock Alert');
        $response->assertSee('Oversized Jacket');
        $response->assertSee('15');
    }

    public function test_br10_products_without_max_stock_capacity_are_not_flagged_as_overstock(): void
    {
        $this->createRole('Warehouse Staff');
        $warehouse = $this->createUser('Warehouse User', 'warehouse-br10-null@example.com', 'Warehouse Staff');
        $category = $this->createCategory('Apparel');
        $supplier = $this->createSupplier($warehouse, 'Demo Supplier 10 Null');
        $this->createProduct('Flexible Pants', 20, 5, $category->category_id, $supplier->supplier_id);

        $this->actingAs($warehouse);
        $response = $this->get('/dashboard');

        $response->assertStatus(200);
        $response->assertDontSee('Overstock Alert');
    }

    public function test_product_image_upload_saves_file_path_and_displays_it(): void
    {
        Storage::fake('public');

        $this->createRole('Admin');
        $this->createRole('Supplier');
        $admin = $this->createUser('Admin User', 'admin-image@example.com', 'Admin');
        $supplierUser = $this->createUser('Supplier User', 'supplier-image@example.com', 'Supplier');
        $category = $this->createCategory('Apparel');
        $supplier = $this->createSupplier($supplierUser, 'Demo Supplier Image');

        $this->actingAs($admin);

        $response = $this->post('/products', [
            'name' => 'Image Shirt',
            'category_id' => $category->category_id,
            'supplier_id' => $supplier->supplier_id,
            'stock' => 10,
            'reorder_point' => 2,
            'max_stock_capacity' => 15,
            'image' => UploadedFile::fake()->create('shirt.jpg', 100, 'image/jpeg'),
            'unit_price' => 120000,
            'status' => 'Active',
        ]);

        $response->assertRedirect(route('products.index'));

        $product = Product::where('name', 'Image Shirt')->first();
        $this->assertNotNull($product);
        $this->assertNotNull($product->image_path);
        Storage::disk('public')->assertExists($product->image_path);
    }

    public function test_product_without_image_displays_placeholder(): void
    {
        $this->createRole('Warehouse Staff');
        $warehouse = $this->createUser('Warehouse User', 'warehouse-noimage@example.com', 'Warehouse Staff');
        $category = $this->createCategory('Apparel');
        $supplier = $this->createSupplier($warehouse, 'Demo Supplier No Image');
        $product = $this->createProduct('Blank Cap', 8, 3, $category->category_id, $supplier->supplier_id);

        $this->actingAs($warehouse);
        $response = $this->get(route('products.show', $product));

        $response->assertStatus(200);
        $response->assertSee('No image available');
    }
}
