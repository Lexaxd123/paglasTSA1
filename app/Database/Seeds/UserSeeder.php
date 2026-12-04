<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * TSA1: exactly one demo user.
 * TSA2: the demo user gets a hashed password.
 *
 *   php spark db:seed UserSeeder
 *
 * Safe to run on an existing database: if the demo user is already there
 * it only fills in a password hash when the user has none yet.
 */
class UserSeeder extends Seeder
{
    /** Demo password for grading (also listed in README.md). Change it on a real deployment. */
    public const DEMO_PASSWORD = 'TasksDemo@2026';

    public function run()
    {
        $users = $this->db->table('users');

        if ($users->countAllResults() === 0) {
            $users->insert([
                'username'   => 'morris.paglas',
                'full_name'  => 'Datu Morris Alhamsa Paglas',
                'email'      => 'morris.paglas@example.com',
                'created_at' => date('Y-m-d H:i:s'),
                'password'   => password_hash(self::DEMO_PASSWORD, PASSWORD_DEFAULT),
            ]);

            return;
        }

        $this->db->table('users')
            ->groupStart()->where('password', null)->orWhere('password', '')->groupEnd()
            ->update(['password' => password_hash(self::DEMO_PASSWORD, PASSWORD_DEFAULT)]);
    }
}
