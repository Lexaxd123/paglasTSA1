<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * TSA2:
 *  - users.password    : a password_hash() value, never the real password.
 *                        Nullable so the existing row survives; run
 *                        "php spark db:seed UserSeeder" to give it a hash.
 *  - tasks.is_archived : soft delete. 0 = active, 1 = archived ("deleted").
 *                        Archived rows stay in the table but are hidden
 *                        from the Welcome and Task List pages.
 *
 * Equivalent SQL: database/tsa2_upgrade.sql
 */
class AddPasswordAndArchive extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('password', 'users')) {
            $this->forge->addColumn('users', [
                'password' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'created_at'],
            ]);
        }

        if (! $this->db->fieldExists('is_archived', 'tasks')) {
            $this->forge->addColumn('tasks', [
                'is_archived' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'null' => false, 'after' => 'created_at'],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('password', 'users')) {
            $this->forge->dropColumn('users', 'password');
        }

        if ($this->db->fieldExists('is_archived', 'tasks')) {
            $this->forge->dropColumn('tasks', 'is_archived');
        }
    }
}
