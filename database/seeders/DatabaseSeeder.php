<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Category;
use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptItem;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\Role;
use App\Models\Shipment;
use App\Models\ShipmentItem;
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
            ['name' => 'Classic T-Shirt', 'category' => 0, 'supplier' => 0, 'stock' => 40, 'reorder_point' => 5, 'max_stock_capacity' => 30, 'unit_price' => 180000, 'barcode' => 'ZAZA-CT-0001'],
            ['name' => 'Denim Jeans', 'category' => 0, 'supplier' => 1, 'stock' => 18, 'reorder_point' => 5, 'unit_price' => 320000, 'barcode' => 'ZAZA-DJ-0002'],
            ['name' => 'Running Shoes', 'category' => 1, 'supplier' => 0, 'stock' => 25, 'reorder_point' => 4, 'max_stock_capacity' => 20, 'unit_price' => 650000, 'barcode' => 'ZAZA-RS-0003'],
            ['name' => 'Leather Belt', 'category' => 2, 'supplier' => 2, 'stock' => 2, 'reorder_point' => 3, 'unit_price' => 220000, 'barcode' => 'ZAZA-LB-0004'],
            ['name' => 'Canvas Backpack', 'category' => 2, 'supplier' => 1, 'stock' => 30, 'reorder_point' => 4, 'max_stock_capacity' => 35, 'unit_price' => 410000, 'barcode' => 'ZAZA-CB-0005'],
            ['name' => 'Scented Candle', 'category' => 3, 'supplier' => 2, 'stock' => 12, 'reorder_point' => 4, 'unit_price' => 150000, 'barcode' => 'ZAZA-SC-0006'],
            ['name' => 'Ceramic Mug', 'category' => 3, 'supplier' => 0, 'stock' => 20, 'reorder_point' => 6, 'unit_price' => 120000, 'barcode' => 'ZAZA-CM-0007'],
            ['name' => 'Wool Scarf', 'category' => 2, 'supplier' => 1, 'stock' => 1, 'reorder_point' => 3, 'unit_price' => 240000, 'barcode' => 'ZAZA-WS-0008'],
            ['name' => 'Zip Hoodie', 'category' => 0, 'supplier' => 2, 'stock' => 22, 'reorder_point' => 4, 'unit_price' => 390000, 'barcode' => 'ZAZA-ZH-0009'],
            ['name' => 'Office Tote', 'category' => 3, 'supplier' => 0, 'stock' => 18, 'reorder_point' => 5, 'unit_price' => 280000, 'barcode' => 'ZAZA-OT-0010'],
        ];

        foreach ($productsData as $productData) {
            Product::create([
                'category_id' => $createdCategories[$productData['category']]->category_id,
                'supplier_id' => $suppliers[$productData['supplier']]->supplier_id,
                'name' => $productData['name'],
                'stock' => $productData['stock'],
                'reorder_point' => $productData['reorder_point'],
                'max_stock_capacity' => $productData['max_stock_capacity'] ?? null,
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

        $products = Product::all()->keyBy('name');

        $purchaseRequestsData = [
            ['requested_by' => $warehouseUser->user_id, 'request_date' => now()->subDays(8), 'status' => 'Pending'],
            ['requested_by' => $warehouseUser->user_id, 'request_date' => now()->subDays(7), 'status' => 'Pending'],
            ['requested_by' => $warehouseUser->user_id, 'request_date' => now()->subDays(6), 'status' => 'Pending'],
            ['requested_by' => $warehouseUsers->last()->user_id, 'request_date' => now()->subDays(5), 'status' => 'Pending'],
            ['requested_by' => $warehouseUser->user_id, 'request_date' => now()->subDays(4), 'status' => 'Reviewed'],
            ['requested_by' => $warehouseUsers->last()->user_id, 'request_date' => now()->subDays(3), 'status' => 'Reviewed'],
            ['requested_by' => $warehouseUser->user_id, 'request_date' => now()->subDays(2), 'status' => 'Reviewed'],
            ['requested_by' => $warehouseUsers->last()->user_id, 'request_date' => now()->subDay(), 'status' => 'Reviewed'],
            ['requested_by' => $warehouseUser->user_id, 'request_date' => now()->subDays(9), 'status' => 'Pending'],
            ['requested_by' => $warehouseUsers->last()->user_id, 'request_date' => now()->subDays(10), 'status' => 'Pending'],
            ['requested_by' => $warehouseUser->user_id, 'request_date' => now()->subDays(11), 'status' => 'Reviewed'],
            ['requested_by' => $warehouseUsers->last()->user_id, 'request_date' => now()->subDays(12), 'status' => 'Reviewed'],
        ];

        $createdPurchaseRequests = [];
        foreach ($purchaseRequestsData as $requestData) {
            $createdPurchaseRequests[] = PurchaseRequest::create([
                'requested_by' => $requestData['requested_by'],
                'request_date' => $requestData['request_date'],
                'status' => $requestData['status'],
            ]);
        }

        $requestItems = [
            [0, 'Classic T-Shirt', 6],
            [0, 'Ceramic Mug', 8],
            [1, 'Running Shoes', 4],
            [1, 'Canvas Backpack', 3],
            [2, 'Office Tote', 5],
            [2, 'Zip Hoodie', 3],
            [3, 'Denim Jeans', 3],
            [3, 'Scented Candle', 4],
            [4, 'Classic T-Shirt', 5],
            [4, 'Canvas Backpack', 2],
            [5, 'Running Shoes', 2],
            [5, 'Office Tote', 4],
            [6, 'Leather Belt', 2],
            [6, 'Wool Scarf', 2],
            [7, 'Ceramic Mug', 4],
            [7, 'Zip Hoodie', 2],
            [8, 'Classic T-Shirt', 4],
            [8, 'Running Shoes', 2],
            [9, 'Denim Jeans', 2],
            [9, 'Canvas Backpack', 2],
            [10, 'Office Tote', 3],
            [10, 'Scented Candle', 3],
            [11, 'Ceramic Mug', 2],
            [11, 'Classic T-Shirt', 2],
        ];

        foreach ($requestItems as [$requestIndex, $productName, $quantity]) {
            PurchaseRequestItem::create([
                'request_id' => $createdPurchaseRequests[$requestIndex]->request_id,
                'product_id' => $products[$productName]->product_id,
                'quantity' => $quantity,
            ]);
        }

        $poDefinitions = [
            ['request_index' => 0, 'status' => 'Draft', 'budget' => 1200000, 'items' => [['product' => 'Denim Jeans', 'quantity' => 2, 'price' => 320000], ['product' => 'Scented Candle', 'quantity' => 4, 'price' => 150000]]],
            ['request_index' => 1, 'status' => 'Draft', 'budget' => 950000, 'items' => [['product' => 'Leather Belt', 'quantity' => 3, 'price' => 220000], ['product' => 'Wool Scarf', 'quantity' => 2, 'price' => 240000]]],
            ['request_index' => 2, 'status' => 'PendingApproval', 'budget' => 1800000, 'items' => [['product' => 'Classic T-Shirt', 'quantity' => 4, 'price' => 180000], ['product' => 'Ceramic Mug', 'quantity' => 5, 'price' => 120000]]],
            ['request_index' => 3, 'status' => 'PendingApproval', 'budget' => 1450000, 'items' => [['product' => 'Running Shoes', 'quantity' => 3, 'price' => 650000], ['product' => 'Canvas Backpack', 'quantity' => 2, 'price' => 410000]]],
            ['request_index' => 4, 'status' => 'Confirmed', 'budget' => 2200000, 'items' => [['product' => 'Office Tote', 'quantity' => 4, 'price' => 280000], ['product' => 'Zip Hoodie', 'quantity' => 2, 'price' => 390000]]],
            ['request_index' => 5, 'status' => 'Confirmed', 'budget' => 1650000, 'items' => [['product' => 'Classic T-Shirt', 'quantity' => 5, 'price' => 180000], ['product' => 'Canvas Backpack', 'quantity' => 2, 'price' => 410000]]],
            ['request_index' => 6, 'status' => 'Confirmed', 'budget' => 2800000, 'items' => [['product' => 'Running Shoes', 'quantity' => 4, 'price' => 650000], ['product' => 'Office Tote', 'quantity' => 3, 'price' => 280000]]],
            ['request_index' => 7, 'status' => 'Confirmed', 'budget' => 1900000, 'items' => [['product' => 'Denim Jeans', 'quantity' => 3, 'price' => 320000], ['product' => 'Ceramic Mug', 'quantity' => 4, 'price' => 120000]]],
            ['request_index' => 8, 'status' => 'Confirmed', 'budget' => 2400000, 'items' => [['product' => 'Classic T-Shirt', 'quantity' => 4, 'price' => 180000], ['product' => 'Running Shoes', 'quantity' => 2, 'price' => 650000]]],
            ['request_index' => 9, 'status' => 'Confirmed', 'budget' => 1750000, 'items' => [['product' => 'Denim Jeans', 'quantity' => 2, 'price' => 320000], ['product' => 'Canvas Backpack', 'quantity' => 2, 'price' => 410000]]],
            ['request_index' => 10, 'status' => 'Sent', 'budget' => 2100000, 'items' => [['product' => 'Office Tote', 'quantity' => 3, 'price' => 280000], ['product' => 'Scented Candle', 'quantity' => 3, 'price' => 150000]]],
            ['request_index' => 11, 'status' => 'Completed', 'budget' => 2600000, 'items' => [['product' => 'Ceramic Mug', 'quantity' => 2, 'price' => 120000], ['product' => 'Classic T-Shirt', 'quantity' => 2, 'price' => 180000]]],
        ];

        foreach ($poDefinitions as $poDefinition) {
            $purchaseOrder = PurchaseOrder::create([
                'request_id' => $createdPurchaseRequests[$poDefinition['request_index']]->request_id,
                'approved_by' => $createdUsers[3]->user_id,
                'budget' => $poDefinition['budget'],
                'status' => $poDefinition['status'],
            ]);

            foreach ($poDefinition['items'] as $poItem) {
                PurchaseOrderItem::create([
                    'po_id' => $purchaseOrder->po_id,
                    'product_id' => $products[$poItem['product']]->product_id,
                    'quantity' => $poItem['quantity'],
                    'price' => $poItem['price'],
                ]);
            }
        }

        $shipmentsData = [
            ['created_by' => $warehouseUser->user_id, 'status' => 'Completed', 'items' => [['product' => 'Classic T-Shirt', 'quantity' => 6], ['product' => 'Canvas Backpack', 'quantity' => 3]]],
            ['created_by' => $warehouseUsers->last()->user_id, 'status' => 'Pending', 'items' => [['product' => 'Running Shoes', 'quantity' => 2], ['product' => 'Office Tote', 'quantity' => 2]]],
            ['created_by' => $warehouseUser->user_id, 'status' => 'Rejected', 'items' => [['product' => 'Leather Belt', 'quantity' => 5], ['product' => 'Wool Scarf', 'quantity' => 5]]],
            // Extra Shipments
            ['created_by' => $warehouseUser->user_id, 'status' => 'Completed', 'items' => [['product' => 'Denim Jeans', 'quantity' => 4], ['product' => 'Ceramic Mug', 'quantity' => 5]]],
            ['created_by' => $warehouseUsers->last()->user_id, 'status' => 'Completed', 'items' => [['product' => 'Classic T-Shirt', 'quantity' => 2], ['product' => 'Running Shoes', 'quantity' => 1]]],
            ['created_by' => $warehouseUser->user_id, 'status' => 'Pending', 'items' => [['product' => 'Zip Hoodie', 'quantity' => 3], ['product' => 'Office Tote', 'quantity' => 2]]],
            ['created_by' => $warehouseUsers->last()->user_id, 'status' => 'Rejected', 'items' => [['product' => 'Canvas Backpack', 'quantity' => 10]]],
        ];

        foreach ($shipmentsData as $shipmentData) {
            $shipment = Shipment::create([
                'created_by' => $shipmentData['created_by'],
                'status' => $shipmentData['status'],
            ]);

            foreach ($shipmentData['items'] as $shipmentItem) {
                ShipmentItem::create([
                    'shipment_id' => $shipment->shipment_id,
                    'product_id' => $products[$shipmentItem['product']]->product_id,
                    'quantity' => $shipmentItem['quantity'],
                ]);
            }
        }

        // --- Add Goods Receipts ---
        // Based on POs at indices 4 to 8 which are Confirmed, and index 11 which is Completed
        $receiptDefinitions = [
            ['po_index' => 4, 'received_by' => $warehouseUser->user_id, 'date' => now()->subDays(5)],
            ['po_index' => 5, 'received_by' => $warehouseUsers->last()->user_id, 'date' => now()->subDays(4)],
            ['po_index' => 6, 'received_by' => $warehouseUser->user_id, 'date' => now()->subDays(3)],
            ['po_index' => 7, 'received_by' => $warehouseUsers->last()->user_id, 'date' => now()->subDays(2)],
            ['po_index' => 11, 'received_by' => $warehouseUser->user_id, 'date' => now()->subDays(6)], // for the Completed PO
        ];

        // Retrieve created POs directly from DB to get their items
        $createdPOs = PurchaseOrder::with('items.product')->orderBy('po_id')->get();
        
        foreach ($receiptDefinitions as $def) {
            $po = $createdPOs[$def['po_index']];
            
            $receipt = GoodsReceipt::create([
                'po_id' => $po->po_id,
                'received_by' => $def['received_by'],
                'date' => $def['date'],
            ]);

            foreach ($po->items as $poItem) {
                GoodsReceiptItem::create([
                    'receipt_id' => $receipt->receipt_id,
                    'product_id' => $poItem->product_id,
                    'quantity' => $poItem->quantity, // assuming they received what was ordered
                ]);
            }
        }
    }
}
