<?php
require_login();
$me   = current_user();
$sid  = (int)$me['student_id'];

$orgClubIds = organizer_club_ids($sid);
if (!$orgClubIds) {
    echo '<div class="alert alert-info">You are not an organizer of any club yet. Organizers are appointed by club leadership.</div>';
    return;
}

// Which club is being managed?
$clubId = isset($_GET['club_id']) ? (int)$_GET['club_id'] : $orgClubIds[0];
if (!in_array($clubId, $orgClubIds, true)) { $clubId = $orgClubIds[0]; }

$club        = get_club($clubId);
$analytics   = q_club_event_analytics($clubId);     // ADVANCED QUERY #2
$noEventClubs = q_clubs_without_events();            // ADVANCED QUERY #4
$venues      = all_venues();
$categories  = all_categories();
$clubAnns    = club_announcements($clubId);

// Inline participant list for a selected event
$viewEventId  = isset($_GET['event_id']) ? (int)$_GET['event_id'] : 0;
$participants = $viewEventId ? event_participants($viewEventId) : [];
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h2 class="mb-0">Organizer Dashboard</h2>
    <?php if (count($orgClubIds) > 1): ?>
        <form method="get" class="d-flex gap-2 align-items-center">
            <input type="hidden" name="p" value="organizer">
            <label class="small text-muted mb-0">Managing:</label>
            <select name="club_id" class="form-select form-select-sm" style="width:220px" onchange="this.form.submit()">
                <?php foreach ($orgClubIds as $cid): $c = get_club($cid); ?>
                    <option value="<?= $cid ?>" <?= $cid === $clubId ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    <?php endif; ?>
</div>

