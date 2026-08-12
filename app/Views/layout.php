<?php
/**
 * @var string $pageTitle
 * @var string $content
 */
$loggedIn = auth()->loggedIn();
$user     = $loggedIn ? auth()->user() : null;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? 'Badge Dashboard') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --bd-bg: #f6f7fb; --bd-card: #ffffff; --bd-border: #e3e6ee; --bd-accent: #2563eb; }
        body { background: var(--bd-bg); }
        .bd-shell { max-width: 960px; margin: 0 auto; padding: 2rem 1.25rem 4rem; }
        .bd-card { background: var(--bd-card); border: 1px solid var(--bd-border); border-radius: 14px; box-shadow: 0 1px 2px rgba(15,23,42,.04); }
        .bd-card + .bd-card { margin-top: 1.25rem; }
        .bd-card .card-body { padding: 1.5rem; }
        .bd-card-header { padding: 1rem 1.5rem; border-bottom: 1px solid var(--bd-border); display:flex; align-items:center; justify-content:space-between; }
        .bd-card-header h2 { font-size: 1.25rem; margin: 0; }
        .bd-cat { margin-top: 1rem; padding: 1rem 1.25rem; background: #fafbff; border: 1px solid var(--bd-border); border-radius: 10px; }
        .bd-badge-row { display:flex; align-items:center; gap: 0.75rem; padding: 0.5rem 0; border-bottom: 1px dashed #e5e7ef; }
        .bd-badge-row:last-child { border-bottom: 0; }
        .bd-badge-row img { max-height: 20px; }
        .bd-add-form { margin-top: 1rem; display: none; }
        .bd-add-form.is-open { display: block; animation: bd-fade 200ms ease-out; }
        .bd-add-btn { margin-top: 0.75rem; }
        .bd-empty { color: #6b7280; padding: 0.75rem 0; }
        .bd-field-error { color: #b91c1c; font-size: 0.85rem; margin-top: 0.25rem; }
        @keyframes bd-fade { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: none; } }
        .bd-fade-in { animation: bd-fade 280ms ease-out; }
    </style>
</head>
<body>
<nav class="navbar navbar-light bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="/">
            <i class="bi bi-shield-check text-primary"></i>
            Badge Dashboard
        </a>
        <div class="d-flex align-items-center gap-3">
            <?php if ($loggedIn && $user !== null): ?>
                <span class="text-muted small">Signed in as <strong><?= esc($user->username) ?></strong></span>
                <form action="<?= url_to('logout') ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="bd-shell">
    <?php if (session()->has('error')): ?>
        <div class="alert alert-danger bd-fade-in"><?= esc(session('error')) ?></div>
    <?php endif; ?>
    <?php if (session()->has('message')): ?>
        <div class="alert alert-success bd-fade-in"><?= esc(session('message')) ?></div>
    <?php endif; ?>

    <div class="bd-fade-in">
        <?= $content ?>
    </div>
</main>

<script src="<?= base_url('assets/js/jquery.min.js?v=1') ?>"></script>
<script src="<?= base_url('assets/js/dashboard.js?v=3') ?>"></script>
</body>
</html>
