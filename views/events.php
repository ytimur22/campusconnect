<?php
$categoryId = isset($_GET['category']) && $_GET['category'] !== '' ? (int)$_GET['category'] : null;
$search     = trim($_GET['q'] ?? '');
$events     = list_events($categoryId, $search);
$categories = all_categories();
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h2 class="mb-0">Upcoming Events</h2>
    <form class="d-flex gap-2" method="get">
        <input type="hidden" name="p" value="events">
        <input type="text" name="q" value="<?= e($search) ?>" class="form-control form-control-sm" placeholder="Search…" style="width: 180px;">
        <select name="category" class="form-select form-select-sm" style="width: 160px;" onchange="this.form.submit()">
            <option value="">All categories</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['category_id'] ?>" <?= $categoryId === (int)$c['category_id'] ? 'selected' : '' ?>>
                    <?= e($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-primary btn-sm">Filter</button>
    </form>
</div>

<?php if (!$events): ?>
    <div class="alert alert-info">No events match your filters.</div>
<?php endif; ?>

<div class="row g-3">
    <?php foreach ($events as $e): ?>
        <?php $pct = min(100, round(100 * $e['registered_count'] / max(1, $e['capacity']))); ?>
        <div class="col-md-6 col-lg-4">
            <div class="card cc-hover h-100">
                <div class="card-body d-flex flex-column">
                    <span class="badge badge-cat mb-2 align-self-start"><?= e($e['category_name']) ?></span>
                    <h5 class="card-title mb-1"><?= e($e['title']) ?></h5>
                    <div class="text-muted small mb-2"><i class="bi bi-people"></i> <?= e($e['club_name']) ?></div>
                    <p class="small text-secondary flex-grow-1"><?= e(mb_strimwidth($e['description'], 0, 90, '…')) ?></p>
                    <div class="small text-muted mb-1">
                        <i class="bi bi-calendar3"></i> <?= fmt_date($e['event_date']) ?>
                        &nbsp;<i class="bi bi-clock"></i> <?= fmt_time($e['start_time']) ?>
                    </div>
                    <div class="small text-muted mb-2"><i class="bi bi-geo-alt"></i> <?= e($e['venue_name']) ?></div>
                    <div class="progress mb-1"><div class="progress-bar" style="width: <?= $pct ?>%"></div></div>
                    <div class="small text-muted mb-2"><?= (int)$e['registered_count'] ?> / <?= (int)$e['capacity'] ?> registered</div>
                    <a href="<?= url('event', ['id' => $e['event_id']]) ?>" class="btn btn-outline-primary btn-sm mt-auto">View details</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
