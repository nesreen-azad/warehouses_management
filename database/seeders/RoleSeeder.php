<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PermissionEnum;
use App\Enums\RoleEnum;
use App\Models\Role;
use Illuminate\Database\Seeder;

final class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $system_admin = Role::query()->create([
            'name' => RoleEnum::SYSTEM_ADMIN,
            'display_name' => 'system admin',
            'description' => 'Has full access to the system, including managing users, roles, permissions, and settings, as well as all products, stock, and reports.',
        ]);
        $warehouse_keeper = Role::query()->create([
            'name' => RoleEnum::WAREHOUSE_KEEPER,
            'display_name' => 'warehouse keeper',
            'description' => 'Manages daily operations only within their assigned warehouses, including receiving, issuing, transferring, and adjusting stock, and viewing products and stock levels.',
        ]);
        $viewer = Role::query()->create([
            'name' => RoleEnum::VIEWER,
            'display_name' => 'viewer',
            'description' => 'Has read-only access to products, stock levels, and reports, without making any changes.',
        ]);

        $system_admin->syncPermissions(PermissionEnum::values());

        $warehouse_keeper->syncPermissions([PermissionEnum::PRODUCTS_VIEW, PermissionEnum::STOCK_ADJUST, PermissionEnum::STOCK_ISSUE, PermissionEnum::STOCK_RECEIVE, PermissionEnum::STOCK_TRANSFER, PermissionEnum::STOCK_VIEW, PermissionEnum::IMPORT_RUN, PermissionEnum::EXPORT_RUN]);

        $viewer->syncPermissions([PermissionEnum::PRODUCTS_VIEW, PermissionEnum::STOCK_VIEW, PermissionEnum::REPORTS_VIEW, PermissionEnum::EXPORT_RUN]);

    }
}
