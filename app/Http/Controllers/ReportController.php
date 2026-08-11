<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\GoodsReceipt;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $role = Auth::user()?->role?->role_name ?? null;
        $report = $this->normalizeReport($request->input('report', 'inventory'));

        abort_unless($this->canAccessReport($report, $role), 403);

        $filters = [
            'from_date' => $request->input('from_date'),
            'to_date' => $request->input('to_date'),
            'category_id' => $request->input('category_id'),
        ];

        $reportData = $this->buildReportData($report, $filters);
        $categories = Category::orderBy('category_name')->get();

        return view('reports.index', [
            'report' => $report,
            'role' => $role,
            'filters' => $filters,
            'categories' => $categories,
            'reportData' => $reportData,
        ]);
    }

    public function export(Request $request)
    {
        $role = Auth::user()?->role?->role_name ?? null;
        $report = $this->normalizeReport($request->input('report', 'inventory'));
        $type = $request->input('type', 'excel');

        abort_unless($this->canAccessReport($report, $role), 403);

        $filters = [
            'from_date' => $request->input('from_date'),
            'to_date' => $request->input('to_date'),
            'category_id' => $request->input('category_id'),
        ];

        $reportData = $this->buildReportData($report, $filters);

        if ($type === 'pdf') {
            $pdf = Pdf::loadView('reports.pdf', [
                'title' => $reportData['title'],
                'headers' => $reportData['headers'],
                'rows' => $reportData['rows'],
            ]);

            return $pdf->download($report . '-report.pdf');
        }

        $rows = array_merge([$reportData['headers']], array_map(
            fn ($row) => array_values($row),
            $reportData['rows']
        ));

        return Excel::download(new class($rows) implements FromArray {
            public function __construct(private array $rows)
            {
            }

            public function array(): array
            {
                return $this->rows;
            }
        }, $report . '-report.xlsx');
    }

    private function normalizeReport(string $report): string
    {
        return match ($report) {
            'po', 'purchase-order', 'purchase_order' => 'po',
            'goods-receipt', 'goods_receipt', 'goodsreceipt', 'goods-receipts' => 'goods_receipt',
            'shipment', 'shipments' => 'shipment',
            default => 'inventory',
        };
    }

    private function canAccessReport(string $report, ?string $role): bool
    {
        return match ($report) {
            'inventory' => in_array($role, ['Admin', 'Warehouse Staff']),
            'po' => in_array($role, ['Admin', 'Procurement & Finance Officer']),
            'goods_receipt' => in_array($role, ['Admin', 'Warehouse Staff', 'Procurement & Finance Officer']),
            'shipment' => in_array($role, ['Admin', 'Warehouse Staff']),
            default => false,
        };
    }

    private function buildReportData(string $report, array $filters): array
    {
        return match ($report) {
            'inventory' => $this->buildInventoryReport($filters),
            'po' => $this->buildPurchaseOrderReport($filters),
            'goods_receipt' => $this->buildGoodsReceiptReport($filters),
            'shipment' => $this->buildShipmentReport($filters),
            default => $this->buildInventoryReport($filters),
        };
    }

    private function buildInventoryReport(array $filters): array
    {
        $query = Product::query()->with('category');

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        $rows = $query->get()->map(function (Product $product) {
            return [
                'name' => $product->name,
                'category' => $product->category?->category_name ?? 'N/A',
                'stock' => (int) $product->stock,
                'reorder_point' => (int) $product->reorder_point,
                'status' => $this->inventoryStatus($product),
            ];
        })->toArray();

        return [
            'title' => 'Inventory Report',
            'headers' => ['Name', 'Category', 'Stock', 'Reorder Point', 'Status'],
            'rows' => $rows,
        ];
    }

    private function buildPurchaseOrderReport(array $filters): array
    {
        $query = PurchaseOrder::query()->with(['purchaseRequest.requester', 'items.product']);

        if (!empty($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }

        if (!empty($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        $rows = $query->get()->map(function (PurchaseOrder $purchaseOrder) {
            return [
                'po_number' => $purchaseOrder->po_id,
                'request_date' => $purchaseOrder->purchaseRequest?->request_date?->format('Y-m-d') ?? 'N/A',
                'requested_by' => $purchaseOrder->purchaseRequest?->requester?->name ?? 'N/A',
                'status' => $purchaseOrder->status,
                'budget' => number_format((float) $purchaseOrder->budget, 2),
                'total_items' => $purchaseOrder->items->sum('quantity'),
            ];
        })->toArray();

        return [
            'title' => 'Purchase Order Report',
            'headers' => ['PO ID', 'Request Date', 'Requested By', 'Status', 'Budget', 'Total Items'],
            'rows' => $rows,
        ];
    }

    private function buildGoodsReceiptReport(array $filters): array
    {
        $query = GoodsReceipt::query()->with(['purchaseOrder', 'receiver']);

        if (!empty($filters['from_date'])) {
            $query->whereDate('date', '>=', $filters['from_date']);
        }

        if (!empty($filters['to_date'])) {
            $query->whereDate('date', '<=', $filters['to_date']);
        }

        $rows = $query->get()->map(function (GoodsReceipt $receipt) {
            return [
                'receipt_id' => $receipt->receipt_id,
                'po_id' => $receipt->po_id,
                'received_by' => $receipt->receiver?->name ?? 'N/A',
                'date' => $receipt->date?->format('Y-m-d H:i') ?? 'N/A',
            ];
        })->toArray();

        return [
            'title' => 'Goods Receipt Report',
            'headers' => ['Receipt ID', 'PO ID', 'Received By', 'Date'],
            'rows' => $rows,
        ];
    }

    private function buildShipmentReport(array $filters): array
    {
        $query = Shipment::query()->with(['creator']);

        if (!empty($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }

        if (!empty($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        $rows = $query->get()->map(function (Shipment $shipment) {
            return [
                'shipment_id' => $shipment->shipment_id,
                'created_by' => $shipment->creator?->name ?? 'N/A',
                'status' => $shipment->status,
                'created_at' => $shipment->created_at?->format('Y-m-d H:i') ?? 'N/A',
            ];
        })->toArray();

        return [
            'title' => 'Shipment Report',
            'headers' => ['Shipment ID', 'Created By', 'Status', 'Created At'],
            'rows' => $rows,
        ];
    }

    private function inventoryStatus(Product $product): string
    {
        if ($product->stock <= $product->reorder_point) {
            return 'Low Stock';
        }

        if (!is_null($product->max_stock_capacity) && $product->stock > $product->max_stock_capacity) {
            return 'Overstock';
        }

        return 'Normal';
    }
}
