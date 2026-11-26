<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with demo data.
     *
     * Creates roles, a demo tenant + admin, then delegates to
     * DemoDataSeeder for the actual demo content.
     */
    public function run(): void
    {
        // Seed essential data (roles)
        $this->call(BaseSeeder::class);

        $adminRole = Role::where('name', 'admin')->first();

        // ── Single Firm Setup (Indian Localization) ────────
        $firmName = env('FIRM_NAME', 'Insula Realty');
        $firmEmail = env('FIRM_EMAIL', 'admin@CodeIgnity.local');
        $adminName = env('ADMIN_NAME', 'Admin');
        $adminPassword = env('ADMIN_PASSWORD', 'password');

        $tenant = Tenant::create([
            'name' => $firmName,
            'slug' => \Illuminate\Support\Str::slug($firmName),
            'email' => $firmEmail,
            'business_mode' => env('FIRM_BUSINESS_MODE', 'realestate'), // 'realestate' or 'wholesale'
            'timezone' => 'Asia/Kolkata',
            'currency' => 'INR',
            'country' => 'IN',
            'date_format' => 'd/m/Y',
            'measurement_system' => 'metric',
            'status' => 'active',
        ]);

        User::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'role_id' => $adminRole->id,
            'name' => $adminName,
            'email' => $firmEmail,
            'password' => bcrypt($adminPassword),
        ]);
    }
}
