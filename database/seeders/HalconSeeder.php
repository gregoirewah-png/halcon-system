<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HalconSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        \App\Models\Role::insert([['name' => 'Admin'], ['name' => 'Sales'], ['name' => 'Warehouse'], ['name' => 'Route']]);
        \App\Models\Status::insert([['name' => 'Ordered'], ['name' => 'In Process'], ['name' => 'In Route'], ['name' => 'Delivered']]);
    }
}
