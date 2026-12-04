<?= view('partials/header', ['title' => 'Profile', 'active' => 'profile']) ?>

<section class="card narrow">
    <?php if ($user): ?>
        <div class="profile-head">
            <div class="avatar" aria-hidden="true">
                <?= esc(strtoupper(implode('', array_map(static fn ($w) => $w[0] ?? '', array_slice(preg_split('/\s+/', trim($user['full_name'])), 0, 2))))) ?>
            </div>
            <div>
                <h1><?= esc($user['full_name']) ?></h1>
                <p class="muted">@<?= esc($user['username']) ?></p>
            </div>
        </div>

        <dl class="details">
            <dt>Username</dt><dd><?= esc($user['username']) ?></dd>
            <dt>Full name</dt><dd><?= esc($user['full_name']) ?></dd>
            <dt>Email</dt><dd><a href="mailto:<?= esc($user['email'], 'attr') ?>"><?= esc($user['email']) ?></a></dd>
            <dt>Member since</dt><dd><?= esc(date('F j, Y', strtotime($user['created_at']))) ?></dd>
        </dl>
    <?php else: ?>
        <h1>Profile</h1>
        <p class="muted">No user record found. Import <code>database/tasks_db.sql</code> or run the seeders.</p>
    <?php endif; ?>
</section>

<?= view('partials/footer') ?>
