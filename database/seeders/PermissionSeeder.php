<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PermissionEnum;
use App\Models\Permission;
use Illuminate\Database\Seeder;

final class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            [
                'name' => PermissionEnum::PRODUCTS_VIEW,
                'display_name' => 'view products',
                'description' => 'Allows the user to view the product list and product details, without adding, editing, or deleting products.',
            ],
            [
                'name' => PermissionEnum::PRODUCTS_CREATE,
                'display_name' => 'create products',
                'description' => 'Allows the user to add new products to the system.',
            ],
            [
                'name' => PermissionEnum::PRODUCTS_UPDATE,
                'display_name' => 'update products',
                'description' => 'Allows the user to update products.',
            ],
            [
                'name' => PermissionEnum::PRODUCTS_DEACTIVATE,
                'display_name' => 'deactivate products',
                'description' => 'Allows the user to deactivate the products.',
            ],
            [
                'name' => PermissionEnum::PRODUCTS_VIEW_COST,
                'display_name' => 'view products cost',
                'description' => 'Allows the user to view the cost price of products.',
            ],
            [
                'name' => PermissionEnum::CATEGORIES_MANAGE,
                'display_name' => 'manage categories',
                'description' => 'Allows the user to manage product categories, including adding, editing, and deleting them.',
            ],
            [
                'name' => PermissionEnum::WAREHOUSES_MANAGE,
                'display_name' => 'manage warehouses',
                'description' => 'Allows the user to manage warehouses, including adding, editing, and deleting them.',
            ],
            [
                'name' => PermissionEnum::STOCK_VIEW,
                'display_name' => 'view stock',
                'description' => 'Allows the user to view current stock quantities, without changing them.',
            ],
            [
                'name' => PermissionEnum::STOCK_ISSUE,
                'display_name' => 'issue stock',
                'description' => 'Allows the user to issue stock out of the warehouse, which reduces the available quantity.',
            ],
            [
                'name' => PermissionEnum::STOCK_RECEIVE,
                'display_name' => 'receive stock',
                'description' => 'Allows the user to receive incoming stock into the warehouse, which increases the available quantity.',
            ],
            [
                'name' => PermissionEnum::STOCK_TRANSFER,
                'display_name' => 'transfer stock',
                'description' => 'Allows the user to transfer stock from one warehouse or location to another, without changing the total quantity.',
            ],
            [
                'name' => PermissionEnum::STOCK_ADJUST,
                'display_name' => 'adjust stock',
                'description' => 'Allows the user to manually correct stock quantities, for example after a stock count, or to account for damaged or lost items.',
            ],
            [
                'name' => PermissionEnum::IMPORT_RUN,
                'display_name' => 'run import',
                'description' => 'Allows the user to run data imports, adding or updating records in bulk from a file.',
            ],
            [
                'name' => PermissionEnum::EXPORT_RUN,
                'display_name' => 'run export',
                'description' => 'Allows the user to export data from the system to a file.',
            ],
            [
                'name' => PermissionEnum::REPORTS_VIEW,
                'display_name' => 'view reports',
                'description' => "Allows the user to view the system's reports.",
            ],
            [
                'name' => PermissionEnum::REPORTS_VALUATION,
                'display_name' => 'valuation reports',
                'description' => 'Allows the user to view inventory valuation reports, showing the monetary value of stock based on cost.',
            ],
            [
                'name' => PermissionEnum::USERS_MANAGE,
                'display_name' => 'manage users',
                'description' => 'Allows the user to manage users, including adding, editing, and deleting them.',
            ],
            [
                'name' => PermissionEnum::ROLES_MANAGE,
                'display_name' => 'manage roles',
                'description' => 'Allows the user to manage roles, including adding, editing, and deleting them.',
            ],
            [
                'name' => PermissionEnum::AUDIT_VIEW,
                'display_name' => 'view audit',
                'description' => 'Allows the user to view the audit log, showing who did what and when.',
            ],
        ];

        foreach ($permissions as $permission) {
            Permission::query()->create($permission);
        }
    }
}
