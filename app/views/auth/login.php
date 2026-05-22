<?php require '../app/views/layouts/header.php'; ?>

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-5">

            <div class="card auth-card shadow-sm border-0">
                <div class="card-body p-5">

                    <h2 class="text-center fw-bold mb-4">Login</h2>

                    <!-- Session Notification Flash Alerts -->
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger text-sm py-2 mb-3">
                            <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success text-sm py-2 mb-3">
                            <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Form target matching your routing setup -->
                    <form action="<?= BASE_URL ?>login" method="POST">

                        <!-- Email Input Block -->
                        <div class="mb-3">
                            <label class="form-label font-weight-medium">Email Address</label>
                            <input 
                                type="email" 
                                name="email" 
                                autocomplete="username" 
                                class="form-control form-control-lg" 
                                placeholder="name@example.com"
                                required
                            >
                        </div>

                        <!-- Password Input Block -->
                        <div class="mb-3">
                            <label class="form-label font-weight-medium">Password</label>
                            <input 
                                type="password" 
                                name="password" 
                                autocomplete="current-password" 
                                class="form-control form-control-lg" 
                                placeholder="••••••••"
                                required
                            >
                        </div>

                        <!-- Remember Me Bootstrap Checkbox -->
                        <div class="form-check mb-4">
                            <input 
                                type="checkbox" 
                                class="form-check-input" 
                                id="remember_me" 
                                name="remember_me" 
                                value="1"
                                style="cursor: pointer;"
                            >
                            <label class="form-check-label text-muted select-none" for="remember_me" style="cursor: pointer;">
                                Remember me on this device
                            </label>
                            <a href="<?= BASE_URL ?>forgot-password" class="text-decoration-none small float-end mb-2">Forgot Password?</a>
                        </div>

                        <!-- Form Submit Trigger -->
                        <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm">
                            Login
                        </button>

                    </form>

                    <div class="text-center mt-4 pt-3 border-top text-muted">
                        Don't have an account? 
                        <a href="<?= BASE_URL ?>register" class="text-decoration-none fw-medium">Create Account</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<?php require '../app/views/layouts/footer.php'; ?>