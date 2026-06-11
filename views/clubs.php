<?php
$me    = current_user();
$sid   = $me ? (int)$me['student_id'] : null;
$clubs = list_clubs($sid);
?>
<h2 class="mb-3">Student Clubs</h2>
<div class="row g-3">
    <?php foreach ($clubs as $c): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card cc-hover h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="badge badge-cat mb-2"><?= e($c['category_name']) ?></span>
                        <?php if ($c['is_member']): ?>
                            <span class="badge bg-success-subtle text-success">Member</span>
                        <?php endif; ?>
                    </div>
                    <h5 class="card-title mb-1"><?= e($c['name']) ?></h5>
                    <p class="small text-secondary flex-grow-1"><?= e(mb_strimwidth($c['description'] ?? '', 0, 100, '…')) ?></p>
                    <div class="small text-muted mb-2"><i class="bi bi-people-fill"></i> <?= (int)$c['member_count'] ?> members</div>
                    <a href="<?= url('club', ['id' => $c['club_id']]) ?>" class="btn btn-outline-primary btn-sm mt-auto">View club</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