<div class="alert alert-primary"><i class="bi bi-people-fill"></i> Managing <strong><?= e($club['name']) ?></strong> &middot; <?= (int)$club['member_count'] ?> members</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-graph-up-arrow text-primary me-1"></i>Participation Analytics</h5>
                <p class="text-muted small">Registration and attendance per event, with fill rate vs. capacity.</p>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead><tr>
                            <th>Event</th><th>Date</th>
                            <th class="text-center">Reg.</th>
                            <th class="text-center">Att.</th>
                            <th style="width:140px">Fill rate</th>
                            <th>Status</th>
                            <th></th>
                        </tr></thead>
                        <tbody>
                        <?php if (!$analytics): ?>
                            <tr><td colspan="7" class="text-muted">No events yet. Create one below.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($analytics as $a): $fr = (float)$a['fill_rate_pct']; ?>
                            <tr>
                                <td><?= e($a['title']) ?></td>
                                <td class="small text-muted"><?= fmt_date($a['event_date']) ?></td>
                                <td class="text-center"><?= (int)$a['total_registered'] ?></td>
                                <td class="text-center"><?= (int)$a['total_attended'] ?></td>
                                <td>
                                    <div class="progress"><div class="progress-bar <?= $fr >= 80 ? 'bg-success' : ($fr >= 40 ? '' : 'bg-warning') ?>" style="width: <?= min(100, $fr) ?>%"></div></div>
                                    <span class="small text-muted"><?= $fr ?>%</span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $a['status']==='completed'?'success':($a['status']==='cancelled'?'secondary':'info') ?>"><?= e($a['status']) ?></span>
                                </td>
                                <td class="text-nowrap">
                                    <a href="<?= url('organizer', ['club_id' => $clubId, 'event_id' => $a['event_id']]) ?>" class="btn btn-outline-secondary btn-sm">Participants</a>
                                    <div class="dropdown d-inline">
                                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">Status</button>
                                        <div class="dropdown-menu p-0">
                                            <?php foreach (['scheduled','completed','cancelled'] as $st): ?>
                                                <form method="post" action="<?= url('organizer') ?>" class="m-0">
                                                    <input type="hidden" name="action" value="set_event_status">
                                                    <input type="hidden" name="event_id" value="<?= $a['event_id'] ?>">
                                                    <input type="hidden" name="status" value="<?= $st ?>">
                                                    <button class="dropdown-item small">Mark <?= $st ?></button>
                                                </form>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php if ($viewEventId): ?>
            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="card-title">Participant list</h6>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead><tr><th>Name</th><th>Email</th><th>Major</th><th>Status</th><th>Attendance</th></tr></thead>
                            <tbody>
                            <?php foreach ($participants as $p): ?>
                                <tr>
                                    <td><?= e($p['full_name']) ?></td>
                                    <td class="small"><?= e($p['email']) ?></td>
                                    <td class="small"><?= e($p['major']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $p['status']==='attended'?'success':($p['status']==='cancelled'?'secondary':'primary') ?>">
                                            <?= e($p['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($p['status'] !== 'cancelled'): ?>
                                            <form method="post" action="<?= url('organizer') ?>" class="m-0">
                                                <input type="hidden" name="action" value="mark_attendance">
                                                <input type="hidden" name="event_id" value="<?= $viewEventId ?>">
                                                <input type="hidden" name="student_id" value="<?= $p['student_id'] ?>">
                                                <?php if ($p['status'] === 'attended'): ?>
                                                    <input type="hidden" name="attendance" value="registered">
                                                    <button class="btn btn-outline-secondary btn-sm">Undo attendance</button>
                                                <?php else: ?>
                                                    <input type="hidden" name="attendance" value="attended">
                                                    <button class="btn btn-success btn-sm">Mark attended</button>
                                                <?php endif; ?>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted small">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$participants): ?><tr><td colspan="5" class="text-muted">No participants.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-plus-circle text-primary me-1"></i>Create Event</h5>
                <form method="post" action="<?= url('organizer') ?>">
                    <input type="hidden" name="action" value="create_event">
                    <input type="hidden" name="club_id" value="<?= $clubId ?>">
                    <div class="mb-2">
                        <label class="form-label small">Title</label>
                        <input type="text" name="title" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Description</label>
                        <textarea name="description" class="form-control form-control-sm" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-2">
                            <label class="form-label small">Date</label>
                            <input type="date" name="event_date" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label small">Time</label>
                            <input type="time" name="start_time" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-2">
                            <label class="form-label small">Venue</label>
                            <select name="venue_id" class="form-select form-select-sm" required>
                                <?php foreach ($venues as $v): ?>
                                    <option value="<?= $v['venue_id'] ?>"><?= e($v['name']) ?> (<?= (int)$v['capacity'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label small">Category</label>
                            <select name="category_id" class="form-select form-select-sm" required>
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?= $c['category_id'] ?>" <?= (int)$c['category_id']===(int)$club['category_id']?'selected':'' ?>><?= e($c['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Capacity</label>
                        <input type="number" name="capacity" class="form-control form-control-sm" min="1" value="50" required>
                    </div>
                    <button class="btn btn-primary w-100">Create event</button>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-megaphone text-primary me-1"></i>Post an Announcement</h5>
                <form method="post" action="<?= url('organizer') ?>">
                    <input type="hidden" name="action" value="post_announcement">
                    <input type="hidden" name="club_id" value="<?= $clubId ?>">
                    <div class="mb-2">
                        <input type="text" name="title" class="form-control form-control-sm" placeholder="Announcement title" required>
                    </div>
                    <div class="mb-2">
                        <textarea name="body" class="form-control form-control-sm" rows="2" placeholder="What's the news?" required></textarea>
                    </div>
                    <button class="btn btn-primary btn-sm w-100">Post to <?= e($club['name']) ?></button>
                </form>
                <?php if ($clubAnns): ?>
                    <hr>
                    <p class="small text-muted mb-1">Recent announcements:</p>
                    <ul class="list-group list-group-flush">
                        <?php foreach (array_slice($clubAnns, 0, 3) as $an): ?>
                            <li class="list-group-item px-0 py-1">
                                <span class="fw-semibold small"><?= e($an['title']) ?></span>
                                <span class="text-muted small d-block"><?= fmt_date($an['posted_at']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <h6 class="card-title"><i class="bi bi-exclamation-triangle text-warning me-1"></i>Clubs with no events yet</h6>
                <p class="text-muted small">Campus-wide insight — clubs that could use some activity.</p>
                <?php if (!$noEventClubs): ?>
                    <p class="text-success small mb-0">Every club has organized at least one event. 🎉</p>
                <?php endif; ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($noEventClubs as $c): ?>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span><?= e($c['name']) ?></span>
                            <span class="badge badge-cat"><?= e($c['category_name']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
