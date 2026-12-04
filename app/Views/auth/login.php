<?php
/**
 * Login form.
 *
 * @var string $username   what was typed before (the password is never sent back)
 * @var array  $errors     field => message ('login' = bad credentials / paused)
 * @var bool   $loggedOut  true right after a logout
 */
?>
<?= view('partials/header', ['title' => 'Log in', 'active' => 'login']) ?>

<section class="card narrow login">
    <h1>Log in</h1>
    <p class="muted">Log in to add, edit, or delete tasks.</p>

    <?php if (! empty($loggedOut)): ?>
        <div class="alert alert-success" role="status">You have been logged out.</div>
    <?php endif; ?>

    <?php if (isset($errors['login'])): ?>
        <div class="alert alert-error" role="alert"><?= esc($errors['login']) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('login') ?>" novalidate>
        <?= csrf_field() ?>

        <div class="field <?= isset($errors['username']) ? 'has-error' : '' ?>">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50" autocomplete="username" autofocus
                   value="<?= esc($username, 'attr') ?>">
            <?php if (isset($errors['username'])): ?><p class="field-error"><?= esc($errors['username']) ?></p><?php endif; ?>
        </div>

        <div class="field <?= isset($errors['password']) ? 'has-error' : '' ?>">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" maxlength="255" autocomplete="current-password">
            <?php if (isset($errors['password'])): ?><p class="field-error"><?= esc($errors['password']) ?></p><?php endif; ?>
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary btn-block">Log in</button>
        </div>
    </form>
</section>

<?= view('partials/footer') ?>
