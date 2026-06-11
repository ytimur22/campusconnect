<?php
$id   = (int)($_GET['id'] ?? 0);
$club = get_club($id);
if (!$club) { echo '<div class="alert alert-danger">Club not found.</div>'; return; }

$me       = current_user();
$sid      = $me ? (int)$me['student_id'] : null;
$member   = $sid ? is_member($sid, $id) : false;
$organizer = $sid ? is_organizer_of($sid, $id) : false;
$members  = club_members($id);
$events   = club_events($id);
$anns     = club_announcements($id);
?>
<a href="<?= url('clubs') ?>" class="text-decoration-none small">&larr; Back to clubs</a>

<div class="card mt-2 mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <span class="badge badge-cat mb-2"><?= e($club['category_name']) ?></span>
                <h2 class="mb-1"><?= e($club['name']) ?></h2>
                <div class="text-muted small">
                    <i class="bi bi-people-fill"></i> <?= (int)$club['member_count'] ?> members
                    &middot; Founded <?= fmt_date($club['founded_date']) ?>
                </div>
            </div>
            <div>
                <?php if (!$me): ?>
                    <a href="<?= url('login') ?>" class="btn btn-primary">Log in to join</a>
                <?php elseif ($organizer): ?>
                    <span class="badge bg-primary mb-2 d-block">You're an organizer</span>
                    <a href="<?= url('organizer', ['club_id' => $id]) ?>" class="btn btn-outline-primary btn-sm">Manage club</a>
                <?php elseif ($member): ?>
                    <form method="post" action="<?= url('club') ?>">
                        <input type="hidden" name="action" value="leave_club">
                        <input type="hidden" name="club_id" value="<?= $id ?>">
                        <button class="btn btn-outline-danger">Leave club</button>
                    </form>
                <?php else: ?>
                    <form method="post" action="<?= url('club') ?>">
                        <input type="hidden" name="action" value="join_club">
                        <input type="hidden" name="club_id" value="<?= $id ?>">
                        <button class="btn btn-primary">Join club</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <p class="mt-3 mb-0"><?= nl2br(e($club['description'])) ?></p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <h5>Events</h5>
        <?php if (!$events): ?>
            <p class="text-muted">This club hasn't organized any events yet.</p>
        <?php endif; ?>
        <?php foreach ($events as $e): ?>
            <div class="card mb-2">
                <div class="card-body py-2 d-flex justify-content-between align-items-center">
                    <div>
                        <a href="<?= url('event', ['id' => $e['event_id']]) ?>" class="fw-semibold text-decoration-none"><?= e($e['title']) ?></a>
                        <div class="small text-muted"><i class="bi bi-calendar3"></i> <?= fmt_date($e['event_date']) ?> &middot; <?= e($e['venue_name']) ?></div>
                    </div>
                    <span class="badge bg-light text-dark"><?= (int)$e['registered_count'] ?> registered</span>
                </div>
            </div>
        <?php endforeach; ?>

        <h5 class="mt-4">Announcements</h5>
        <?php if (!$anns): ?><p class="text-muted">No announcements.</p><?php endif; ?>
        <?php foreach ($anns as $a): ?>
            <div class="card mb-2"><div class="card-body py-2">
                <div class="fw-semibold"><?= e($a['title']) ?></div>
                <div class="small text-secondary"><?= nl2br(e($a['body'])) ?></div>
                <div class="small text-muted mt-1"><?= fmt_date($a['posted_at']) ?></div>
            </div></div>
        <?php endforeach; ?>
    </div>

    <div class="col-lg-5">
        <h5>Members</h5>
        <div class="card"><div class="card-body p-0">
            <ul class="list-group list-group-flush">
                <?php foreach ($members as $m): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><?= e($m['full_name']) ?> <span class="text-muted small"><?= e($m['major']) ?></span></span>
                        <?php if ($m['role'] === 'organizer'): ?>
                            <span class="badge bg-primary">Organizer</span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div></div>
    </div>
</div>
