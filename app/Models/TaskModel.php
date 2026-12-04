<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Wraps the `tasks` table.
 *
 * TSA2 soft delete: "deleting" a task sets is_archived = 1. The row stays
 * in the database, but every listing goes through active(), which hides
 * archived rows.
 */
class TaskModel extends Model
{
    protected $table      = 'tasks';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    // Only these columns can ever be written from a form.
    protected $allowedFields = ['title', 'status', 'task_date', 'is_archived'];

    // created_at is filled automatically; the schema has no updated_at.
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    /** Allowed values for the status column, with their labels. */
    public const STATUSES = [
        'pending'     => 'Pending',
        'in_progress' => 'In Progress',
        'done'        => 'Done',
    ];

    /**
     * Starts a query that only sees tasks that are NOT archived.
     */
    public function active(): self
    {
        return $this->where('is_archived', 0);
    }

    /**
     * Welcome page: active tasks whose task_date is today.
     */
    public function forToday(): array
    {
        return $this->active()
            ->where('task_date', date('Y-m-d'))
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    /**
     * Task List page: every active task, ordered by date.
     */
    public function allByDate(): array
    {
        return $this->active()
            ->orderBy('task_date', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    /**
     * One active task, or null if it does not exist or is archived.
     */
    public function findActive(int $id): ?array
    {
        return $this->active()->where('id', $id)->first();
    }

    /**
     * Soft delete: mark the task as archived instead of removing the row.
     */
    public function archive(int $id): bool
    {
        return $this->update($id, ['is_archived' => 1]);
    }
}
