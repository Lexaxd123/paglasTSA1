<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeds everything for a fresh install:
 *
 *   php spark migrate
 *   php spark db:seed DatabaseSeeder
 */
class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('TaskSeeder');
        $this->call('UserSeeder');
    }
}
