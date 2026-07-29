<?php
require_once 'config.php';

$page_title = "Royal Event | Premium Corporate Event Management System";
include 'includes/header.php';
include 'includes/navbar.php';

// Fetch Featured Events from Database
try {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY event_date ASC LIMIT 3");
    $featured_events = $stmt->fetchAll();

    // Fetch Stats
    $total_events_count = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
    $total_participants_count = $pdo->query("SELECT COUNT(*) FROM participants")->fetchColumn();
} catch (PDOException $e) {
    $featured_events = [];
    $total_events_count = 6;
    $total_participants_count = 1500;
}
?>

<!-- Hero Banner Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="badge bg-glass border-gold text-gold px-3 py-2 rounded-pill mb-3">
                    <i class="fas fa-crown me-2"></i> World Class Event Platform
                </div>
                <h1 class="hero-title mb-4">
                    Elevate Your Corporate & Tech <span class="text-gradient-gold">Experiences</span>
                </h1>
                <p class="lead text-muted mb-4 fs-5">
                    Welcome to <strong>Royal Event</strong> — the ultimate management and registration portal for high-impact tech summits, national hackathons, corporate expos, and executive masterclasses.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="events.php" class="btn btn-gold btn-lg">
                        <i class="fas fa-compass me-2"></i> Explore Events
                    </a>
                    <a href="register.php" class="btn btn-outline-gold btn-lg">
                        <i class="fas fa-ticket-alt me-2"></i> Reserve Seat
                    </a>
                </div>

                <!-- Feature Pills -->
                <div class="d-flex gap-4 mt-5 text-muted small">
                    <div><i class="fas fa-check-circle text-gold me-2"></i> Instant QR Ticket</div>
                    <div><i class="fas fa-shield-alt text-gold me-2"></i> Guaranteed Seat</div>
                    <div><i class="fas fa-award text-gold me-2"></i> Verified Certification</div>
                </div>
            </div>

            <!-- Hero Feature Image / Interactive Card -->
            <div class="col-lg-5">
                <div class="bg-glass p-4 text-center position-relative">
                    <div class="position-absolute top-0 start-50 translate-middle badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill">
                        ★ NEXT UPCOMING EVENT
                    </div>
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=600&q=80" alt="Tech Summit" class="img-fluid rounded-4 mb-4 shadow border-gold" style="height: 240px; width: 100%; object-fit: cover;">
                    <h3 class="h4 fw-bold text-white mb-2">Global Tech Conference 2026</h3>
                    <p class="text-gold mb-3"><i class="fas fa-map-marker-alt me-1"></i> Royal Grand Ballroom, City Center</p>
                    <div class="d-flex justify-content-between align-items-center bg-dark p-3 rounded-3 mb-3 border-gold">
                        <span class="text-muted">Pass Fee: <strong class="text-gold">₹1,500.00</strong></span>
                        <span class="badge bg-success">120 Seats Left</span>
                    </div>
                    <a href="register.php?event_id=1" class="btn btn-gold w-100">
                        <i class="fas fa-bolt me-1"></i> Fast Registration
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-5 bg-glass my-5">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <i class="fas fa-calendar-check fa-2x text-gold mb-2"></i>
                    <div class="stat-number text-gradient-gold" data-target="<?php echo max($total_events_count, 150); ?>">0</div>
                    <div class="text-muted fw-semibold">Global Events</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <i class="fas fa-users fa-2x text-gold mb-2"></i>
                    <div class="stat-number text-gradient-gold" data-target="<?php echo max($total_participants_count, 25000); ?>">0</div>
                    <div class="text-muted fw-semibold">Delegates Registered</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <i class="fas fa-globe fa-2x text-gold mb-2"></i>
                    <div class="stat-number text-gradient-gold" data-target="45">0</div>
                    <div class="text-muted fw-semibold">Countries Represented</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <i class="fas fa-star fa-2x text-gold mb-2"></i>
                    <div class="stat-number text-gradient-gold" data-target="99">0</div>
                    <div class="text-muted fw-semibold">% Satisfaction Rate</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Events Grid -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="text-gold fw-bold text-uppercase tracking-wider">Curated Experiences</span>
                <h2 class="h1 font-weight-bold">Featured Corporate Events</h2>
            </div>
            <a href="events.php" class="btn btn-outline-gold">
                View All Events <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($featured_events as $event): ?>
            <div class="col-lg-4 col-md-6">
                <div class="bg-glass event-card h-100">
                    <div class="event-card-img-wrapper">
                        <span class="category-badge"><?php echo sanitize($event['category']); ?></span>
                        <img src="https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=600&q=80" alt="<?php echo sanitize($event['event_name']); ?>" class="event-card-img">
                    </div>
                    <div class="p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2 small text-muted">
                                <span><i class="far fa-calendar-alt text-gold me-1"></i> <?php echo date('M d, Y', strtotime($event['event_date'])); ?></span>
                                <span><i class="far fa-clock text-gold me-1"></i> <?php echo date('h:i A', strtotime($event['event_time'])); ?></span>
                            </div>
                            <h4 class="h5 fw-bold text-white mb-2"><?php echo sanitize($event['event_name']); ?></h4>
                            <p class="text-muted small mb-3"><?php echo sanitize(substr($event['description'], 0, 110)); ?>...</p>
                            <p class="small text-gold mb-3"><i class="fas fa-map-marker-alt me-1"></i> <?php echo sanitize($event['venue']); ?></p>
                        </div>
                        <div class="pt-3 border-top border-secondary d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted small d-block">Registration Fee</span>
                                <span class="h5 fw-bold text-gold mb-0">₹<?php echo number_format($event['fee'], 2); ?></span>
                            </div>
                            <a href="register.php?event_id=<?php echo $event['id']; ?>" class="btn btn-gold btn-sm">
                                Register <i class="fas fa-chevron-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-5 bg-glass my-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-gold fw-bold text-uppercase">The Royal Distinction</span>
            <h2 class="h1 fw-bold">Why Choose Royal Event Platform?</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="p-4 border-gold rounded-4 bg-dark h-100 text-center">
                    <i class="fas fa-qrcode fa-3x text-gold mb-3"></i>
                    <h4 class="h5 text-white">Instant QR Code Access</h4>
                    <p class="text-muted small">Receive an encrypted digital pass instantly upon registration for seamless contactless entry at venue gates.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border-gold rounded-4 bg-dark h-100 text-center">
                    <i class="fas fa-shield-alt fa-3x text-gold mb-3"></i>
                    <h4 class="h5 text-white">Enterprise Security</h4>
                    <p class="text-muted small">Your personal data, contact information, and documents are encrypted with enterprise-grade SSL protection.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border-gold rounded-4 bg-dark h-100 text-center">
                    <i class="fas fa-certificate fa-3x text-gold mb-3"></i>
                    <h4 class="h5 text-white">Verified Participation</h4>
                    <p class="text-muted small">Gain verified digital credentials and networking privileges with industry thought leaders and executives.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Image Gallery -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-gold fw-bold text-uppercase">Visual Splendor</span>
            <h2 class="h1 fw-bold">Past Corporate Moments</h2>
        </div>
        <div class="row g-3">
            <div class="col-md-4 col-6">
                <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=600&q=80" alt="Gallery 1" class="img-fluid rounded-4 shadow border-gold" style="height: 220px; width: 100%; object-fit: cover;">
            </div>
            <div class="col-md-4 col-6">
                <img src="https://images.unsplash.com/photo-1475721027785-f74eccf877e2?auto=format&fit=crop&w=600&q=80" alt="Gallery 2" class="img-fluid rounded-4 shadow border-gold" style="height: 220px; width: 100%; object-fit: cover;">
            </div>
            <div class="col-md-4 col-6">
                <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=600&q=80" alt="Gallery 3" class="img-fluid rounded-4 shadow border-gold" style="height: 220px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
