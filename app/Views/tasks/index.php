<?= view('partials/header', ['title' => 'Task List', 'active' => 'tasks']) ?>

<section class="page-head">
    <div>
        <h1>Task List</h1>
        <p class="lead">Every task, ordered by date.</p>
    </div>
    <?php if (session()->get('isLoggedIn') === true): ?>
        <a class="btn btn-primary" href="<?= site_url('tasks/new') ?>">+ New Task</a>
    <?php else: ?>
        <a class="btn" href="<?= site_url('login') ?>">Log in to manage tasks</a>
    <?php endif; ?>
</section>

<?php if (! empty($tasks)): ?>
    <?= view('partials/task_table', ['tasks' => $tasks, 'today' => $today, 'showDate' => true]) ?>
<?php else: ?>
    <div class="empty"><p><strong>No tasks yet.</strong></p></div>
<?php endif; ?>

<?= view('partials/footer') ?>
