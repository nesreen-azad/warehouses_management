<?php

declare(strict_types=1);

namespace App\Enums;

enum RoleEnum: string
{
    case SYSTEM_ADMIN = 'system_admin';

    case WAREHOUSE_KEEPER = 'warehouse_keeper';

    case VIEWER = 'viewer';

}
