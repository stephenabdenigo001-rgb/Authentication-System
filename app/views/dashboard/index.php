<?php require '../app/views/layouts/header.php'; ?>

<div class="container py-4">
    <div class="row">
        <!-- 1. LEFT SIDEBAR NAVIGATION -->
        <div class="col-md-4 col-lg-3 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <!-- User Profile Avatar & Header -->
                    <div class="text-center mb-4 pb-2 border-bottom">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 65px; height: 65px; font-size: 1.8rem; font-weight: bold;">
                            <?= strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                        </div>
                        <h5 class="fw-bold mb-1 text-dark text-truncate"><?= htmlspecialchars($_SESSION['user_name']); ?></h5>
                        <p class="text-muted small">Standard Account</p>
                    </div>
                    
                    <!-- Dashboard Navigation Tabs -->
                    <div class="nav flex-column nav-pills" id="dashboardTabs" role="tablist" aria-orientation="vertical">
                        <button class="nav-link active text-start mb-2 py-2.5 px-3" id="page-overview-tab" data-bs-toggle="pill" data-bs-target="#page-overview" type="button" role="tab">
                            🏠 Home Overview
                        </button>
                        <button class="nav-link text-start mb-2 py-2.5 px-3" id="page-profile-tab" data-bs-toggle="pill" data-bs-target="#page-profile" type="button" role="tab">
                            👤 My Profile
                        </button>
                        <button class="nav-link text-start mb-4 py-2.5 px-3" id="page-security-tab" data-bs-toggle="pill" data-bs-target="#page-security" type="button" role="tab">
                            ⚙️ Account Settings
                        </button>
                    </div>

                    <!-- Sign Out Button -->
                    <a href="<?= BASE_URL; ?>logout" class="btn btn-outline-danger w-100 py-2 fw-medium">
                        Log Out
                    </a>
                </div>
            </div>
        </div>

        <!-- 2. RIGHT MAIN CONTENT AREA -->
        <div class="col-md-8 col-lg-9">
            <div class="tab-content" id="dashboardTabsContent">
                
                <!-- TAB 1: HOME OVERVIEW -->
                <div class="tab-pane fade show active" id="page-overview" role="tabpanel">
                    <div class="card shadow-sm border-0 p-4 mb-4 bg-white">
                        <h2 class="fw-bold text-dark mb-1">Hello, <?= htmlspecialchars($_SESSION['user_name']); ?>!</h2>
                        <p class="text-muted">Welcome back to your personalized home panel.</p>
                        <hr class="text-muted opacity-25">
                        
                        <!-- Quick Metric Cards -->
                        <div class="row g-3 mt-1">
                            <div class="col-sm-6">
                                <div class="p-3 bg-light rounded border border-light shadow-sm">
                                    <span class="text-muted small fw-bold text-uppercase">Account Security</span>
                                    <h4 class="fw-bold text-success mt-1">Protected</h4>
                                    <p class="text-xs text-muted mb-0">Your login session is fully secured.</p>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 bg-light rounded border border-light shadow-sm">
                                    <span class="text-muted small fw-bold text-uppercase">Verified Email</span>
                                    <h4 class="fw-bold text-primary mt-1">Confirmed</h4>
                                    <p class="text-xs text-muted mb-0">You have access to all system features.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity Card Widget -->
                    <div class="card shadow-sm border-0 p-4">
                        <h5 class="fw-bold text-dark mb-3">Recent Activity Logs</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Action Description</th>
                                        <th>Date & Time</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Successful Login Session</td>
                                        <td class="text-muted small"><?= date('Y-m-d H:i'); ?></td>
                                        <td><span class="badge bg-success-subtle text-success px-2.5 py-1.5 rounded-pill">Success</span></td>
                                    </tr>
                                    <tr>
                                        <td>Account Security Verification</td>
                                        <td class="text-muted small"><?= date('Y-m-d', strtotime('-1 day')); ?></td>
                                        <td><span class="badge bg-success-subtle text-success px-2.5 py-1.5 rounded-pill">Verified</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: MY PROFILE -->
                <div class="tab-pane fade" id="page-profile" role="tabpanel">
                    <div class="card shadow-sm border-0 p-4">
                        <h3 class="fw-bold text-dark mb-1">My Profile Details</h3>
                        <p class="text-muted">Manage your primary account identity parameters.</p>
                        <hr class="text-muted opacity-25">
                        
                        <form class="row g-3 mt-1" onsubmit="event.preventDefault(); alert('Profile update simulation successful!');">
                            <div class="col-md-6">
                                <label class="form-label font-weight-medium">Full Name</label>
                                <input type="text" class="form-control py-2" value="<?= htmlspecialchars($_SESSION['user_name']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label font-weight-medium">Membership Class</label>
                                <input type="text" class="form-control py-2" value="Verified User" disabled>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary px-4 shadow-sm">Save Profiles</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- TAB 3: ACCOUNT SETTINGS -->
                <div class="tab-pane fade" id="page-security" role="tabpanel">
                    <div class="card shadow-sm border-0 p-4">
                        <h3 class="fw-bold text-dark mb-1">Account & Preferences</h3>
                        <p class="text-muted">Manage system preferences and localized notifications configurations.</p>
                        <hr class="text-muted opacity-25">
                        
                        <div class="mt-3 space-y-3">
                            <div class="form-check form-switch p-3 bg-light rounded border mb-2">
                                <input class="form-check-input ms-0 me-3 float-start" type="checkbox" id="notifyEmail" checked>
                                <label class="form-check-label d-block fw-bold text-dark" for="notifyEmail">Email Communications</label>
                                <span class="text-muted small">Receive security warnings and account logs via email.</span>
                            </div>
                            <div class="form-check form-switch p-3 bg-light rounded border">
                                <input class="form-check-input ms-0 me-3 float-start" type="checkbox" id="stayLogged" checked disabled>
                                <label class="form-check-label d-block fw-bold text-dark" for="stayLogged">Persistent Devices Engine</label>
                                <span class="text-muted small">Your active authorization state is safely tracked on this device.</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php require '../app/views/layouts/footer.php'; ?>