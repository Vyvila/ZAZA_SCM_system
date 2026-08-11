<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\Role;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = [
            'Admin',
            'Warehouse Staff',
            'Procurement & Finance Officer',
            'Supplier',
        ];

        $roleModels = [];
        foreach ($roles as $role) {
            $roleModels[$role] = Role::create(['role_name' => $role]);
        }

        $usersData = [
            [
                'name' => 'Admin User',
                'email' => 'admin@zaza.com',
                'password' => 'password',
                'role_id' => $roleModels['Admin']->role_id,
                'status' => 'Active',
            ],
            [
                'name' => 'Warehouse User 1',
                'email' => 'warehouse1@zaza.com',
                'password' => 'password',
                'role_id' => $roleModels['Warehouse Staff']->role_id,
                'status' => 'Active',
            ],
            [
                'name' => 'Warehouse User 2',
                'email' => 'warehouse2@zaza.com',
                'password' => 'password',
                'role_id' => $roleModels['Warehouse Staff']->role_id,
                'status' => 'Active',
            ],
            [
                'name' => 'Procurement User',
                'email' => 'procurement@zaza.com',
                'password' => 'password',
                'role_id' => $roleModels['Procurement & Finance Officer']->role_id,
                'status' => 'Active',
            ],
            [
                'name' => 'Supplier User 1',
                'email' => 'supplier1@zaza.com',
                'password' => 'password',
                'role_id' => $roleModels['Supplier']->role_id,
                'status' => 'Active',
            ],
            [
                'name' => 'Supplier User 2',
                'email' => 'supplier2@zaza.com',
                'password' => 'password',
                'role_id' => $roleModels['Supplier']->role_id,
                'status' => 'Active',
            ],
            [
                'name' => 'Supplier User 3',
                'email' => 'supplier3@zaza.com',
                'password' => 'password',
                'role_id' => $roleModels['Supplier']->role_id,
                'status' => 'Active',
            ],
        ];

        $createdUsers = [];
        foreach ($usersData as $userData) {
            $createdUsers[] = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => Hash::make($userData['password']),
                'role_id' => $userData['role_id'],
                'status' => $userData['status'],
            ]);
        }

        $categories = [
            'Apparel',
            'Footwear',
            'Accessories',
            'Home & Living',
        ];

        $createdCategories = [];
        foreach ($categories as $categoryName) {
            $createdCategories[] = Category::create(['category_name' => $categoryName]);
        }

        $supplierUsers = collect($createdUsers)->filter(function ($user) {
            return $user->role->role_name === 'Supplier';
        });

        $suppliers = [];
        foreach ($supplierUsers as $index => $supplierUser) {
            $suppliers[] = Supplier::create([
                'user_id' => $supplierUser->user_id,
                'company_name' => 'Supplier ' . ($index + 1) . ' Co.',
                'phone' => '09000000' . ($index + 1),
                'email' => $supplierUser->email,
            ]);
        }

        $productsData = [
            ['name' => 'Classic T-Shirt', 'category' => 0, 'supplier' => 0, 'stock' => 12, 'reorder_point' => 5, 'unit_price' => 180000],
            ['name' => 'Denim Jeans', 'category' => 0, 'supplier' => 1, 'stock' => 4, 'reorder_point' => 5, 'unit_price' => 320000],
            ['name' => 'Running Shoes', 'category' => 1, 'supplier' => 0, 'stock' => 8, 'reorder_point' => 4, 'unit_price' => 650000],
            ['name' => 'Leather Belt', 'category' => 2, 'supplier' => 2, 'stock' => 2, 'reorder_point' => 3, 'unit_price' => 220000],
            ['name' => 'Canvas Backpack', 'category' => 2, 'supplier' => 1, 'stock' => 9, 'reorder_point' => 4, 'unit_price' => 410000],
            ['name' => 'Scented Candle', 'category' => 3, 'supplier' => 2, 'stock' => 3, 'reorder_point' => 4, 'unit_price' => 150000],
            ['name' => 'Ceramic Mug', 'category' => 3, 'supplier' => 0, 'stock' => 11, 'reorder_point' => 6, 'unit_price' => 120000],
            ['name' => 'Wool Scarf', 'category' => 2, 'supplier' => 1, 'stock' => 1, 'reorder_point' => 3, 'unit_price' => 240000],
            ['name' => 'Zip Hoodie', 'category' => 0, 'supplier' => 2, 'stock' => 6, 'reorder_point' => 4, 'unit_price' => 390000],
            ['name' => 'Office Tote', 'category' => 3, 'supplier' => 0, 'stock' => 7, 'reorder_point' => 5, 'unit_price' => 280000],
        ];

        foreach ($productsData as $productData) {
            Product::create([
                'category_id' => $createdCategories[$productData['category']]->category_id,
                'supplier_id' => $suppliers[$productData['supplier']]->supplier_id,
                'name' => $productData['name'],
                'stock' => $productData['stock'],
                'reorder_point' => $productData['reorder_point'],
                'unit_price' => $productData['unit_price'],
                'status' => 'Active',
            ]);
        }

        $currentPeriod = now()->format('Y-m');
        Budget::create([
            'period' => $currentPeriod,
            'allocated_amount' => 50000000,
            'used_amount' => 0,
            'status' => 'Active',
        ]);

        Budget::create([
            'period' => $currentPeriod,
            'allocated_amount' => 1500000,
            'used_amount' => 0,
            'status' => 'Closed',
        ]);

        $warehouseUsers = collect($createdUsers)->filter(function ($user) {
            return $user->role->role_name === 'Warehouse Staff';
        });

        $warehouseUser = $warehouseUsers->first();

        $purchaseRequest1 = PurchaseRequest::create([
            'requested_by' => $warehouseUser->user_id,
            'request_date' => now()->subDays(2),
            'status' => 'Pending',
        ]);
        $purchaseRequest2 = PurchaseRequest::create([
            'requested_by' => $warehouseUser->user_id,
            'request_date' => now()->subDay(),
            'status' => 'Reviewed',
        ]);
        $purchaseRequest3 = PurchaseRequest::create([
            'requested_by' => $warehouseUsers->last()->user_id,
            'request_date' => now(),
            'status' => 'Reviewed',
        ]);

        $products = Product::all()->keyBy('name');

        foreach ([
            [$purchaseRequest1, 'Classic T-Shirt', 4],
            [$purchaseRequest1, 'Ceramic Mug', 6],
            [$purchaseRequest2, 'Running Shoes', 3],
            [$purchaseRequest2, 'Canvas Backpack', 2],
            [$purchaseRequest3, 'Office Tote', 4],
            [$purchaseRequest3, 'Zip Hoodie', 2],
        ] as [$request, $productName, $quantity]) {
            PurchaseRequestItem::create([
                'request_id' => $request->request_id,
                'product_id' => $products[$productName]->product_id,
                'quantity' => $quantity,
            ]);
        }

        $purchaseOrder1 = PurchaseOrder::create([
            'request_id' => $purchaseRequest2->request_id,
            'approved_by' => $createdUsers[3]->user_id,
            'budget' => 3000000,
            'status' => 'PendingApproval',
        ]);

        $purchaseOrder2 = PurchaseOrder::create([
            'request_id' => $purchaseRequest3->request_id,
            'approved_by' => $createdUsers[3]->user_id,
            'budget' => 1800000,
            'status' => 'Confirmed',
        ]);

        foreach ([
            [$purchaseOrder1, 'Running Shoes', 3, 650000],
            [$purchaseOrder1, 'Canvas Backpack', 2, 410000],
            [$purchaseOrder2, 'Office Tote', 4, 280000],
            [$purchaseOrder2, 'Zip Hoodie', 2, 390000],
        ] as [$order, $productName, $quantity, $price]) {
            PurchaseOrderItem::create([
                'po_id' => $order->po_id,
                'product_id' => $products[$productName]->product_id,
                'quantity' => $quantity,
                'price' => $price,
            ]);
        }
    }
}
