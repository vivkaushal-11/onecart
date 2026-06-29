<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_customer_pages_render(): void
    {
        foreach (['/', '/products', '/categories', '/brands', '/cart', '/dashboard', '/dashboard/orders', '/dashboard/transactions', '/dashboard/profile', '/dashboard/settings', '/login', '/sign-up', '/forgot-password', '/legal/privacy-policy'] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_admin_pages_render(): void
    {
        foreach (['/admin', '/admin/products', '/admin/customers', '/admin/categories', '/admin/brands', '/admin/legal', '/admin/transactions', '/admin/orders', '/admin/users', '/admin/settings'] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_ajax_controller_accepts_submissions(): void
    {
        $this->postJson('/ajax/save-resource', [
            'resource' => 'Products',
            'name' => 'Test Product',
            'status' => 'Active',
        ])->assertOk()->assertJson(['ok' => true]);
    }
}
