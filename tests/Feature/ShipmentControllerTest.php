<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipmentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_completed_shipment_reduces_stock_and_sets_completed_status(): void
    {
        $warehouseRole = Role::create(['role_name' => 'Warehouse Staff']);
        $warehouseUser = User::create([
            'name' => 'Warehouse User',
            'email' => 'warehouse@example.com',
            'password' => 'secret',
            'role_id' => $warehouseRole->role_id,
            'status' => 'Active',
        ]);

        $category = Category::create(['category_name' => 'Apparel']);
        $supplier = Supplier::create([
            'user_id' => $warehouseUser->user_id,
            'company_name' => 'Test Supplier',
            'phone' => '0123456789',
            'email' => 'supplier@example.com',
        ]);
        $product = Product::create([
            'category_id' => $category->category_id,
            'supplier_id' => $supplier->supplier_id,
            'name' => 'T-Shirt',
            'stock' => 10,
            'reorder_point' => 2,
            'unit_price' => 20.00,
            'status' => 'Active',
        ]);

        $this->actingAs($warehouseUser);

        $response = $this->post('/shipments', [
            'items' => [
                ['product_id' => $product->product_id, 'quantity' => 4],
            ],
        ]);

        $response->assertRedirect(route('shipments.index'));
        $response->assertSessionHas('success');

        $product->refresh();
        $this->assertSame(6, $product->stock);
        $this->assertDatabaseHas('shipments', [
            'created_by' => $warehouseUser->user_id,
            'status' => 'Completed',
        ]);
    }

    public function test_rejected_shipment_does_not_reduce_stock_when_insufficient(): void
    {
        $warehouseRole = Role::create(['role_name' => 'Warehouse Staff']);
        $warehouseUser = User::create([
            'name' => 'Warehouse User',
            'email' => 'warehouse2@example.com',
            'password' => 'secret',
            'role_id' => $warehouseRole->role_id,
            'status' => 'Active',
        ]);

        $category = Category::create(['category_name' => 'Apparel']);
        $supplier = Supplier::create([
            'user_id' => $warehouseUser->user_id,
            'company_name' => 'Test Supplier 2',
            'phone' => '0123456788',
            'email' => 'supplier2@example.com',
        ]);
        $product = Product::create([
            'category_id' => $category->category_id,
            'supplier_id' => $supplier->supplier_id,
            'name' => 'Hat',
            'stock' => 3,
            'reorder_point' => 1,
            'unit_price' => 15.00,
            'status' => 'Active',
        ]);

        $this->actingAs($warehouseUser);

        $response = $this->post('/shipments', [
            'items' => [
                ['product_id' => $product->product_id, 'quantity' => 5],
            ],
        ]);

        $response->assertRedirect(route('shipments.index'));
        $response->assertSessionHas('warning');

        $product->refresh();
        $this->assertSame(3, $product->stock);
        $this->assertDatabaseHas('shipments', [
            'created_by' => $warehouseUser->user_id,
            'status' => 'Rejected',
        ]);
    }
}
