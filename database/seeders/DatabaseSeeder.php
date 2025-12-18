<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\Warehouse::factory(300)->create();
        $this->call([
            UsersTableSeeder::class,
        ]);
    }
}
