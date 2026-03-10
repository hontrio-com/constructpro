<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Tenant;

class SetTenantDatabase
{
    public function handle(Request $request, Closure $next)
    {
        config(['database.default' => 'mysql']);

        $dbName = $this->resolveTenantDb($request);

        if ($dbName) {
            config(["database.connections.{$dbName}" => array_merge(
                config('database.connections.mysql'),
                ['database' => $dbName]
            )]);

            DB::purge($dbName);

            config(['database.default'                 => $dbName]);
            config(['session.connection'               => 'mysql']);
            config(['cache.stores.database.connection' => 'mysql']);
        }

        $response = $next($request);

        // Salvăm în sesiune DUPĂ ce request-ul s-a procesat
        if ($dbName && $request->isMethod('POST') && $request->is('login')) {
            try {
                $request->session()->put('tenant_db_name', $dbName);
            } catch (\Exception $e) {}
        }

        return $response;
    }

    protected function resolveTenantDb(Request $request): ?string
    {
        // 1. Rute publice
        if ($request->is('register-company') || $request->is('register-company*') ||
            $request->is('register-success*') || $request->is('login') ||
            $request->is('logout') || $request->is('password/*')) {

            if (!($request->isMethod('POST') && $request->is('login'))) {
                return null;
            }
        }

        // 2. La POST login
        if ($request->isMethod('POST') && $request->is('login')) {
            $email = $request->input('email');
            if ($email) {
                $tenant = $this->findTenantByEmail($email);
                if ($tenant) {
                    return $tenant->tenancy_db_name;
                }
            }
            return null;
        }

        // 3. Din sesiune
        try {
            $fromSession = $request->session()->get('tenant_db_name');
            if ($fromSession) {
                return $fromSession;
            }
        } catch (\RuntimeException $e) {}

        // 4. Fallback dev
        return 'tenant_demo_construct';
    }

    protected function findTenantByEmail(string $email): ?Tenant
    {
        $tenants = Tenant::on('mysql')->orderBy('created_at', 'desc')->get();

        foreach ($tenants as $tenant) {
            $dbName = $tenant->tenancy_db_name;

            try {
                config(["database.connections.{$dbName}" => array_merge(
                    config('database.connections.mysql'),
                    ['database' => $dbName]
                )]);

                $exists = DB::connection($dbName)
                            ->table('users')
                            ->where('email', $email)
                            ->exists();

                if ($exists) {
                    return $tenant;
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        return null;
    }
}