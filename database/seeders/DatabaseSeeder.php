<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}


/**
    php artisan db:seed --class=PermissionTableSeeder
    php artisan db:seed --class=CreateSuperAdminUserSeeder
    php artisan db:seed --class=CreateAdminUserSeeder
    php artisan db:seed --class=ClassificationTableSeeder
    php artisan db:seed --class=AssetTypeTableSeeder 
    php artisan db:seed --class=CompanyTableSeeder 


    php artisan make:migration create_contacts_table


    php artisan make:migration add_age_to_users_table --table=users

    php artisan make:migration update_company_name_unique_in_company_table --table=company


    php artisan make:migration update_branch_unique_index --table=branch


    php artisan make:controller RoomTypeController --resource
**/
