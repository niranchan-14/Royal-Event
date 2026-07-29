<?php
require_once 'config.php';

if (is_admin_logged_in()) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = sanitize($_POST['password'] ?? '');

    // Default Credentials Check (Username: admin, Password: admin123)
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = 'admin';
        set_flash_message('success', 'Welcome back, Administrator!');
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid administrator credentials. Please check username and password.";
    }
}

$page_title = "Admin Portal Login | Royal Event";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="py-5 d-flex align-items-center min-vh-100" style="margin-top: 50px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="bg-glass p-4 p-md-5 border-gold shadow-lg rounded-4 text-center">
                    <div class="d-inline-flex p-3 bg-gold bg-opacity-10 border border-gold rounded-circle mb-3">
                        <i class="fas fa-user-shield fa-2x text-gold"></i>
                    </div>
                    <h2 class="h3 font-weight-bold text-white mb-1">Administrator Portal</h2>
                    <p class="text-muted small mb-4">Secure Authentication Management Terminal</p>

                    <?php if (!empty($error)): ?>
                    <div class="alert alert-danger bg-glass border-danger text-white small text-start" role="alert">
                        <i class="fas fa-exclamation-circle me-1"></i> <?php echo $error; ?>
                    </div>
                    <?php endif; ?>

                    <form action="login.php" method="POST" class="text-start">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-gold text-gold"><i class="fas fa-user"></i></span>
                                <input type="text" name="username" id="username" class="form-control form-control-royal" value="admin" required placeholder="admin">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-gold text-gold"><i class="fas fa-key"></i></span>
                                <input type="password" name="password" id="password" class="form-control form-control-royal" value="admin123" required placeholder="admin123">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-gold btn-lg w-100 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i> Authenticate & Enter
                        </button>
                    </form>

                    <div class="p-3 bg-dark bg-opacity-50 rounded-3 border-gold text-start small">
                        <span class="text-gold fw-bold"><i class="fas fa-info-circle me-1"></i> Default Demo Credentials:</span>
                        <div class="text-muted mt-1">Username: <code>admin</code></div>
                        <div class="text-muted">Password: <code>admin123</code></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
