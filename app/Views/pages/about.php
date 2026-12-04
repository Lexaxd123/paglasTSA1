<?= view('partials/header', ['title' => 'About', 'active' => 'about']) ?>

<section class="card narrow prose">
    <h1>About this system</h1>
    <p>
        The <strong>Tasks for Today Management System</strong> is a small internal tool for tracking
        daily to-do items. The Welcome page shows only today's tasks; the Task List shows every task by date.
        Anyone can view tasks, and a logged-in user can add, edit, and delete them.
    </p>

    <h2>Developer</h2>
    <dl class="details">
        <dt>Name</dt><dd>Datu Morris Alhamsa Paglas</dd>
        <dt>Course</dt><dd>IT0049 Web System Technologies</dd>
        <dt>School</dt><dd>FEU Institute of Technology</dd>
    </dl>

    <h2>Built with</h2>
    <p>CodeIgniter 4 (PHP), MySQL, and plain HTML and CSS.</p>
</section>

<?= view('partials/footer') ?>
