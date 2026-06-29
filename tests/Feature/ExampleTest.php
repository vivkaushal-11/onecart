<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_customer_pages_render(): void
    {
        foreach (['/', '/products', '/products/shirt', '/categories', '/cart', '/dashboard', '/dashboard/orders', '/dashboard/profile', '/dashboard/addresses', '/dashboard/settings', '/login', '/sign-up', '/forgot-password', '/about', '/contact', '/faq', '/legal/privacy-policy', '/legal/terms-and-conditions'] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_admin_pages_render(): void
    {
        foreach (['/admin', '/admin/products', '/admin/customers', '/admin/categories', '/admin/orders', '/admin/orders/pending-payments', '/admin/orders/OC-2026-0001'] as $uri) {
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
