<?php require '../app/views/layouts/header.php'; ?>

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-5">
            <div class="card auth-card shadow-sm border-0">
                <div class="card-body p-5">

                    <h2 class="text-center fw-bold mb-2">Reset Password</h2>
                    <p class="text-center text-muted small mb-4">Enter your email address and we'll generate a recovery link.</p>

                    <!-- Flash messages for notifications -->
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success small"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger small"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    <?php endif; ?>

                    <form action="<?= BASE_URL ?>forgot-password" method="POST">
                        <div class="mb-4">
                            <label class="form-label font-weight-medium">Email Address</label>
                            <input 
                                type="email" 
                                name="email" 
                                class="form-control form-control-lg" 
                                placeholder="name@example.com"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm mb-3">
                            Send Reset Link
                        </button>
                    </form>

                    <div class="text-center mt-3 text-muted small">
                        <a href="<?= BASE_URL ?>login" class="text-decoration-none fw-medium">Back to Log In</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php require '../app/views/layouts/footer.php'; ?>