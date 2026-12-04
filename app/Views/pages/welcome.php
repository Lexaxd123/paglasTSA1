<?= view('partials/header', ['title' => 'Welcome', 'active' => 'welcome']) ?>

<section class="hero">
    <p class="eyebrow"><?= esc(date('l, F j, Y', strtotime($today))) ?></p>
    <h1>Today's tasks</h1>
    <p class="lead">Only the tasks scheduled for today. See every task on the <a href="<?= site_url('tasks') ?>">Task List</a>.</p>
</section>

<?php if (! empty($tasks)): ?>
    <?= view('partials/task_table', ['tasks' => $tasks, 'today' => $today, 'showDate' => false]) ?>
<?php else: ?>
    <div class="empty">
        <p><strong>Nothing scheduled for today.</strong></p>
        <p class="muted">
            <?php if (session()->get('isLoggedIn') === true): ?>
                <a href="<?= site_url('tasks/new') ?>">Add a task for today</a>.
            <?php else: ?>
                Log in to add one.
            <?php endif; ?>
        </p>
    </div>
<?php endif; ?>

<?= view('partials/footer') ?>
