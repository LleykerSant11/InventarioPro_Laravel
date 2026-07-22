<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Usuarios ---
        User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@inventario.com',
            'password' => Hash::make('admin123'),
            'role'     => 'Admin',
            'status'   => 'activo',
        ]);

        User::create([
            'name'     => 'Juan Pérez',
            'email'    => 'juan@inventario.com',
            'password' => Hash::make('user123'),
            'role'     => 'Usuario',
            'status'   => 'activo',
            'phone'    => '555-1234',
        ]);

        // --- Categorías ---
        $cats = [
            ['name' => 'Electrónica',    'description' => 'Dispositivos y accesorios electrónicos'],
            ['name' => 'Ropa',           'description' => 'Prendas de vestir para todo público'],
            ['name' => 'Alimentos',      'description' => 'Productos alimenticios y bebidas'],
            ['name' => 'Herramientas',   'description' => 'Herramientas manuales y eléctricas'],
            ['name' => 'Hogar',          'description' => 'Artículos para el hogar'],
            ['name' => 'Deportes',       'description' => 'Equipos y accesorios deportivos'],
        ];

        foreach ($cats as $cat) {
            Category::create([
                'name'        => $cat['name'],
                'slug'        => Str::slug($cat['name']),
                'description' => $cat['description'],
                'active'      => true,
            ]);
        }

        // --- Proveedores ---
        $suppliers = [
            ['name' => 'TechSupply S.A.',    'email' => 'ventas@techsupply.com',  'phone' => '555-0001', 'ruc' => '20100001'],
            ['name' => 'Distribuidora Ropa', 'email' => 'info@distropa.com',      'phone' => '555-0002', 'ruc' => '20100002'],
            ['name' => 'Alimentos del Sur',  'email' => 'pedidos@alsur.com',      'phone' => '555-0003', 'ruc' => '20100003'],
            ['name' => 'Ferretería Central', 'email' => 'ventas@ferrocentral.com','phone' => '555-0004', 'ruc' => '20100004'],
        ];

        foreach ($suppliers as $s) {
            Supplier::create(array_merge($s, ['active' => true]));
        }

        // --- Productos ---
        $products = [
            // Electrónica
            ['code' => 'ELEC-001', 'name' => 'Laptop HP 15"',         'category_id' => 1, 'supplier_id' => 1, 'unit' => 'unidad',  'purchase_price' => 600,  'sale_price' => 850,  'stock' => 15, 'stock_min' => 3],
            ['code' => 'ELEC-002', 'name' => 'Mouse Inalámbrico',      'category_id' => 1, 'supplier_id' => 1, 'unit' => 'unidad',  'purchase_price' => 8,    'sale_price' => 15,   'stock' => 50, 'stock_min' => 10],
            ['code' => 'ELEC-003', 'name' => 'Teclado USB',            'category_id' => 1, 'supplier_id' => 1, 'unit' => 'unidad',  'purchase_price' => 10,   'sale_price' => 20,   'stock' => 30, 'stock_min' => 5],
            ['code' => 'ELEC-004', 'name' => 'Monitor 24"',            'category_id' => 1, 'supplier_id' => 1, 'unit' => 'unidad',  'purchase_price' => 150,  'sale_price' => 220,  'stock' => 8,  'stock_min' => 2],
            // Ropa
            ['code' => 'ROPA-001', 'name' => 'Camiseta Algodón M',     'category_id' => 2, 'supplier_id' => 2, 'unit' => 'unidad',  'purchase_price' => 5,    'sale_price' => 12,   'stock' => 100,'stock_min' => 20],
            ['code' => 'ROPA-002', 'name' => 'Pantalón Jean Talla 32', 'category_id' => 2, 'supplier_id' => 2, 'unit' => 'unidad',  'purchase_price' => 18,   'sale_price' => 35,   'stock' => 60, 'stock_min' => 10],
            ['code' => 'ROPA-003', 'name' => 'Zapatillas Deportivas',  'category_id' => 2, 'supplier_id' => 2, 'unit' => 'par',     'purchase_price' => 25,   'sale_price' => 55,   'stock' => 40, 'stock_min' => 8],
            // Alimentos
            ['code' => 'ALIM-001', 'name' => 'Arroz 5kg',              'category_id' => 3, 'supplier_id' => 3, 'unit' => 'bolsa',   'purchase_price' => 3.5,  'sale_price' => 5.5,  'stock' => 200,'stock_min' => 30],
            ['code' => 'ALIM-002', 'name' => 'Aceite Vegetal 1L',      'category_id' => 3, 'supplier_id' => 3, 'unit' => 'botella', 'purchase_price' => 2,    'sale_price' => 3.5,  'stock' => 150,'stock_min' => 25],
            ['code' => 'ALIM-003', 'name' => 'Azúcar 2kg',             'category_id' => 3, 'supplier_id' => 3, 'unit' => 'bolsa',   'purchase_price' => 1.8,  'sale_price' => 3,    'stock' => 4,  'stock_min' => 20],
            // Herramientas
            ['code' => 'HERR-001', 'name' => 'Taladro Eléctrico 500W', 'category_id' => 4, 'supplier_id' => 4, 'unit' => 'unidad',  'purchase_price' => 35,   'sale_price' => 65,   'stock' => 20, 'stock_min' => 3],
            ['code' => 'HERR-002', 'name' => 'Juego de Destornilladores','category_id'=> 4, 'supplier_id' => 4, 'unit' => 'set',     'purchase_price' => 8,    'sale_price' => 18,   'stock' => 35, 'stock_min' => 5],
            // Hogar
            ['code' => 'HOGA-001', 'name' => 'Silla de Oficina',       'category_id' => 5, 'supplier_id' => null,'unit' => 'unidad', 'purchase_price' => 45,  'sale_price' => 90,   'stock' => 12, 'stock_min' => 2],
            ['code' => 'HOGA-002', 'name' => 'Lámpara LED 12W',        'category_id' => 5, 'supplier_id' => null,'unit' => 'unidad', 'purchase_price' => 4,   'sale_price' => 9,    'stock' => 3,  'stock_min' => 10],
            // Deportes
            ['code' => 'DEPO-001', 'name' => 'Pelota de Fútbol N°5',   'category_id' => 6, 'supplier_id' => null,'unit' => 'unidad', 'purchase_price' => 12,  'sale_price' => 25,   'stock' => 25, 'stock_min' => 5],
        ];

        foreach ($products as $p) {
            Product::create(array_merge($p, ['active' => true]));
        }

        // --- Movimientos de inventario de ejemplo ---
        $movements = [
            ['product_id' => 1, 'user_id' => 1, 'type' => 'entrada', 'quantity' => 15, 'stock_before' => 0,  'stock_after' => 15, 'unit_price' => 600, 'reason' => 'compra'],
            ['product_id' => 2, 'user_id' => 1, 'type' => 'entrada', 'quantity' => 50, 'stock_before' => 0,  'stock_after' => 50, 'unit_price' => 8,   'reason' => 'compra'],
            ['product_id' => 1, 'user_id' => 2, 'type' => 'salida',  'quantity' => 2,  'stock_before' => 15, 'stock_after' => 13, 'unit_price' => 850, 'reason' => 'venta'],
            ['product_id' => 8, 'user_id' => 1, 'type' => 'entrada', 'quantity' => 200,'stock_before' => 0,  'stock_after' => 200,'unit_price' => 3.5, 'reason' => 'compra'],
            ['product_id' => 10,'user_id' => 2, 'type' => 'salida',  'quantity' => 196,'stock_before' => 200,'stock_after' => 4,  'unit_price' => 3,   'reason' => 'venta'],
        ];

        foreach ($movements as $m) {
            InventoryMovement::create($m);
        }
    }
}
