<?php
$popularClubs = q_popular_clubs(5);          // ADVANCED QUERY #1
$leaderboard  = q_active_students_leaderboard(5); // ADVANCED QUERY #5
$upcoming     = array_slice(list_events(), 0, 3);

$stats = [
    'Students' => (int)(q1('SELECT COUNT(*) n FROM student')['n'] ?? 0),
    'Clubs'    => (int)(q1('SELECT COUNT(*) n FROM club')['n'] ?? 0),
    'Events'   => (int)(q1("SELECT COUNT(*) n FROM event WHERE status='scheduled'")['n'] ?? 0),
];
?>
<div class="cc-hero mb-4">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <h1 class="fw-bold mb-2">Discover events. Join clubs. Get involved.</h1>
            <p class="lead mb-3">CampusConnect brings all of your university's events and student clubs into one place.</p>
            <a href="<?= url('events') ?>" class="btn btn-light btn-lg me-2">Browse events</a>
            <a href="<?= url('clubs') ?>" class="btn btn-outline-light btn-lg">Explore clubs</a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php $colors = ['#4f46e5', '#06b6d4', '#10b981']; $i = 0; foreach ($stats as $label => $n): ?>
        <div class="col-md-4">
            <div class="cc-stat" style="background: <?= $colors[$i++] ?>;">
                <div class="display-6 fw-bold"><?= $n ?></div>
                <div class="opacity-75"><?= e($label) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-stars text-warning me-1"></i>Popular Clubs</h5>
                <p class="text-muted small">Most members across campus.</p>
                <ul class="list-group list-group-flush">
                    <?php foreach ($popularClubs as $c): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <a href="<?= url('club', ['id' => $c['club_id']]) ?>"><?= e($c['name']) ?></a>
                            <span class="badge bg-primary rounded-pill"><?= (int)$c['member_count'] ?> members</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-trophy-fill text-warning me-1"></i>Top Participants</h5>
                <p class="text-muted small">Students with the most events attended.</p>
                <ul class="list-group list-group-flush">
                    <?php foreach ($leaderboard as $idx => $s): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><span class="cc-rank me-2"><?= $idx + 1 ?></span><?= e($s['full_name']) ?></span>
                            <span class="badge bg-success rounded-pill"><?= (int)$s['events_attended'] ?> attended</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-calendar-event text-primary me-1"></i>Next Up</h5>
                <p class="text-muted small">Upcoming events you can join.</p>
                <?php foreach ($upcoming as $e): ?>
                    <a href="<?= url('event', ['id' => $e['event_id']]) ?>" class="d-block text-decoration-none mb-3">
                        <div class="fw-semibold"><?= e($e['title']) ?></div>
                        <div class="small text-muted">
                            <i class="bi bi-calendar3"></i> <?= fmt_date($e['event_date']) ?>
                            &middot; <?= e($e['club_name']) ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
