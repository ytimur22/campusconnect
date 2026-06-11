<?php if (is_logged_in()) redirect('dashboard'); ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-body p-4">
                <h3 class="mb-3">Log in</h3>
                <form method="post" action="<?= url('login') ?>">
                    <input type="hidden" name="action" value="login">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Log in</button>
                </form>
                <hr>
                <p class="small text-muted mb-1">Demo account:</p>
                <p class="small mb-0"><code>yusuf@campus.edu</code> / <code>password123</code></p>
                <p class="small mt-2 mb-0">No account? <a href="<?= url('register') ?>">Sign up</a></p>
            </div>
        </div>
    </div>
</div>
