<?php require '../app/views/layouts/header.php'; ?>

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-5">
            <div class="card auth-card shadow-sm border-0">
                <div class="card-body p-5">

                    <h2 class="text-center fw-bold mb-2">Create New Password</h2>
                    <p class="text-center text-muted small mb-4">Please enter a strong password for your account recovery.</p>

                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger small"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    <?php endif; ?>

                    <!-- Form hands off the query token via hidden parameter -->
                    <form action="<?= BASE_URL ?>reset-password" method="POST">
                        <input type="hidden" name="token" value="<?= htmlspecialchars($_GET['token'] ?? ''); ?>">

                        <div class="mb-4">
                            <label class="form-label font-weight-medium">New Password</label>
                            <input 
                                type="password" 
                                name="password" 
                                autocomplete="new-password"
                                class="form-control form-control-lg" 
                                placeholder="••••••••"
                                required
                            >
                            
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm mb-3">
                            Update Password
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php require '../app/views/layouts/footer.php'; ?>