<?php if (is_logged_in()) redirect('dashboard'); ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body p-4">
                <h3 class="mb-3">Create your account</h3>
                <form method="post" action="<?= url('register') ?>">
                    <input type="hidden" name="action" value="register">
                    <div class="mb-3">
                        <label class="form-label">Full name</label>
                        <input type="text" name="full_name" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-8 mb-3">
                            <label class="form-label">Major</label>
                            <input type="text" name="major" class="form-control" placeholder="e.g. Computer Science">
                        </div>
                        <div class="col-4 mb-3">
                            <label class="form-label">Year</label>
                            <select name="year" class="form-select">
                                <?php for ($y = 1; $y <= 6; $y++): ?>
                                    <option value="<?= $y ?>"><?= $y ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" minlength="6" required>
                    </div>
                    <button class="btn btn-primary w-100">Sign up</button>
                </form>
                <p class="small mt-3 mb-0">Already have an account? <a href="<?= url('login') ?>">Log in</a></p>
            </div>
        </div>
    </div>
</div>
