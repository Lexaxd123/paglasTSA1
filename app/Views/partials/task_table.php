<?php
/**
 * Table of tasks, shared by the Welcome and Task List pages.
 *
 * @var array  $tasks
 * @var string $today      Y-m-d
 * @var bool   $showDate   show the Date column (Task List) or not (Welcome)
 */
use App\Models\TaskModel;

$loggedIn = session()->get('isLoggedIn') === true;
?>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Task</th>
                <th scope="col">Status</th>
                <?php if ($showDate): ?><th scope="col">Date</th><?php endif; ?>
                <?php if ($loggedIn): ?><th scope="col" class="col-actions">Actions</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tasks as $n => $task): ?>
                <tr>
                    <td class="muted"><?= $n + 1 ?></td>
                    <td class="task-title"><?= esc($task['title']) ?></td>
                    <td>
                        <span class="badge badge-<?= esc($task['status'], 'attr') ?>">
                            <?= esc(TaskModel::STATUSES[$task['status']] ?? $task['status']) ?>
                        </span>
                    </td>
                    <?php if ($showDate): ?>
                        <td class="nowrap">
                            <?= esc(date('D, M j, Y', strtotime($task['task_date']))) ?>
                            <?php if ($task['task_date'] === $today): ?><span class="today-tag">Today</span><?php endif; ?>
                        </td>
                    <?php endif; ?>
                    <?php if ($loggedIn): ?>
                        <td class="col-actions">
                            <a class="btn btn-small" href="<?= site_url('tasks/edit/' . $task['id']) ?>">Edit</a>
                            <form class="inline-form" method="post" action="<?= site_url('tasks/delete/' . $task['id']) ?>"
                                  onsubmit="return confirm('Delete this task? It will be archived, not erased.');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-small btn-danger">Delete</button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
