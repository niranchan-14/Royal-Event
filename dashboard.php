<?php
require_once 'config.php';

if (!is_admin_logged_in()) {
    header("Location: login.php");
    exit();
}

// Fetch Metrics & Recent Registrations
try {
    $total_events = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
    $total_participants = $pdo->query("SELECT COUNT(*) FROM participants")->fetchColumn();
    $total_revenue = $pdo->query("SELECT SUM(e.fee) FROM participants p JOIN events e ON p.event_id = e.id")->fetchColumn() ?: 0;

    $recent_stmt = $pdo->query("
        SELECT p.*, e.event_name 
        FROM participants p 
        JOIN events e ON p.event_id = e.id 
        ORDER BY p.registration_date DESC LIMIT 5
    ");
    $recent_participants = $recent_stmt->fetchAll();
} catch (PDOException $e) {
    $total_events = 0;
    $total_participants = 0;
    $total_revenue = 0;
    $recent_participants = [];
}

$page_title = "Admin Dashboard | Royal Event";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="py-5" style="margin-top: 80px;">
    <div class="container py-3">
        <!-- Dashboard Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <span class="badge bg-glass border-gold text-gold px-3 py-2 rounded-pill mb-2">System Control Center</span>
                <h1 class="display-5 fw-bold text-white mb-0">Executive <span class="text-gradient-gold">Dashboard</span></h1>
            </div>
            <div class="d-flex gap-2 mt-3 mt-md-0">
                <a href="add_event.php" class="btn btn-gold">
                    <i class="fas fa-plus-circle me-1"></i> Add New Event
                </a>
                <a href="participants.php" class="btn btn-outline-gold">
                    <i class="fas fa-users me-1"></i> Manage Attendees
                </a>
            </div>
        </div>

        <!-- Metric KPI Cards -->
        <div class="row g-4 mb-5">
            <div class="col-lg-4 col-md-6">
                <div class="bg-glass p-4 border-gold rounded-4 text-center">
                    <div class="d-inline-flex p-3 bg-primary bg-opacity-20 border border-primary rounded-circle mb-3 text-primary">
                        <i class="fas fa-calendar-alt fa-2x"></i>
                    </div>
                    <h3 class="h1 text-gradient-gold fw-bold mb-1"><?php echo number_format($total_events); ?></h3>
                    <span class="text-muted fw-semibold">Total Active Events</span>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="bg-glass p-4 border-gold rounded-4 text-center">
                    <div class="d-inline-flex p-3 bg-success bg-opacity-20 border border-success rounded-circle mb-3 text-success">
                        <i class="fas fa-user-check fa-2x"></i>
                    </div>
                    <h3 class="h1 text-gradient-gold fw-bold mb-1"><?php echo number_format($total_participants); ?></h3>
                    <span class="text-muted fw-semibold">Total Registered Delegates</span>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="bg-glass p-4 border-gold rounded-4 text-center">
                    <div class="d-inline-flex p-3 bg-warning bg-opacity-20 border border-warning rounded-circle mb-3 text-warning">
                        <i class="fas fa-dollar-sign fa-2x"></i>
                    </div>
                    <h3 class="h1 text-gradient-gold fw-bold mb-1">₹<?php echo number_format($total_revenue, 2); ?></h3>
                    <span class="text-muted fw-semibold">Total Pass Registrations Value</span>
                </div>
            </div>
        </div>

        <!-- Recent Registrations Table -->
        <div class="bg-glass p-4 border-gold rounded-4 mb-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="h4 text-white mb-0"><i class="fas fa-clock text-gold me-2"></i> Recent Registrations</h3>
                <a href="participants.php" class="btn btn-outline-gold btn-sm">View All Participants</a>
            </div>

            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0" style="background: transparent;">
                    <thead>
                        <tr class="border-gold text-gold">
                            <th>Reg ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Event Name</th>
                            <th>Date Registered</th>
                            <th>Pass Ticket</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_participants)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No participant registrations recorded yet.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($recent_participants as $part): ?>
                            <tr>
                                <td><span class="badge bg-gold text-dark fw-bold"><?php echo sanitize($part['registration_id']); ?></span></td>
                                <td class="fw-bold text-white"><?php echo sanitize($part['fullname']); ?></td>
                                <td><?php echo sanitize($part['email']); ?></td>
                                <td><span class="badge bg-secondary"><?php echo sanitize($part['event_name']); ?></span></td>
                                <td class="small text-muted"><?php echo date('M d, Y h:i A', strtotime($part['registration_date'])); ?></td>
                                <td>
                                    <a href="success.php?reg_id=<?php echo urlencode($part['registration_id']); ?>" target="_blank" class="btn btn-gold btn-sm p-1 px-2">
                                        <i class="fas fa-qrcode"></i> View Pass
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
