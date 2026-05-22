<?php require '../app/views/layouts/header.php'; ?>

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-5">

            <div class="card auth-card shadow-sm border-0">
                <div class="card-body p-5">

                    <h2 class="text-center fw-bold mb-4">Register</h2>

                    <!-- Form target explicitly hitting your controller endpoint -->
                    <form action="<?= BASE_URL ?>register" method="POST">

                        <!-- Full Name Input Block -->
                        <div class="mb-3">
                            <label class="form-label font-weight-medium">Full Name</label>
                            <input 
                                type="text" 
                                name="name" 
                                autocomplete="name"
                                class="form-control form-control-lg" 
                                placeholder="John Doe"
                                required
                            >
                        </div>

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
                        <div class="mb-4">
                            <label class="form-label font-weight-medium">Password</label>
                            <input 
                                type="password" 
                                name="password" 
                                autocomplete="new-password"
                                class="form-control form-control-lg" 
                                placeholder="••••••••"
                                required
                            >
                        </div>

                        <!-- Form Submit Trigger -->
                        <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm">
                            Register
                        </button>

                    </form>

                    <div class="text-center mt-4 pt-3 border-top text-muted">
                        Already have an account? 
                        <a href="<?= BASE_URL ?>login" class="text-decoration-none fw-medium">Log In</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<?php require '../app/views/layouts/footer.php'; ?>