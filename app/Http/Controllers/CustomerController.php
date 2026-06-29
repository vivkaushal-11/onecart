<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\LegalPage;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CustomerController extends Controller
{
    private array $products = [
        ['name' => 'Everyday Cotton Shirt', 'price' => '$39', 'old_price' => '$49', 'category' => 'Fashion', 'brand' => 'Northline'],
        ['name' => 'Compact Travel Bag', 'price' => '$72', 'old_price' => '$89', 'category' => 'Travel', 'brand' => 'Packwell'],
        ['name' => 'Wireless Desk Lamp', 'price' => '$58', 'old_price' => '$74', 'category' => 'Home', 'brand' => 'Luma'],
        ['name' => 'Bluetooth Headphones', 'price' => '$64', 'old_price' => '$79', 'category' => 'Electronics', 'brand' => 'Aster'],
        ['name' => 'Daily Care Kit', 'price' => '$28', 'old_price' => '$36', 'category' => 'Beauty', 'brand' => 'Urbanform'],
        ['name' => 'Notebook Bundle', 'price' => '$18', 'old_price' => '$24', 'category' => 'Books', 'brand' => 'Paperly'],
    ];

    private array $orders = [
        [
            'id' => 'OC-2026-0001',
            'date' => '29 Jun 2026',
            'total' => '$164',
            'payment_status' => 'Pending',
            'order_status' => 'Payment Pending',
            'items' => 'Bluetooth Headphones, Daily Care Kit',
        ],
        [
            'id' => 'OC-2026-0002',
            'date' => '24 Jun 2026',
            'total' => '$72',
            'payment_status' => 'Paid',
            'order_status' => 'Processing',
            'items' => 'Compact Travel Bag',
        ],
        [
            'id' => 'OC-2026-0003',
            'date' => '16 Jun 2026',
            'total' => '$97',
            'payment_status' => 'Paid',
            'order_status' => 'Delivered',
            'items' => 'Everyday Cotton Shirt, Notebook Bundle',
        ],
    ];

    private array $transactions = [
        ['id' => 'TXN-10291', 'order_id' => 'OC-2026-0001', 'method' => 'Card', 'amount' => '$164', 'status' => 'Pending', 'date' => '29 Jun 2026, 02:40 PM'],
        ['id' => 'TXN-10266', 'order_id' => 'OC-2026-0002', 'method' => 'UPI', 'amount' => '$72', 'status' => 'Paid', 'date' => '24 Jun 2026, 11:18 AM'],
        ['id' => 'TXN-10190', 'order_id' => 'OC-2026-0003', 'method' => 'Cash on Delivery', 'amount' => '$97', 'status' => 'Paid', 'date' => '16 Jun 2026, 05:05 PM'],
    ];

    public function home(): View
    {
        return view('customer.home', ['products' => $this->productList()]);
    }

    public function products(): View
    {
        return view('customer.products', ['products' => $this->productList()]);
    }

    public function categories(): View
    {
        return view('customer.categories', ['categories' => $this->names(Category::class, ['Apparel', 'Accessories', 'Home', 'Beauty', 'Electronics'])]);
    }

    public function brands(): View
    {
        return view('customer.brands', ['brands' => $this->names(Brand::class, ['Northline', 'Packwell', 'Luma', 'Aster', 'Urbanform'])]);
    }

    public function dashboard(): View
    {
        return view('customer.dashboard', [
            'orders' => $this->orders,
            'transactions' => $this->transactions,
        ]);
    }

    public function orders(): View
    {
        return view('customer.orders', ['orders' => $this->orders]);
    }

    public function orderDetails(string $order): View
    {
        $selectedOrder = collect($this->orders)->firstWhere('id', $order) ?? $this->orders[0];

        return view('customer.order-details', ['order' => $selectedOrder]);
    }

    public function transactions(): View
    {
        return view('customer.transactions', ['transactions' => $this->transactions]);
    }

    public function profile(): View
    {
        return view('customer.profile');
    }

    public function settings(): View
    {
        return view('customer.settings');
    }

    public function login(): View
    {
        return view('customer.auth', ['mode' => 'login']);
    }

    public function signup(): View
    {
        return view('customer.auth', ['mode' => 'signup']);
    }

    public function forgotPassword(): View
    {
        return view('customer.auth', ['mode' => 'forgot']);
    }

    public function legal(string $page): View
    {
        abort_unless(in_array($page, ['privacy-policy', 'terms-of-services', 'return-policy'], true), 404);

        return view('customer.legal', ['page' => $page, 'legalPage' => $this->legalPage($page)]);
    }

    private function productList(): array
    {
        if (! $this->tableExists('products')) {
            return $this->products;
        }

        try {
            $products = Product::query()
                ->with(['brand', 'category'])
                ->where('status', 'Active')
                ->latest()
                ->limit(12)
                ->get()
                ->map(fn (Product $product): array => [
                    'name' => $product->name,
                    'price' => '$'.number_format((float) $product->price, 0),
                    'old_price' => '$'.number_format((float) $product->price * 1.18, 0),
                    'category' => $product->category?->name ?? 'Uncategorized',
                    'brand' => $product->brand?->name ?? 'Unbranded',
                ])
                ->all();

            return $products ?: $this->products;
        } catch (QueryException) {
            return $this->products;
        }
    }

    /**
     * @param class-string<\Illuminate\Database\Eloquent\Model> $model
     * @param array<int, string> $fallback
     * @return array<int, string>
     */
    private function names(string $model, array $fallback): array
    {
        $table = (new $model())->getTable();

        if (! $this->tableExists($table)) {
            return $fallback;
        }

        try {
            return $model::query()->where('status', 'Active')->pluck('name')->all() ?: $fallback;
        } catch (QueryException) {
            return $fallback;
        }
    }

    private function legalPage(string $slug): ?LegalPage
    {
        if (! $this->tableExists('legal_pages')) {
            return null;
        }

        try {
            return LegalPage::query()->where('slug', $slug)->where('status', 'Published')->first();
        } catch (QueryException) {
            return null;
        }
    }

    private function tableExists(string $table): bool
    {
        try {
            return Schema::hasTable($table);
        } catch (QueryException) {
            return false;
        }
    }
}
