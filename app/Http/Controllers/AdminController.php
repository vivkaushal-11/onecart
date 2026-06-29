<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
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
        return view('admin.dashboard');
    }

    public function products(): View
    {
        return view('admin.resource', ['title' => 'Products', 'records' => $this->records(Product::class), 'features' => ['List', 'Add', 'Edit', 'Trash', 'Permanent Trash', 'Bulk Delete', 'Export']]);
    }

    public function customers(): View
    {
        return view('admin.resource', ['title' => 'Customers', 'records' => $this->records(Customer::class), 'features' => ['List', 'Add', 'Edit', 'Trash', 'Ban', 'Permanent Delete', 'Export']]);
    }

    public function categories(): View
    {
        return view('admin.resource', ['title' => 'Categories', 'records' => $this->records(Category::class), 'features' => ['List', 'Add', 'Edit', 'Trash', 'Ban', 'Permanent Delete', 'Export']]);
    }

    public function brands(): View
    {
        return view('admin.resource', ['title' => 'Brands', 'records' => $this->records(Brand::class), 'features' => ['List', 'Add', 'Edit', 'Trash', 'Ban', 'Permanent Delete', 'Export']]);
    }

    public function legal(): View
    {
        return view('admin.legal');
    }

    public function transactions(): View
    {
        return view('admin.simple', ['title' => 'Transactions', 'items' => ['Payment capture', 'Refund queue', 'Gateway reconciliation']]);
    }

    public function orders(): View
    {
        return view('admin.simple', ['title' => 'Order Management', 'items' => ['New orders', 'Packed orders', 'Shipped orders', 'Returns']]);
    }

    public function users(): View
    {
        return view('admin.simple', ['title' => 'Users Management', 'items' => ['Administrators', 'Managers', 'Role permissions', 'Audit log']]);
    }

    public function settings(): View
    {
        return view('admin.simple', ['title' => 'Settings', 'items' => ['Logo', 'Social media', 'Currencies', 'Countries we sell', 'Delivery charges']]);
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
}
