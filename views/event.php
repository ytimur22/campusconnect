<?php
$id = (int)($_GET['id'] ?? 0);
$ev = get_event($id);
if (!$ev) { echo '<div class="alert alert-danger">Event not found.</div>'; return; }

$me        = current_user();
$registered = $me ? is_registered((int)$me['student_id'], $id) : false;
$pct        = min(100, round(100 * $ev['registered_count'] / max(1, $ev['capacity'])));
$isFull     = $ev['registered_count'] >= $ev['capacity'];
?>
<a href="<?= url('events') ?>" class="text-decoration-none small">&larr; Back to events</a>
<div class="row g-4 mt-1">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <span class="badge badge-cat mb-2"><?= e($ev['category_name']) ?></span>
                <h2 class="mb-1"><?= e($ev['title']) ?></h2>
                <p class="text-muted">
                    Organized by
                    <a href="<?= url('club', ['id' => $ev['club_id']]) ?>"><?= e($ev['club_name']) ?></a>
                </p>
                <p><?= nl2br(e($ev['description'])) ?></p>
                <hr>
                <div class="row text-muted small">
                    <div class="col-sm-4 mb-2"><i class="bi bi-calendar3"></i> <?= fmt_date($ev['event_date']) ?></div>
                    <div class="col-sm-4 mb-2"><i class="bi bi-clock"></i> <?= fmt_time($ev['start_time']) ?></div>
                    <div class="col-sm-4 mb-2"><i class="bi bi-geo-alt"></i> <?= e($ev['venue_name']) ?> (<?= e($ev['building']) ?>)</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body p-4 text-center">
                <div class="display-6 fw-bold"><?= (int)$ev['registered_count'] ?></div>
                <div class="text-muted mb-2">of <?= (int)$ev['capacity'] ?> spots filled</div>
                <div class="progress mb-3"><div class="progress-bar" style="width: <?= $pct ?>%"></div></div>

                <?php if (!$me): ?>
                    <a href="<?= url('login') ?>" class="btn btn-primary w-100">Log in to register</a>
                <?php elseif ($registered): ?>
                    <div class="alert alert-success py-2 small mb-2"><i class="bi bi-check-circle"></i> You're registered!</div>
                    <form method="post" action="<?= url('event') ?>">
                        <input type="hidden" name="action" value="cancel_event">
                        <input type="hidden" name="event_id" value="<?= $id ?>">
                        <button class="btn btn-outline-danger w-100">Cancel registration</button>
                    </form>
                <?php elseif ($isFull): ?>
                    <button class="btn btn-secondary w-100" disabled>Event is full</button>
                <?php else: ?>
                    <form method="post" action="<?= url('event') ?>">
                        <input type="hidden" name="action" value="register_event">
                        <input type="hidden" name="event_id" value="<?= $id ?>">
                        <button class="btn btn-primary w-100">Register now</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
