<?php
/**
 * Shared New / Edit task form.
 *
 * @var string $title
 * @var array  $task    existing record (edit) or the values the user typed (redisplay)
 * @var array  $errors  field => message
 */
use App\Models\TaskModel;

$isEdit = isset($task['id']);
$action = $isEdit ? site_url('tasks/update/' . $task['id']) : site_url('tasks/create');

$fieldError = static fn (string $field) => isset($errors[$field])
    ? '<p class="field-error" id="' . $field . '-error">' . esc($errors[$field]) . '</p>'
    : '';
$invalid = static fn (string $field) => isset($errors[$field])
    ? 'aria-invalid="true" aria-describedby="' . $field . '-error"'
    : '';
?>
<?= view('partials/header', ['title' => $title, 'active' => 'tasks']) ?>

<section class="card narrow">
    <a class="back" href="<?= site_url('tasks') ?>">← Back to Task List</a>
    <h1><?= esc($title) ?></h1>
    <p class="muted">Fields marked <span class="req">*</span> are required.</p>

    <?php if (! empty($errors)): ?>
        <div class="alert alert-error" role="alert">Please fix the highlighted field<?= count($errors) > 1 ? 's' : '' ?> below.</div>
    <?php endif; ?>

    <form method="post" action="<?= $action ?>" novalidate>
        <?= csrf_field() ?>

        <div class="field <?= isset($errors['title']) ? 'has-error' : '' ?>">
            <label for="title">Title <span class="req">*</span></label>
            <input type="text" id="title" name="title" maxlength="150" autofocus
                   value="<?= esc($task['title'] ?? '', 'attr') ?>" <?= $invalid('title') ?>>
            <?= $fieldError('title') ?>
        </div>

        <div class="field-row">
            <div class="field <?= isset($errors['task_date']) ? 'has-error' : '' ?>">
                <label for="task_date">Task Date <span class="req">*</span></label>
                <input type="date" id="task_date" name="task_date"
                       value="<?= esc($task['task_date'] ?? '', 'attr') ?>" <?= $invalid('task_date') ?>>
                <?= $fieldError('task_date') ?>
            </div>

            <div class="field <?= isset($errors['status']) ? 'has-error' : '' ?>">
                <label for="status">Status <span class="req">*</span></label>
                <select id="status" name="status" <?= $invalid('status') ?>>
                    <?php foreach (TaskModel::STATUSES as $value => $label): ?>
                        <option value="<?= esc($value, 'attr') ?>" <?= ($task['status'] ?? 'pending') === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= $fieldError('status') ?>
            </div>
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Add task' ?></button>
            <a class="btn" href="<?= site_url('tasks') ?>">Cancel</a>
        </div>
    </form>
</section>

<?= view('partials/footer') ?>
