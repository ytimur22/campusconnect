<?php
require_login();
$me    = current_user();
$sid   = (int)$me['student_id'];
$stats = student_stats($sid);
?>
<h2 class="mb-3">My Profile</h2>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <h5 class="card-title mb-3">Account details</h5>
                <form method="post" action="<?= url('profile') ?>">
                    <input type="hidden" name="action" value="update_profile">
                    <div class="mb-3">
                        <label class="form-label">Full name</label>
                        <input type="text" name="full_name" class="form-control" value="<?= e($me['full_name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?= e($me['email']) ?>" disabled>
                        <div class="form-text">Email cannot be changed.</div>
                    </div>
                    <div class="row">
                        <div class="col-8 mb-3">
                            <label class="form-label">Major</label>
                            <input type="text" name="major" class="form-control" value="<?= e($me['major']) ?>">
                        </div>
                        <div class="col-4 mb-3">
                            <label class="form-label">Year</label>
                            <select name="year" class="form-select">
                                <?php for ($y = 1; $y <= 6; $y++): ?>
                                    <option value="<?= $y ?>" <?= (int)$me['year'] === $y ? 'selected' : '' ?>><?= $y ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                    <button class="btn btn-primary">Save changes</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-body p-4">
                <h5 class="card-title mb-3">My activity</h5>
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span><i class="bi bi-people text-primary me-1"></i>Clubs joined</span>
                    <strong><?= (int)$stats['clubs_joined'] ?></strong>
                </div>
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span><i class="bi bi-calendar-check text-primary me-1"></i>Events registered</span>
                    <strong><?= (int)$stats['events_registered'] ?></strong>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span><i class="bi bi-trophy text-warning me-1"></i>Events attended</span>
                    <strong><?= (int)$stats['events_attended'] ?></strong>
                </div>
                <a href="<?= url('dashboard') ?>" class="btn btn-outline-primary btn-sm mt-3 w-100">Go to dashboard</a>
            </div>
        </div>
    </div>
</div>
