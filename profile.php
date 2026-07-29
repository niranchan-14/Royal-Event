<?php
require_once 'config.php';

if (!is_admin_logged_in()) {
    header("Location: login.php");
    exit();
}

$page_title = "Admin Profile | Royal Event System";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="py-5" style="margin-top: 80px;">
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="bg-glass p-4 p-md-5 border-gold rounded-4 text-center">
                    <div class="d-inline-flex p-3 bg-gold bg-opacity-20 border border-gold rounded-circle mb-3 text-gold">
                        <i class="fas fa-user-shield fa-3x"></i>
                    </div>
                    <h2 class="h3 font-weight-bold text-white mb-1">System Administrator Profile</h2>
                    <span class="badge bg-gold text-dark fw-bold px-3 py-1 mb-4">Master Admin Access</span>

                    <div class="text-start bg-dark p-4 rounded-3 border-gold mb-4">
                        <div class="mb-3">
                            <span class="text-muted small d-block">USERNAME</span>
                            <strong class="text-white fs-5">admin</strong>
                        </div>
                        <div class="mb-3">
                            <span class="text-muted small d-block">ROLE</span>
                            <span class="text-gold">Executive Event Administrator</span>
                        </div>
                        <div class="mb-3">
                            <span class="text-muted small d-block">SESSION CREATED</span>
                            <span class="text-white"><?php echo date('Y-m-d H:i:s'); ?></span>
                        </div>
                        <div>
                            <span class="text-muted small d-block">SECURITY STATUS</span>
                            <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Active Encrypted Session</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-3">
                        <a href="dashboard.php" class="btn btn-gold"><i class="fas fa-tachometer-alt me-1"></i> Dashboard</a>
                        <a href="logout.php" class="btn btn-outline-danger"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
