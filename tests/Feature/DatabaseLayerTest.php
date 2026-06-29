<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\LegalPage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseLayerTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_catalogue_and_admin_records_render_from_database(): void
    {
        $this->seed();

        $this->assertDatabaseCount(Category::class, 6);
        $this->assertDatabaseCount(Brand::class, 6);
        $this->assertDatabaseCount(Product::class, 6);
        $this->assertDatabaseCount(Customer::class, 1);
        $this->assertDatabaseCount(Order::class, 1);
        $this->assertDatabaseCount(OrderItem::class, 2);
        $this->assertDatabaseCount(Transaction::class, 1);
        $this->assertDatabaseCount(LegalPage::class, 3);
        $this->assertDatabaseHas(Setting::class, ['key' => 'storefront']);

        $this->get('/products')
            ->assertOk()
            ->assertSee('Everyday Cotton Shirt')
            ->assertSee('Northline / Fashion');

        $this->get('/admin/products')
            ->assertOk()
            ->assertSee('Everyday Cotton Shirt');

        $this->get('/legal/privacy-policy')
            ->assertOk()
            ->assertSee('Privacy Policy content can be managed from the admin legal page.');
    }
}
