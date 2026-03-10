<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use App\Models\CompanySetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class RegisterTenantController extends Controller
{
    public function create()
    {
        return view('auth.register-company');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name'   => 'required|string|max:255',
            'cui'            => 'required|string|max:20|unique:tenants,id',
            'director_name'  => 'required|string|max:150',
            'contact_email'  => 'required|email|max:100',
            'contact_phone'  => 'nullable|string|max:20',
            'city'           => 'nullable|string|max:100',
            'county'         => 'nullable|string|max:100',
            'admin_name'     => 'required|string|max:150',
            'admin_email'    => 'required|email|max:100',
            'admin_password' => 'required|string|min:8|confirmed',
        ]);

        // Generăm ID-ul tenantului din numele firmei
        $tenantId = Str::slug($validated['company_name'], '-');
        $dbName   = 'tenant_' . str_replace('-', '_', $tenantId);

        // Verificăm să nu existe deja
        if (Tenant::find($tenantId)) {
            $tenantId = $tenantId . '-' . Str::random(4);
            $dbName   = 'tenant_' . str_replace('-', '_', $tenantId);
        }

        DB::beginTransaction();

        try {
            // 1. Creăm tenantul în DB centrală
           $tenant = Tenant::create([
    'id'              => $tenantId,
    'tenancy_db_name' => $dbName,
    'name'            => $validated['company_name'],
    'cui'             => $validated['cui'],
    'contact_email'   => $validated['contact_email'],
    'contact_phone'   => $validated['contact_phone'] ?? null,
    'city'            => $validated['city'] ?? null,
    'county'          => $validated['county'] ?? null,
    'status'          => 'active',
    'plan'            => 'trial',
    'trial_ends_at'   => now()->addDays(30),
]);

            // 2. Configurăm conexiunea la DB tenant
            config(["database.connections.{$dbName}" => array_merge(
                config('database.connections.mysql'),
                ['database' => $dbName]
            )]);

            // 3. Creăm DB și rulăm migrări
            DB::statement("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            DB::purge($dbName);

            Artisan::call('migrate', [
                '--path'     => 'database/migrations/tenant',
                '--database' => $dbName,
                '--force'    => true,
            ]);

            // 4. Rulăm seeders pe tenant DB
            DB::setDefaultConnection($dbName);
            config(['database.default' => $dbName]);

            Artisan::call('db:seed', [
                '--class' => 'RolesAndPermissionsSeeder',
                '--force' => true,
            ]);
            Artisan::call('db:seed', [
                '--class' => 'DocumentTypesSeeder',
                '--force' => true,
            ]);
            Artisan::call('db:seed', [
                '--class' => 'PositionsSeeder',
                '--force' => true,
            ]);

            // 5. Creăm userul admin
            $user = User::create([
                'name'      => $validated['admin_name'],
                'email'     => $validated['admin_email'],
                'password'  => Hash::make($validated['admin_password']),
                'is_active' => true,
            ]);
            $user->assignRole('admin');

            // 6. Salvăm setările firmei
            CompanySetting::create([
                'company_name'  => $validated['company_name'],
                'cui'           => $validated['cui'],
                'director_name' => $validated['director_name'],
                'contact_email' => $validated['contact_email'],
                'contact_phone' => $validated['contact_phone'] ?? null,
                'city'          => $validated['city'] ?? null,
                'county'        => $validated['county'] ?? null,
            ]);

            DB::commit();

            // Resetăm conexiunea la mysql central
            DB::setDefaultConnection('mysql');
            config(['database.default' => 'mysql']);

            return redirect()->route('register.success', [
                'company' => $validated['company_name'],
                'email'   => $validated['admin_email'],
                'tenant'  => $tenantId,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            // Ștergem DB dacă a fost creată
            try {
                DB::statement("DROP DATABASE IF EXISTS `{$dbName}`");
            } catch (\Exception $e2) {}

            return back()->withInput()->with('error', 'A apărut o eroare: ' . $e->getMessage());
        }
    }

    public function success(Request $request)
    {
        return view('auth.register-success', [
            'company' => $request->company,
            'email'   => $request->email,
            'tenant'  => $request->tenant,
        ]);
    }
}