<?php
require_login();
$me   = current_user();
$sid  = (int)$me['student_id'];

$myClubs        = student_clubs($sid);
$myEvents       = student_registrations($sid);
$recommended    = q_recommended_events($sid, 5);   // ADVANCED QUERY #3
$today          = date('Y-m-d');
?>
<h2 class="mb-1">Hi, <?= e($me['full_name']) ?> 👋</h2>
<p class="text-muted"><?= e($me['major']) ?> &middot; Year <?= (int)$me['year'] ?></p>

<div class="row g-4 mt-1">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-calendar-check text-primary me-1"></i>My Events</h5>
                <?php if (!$myEvents): ?>
                    <p class="text-muted mb-0">You haven't registered for any events yet. <a href="<?= url('events') ?>">Browse events</a>.</p>
                <?php endif; ?>
                <?php foreach ($myEvents as $e): ?>
                    <?php $past = $e['event_date'] < $today; ?>
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <a href="<?= url('event', ['id' => $e['event_id']]) ?>" class="fw-semibold text-decoration-none"><?= e($e['title']) ?></a>
                            <div class="small text-muted"><i class="bi bi-calendar3"></i> <?= fmt_date($e['event_date']) ?> &middot; <?= e($e['club_name']) ?></div>
                        </div>
                        <?php if ($e['reg_status'] === 'attended'): ?>
                            <span class="badge bg-success">Attended</span>
                        <?php elseif ($past): ?>
                            <span class="badge bg-secondary">Past</span>
                        <?php else: ?>
                            <span class="badge bg-primary">Upcoming</span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-lightbulb text-warning me-1"></i>Recommended for you</h5>
                <p class="text-muted small">Based on the categories of clubs you've joined.</p>
                <?php if (!$recommended): ?>
                    <p class="text-muted mb-0">Join a few clubs to get personalized recommendations!</p>
                <?php endif; ?>
                <div class="row g-2">
                    <?php foreach ($recommended as $e): ?>
                        <div class="col-md-6">
                            <a href="<?= url('event', ['id' => $e['event_id']]) ?>" class="text-decoration-none">
                                <div class="border rounded p-2 h-100">
                                    <span class="badge badge-cat mb-1"><?= e($e['category_name']) ?></span>
                                    <div class="fw-semibold"><?= e($e['title']) ?></div>
                                    <div class="small text-muted"><?= fmt_date($e['event_date']) ?> &middot; <?= e($e['club_name']) ?></div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-people text-primary me-1"></i>My Clubs</h5>
                <?php if (!$myClubs): ?>
                    <p class="text-muted mb-0">You haven't joined any clubs. <a href="<?= url('clubs') ?>">Explore clubs</a>.</p>
                <?php endif; ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($myClubs as $c): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <a href="<?= url('club', ['id' => $c['club_id']]) ?>" class="text-decoration-none"><?= e($c['name']) ?></a>
                            <?php if ($c['role'] === 'organizer'): ?>
                                <span class="badge bg-primary">Organizer</span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
