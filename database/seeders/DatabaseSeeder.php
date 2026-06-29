<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\LegalPage;
use App\Models\Order;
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
            'email' => 'admin@eshopper.test',
        ]);

        $categories = collect(['Apparel', 'Accessories', 'Home', 'Beauty', 'Electronics'])
            ->mapWithKeys(fn (string $name): array => [
                $name => Category::query()->updateOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name, 'status' => 'Active']
                ),
            ]);

        $brands = collect(['Northline', 'Packwell', 'Luma', 'Aster', 'Urbanform'])
            ->mapWithKeys(fn (string $name): array => [
                $name => Brand::query()->updateOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name, 'status' => 'Active']
                ),
            ]);

        foreach ([
            ['Everyday Cotton Shirt', '39.00', 'Apparel', 'Northline', 42],
            ['Compact Travel Bag', '72.00', 'Accessories', 'Packwell', 18],
            ['Wireless Desk Lamp', '58.00', 'Home', 'Luma', 25],
        ] as [$name, $price, $category, $brand, $stock]) {
            Product::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $categories[$category]->id,
                    'brand_id' => $brands[$brand]->id,
                    'name' => $name,
                    'description' => 'A featured eshopper catalogue item.',
                    'price' => $price,
                    'stock' => $stock,
                    'status' => 'Active',
                ]
            );
        }

        $customer = Customer::query()->updateOrCreate(
            ['email' => 'customer@eshopper.test'],
            ['name' => 'Demo Customer', 'phone' => '+1 555 0100', 'status' => 'Active']
        );

        $order = Order::query()->updateOrCreate(
            ['number' => 'ESH-10001'],
            [
                'customer_id' => $customer->id,
                'status' => 'New',
                'subtotal' => '111.00',
                'delivery_charge' => '8.00',
                'total' => '119.00',
            ]
        );

        Transaction::query()->updateOrCreate(
            ['reference' => 'MANUAL-10001'],
            ['order_id' => $order->id, 'gateway' => 'Manual', 'amount' => '119.00', 'status' => 'Pending']
        );

        foreach ([
            'privacy-policy' => 'Privacy Policy',
            'terms-of-services' => 'Terms of Services',
            'return-policy' => 'Return Policy',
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
