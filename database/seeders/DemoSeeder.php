<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['name' => 'Northstar Supply', 'slug' => 'northstar'],
            ['name' => 'Cedar Workshop', 'slug' => 'cedar'],
        ] as $companyData) {
            $company = Company::query()->firstOrCreate(['name' => $companyData['name']]);
            foreach (UserRole::cases() as $role) {
                User::query()->updateOrCreate(
                    ['email' => $role->value.'@'.$companyData['slug'].'.test'],
                    ['company_id' => $company->id, 'name' => ucfirst($role->value).' '.$companyData['slug'], 'role' => $role, 'password' => Hash::make('password')],
                );
            }

            $category = Category::query()->firstOrCreate(['company_id' => $company->id, 'name' => 'General']);
            Product::query()->updateOrCreate(
                ['company_id' => $company->id, 'sku' => strtoupper($companyData['slug']).'-MUG'],
                ['category_id' => $category->id, 'name' => 'Demo ceramic mug', 'price_minor' => 1299, 'stock_quantity' => 12, 'low_stock_level' => 4],
            );
            Customer::query()->updateOrCreate(
                ['company_id' => $company->id, 'email' => 'customer@'.$companyData['slug'].'.test'],
                ['name' => $companyData['slug'].' Demo Customer', 'phone' => '+1 555 0100', 'address' => 'Demo street'],
            );
        }
    }
}
