<?php
$me = current_user();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CampusConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/styles.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark cc-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= url('home') ?>">
            <i class="bi bi-mortarboard-fill me-1"></i>CampusConnect
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= url('events') ?>">Events</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= url('clubs') ?>">Clubs</a></li>
                <?php if ($me): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url('dashboard') ?>">Dashboard</a></li>
                    <?php if (organizer_club_ids((int)$me['student_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= url('organizer') ?>">Organizer</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <?php if ($me): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('profile') ?>">
                            <i class="bi bi-person-circle me-1"></i><?= e($me['full_name']) ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="post" action="<?= url('home') ?>" class="m-0">
                            <input type="hidden" name="action" value="logout">
                            <button class="btn btn-sm btn-outline-light">Logout</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url('login') ?>">Login</a></li>
                    <li class="nav-item"><a class="btn btn-light btn-sm ms-2" href="<?= url('register') ?>">Sign up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-4">
    <?php foreach (take_flashes() as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show" role="alert">
            <?= e($f['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endforeach; ?>

    <?= $content ?>
</div>

<footer class="text-center text-muted py-4 small">
    CampusConnect &middot; COMP 306 Group Project &middot; PHP + MySQL
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
