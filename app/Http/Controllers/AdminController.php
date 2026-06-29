<?php

namespace App\Http\Controllers;

use App\Models\AdminNote;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AdminController extends Controller
{
    private array $records = [
        ['id' => 1001, 'name' => 'Everyday Cotton Shirt', 'status' => 'Active', 'updated' => 'Today'],
        ['id' => 1002, 'name' => 'Compact Travel Bag', 'status' => 'Draft', 'updated' => 'Yesterday'],
        ['id' => 1003, 'name' => 'Wireless Desk Lamp', 'status' => 'Trash', 'updated' => 'Jun 20'],
    ];

    public function dashboard(): View
    {
        return view('admin.dashboard', ['metrics' => $this->metrics(), 'recentOrders' => $this->orderRecords()]);
    }

    public function products(): View
    {
        return view('admin.resource', ['title' => 'Products', 'records' => $this->records(Product::class), 'features' => ['List', 'Add', 'Edit', 'Delete', 'Image', 'Price', 'Discount Price', 'Stock', 'Category', 'Active/Inactive']]);
    }

    public function customers(): View
    {
        return view('admin.resource', ['title' => 'Customers', 'records' => $this->records(Customer::class), 'features' => ['List', 'Profile', 'Order History', 'Block/Unblock']]);
    }

    public function categories(): View
    {
        return view('admin.resource', ['title' => 'Categories', 'records' => $this->records(Category::class), 'features' => ['List', 'Add', 'Edit', 'Delete', 'Category Image', 'Status']]);
    }

    public function orders(): View
    {
        return view('admin.orders', ['title' => 'Orders', 'orders' => $this->orderRecords()]);
    }

    public function pendingPayments(): View
    {
        return view('admin.orders', [
            'title' => 'Pending Payments',
            'orders' => collect($this->orderRecords())
                ->filter(fn (array $order): bool => in_array($order['payment_status'], ['pending', 'Pending'], true) || in_array($order['order_status'], ['pending_payment', 'Payment Pending'], true))
                ->values()
                ->all(),
        ]);
    }

    public function orderDetails(string $order): View
    {
        $selectedOrder = collect($this->orderRecords())->firstWhere('id', $order) ?? $this->orderRecords()[0];

        return view('admin.order-details', ['order' => $selectedOrder]);
    }

    public function updateOrderStatus(Request $request, string $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending_payment,payment_failed,paid,processing,shipped,delivered,cancelled,refunded'],
            'payment_status' => ['required', 'in:pending,failed,paid,refunded'],
        ]);

        if (Schema::hasTable('orders')) {
            Order::query()->where('number', $order)->update([
                'status' => $validated['status'],
                'payment_status' => $validated['payment_status'],
            ]);
        }

        return redirect()->route('admin.orders.show', $order)->with('status', 'Order status updated.');
    }

    public function storeOrderNote(Request $request, string $order): RedirectResponse
    {
        $validated = $request->validate([
            'note' => ['required', 'string', 'max:1000'],
        ]);

        if (Schema::hasTable('orders') && Schema::hasTable('admin_notes')) {
            $orderModel = Order::query()->where('number', $order)->first();

            if ($orderModel) {
                AdminNote::query()->create([
                    'order_id' => $orderModel->id,
                    'note' => $validated['note'],
                ]);
            }
        }

        return redirect()->route('admin.orders.show', $order)->with('status', 'Admin note saved.');
    }

    /**
     * @param class-string<Model> $model
     * @return array<int, array{id: int, name: string, status: string, updated: string}>
     */
    private function records(string $model): array
    {
        $table = (new $model())->getTable();

        try {
            if (! Schema::hasTable($table)) {
                return $this->records;
            }

            $records = $model::query()
                ->latest()
                ->limit(25)
                ->get()
                ->map(fn (Model $record): array => [
                    'id' => $record->getKey(),
                    'name' => (string) $record->getAttribute('name'),
                    'status' => (string) $record->getAttribute('status'),
                    'updated' => optional($record->updated_at)->diffForHumans() ?? 'Not updated',
                ])
                ->all();

            return $records ?: $this->records;
        } catch (QueryException) {
            return $this->records;
        }
    }

    /**
     * @return array<string, string>
     */
    private function metrics(): array
    {
        if (! Schema::hasTable('orders')) {
            return [
                'total_orders' => '3',
                'pending_payment' => '1',
                'paid_orders' => '2',
                'processing_orders' => '1',
                'completed_orders' => '1',
                'customers' => '5',
                'products' => '6',
                'revenue' => '$288',
                'low_stock' => '2',
            ];
        }

        try {
            return [
                'total_orders' => (string) Order::query()->count(),
                'pending_payment' => (string) Order::query()->where(function ($query): void {
                    $query->where('status', 'pending_payment')->orWhere('payment_status', 'pending');
                })->count(),
                'paid_orders' => (string) Order::query()->where('payment_status', 'paid')->count(),
                'processing_orders' => (string) Order::query()->where('status', 'processing')->count(),
                'completed_orders' => (string) Order::query()->whereIn('status', ['delivered', 'Delivered'])->count(),
                'customers' => Schema::hasTable('customers') ? (string) Customer::query()->count() : '0',
                'products' => Schema::hasTable('products') ? (string) Product::query()->count() : '0',
                'revenue' => '$'.number_format((float) Order::query()->where('payment_status', 'paid')->sum('total'), 0),
                'low_stock' => Schema::hasTable('products') ? (string) Product::query()->where('stock', '<=', 5)->count() : '0',
            ];
        } catch (QueryException) {
            return ['total_orders' => '3', 'pending_payment' => '1', 'paid_orders' => '2', 'processing_orders' => '1', 'completed_orders' => '1', 'customers' => '5', 'products' => '6', 'revenue' => '$288', 'low_stock' => '2'];
        }
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function orderRecords(): array
    {
        $fallback = [
            ['id' => 'OC-2026-0001', 'customer' => 'Demo Customer', 'email' => 'customer@onecart.test', 'phone' => '+91 98765 43210', 'items' => 'Everyday Cotton Shirt, Compact Travel Bag', 'total' => '$119', 'payment_method' => 'Manual Demo Payment', 'payment_status' => 'pending', 'order_status' => 'pending_payment', 'address' => 'House 21, Sector 10, New Delhi', 'admin_notes' => 'Customer can be contacted if payment is abandoned.', 'created' => '29 Jun 2026, 02:40 PM'],
        ];

        if (! Schema::hasTable('orders')) {
            return $fallback;
        }

        try {
            $orders = Order::query()
                ->with('items')
                ->with('adminNotes')
                ->latest()
                ->limit(50)
                ->get()
                ->map(fn (Order $order): array => [
                    'id' => $order->number,
                    'customer' => $order->customer_name ?? $order->customer?->name ?? 'Customer',
                    'email' => $order->customer_email ?? $order->customer?->email ?? 'customer@example.com',
                    'phone' => $order->customer_phone ?? $order->customer?->phone ?? 'Not provided',
                    'items' => $order->relationLoaded('items') && $order->items->isNotEmpty() ? $order->items->pluck('product_name')->implode(', ') : 'Order items',
                    'total' => '$'.number_format((float) $order->total, 0),
                    'payment_method' => $order->payment_method ?? 'Manual Demo Payment',
                    'payment_status' => $order->payment_status ?? 'pending',
                    'order_status' => $order->status,
                    'address' => $order->shipping_address ?? $order->delivery_address ?? 'Not provided',
                    'admin_notes' => $order->relationLoaded('adminNotes') && $order->adminNotes->isNotEmpty() ? $order->adminNotes->pluck('note')->implode(' | ') : ($order->notes ?? 'No admin notes yet.'),
                    'created' => optional($order->created_at)->format('d M Y, h:i A') ?? 'Not available',
                ])
                ->all();

            return $orders ?: $fallback;
        } catch (QueryException) {
            return $fallback;
        }
    }
}
