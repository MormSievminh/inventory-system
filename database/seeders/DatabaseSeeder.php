<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Unit;
use App\Models\BaseUnit;
use App\Models\Category;
use App\Models\Color;
use App\Models\ModelProduct;
use App\Models\Branch;
use App\Models\Size;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;
    public function run(): void
    {
        $adminRole = Role::create([
            'name'        => 'Admin',
            'description' => 'Administrator with full permissions',
            'active'      => true,
        ]);

        Role::create([
            'name'        => 'User',
            'description' => 'Regular user',
            'active'      => true,
        ]);

        User::create([
            'role_id'     => $adminRole->id,
            'name'        => 'Admin',
            'email'       => 'admin@example.com',
            'password'    => bcrypt('12345678'),
            'active'      => true,
        ]);

        ModelProduct::create(['name' => 'iPhone 15', 'description' => 'Apple iPhone', 'active' => true]);

        Unit::create(['name' => 'Box', 'description' => 'Box unit', 'active' => true]);
        
        Category::create(['name' => 'Electronics', 'description' => 'Electronic devices', 'active' => true]);
        
        Color::create(['name' => 'Red', 'description' => 'Red color', 'active' => true]);
        
        Branch::create(['name' => 'Main Branch', 'description' => 'Head Office', 'active' => true]);
        
        Size::create(['name' => 'XL', 'description' => 'Extra Large', 'active' => true]);
    }
}