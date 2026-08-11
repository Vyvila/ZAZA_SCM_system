<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ReportExportTest extends TestCase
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

    public function test_reports_page_is_accessible_for_allowed_roles_and_blocked_for_supplier(): void
    {
        $this->createRole('Admin');
        $this->createRole('Warehouse Staff');
        $this->createRole('Procurement & Finance Officer');
        $this->createRole('Supplier');

        $admin = $this->createUser('Admin User', 'admin-reports@example.com', 'Admin');
        $warehouse = $this->createUser('Warehouse User', 'warehouse-reports@example.com', 'Warehouse Staff');
        $procurement = $this->createUser('Procurement User', 'procurement-reports@example.com', 'Procurement & Finance Officer');
        $supplier = $this->createUser('Supplier User', 'supplier-reports@example.com', 'Supplier');

        $this->actingAs($admin)->get('/reports?report=inventory')->assertStatus(200);
        $this->actingAs($warehouse)->get('/reports?report=shipment')->assertStatus(200);
        $this->actingAs($procurement)->get('/reports?report=po')->assertStatus(200);
        $this->actingAs($procurement)->get('/reports?report=inventory')->assertStatus(403);
        $this->actingAs($supplier)->get('/reports?report=inventory')->assertStatus(403);
    }

    public function test_report_exports_return_expected_content_types(): void
    {
        $this->createRole('Admin');
        $admin = $this->createUser('Admin User', 'admin-export@example.com', 'Admin');

        $excelResponse = $this->actingAs($admin)->get('/reports/export?report=inventory&type=excel');
        $excelResponse->assertStatus(200);
        $this->assertStringContainsString('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', $excelResponse->headers->get('Content-Type'));

        $pdfResponse = $this->actingAs($admin)->get('/reports/export?report=po&type=pdf');
        $pdfResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $pdfResponse->headers->get('Content-Type'));
    }
}
