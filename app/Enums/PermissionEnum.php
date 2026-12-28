<?php

declare(strict_types=1);

namespace App\Enums;

enum PermissionEnum: string
{
    case PRODUCTS_VIEW = 'proucts.view';

    case PRODUCTS_CREATE = 'products.create';

    case PRODUCTS_UPDATE = 'products.update';

    case PRODUCTS_DEACTIVATE = 'products.deactivate';

    case PRODUCTS_VIEW_COST = 'products.view_count';

    case CATEGORIES_MANAGE = 'categories.manage';

    case WAREHOUSES_MANAGE = 'warehouses.manage';

    case STOCK_VIEW = 'stock.view';

    case STOCK_RECEIVE = 'stock.receive';

    case STOCK_ISSUE = 'stock.issue';

    case STOCK_TRANSFER = 'stock.transfer';

    case STOCK_ADJUST = 'stock.adjust';

    case IMPORT_RUN = 'import.run';

    case EXPORT_RUN = 'export.run';

    case REPORTS_VIEW = 'reports.view';

    case REPORTS_VALUATION = 'reports.valuation';

    case USERS_MANAGE = 'users.manage';

    case ROLES_MANAGE = 'role.manage';

    case AUDIT_VIEW = 'audit.view';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
