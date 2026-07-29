<?php
require_once 'config.php';

if (!is_admin_logged_in()) {
    header("Location: login.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_name = sanitize($_POST['event_name'] ?? '');
    $category = sanitize($_POST['category'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $event_date = sanitize($_POST['event_date'] ?? '');
    $event_time = sanitize($_POST['event_time'] ?? '');
    $venue = sanitize($_POST['venue'] ?? '');
    $fee = floatval($_POST['fee'] ?? 0);
    $available_seats = intval($_POST['available_seats'] ?? 100);

    // Image Upload
    $image_name = 'default_event.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $image_name = 'event_' . time() . '_' . rand(100,999) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/uploads/' . $image_name);
        }
    }

    if (!empty($event_name) && !empty($category) && !empty($event_date) && !empty($venue)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO events (event_name, category, description, event_date, event_time, venue, fee, available_seats, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$event_name, $category, $description, $event_date, $event_time, $venue, $fee, $available_seats, $image_name]);

            set_flash_message('success', 'New corporate event created successfully!');
            header("Location: dashboard.php");
            exit();
        } catch (PDOException $e) {
            $error = "Error adding event: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}

$page_title = "Add New Event | Royal Event Admin";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="py-5" style="margin-top: 80px;">
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-glass p-4 p-md-5 border-gold rounded-4">
                    <div class="d-flex justify-content-between align-items-center border-bottom border-gold pb-3 mb-4">
                        <h2 class="h3 text-white mb-0"><i class="fas fa-calendar-plus text-gold me-2"></i> Add New Corporate Event</h2>
                        <a href="dashboard.php" class="btn btn-outline-gold btn-sm"><i class="fas fa-arrow-left me-1"></i> Back</a>
                    </div>

                    <?php if (!empty($error)): ?>
                    <div class="alert alert-danger bg-glass border-danger text-white mb-4"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form action="add_event.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Event Name *</label>
                            <input type="text" name="event_name" class="form-control form-control-royal" required placeholder="e.g. NextGen Quantum Computing Summit">
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Category *</label>
                                <select name="category" class="form-select form-select-royal" required>
                                    <option value="Technology">Technology</option>
                                    <option value="Artificial Intelligence">Artificial Intelligence</option>
                                    <option value="Web Development">Web Development</option>
                                    <option value="Hackathon">Hackathon</option>
                                    <option value="Entrepreneurship">Entrepreneurship</option>
                                    <option value="Exhibition">Exhibition</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Registration Fee ($) *</label>
                                <input type="number" step="0.01" name="fee" class="form-control form-control-royal" value="500.00" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Event Description *</label>
                            <textarea name="description" rows="4" class="form-control form-control-royal" required placeholder="Comprehensive event summary and itinerary..."></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Event Date *</label>
                                <input type="date" name="event_date" class="form-control form-control-royal" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Event Time *</label>
                                <input type="time" name="event_time" class="form-control form-control-royal" value="09:00" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Available Seats *</label>
                                <input type="number" name="available_seats" class="form-control form-control-royal" value="100" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Venue Location *</label>
                            <input type="text" name="venue" class="form-control form-control-royal" required placeholder="e.g. Royal Convention Center Hall A">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Event Cover Image</label>
                            <input type="file" name="image" class="form-control form-control-royal" accept="image/*">
                        </div>

                        <button type="submit" class="btn btn-gold btn-lg w-100">
                            <i class="fas fa-check me-1"></i> Save & Publish Event
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
