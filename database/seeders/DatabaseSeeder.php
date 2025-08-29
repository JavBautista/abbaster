<?php

namespace Database\Seeders;

use App\Models\Shop;
use App\Models\Proveedor;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear tiendas principales
        Shop::factory()->create([
            'name' => 'Eagletek MX',
        ]);
        
        Shop::factory()->create([
            'name' => 'ZiotRobotic',
        ]);

        // Crear proveedor
        Proveedor::factory()->create();

        // Categorías para Eagletek (shop_id: 1)
        $eagletekCategories = [
            'Cámaras de vigilancia',
            'GPS rastreadores',
            'Chapas eléctricas',
            'Smarthome - Domótica',
            'TAGs RFID NFC',
            'Accesorios',
        ];

        foreach ($eagletekCategories as $categoryName) {
            Category::factory()->create([
                'name' => $categoryName,
                'description' => $categoryName,
                'status' => 0,
                'root' => 0,
                'shop_id' => 1,
            ]);
        }

        // Categorías para ZiotRobotic (shop_id: 2)
        $ziotCategories = [
            'Accesorios',
            'Audio',
            'Cables y conectores',
            'Comunicación e interfaces',
            'Domótica',
            'Electromecánica',
            'Impresora 3D',
            'Integrado',
            'Kit proyectos DIY',
            'Mecánica',
            'Motores',
            'Optoelectrónica',
            'Pantallas',
            'Pasivos',
            'Potencia y Energía',
            'Prototipado',
            'Robótica',
            'Sensores',
            'Servicios',
            'TAGs RFID NFC',
            'Tarjeta de desarrollo',
        ];

        foreach ($ziotCategories as $categoryName) {
            Category::factory()->create([
                'name' => $categoryName,
                'description' => $categoryName,
                'status' => 0,
                'root' => 0,
                'shop_id' => 2,
            ]);
        }

        // Ejecutar otros seeders
        $this->call([
            RoleTableSeeder::class,
            UserTableSeeder::class,
        ]);
    }
}
