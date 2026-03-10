<?php

namespace App\Observers;

use App\Models\Tenant;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class TenantObserver
{
   public function created(Tenant $tenant): void
{
    $dbName = $tenant->getInternal('db_name') ?? 'tenant_' . str_replace('-', '_', $tenant->id);

    // Cream baza de date
    DB::statement("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    // Adaugam conexiunea
    config(["database.connections.{$dbName}" => array_merge(
        config('database.connections.mysql'),
        ['database' => $dbName]
    )]);

    DB::purge($dbName);

    // Rulam migratiile
    Artisan::call('migrate', [
        '--path' => 'database/migrations/tenant',
        '--database' => $dbName,
        '--force' => true,
    ]);

    // Rulam seeders in contextul tenant
    config(['database.default' => $dbName]);

    Artisan::call('db:seed', [
        '--class' => 'DatabaseSeeder',
        '--force' => true,
    ]);

    config(['database.default' => 'mysql']);
}
}