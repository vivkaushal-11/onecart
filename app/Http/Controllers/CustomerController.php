<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\LegalPage;
use App\Models\Order;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CustomerController extends Controller
{
    private array $products = [
        ['id' => 'shirt', 'name' => 'Everyday Cotton Shirt', 'price' => '$39', 'amount' => 39.00, 'old_price' => '$49', 'category' => 'Fashion', 'brand' => 'Northline'],
        ['id' => 'travel-bag', 'name' => 'Compact Travel Bag', 'price' => '$72', 'amount' => 72.00, 'old_price' => '$89', 'category' => 'Travel', 'brand' => 'Packwell'],
        ['id' => 'desk-lamp', 'name' => 'Wireless Desk Lamp', 'price' => '$58', 'amount' => 58.00, 'old_price' => '$74', 'category' => 'Home', 'brand' => 'Luma'],
        ['id' => 'headphones', 'name' => 'Bluetooth Headphones', 'price' => '$64', 'amount' => 64.00, 'old_price' => '$79', 'category' => 'Electronics', 'brand' => 'Aster'],
        ['id' => 'care-kit', 'name' => 'Daily Care Kit', 'price' => '$28', 'amount' => 28.00, 'old_price' => '$36', 'category' => 'Beauty', 'brand' => 'Urbanform'],
        ['id' => 'notebook-bundle', 'name' => 'Notebook Bundle', 'price' => '$18', 'amount' => 18.00, 'old_price' => '$24', 'category' => 'Books', 'brand' => 'Paperly'],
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

    public function addToCart(Request $request, string $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        $cart[$product] = ($cart[$product] ?? 0) + 1;
        $request->session()->put('cart', $cart);

        return redirect()->route('customer.cart')->with('status', 'Product added to cart.');
    }

    public function cart(Request $request): View
    {
        return view('customer.cart', $this->cartPayload($request));
    }

    public function clearCart(Request $request): RedirectResponse
    {
        $request->session()->forget('cart');

        return redirect()->route('customer.cart')->with('status', 'Cart cleared.');
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $payload = $this->cartPayload($request);

        if ($payload['items'] === []) {
            return redirect()->route('customer.products')->with('status', 'Please add a product before checkout.');
        }

        return view('customer.checkout', $payload);
    }

    public function storeOrder(Request $request): View|RedirectResponse
    {
        $payload = $this->cartPayload($request);

        if ($payload['items'] === []) {
            return redirect()->route('customer.products')->with('status', 'Please add a product before checkout.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'payment_method' => ['required', 'string', 'max:40'],
        ]);

        $fallbackOrder = [
            'id' => $this->nextOrderNumber(),
            'date' => now()->format('d M Y'),
            'total' => '$'.number_format($payload['total'], 0),
            'payment_status' => 'Pending',
            'order_status' => 'Payment Pending',
            'items' => collect($payload['items'])->pluck('name')->implode(', '),
        ];

        if (! $this->tableExists('orders') || ! $this->tableExists('transactions')) {
            $request->session()->forget('cart');

            return view('customer.order-created', ['order' => $fallbackOrder]);
        }

        try {
            $order = DB::transaction(function () use ($payload, $validated): Order {
                $customer = Customer::query()->updateOrCreate(
                    ['email' => $validated['email']],
                    ['name' => $validated['name'], 'phone' => $validated['phone'], 'status' => 'Active']
                );

                $order = Order::query()->create([
                    'customer_id' => $customer->id,
                    'customer_name' => $validated['name'],
                    'customer_email' => $validated['email'],
                    'customer_phone' => $validated['phone'],
                    'delivery_address' => $validated['address'],
                    'number' => $this->nextOrderNumber(),
                    'status' => 'Payment Pending',
                    'payment_status' => 'Pending',
                    'subtotal' => $payload['subtotal'],
                    'delivery_charge' => $payload['deliveryCharge'],
                    'total' => $payload['total'],
                ]);

                if ($this->tableExists('order_items')) {
                    foreach ($payload['items'] as $item) {
                        $order->items()->create([
                            'product_id' => is_numeric($item['id']) ? (int) $item['id'] : null,
                            'product_name' => $item['name'],
                            'unit_price' => $item['amount'],
                            'quantity' => $item['quantity'],
                            'line_total' => $item['line_total'],
                        ]);
                    }
                }

                Transaction::query()->create([
                    'order_id' => $order->id,
                    'gateway' => $validated['payment_method'],
                    'reference' => 'PENDING-'.$order->number,
                    'amount' => $order->total,
                    'status' => 'Pending',
                ]);

                return $order;
            });
        } catch (QueryException) {
            $request->session()->forget('cart');

            return view('customer.order-created', ['order' => $fallbackOrder]);
        }

        $request->session()->forget('cart');

        return view('customer.order-created', ['order' => $this->formatOrder($order)]);
    }

    public function dashboard(): View
    {
        return view('customer.dashboard', [
            'orders' => $this->orderList(),
            'transactions' => $this->transactionList(),
        ]);
    }

    public function orders(): View
    {
        return view('customer.orders', ['orders' => $this->orderList()]);
    }

    public function orderDetails(string $order): View
    {
        $selectedOrder = collect($this->orderList())->firstWhere('id', $order) ?? $this->orders[0];

        return view('customer.order-details', ['order' => $selectedOrder]);
    }

    public function transactions(): View
    {
        return view('customer.transactions', ['transactions' => $this->transactionList()]);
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
                    'id' => (string) $product->id,
                    'price' => '$'.number_format((float) $product->price, 0),
                    'amount' => (float) $product->price,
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

    /**
     * @return array{items: array<int, array<string, mixed>>, subtotal: float, deliveryCharge: float, total: float}
     */
    private function cartPayload(Request $request): array
    {
        $cart = $request->session()->get('cart', []);
        $products = collect($this->productList())->keyBy('id');
        $items = [];
        $subtotal = 0.0;

        foreach ($cart as $id => $quantity) {
            $product = $products->get((string) $id);

            if (! $product) {
                continue;
            }

            $lineTotal = (float) $product['amount'] * (int) $quantity;
            $subtotal += $lineTotal;
            $items[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'amount' => (float) $product['amount'],
                'quantity' => (int) $quantity,
                'line_total' => $lineTotal,
            ];
        }

        $deliveryCharge = $subtotal > 0 ? 8.0 : 0.0;

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'deliveryCharge' => $deliveryCharge,
            'total' => $subtotal + $deliveryCharge,
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function orderList(): array
    {
        if (! $this->tableExists('orders')) {
            return $this->orders;
        }

        try {
            $orders = Order::query()
                ->with(['items'])
                ->latest()
                ->limit(20)
                ->get()
                ->map(fn (Order $order): array => $this->formatOrder($order))
                ->all();

            return $orders ?: $this->orders;
        } catch (QueryException) {
            return $this->orders;
        }
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function transactionList(): array
    {
        if (! $this->tableExists('transactions')) {
            return $this->transactions;
        }

        try {
            $transactions = Transaction::query()
                ->with('order')
                ->latest()
                ->limit(20)
                ->get()
                ->map(fn (Transaction $transaction): array => [
                    'id' => $transaction->reference ?? 'TXN-'.$transaction->id,
                    'order_id' => $transaction->order?->number ?? 'Order removed',
                    'method' => $transaction->gateway,
                    'amount' => '$'.number_format((float) $transaction->amount, 0),
                    'status' => $transaction->status,
                    'date' => optional($transaction->created_at)->format('d M Y, h:i A') ?? 'Not available',
                ])
                ->all();

            return $transactions ?: $this->transactions;
        } catch (QueryException) {
            return $this->transactions;
        }
    }

    /**
     * @return array<string, string>
     */
    private function formatOrder(Order $order): array
    {
        $items = $order->relationLoaded('items') && $order->items->isNotEmpty()
            ? $order->items->pluck('product_name')->implode(', ')
            : 'Order items';

        return [
            'id' => $order->number,
            'date' => optional($order->created_at)->format('d M Y') ?? 'Today',
            'total' => '$'.number_format((float) $order->total, 0),
            'payment_status' => $order->payment_status ?? 'Pending',
            'order_status' => $order->status,
            'items' => $items,
            'customer_name' => $order->customer_name ?? $order->customer?->name ?? 'Customer',
            'customer_email' => $order->customer_email ?? $order->customer?->email ?? 'customer@example.com',
            'customer_phone' => $order->customer_phone ?? $order->customer?->phone ?? 'Not provided',
            'delivery_address' => $order->delivery_address ?? 'Not provided',
        ];
    }

    private function nextOrderNumber(): string
    {
        return 'OC-'.now()->format('Y').'-'.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
    }
}
