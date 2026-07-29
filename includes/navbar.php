<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Sticky Luxury Header Navbar -->
<nav class="navbar navbar-expand-lg navbar-royal fixed-top">
    <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <i class="fas fa-crown text-gold me-2"></i>
            <span class="text-white">ROYAL</span><span class="text-gold">EVENT</span>
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler border-gold text-gold" type="button" data-bs-toggle="collapse" data-bs-target="#royalNavbar" aria-controls="royalNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Nav Items -->
        <div class="collapse navbar-collapse" id="royalNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">
                        <i class="fas fa-home me-1"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>" href="about.php">
                        <i class="fas fa-info-circle me-1"></i> About
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'events.php') ? 'active' : ''; ?>" href="events.php">
                        <i class="fas fa-calendar-alt me-1"></i> Events
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'register.php') ? 'active' : ''; ?>" href="register.php">
                        <i class="fas fa-user-plus me-1"></i> Register
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>" href="contact.php">
                        <i class="fas fa-envelope me-1"></i> Contact
                    </a>
                </li>
            </ul>

            <!-- Action Buttons / Theme Toggle / Admin Link -->
            <div class="d-flex align-items-center gap-2">
                <button id="themeToggleBtn" class="btn btn-outline-gold p-2 rounded-circle me-2" title="Toggle Light/Dark Theme">
                    <i class="fas fa-sun"></i>
                </button>

                <?php if (is_admin_logged_in()): ?>
                    <a href="dashboard.php" class="btn btn-gold btn-sm">
                        <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                    </a>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-gold btn-sm">
                        <i class="fas fa-lock me-1"></i> Admin Login
                    </a>
                    <a href="register.php" class="btn btn-gold btn-sm">
                        <i class="fas fa-ticket-alt me-1"></i> Book Pass
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Flash Notification Banner -->
<?php
$flash = get_flash_message();
if ($flash):
?>
<div class="container" style="margin-top: 90px; margin-bottom: -70px;">
    <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show bg-glass border-gold text-white" role="alert">
        <i class="fas fa-bell me-2 text-gold"></i> <?php echo $flash['message']; ?>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
<?php endif; ?>
