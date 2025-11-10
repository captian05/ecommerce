<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@ecommerce.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // user
        User::create([
            'name' => 'Customer',
            'email' => 'user@ecommerce.test',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        Product::insert([
            ['name'=>'Widget A','description'=>'Nice widget','price'=>199.99,'stock_quantity'=>20,'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Widget B','description'=>'Better widget','price'=>299.00,'stock_quantity'=>10,'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Widget C','description'=>'Cheap widget','price'=>49.50,'stock_quantity'=>100,'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
