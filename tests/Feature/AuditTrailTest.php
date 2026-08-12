<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Budget;
use App\Models\Category;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\Role;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuditTrailTest extends TestCase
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

    public function test_approving_purchase_order_creates_audit_log_entry(): void
    {
        $this->createRole('Admin');
        $this->createRole('Procurement & Finance Officer');
        $this->createRole('Warehouse Staff');

        $procurement = $this->createUser('Procurement User', 'procurement-audit@example.com', 'Procurement & Finance Officer');
        $warehouse = $this->createUser('Warehouse User', 'warehouse-audit@example.com', 'Warehouse Staff');

        $request = PurchaseRequest::create([
            'requested_by' => $warehouse->user_id,
            'request_date' => now(),
            'status' => 'Reviewed',
        ]);

        $po = PurchaseOrder::create([
            'request_id' => $request->request_id,
            'approved_by' => $procurement->user_id,
            'budget' => 1000,
            'status' => 'PendingApproval',
        ]);

        Budget::create(['period' => now()->format('Y-m'), 'allocated_amount' => 10000, 'used_amount' => 0, 'status' => 'Active']);

        $this->actingAs($procurement)
            ->post(route('purchase-orders.approve', $po))
            ->assertSessionHas('success', 'Purchase order approved.');

        $this->assertDatabaseHas('purchase_orders', [
            'po_id' => $po->po_id,
            'status' => 'Approved',
            'approved_by' => $procurement->user_id,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $procurement->user_id,
            'action' => 'PO Approved',
            'entity_type' => 'PurchaseOrder',
            'entity_id' => $po->po_id,
            'old_status' => 'PendingApproval',
            'new_status' => 'Approved',
        ]);

        $log = AuditLog::where('entity_type', 'PurchaseOrder')
            ->where('entity_id', $po->po_id)
            ->where('action', 'PO Approved')
            ->first();

        $this->assertNotNull($log);
        $this->assertSame($procurement->user_id, $log->user_id);
    }
}
