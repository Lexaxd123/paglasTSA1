<?php
/**
 * Shared page top: <head>, navigation bar, and flash messages.
 *
 * Usage: <?= view('partials/header', ['title' => 'Task List', 'active' => 'tasks']) ?>
 */
$active ??= '';
$links = [
    'welcome' => ['Welcome', site_url('/')],
    'tasks'   => ['Task List', site_url('tasks')],
    'profile' => ['Profile', site_url('profile')],
    'about'   => ['About', site_url('about')],
];
$loggedIn = session()->get('isLoggedIn') === true;
$success  = session()->getFlashdata('success');
$error    = session()->getFlashdata('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> | Tasks for Today</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') . '?v=' . filemtime(FCPATH . 'css/style.css') ?>">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="<?= site_url('/') ?>">
            <span class="brand-mark" aria-hidden="true">✓</span> Tasks for Today
        </a>

        <nav aria-label="Main">
            <ul class="nav">
                <?php foreach ($links as $key => [$label, $url]): ?>
                    <li><a href="<?= $url ?>" <?= $key === $active ? 'class="active" aria-current="page"' : '' ?>><?= esc($label) ?></a></li>
                <?php endforeach; ?>

                <?php if ($loggedIn): ?>
                    <li class="nav-user">Signed in as <strong><?= esc(session()->get('full_name')) ?></strong></li>
                    <li>
                        <form class="inline-form" method="post" action="<?= site_url('logout') ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-ghost">Log out</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li><a href="<?= site_url('login') ?>" class="btn btn-ghost <?= $active === 'login' ? 'active' : '' ?>">Log in</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main class="page">
        <?php if ($success): ?>
            <div class="alert alert-success" role="status"><?= esc($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error" role="alert"><?= esc($error) ?></div>
        <?php endif; ?>
