<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * TSA1: 10 sample tasks spread over 4 dates, always including TODAY.
 * Dates are worked out when the seeder runs, so the Welcome page is
 * never empty right after seeding.
 *
 *   php spark db:seed TaskSeeder
 */
class TaskSeeder extends Seeder
{
    public function run()
    {
        $day = static fn (int $offset): string => date('Y-m-d', strtotime(($offset >= 0 ? '+' : '') . $offset . ' day'));
        $now = date('Y-m-d H:i:s');

        $tasks = [
            ['Submit IT0049 TSA1 repository link',        'done',        -1],
            ['Review Module 2 notes on Query Builder',    'done',        -1],
            ['Team stand-up meeting at 9:00 AM',          'done',         0],
            ['Fix the date filter on the Welcome page',   'in_progress',  0],
            ['Back up the tasks_db database',             'pending',      0],
            ['Reply to client e-mail about the deadline', 'pending',      0],
            ['Prepare slides for Friday presentation',    'pending',      1],
            ['Update README setup instructions',          'pending',      1],
            ['Test login and logout on the hosted site',  'pending',      3],
            ['Plan next sprint tasks',                    'pending',      3],
        ];

        foreach ($tasks as [$title, $status, $offset]) {
            $this->db->table('tasks')->insert([
                'title'      => $title,
                'status'     => $status,
                'task_date'  => $day($offset),
                'created_at' => $now,
            ]);
        }
    }
}
