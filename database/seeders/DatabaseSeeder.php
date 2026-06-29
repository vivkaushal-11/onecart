<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\AdminNote;
use App\Models\Address;
use App\Models\Category;
use App\Models\Customer;
use App\Models\LegalPage;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Store Administrator',
            'email' => 'admin@onecart.test',
        ]);

        $categories = collect(['Fashion', 'Travel', 'Home', 'Beauty', 'Electronics', 'Books'])
            ->mapWithKeys(fn (string $name): array => [
                $name => Category::query()->updateOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name, 'status' => 'Active']
                ),
            ]);

        $brands = collect(['Northline', 'Packwell', 'Luma', 'Aster', 'Urbanform', 'Paperly'])
            ->mapWithKeys(fn (string $name): array => [
                $name => Brand::query()->updateOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name, 'status' => 'Active']
                ),
            ]);

        foreach ([
            ['Everyday Cotton Shirt', '39.00', 'Fashion', 'Northline', 42],
            ['Compact Travel Bag', '72.00', 'Travel', 'Packwell', 18],
            ['Wireless Desk Lamp', '58.00', 'Home', 'Luma', 25],
            ['Bluetooth Headphones', '64.00', 'Electronics', 'Aster', 36],
            ['Daily Care Kit', '28.00', 'Beauty', 'Urbanform', 50],
            ['Notebook Bundle', '18.00', 'Books', 'Paperly', 80],
        ] as [$name, $price, $category, $brand, $stock]) {
            Product::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $categories[$category]->id,
                    'brand_id' => $brands[$brand]->id,
                    'name' => $name,
                    'description' => 'A featured OneCart catalogue item.',
                    'price' => $price,
                    'stock' => $stock,
                    'status' => 'Active',
                ]
            );
        }

        $customer = Customer::query()->updateOrCreate(
            ['email' => 'customer@onecart.test'],
            ['name' => 'Demo Customer', 'phone' => '+91 98765 43210', 'status' => 'Active']
        );

        $order = Order::query()->updateOrCreate(
            ['number' => 'OC-2026-0001'],
            [
                'customer_id' => $customer->id,
                'customer_name' => 'Demo Customer',
                'customer_email' => 'customer@onecart.test',
                'customer_phone' => '+91 98765 43210',
                'delivery_address' => 'House 21, Sector 10, New Delhi',
                'shipping_address' => 'House 21, Sector 10, New Delhi',
                'billing_address' => 'House 21, Sector 10, New Delhi',
                'payment_method' => 'Manual Demo Payment',
                'notes' => 'Customer reached checkout. Admin can follow up if payment is abandoned.',
                'status' => 'pending_payment',
                'payment_status' => 'pending',
                'subtotal' => '111.00',
                'delivery_charge' => '8.00',
                'total' => '119.00',
            ]
        );

        Transaction::query()->updateOrCreate(
            ['reference' => 'PENDING-OC-2026-0001'],
            ['order_id' => $order->id, 'gateway' => 'Manual Demo Payment', 'amount' => '119.00', 'status' => 'pending']
        );

        Payment::query()->updateOrCreate(
            ['transaction_id' => 'PENDING-OC-2026-0001'],
            ['order_id' => $order->id, 'payment_gateway' => 'Manual Demo Payment', 'amount' => '119.00', 'payment_status' => 'pending']
        );

        Address::query()->updateOrCreate(
            ['customer_id' => $customer->id, 'label' => 'Default'],
            ['name' => 'Demo Customer', 'phone' => '+91 98765 43210', 'address' => 'House 21, Sector 10, New Delhi', 'is_default' => true]
        );

        AdminNote::query()->updateOrCreate(
            ['order_id' => $order->id, 'note' => 'Payment link can be resent if the customer abandons checkout.'],
            ['user_id' => User::query()->where('email', 'admin@onecart.test')->value('id')]
        );

        $order->items()->updateOrCreate(
            ['product_name' => 'Everyday Cotton Shirt'],
            ['product_id' => Product::query()->where('slug', 'everyday-cotton-shirt')->value('id'), 'unit_price' => '39.00', 'quantity' => 1, 'line_total' => '39.00']
        );

        $order->items()->updateOrCreate(
            ['product_name' => 'Compact Travel Bag'],
            ['product_id' => Product::query()->where('slug', 'compact-travel-bag')->value('id'), 'unit_price' => '72.00', 'quantity' => 1, 'line_total' => '72.00']
        );

        foreach ([
            'privacy-policy' => 'Privacy Policy',
            'terms-and-conditions' => 'Terms and Conditions',
        ] as $slug => $title) {
            LegalPage::query()->updateOrCreate(
                ['slug' => $slug],
                ['title' => $title, 'body' => $title.' content can be managed from the admin legal page.', 'status' => 'Published']
            );
        }

        Setting::query()->updateOrCreate(
            ['key' => 'storefront'],
            ['value' => ['currency' => 'USD', 'countries' => ['United States'], 'delivery_charge' => 8]]
        );
    }
}
