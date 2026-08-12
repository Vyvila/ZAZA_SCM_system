<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\Role;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Ensure roles exist
        foreach (['Admin', 'Warehouse Staff', 'Procurement & Finance Officer', 'Supplier'] as $roleName) {
            Role::firstOrCreate(['role_name' => $roleName]);
        }
    }

    public function test_purchase_order_approval_sends_notification_and_counts_correctly()
    {
        $warehouseRole = Role::where('role_name', 'Warehouse Staff')->first();
        $financeRole = Role::where('role_name', 'Procurement & Finance Officer')->first();
        $supplierRole = Role::where('role_name', 'Supplier')->first();

        // Create users
        $warehouseStaff = User::factory()->create(['role_id' => $warehouseRole->role_id]);
        $financeOfficer = User::factory()->create(['role_id' => $financeRole->role_id]);
        $supplierUser = User::factory()->create(['role_id' => $supplierRole->role_id]);

        $supplier = Supplier::create([
            'user_id' => $supplierUser->user_id,
            'company_name' => 'Test Supplier',
            'phone' => '123456789',
            'email' => 'supplier@example.com',
        ]);

        $category = \App\Models\Category::create(['category_name' => 'Test Category']);

        $product = Product::create([
            'category_id' => $category->category_id,
            'supplier_id' => $supplier->supplier_id,
            'name' => 'Test Product',
            'stock' => 10,
            'reorder_point' => 5,
            'unit_price' => 100,
            'status' => 'Active',
            'barcode' => 'TEST-123'
        ]);

        Budget::create([
            'period' => now()->format('Y-m'),
            'allocated_amount' => 10000,
            'used_amount' => 0,
            'status' => 'Active',
        ]);

        // Create a Purchase Request
        $pr = PurchaseRequest::create([
            'requested_by' => $warehouseStaff->user_id,
            'request_date' => now(),
            'status' => 'Reviewed',
        ]);
        $pr->items()->create([
            'product_id' => $product->product_id,
            'quantity' => 10,
        ]);

        // Create PO pending approval
        $po = PurchaseOrder::create([
            'request_id' => $pr->request_id,
            'approved_by' => $financeOfficer->user_id, // Satisfy NOT NULL constraint
            'budget' => 1000,
            'status' => 'PendingApproval',
        ]);
        $po->items()->create([
            'product_id' => $product->product_id,
            'quantity' => 10,
            'price' => 100,
        ]);

        // Assert 0 notifications initially for warehouse staff
        $this->assertEquals(0, $warehouseStaff->unreadNotifications()->count());

        // Act: Finance officer approves the PO
        $response = $this->actingAs($financeOfficer)->post(route('purchase-orders.approve', $po));
        $response->assertSessionHasNoErrors();
        
        $po->refresh();
        $this->assertEquals('Approved', $po->status);

        // Assert: warehouse staff got notification
        $warehouseStaff->refresh();
        $this->assertEquals(1, $warehouseStaff->unreadNotifications()->count());

        $notification = $warehouseStaff->unreadNotifications->first();
        $this->assertEquals('App\Notifications\PurchaseOrderApproved', $notification->type);
        $this->assertStringContainsString("Purchase Order #{$po->po_id} has been approved.", $notification->data['message']);

        // Assert that marking as read works via controller
        $this->actingAs($warehouseStaff)->get(route('notifications.read', $notification->id));
        
        $warehouseStaff->refresh();
        $this->assertEquals(0, $warehouseStaff->unreadNotifications()->count()); // Number should be 0 now
    }
}
