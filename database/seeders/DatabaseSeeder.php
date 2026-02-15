<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Transaction;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@inventory.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $manager = User::create([
            'name' => 'Manager User',
            'email' => 'manager@inventory.com',
            'password' => Hash::make('manager123'),
            'role' => 'manager',
        ]);

        $viewer = User::create([
            'name' => 'Viewer User',
            'email' => 'viewer@inventory.com',
            'password' => Hash::make('viewer123'),
            'role' => 'viewer',
        ]);

        // Create categories
        $electronics = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic devices and components',
        ]);

        $furniture = Category::create([
            'name' => 'Furniture',
            'description' => 'Office and home furniture',
        ]);

        $stationery = Category::create([
            'name' => 'Stationery',
            'description' => 'Office supplies and stationery',
        ]);

        $hardware = Category::create([
            'name' => 'Hardware',
            'description' => 'Tools and hardware items',
        ]);

        // Create suppliers
        $techSupply = Supplier::create([
            'name' => 'TechSupply Co.',
            'email' => 'contact@techsupply.com',
            'phone' => '+1-555-0101',
            'address' => '123 Tech Street, San Francisco, CA 94102',
        ]);

        $officeEssentials = Supplier::create([
            'name' => 'Office Essentials Inc.',
            'email' => 'sales@officeessentials.com',
            'phone' => '+1-555-0202',
            'address' => '456 Business Ave, New York, NY 10001',
        ]);

        $hardwareDirect = Supplier::create([
            'name' => 'Hardware Direct',
            'email' => 'info@hardwaredirect.com',
            'phone' => '+1-555-0303',
            'address' => '789 Industrial Blvd, Chicago, IL 60601',
        ]);

        // Create products
        $mouse = Product::create([
            'name' => 'Wireless Mouse',
            'sku' => 'ELEC-001',
            'category_id' => $electronics->id,
            'quantity' => 45,
            'reorder_level' => 20,
            'unit_price' => 29.99,
            'supplier_id' => $techSupply->id,
            'description' => 'Ergonomic wireless mouse with USB receiver',
        ]);

        $chair = Product::create([
            'name' => 'Office Chair',
            'sku' => 'FURN-001',
            'category_id' => $furniture->id,
            'quantity' => 12,
            'reorder_level' => 5,
            'unit_price' => 199.99,
            'supplier_id' => $officeEssentials->id,
            'description' => 'Ergonomic office chair with lumbar support',
        ]);

        $notebooks = Product::create([
            'name' => 'Notebook Set',
            'sku' => 'STAT-001',
            'category_id' => $stationery->id,
            'quantity' => 150,
            'reorder_level' => 50,
            'unit_price' => 12.99,
            'supplier_id' => $officeEssentials->id,
            'description' => 'Pack of 5 spiral notebooks',
        ]);

        $cable = Product::create([
            'name' => 'USB Cable',
            'sku' => 'ELEC-002',
            'category_id' => $electronics->id,
            'quantity' => 8,
            'reorder_level' => 25,
            'unit_price' => 9.99,
            'supplier_id' => $techSupply->id,
            'description' => '6ft USB-C to USB-A cable',
        ]);

        $lamp = Product::create([
            'name' => 'Desk Lamp',
            'sku' => 'FURN-002',
            'category_id' => $furniture->id,
            'quantity' => 28,
            'reorder_level' => 10,
            'unit_price' => 39.99,
            'supplier_id' => $officeEssentials->id,
            'description' => 'LED desk lamp with adjustable brightness',
        ]);

        $screwdriver = Product::create([
            'name' => 'Screwdriver Set',
            'sku' => 'HARD-001',
            'category_id' => $hardware->id,
            'quantity' => 35,
            'reorder_level' => 15,
            'unit_price' => 24.99,
            'supplier_id' => $hardwareDirect->id,
            'description' => 'Professional 12-piece screwdriver set',
        ]);

        // Create sample transactions
        Transaction::create([
            'product_id' => $mouse->id,
            'user_id' => $admin->id,
            'type' => 'in',
            'quantity' => 50,
            'reason' => 'Initial stock',
        ]);

        Transaction::create([
            'product_id' => $mouse->id,
            'user_id' => $manager->id,
            'type' => 'out',
            'quantity' => 5,
            'reason' => 'Sale',
        ]);

        Transaction::create([
            'product_id' => $cable->id,
            'user_id' => $admin->id,
            'type' => 'out',
            'quantity' => 17,
            'reason' => 'Sale',
        ]);
    }
}
