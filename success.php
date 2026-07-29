<?php
require_once 'config.php';

$reg_id = sanitize($_GET['reg_id'] ?? '');

if (empty($reg_id)) {
    header("Location: events.php");
    exit();
}

// Fetch participant & event details
try {
    $stmt = $pdo->prepare("
        SELECT p.*, e.event_name, e.category, e.event_date, e.event_time, e.venue, e.fee 
        FROM participants p 
        JOIN events e ON p.event_id = e.id 
        WHERE p.registration_id = ?
    ");
    $stmt->execute([$reg_id]);
    $participant = $stmt->fetch();

    if (!$participant) {
        die("Invalid Registration Pass ID.");
    }
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

$page_title = "Registration Confirmed Pass | Royal Event";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<style>
@media print {
    .navbar-royal, .footer-royal, .no-print, #scrollTopBtn {
        display: none !important;
    }
    body {
        background: #ffffff !important;
        color: #000000 !important;
    }
    .ticket-card {
        border: 2px solid #000000 !important;
        box-shadow: none !important;
        background: #ffffff !important;
        color: #000000 !important;
    }
    .text-gold, .text-gradient-gold {
        color: #000000 !important;
        -webkit-text-fill-color: initial !important;
    }
}
</style>

<section class="py-5" style="margin-top: 80px;">
    <div class="container py-3">
        <!-- Success Alert Header -->
        <div class="text-center mb-5 no-print">
            <div class="d-inline-flex p-3 bg-success bg-opacity-20 border border-success rounded-circle text-success mb-3">
                <i class="fas fa-check-circle fa-3x"></i>
            </div>
            <h1 class="display-4 fw-bold text-white mb-2">Registration <span class="text-gradient-gold">Confirmed!</span></h1>
            <p class="text-muted">Your VIP delegate pass has been issued and stored in the Royal Event registry.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Royal Digital Pass Ticket Card -->
                <div class="ticket-card">
                    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-gold pb-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-crown text-gold fa-2x me-2"></i>
                            <div>
                                <h3 class="h4 mb-0 fw-bold text-white">ROYAL EVENT</h3>
                                <span class="text-gold small tracking-wider text-uppercase">Official Delegate Pass</span>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-gold text-dark fw-bold px-3 py-2 fs-6">CONFIRMED</span>
                        </div>
                    </div>

                    <div class="row align-items-center g-4">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <span class="text-muted small d-block">REGISTRATION PASS ID:</span>
                                <h2 class="h3 fw-bold text-gold mb-0"><?php echo sanitize($participant['registration_id']); ?></h2>
                            </div>

                            <div class="row g-3">
                                <div class="col-6">
                                    <span class="text-muted small d-block">DELEGATE NAME:</span>
                                    <strong class="text-white fs-5"><?php echo sanitize($participant['fullname']); ?></strong>
                                </div>
                                <div class="col-6">
                                    <span class="text-muted small d-block">EMAIL:</span>
                                    <span class="text-white"><?php echo sanitize($participant['email']); ?></span>
                                </div>
                                <div class="col-12">
                                    <span class="text-muted small d-block">REGISTERED EVENT:</span>
                                    <strong class="text-gold fs-5"><?php echo sanitize($participant['event_name']); ?></strong>
                                </div>
                                <div class="col-6">
                                    <span class="text-muted small d-block">DATE & TIME:</span>
                                    <span class="text-white"><?php echo date('M d, Y', strtotime($participant['event_date'])); ?> @ <?php echo date('h:i A', strtotime($participant['event_time'])); ?></span>
                                </div>
                                <div class="col-6">
                                    <span class="text-muted small d-block">VENUE:</span>
                                    <span class="text-white"><?php echo sanitize($participant['venue']); ?></span>
                                </div>
                                <div class="col-6">
                                    <span class="text-muted small d-block">AFFILIATION:</span>
                                    <span class="text-white"><?php echo sanitize($participant['college']); ?></span>
                                </div>
                                <div class="col-6">
                                    <span class="text-muted small d-block">FOOD PREFERENCE:</span>
                                    <span class="badge bg-secondary"><?php echo sanitize($participant['food_preference']); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- QR Code Graphic Placeholder -->
                        <div class="col-md-4 text-center">
                            <div class="p-3 bg-white rounded-4 border-gold shadow d-inline-block">
                                <!-- Dynamic Inline SVG QR Code Generator Mock -->
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo urlencode('ROYAL_EVENT_PASS_' . $participant['registration_id']); ?>" alt="QR Code" class="img-fluid" style="width:140px; height:140px;">
                            </div>
                            <span class="d-block text-muted small mt-2"><i class="fas fa-qrcode me-1"></i> Scan at Entry Gate</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top border-secondary text-center small text-muted">
                        <i class="fas fa-lock me-1 text-gold"></i> Encrypted Security Token: <?php echo md5($participant['registration_id']); ?>
                    </div>
                </div>

                <!-- Print & Download Actions -->
                <div class="d-flex justify-content-center gap-3 mt-4 no-print">
                    <button onclick="window.print()" class="btn btn-gold btn-lg">
                        <i class="fas fa-print me-2"></i> Print Ticket Pass
                    </button>
                    <a href="events.php" class="btn btn-outline-gold btn-lg">
                        <i class="fas fa-calendar-alt me-2"></i> Back to Events
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
