<?php
require_once 'config.php';

if (!is_admin_logged_in()) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id'] ?? 0);
$error = '';

try {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$id]);
    $event = $stmt->fetch();

    if (!$event) {
        die("Event not found.");
    }
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_name = sanitize($_POST['event_name'] ?? '');
    $category = sanitize($_POST['category'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $event_date = sanitize($_POST['event_date'] ?? '');
    $event_time = sanitize($_POST['event_time'] ?? '');
    $venue = sanitize($_POST['venue'] ?? '');
    $fee = floatval($_POST['fee'] ?? 0);
    $available_seats = intval($_POST['available_seats'] ?? 100);

    if (!empty($event_name) && !empty($category) && !empty($event_date) && !empty($venue)) {
        try {
            $update_stmt = $pdo->prepare("UPDATE events SET event_name = ?, category = ?, description = ?, event_date = ?, event_time = ?, venue = ?, fee = ?, available_seats = ? WHERE id = ?");
            $update_stmt->execute([$event_name, $category, $description, $event_date, $event_time, $venue, $fee, $available_seats, $id]);

            set_flash_message('success', 'Event updated successfully!');
            header("Location: dashboard.php");
            exit();
        } catch (PDOException $e) {
            $error = "Update Error: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}

$page_title = "Edit Event | Royal Event Admin";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="py-5" style="margin-top: 80px;">
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-glass p-4 p-md-5 border-gold rounded-4">
                    <div class="d-flex justify-content-between align-items-center border-bottom border-gold pb-3 mb-4">
                        <h2 class="h3 text-white mb-0"><i class="fas fa-edit text-gold me-2"></i> Edit Event (#<?php echo $id; ?>)</h2>
                        <a href="dashboard.php" class="btn btn-outline-gold btn-sm"><i class="fas fa-arrow-left me-1"></i> Cancel</a>
                    </div>

                    <?php if (!empty($error)): ?>
                    <div class="alert alert-danger bg-glass border-danger text-white mb-4"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form action="edit_event.php?id=<?php echo $id; ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Event Name *</label>
                            <input type="text" name="event_name" class="form-control form-control-royal" value="<?php echo sanitize($event['event_name']); ?>" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Category *</label>
                                <select name="category" class="form-select form-select-royal" required>
                                    <option value="Technology" <?php echo ($event['category'] == 'Technology') ? 'selected' : ''; ?>>Technology</option>
                                    <option value="Artificial Intelligence" <?php echo ($event['category'] == 'Artificial Intelligence') ? 'selected' : ''; ?>>Artificial Intelligence</option>
                                    <option value="Web Development" <?php echo ($event['category'] == 'Web Development') ? 'selected' : ''; ?>>Web Development</option>
                                    <option value="Hackathon" <?php echo ($event['category'] == 'Hackathon') ? 'selected' : ''; ?>>Hackathon</option>
                                    <option value="Entrepreneurship" <?php echo ($event['category'] == 'Entrepreneurship') ? 'selected' : ''; ?>>Entrepreneurship</option>
                                    <option value="Exhibition" <?php echo ($event['category'] == 'Exhibition') ? 'selected' : ''; ?>>Exhibition</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Registration Fee ($) *</label>
                                <input type="number" step="0.01" name="fee" class="form-control form-control-royal" value="<?php echo $event['fee']; ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Event Description *</label>
                            <textarea name="description" rows="4" class="form-control form-control-royal" required><?php echo sanitize($event['description']); ?></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Event Date *</label>
                                <input type="date" name="event_date" class="form-control form-control-royal" value="<?php echo $event['event_date']; ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Event Time *</label>
                                <input type="time" name="event_time" class="form-control form-control-royal" value="<?php echo $event['event_time']; ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Available Seats *</label>
                                <input type="number" name="available_seats" class="form-control form-control-royal" value="<?php echo $event['available_seats']; ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Venue Location *</label>
                            <input type="text" name="venue" class="form-control form-control-royal" value="<?php echo sanitize($event['venue']); ?>" required>
                        </div>

                        <button type="submit" class="btn btn-gold btn-lg w-100">
                            <i class="fas fa-save me-1"></i> Update Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
