<?php
require_once 'config.php';

$page_title = "Events Catalogue | Royal Event Management";
include 'includes/header.php';
include 'includes/navbar.php';

// Fetch all events from DB
try {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY event_date ASC");
    $events = $stmt->fetchAll();
} catch (PDOException $e) {
    $events = [];
}
?>

<section class="py-5" style="margin-top: 80px;">
    <div class="container py-3">
        <!-- Header -->
        <div class="text-center mb-5">
            <span class="badge bg-glass border-gold text-gold px-3 py-2 rounded-pill mb-2">Corporate & Tech Forums</span>
            <h1 class="display-4 fw-bold text-white mb-3">Explore <span class="text-gradient-gold">Upcoming Events</span></h1>
            <p class="text-muted mx-auto" style="max-width: 650px;">
                Filter by interest or search by venue to select the ideal corporate convention, AI summit, developer workshop, or hackathon.
            </p>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-glass p-4 mb-5 border-gold">
            <div class="row g-3 align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-gold event-filter-btn active" data-category="all">All Events</button>
                        <button type="button" class="btn btn-outline-gold event-filter-btn" data-category="Technology">Tech Conference</button>
                        <button type="button" class="btn btn-outline-gold event-filter-btn" data-category="Artificial Intelligence">AI Summit</button>
                        <button type="button" class="btn btn-outline-gold event-filter-btn" data-category="Web Development">Web Workshop</button>
                        <button type="button" class="btn btn-outline-gold event-filter-btn" data-category="Hackathon">Hackathon</button>
                        <button type="button" class="btn btn-outline-gold event-filter-btn" data-category="Entrepreneurship">Startup</button>
                        <button type="button" class="btn btn-outline-gold event-filter-btn" data-category="Exhibition">Expo</button>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-gold text-gold"><i class="fas fa-search"></i></span>
                        <input type="text" id="eventSearchInput" class="form-control form-control-royal" placeholder="Search event title or venue...">
                    </div>
                </div>
            </div>
        </div>

        <!-- Events Grid -->
        <div class="row g-4" id="eventsGrid">
            <?php foreach ($events as $event): ?>
            <div class="col-lg-4 col-md-6 event-item-col" 
                 data-category="<?php echo sanitize($event['category']); ?>"
                 data-title="<?php echo sanitize($event['event_name']); ?>"
                 data-venue="<?php echo sanitize($event['venue']); ?>">
                <div class="bg-glass event-card h-100 border-gold d-flex flex-column justify-content-between">
                    <div>
                        <div class="event-card-img-wrapper">
                            <span class="category-badge"><?php echo sanitize($event['category']); ?></span>
                            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=600&q=80" alt="<?php echo sanitize($event['event_name']); ?>" class="event-card-img">
                        </div>
                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2 small text-muted">
                                <span><i class="far fa-calendar-alt text-gold me-1"></i> <?php echo date('M d, Y', strtotime($event['event_date'])); ?></span>
                                <span><i class="far fa-clock text-gold me-1"></i> <?php echo date('h:i A', strtotime($event['event_time'])); ?></span>
                            </div>
                            <h3 class="h5 fw-bold text-white mb-2"><?php echo sanitize($event['event_name']); ?></h3>
                            <p class="text-muted small mb-3"><?php echo sanitize($event['description']); ?></p>
                            <p class="small text-gold mb-3"><i class="fas fa-map-marker-alt me-1"></i> <?php echo sanitize($event['venue']); ?></p>
                        </div>
                    </div>
                    
                    <div class="p-4 pt-0">
                        <div class="d-flex justify-content-between align-items-center bg-dark p-2 px-3 rounded-3 mb-3 border-secondary">
                            <span class="small text-muted">Seats Available:</span>
                            <span class="badge bg-success"><?php echo $event['available_seats']; ?> Seats</span>
                        </div>

                        <div class="pt-3 border-top border-secondary d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted small d-block">Fee:</span>
                                <span class="h5 fw-bold text-gold mb-0">₹<?php echo number_format($event['fee'], 2); ?></span>
                            </div>
                            <a href="register.php?event_id=<?php echo $event['id']; ?>" class="btn btn-gold">
                                Register Now <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
