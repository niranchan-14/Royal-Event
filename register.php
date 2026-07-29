<?php
require_once 'config.php';

$errors = [];
$selected_event_id = isset($_GET['event_id']) ? intval($_GET['event_id']) : 0;

// Fetch active events for dropdown
try {
    $events_stmt = $pdo->query("SELECT id, event_name, fee FROM events ORDER BY event_name ASC");
    $events_list = $events_stmt->fetchAll();
} catch (PDOException $e) {
    $events_list = [];
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = sanitize($_POST['fullname'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $dob = sanitize($_POST['dob'] ?? '');
    $gender = sanitize($_POST['gender'] ?? '');
    $college = sanitize($_POST['college'] ?? '');
    $department = sanitize($_POST['department'] ?? '');
    $year = sanitize($_POST['year'] ?? '');
    $event_id = intval($_POST['event_id'] ?? 0);
    $food_preference = sanitize($_POST['food_preference'] ?? '');
    $experience_level = sanitize($_POST['experience_level'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $emergency_contact = sanitize($_POST['emergency_contact'] ?? '');
    $terms = isset($_POST['terms']);

    // Validation
    if (empty($fullname)) $errors[] = "Full Name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid Email address is required.";
    if (empty($phone)) $errors[] = "Phone Number is required.";
    if (empty($dob)) $errors[] = "Date of Birth is required.";
    if (empty($gender)) $errors[] = "Please select your Gender.";
    if (empty($college)) $errors[] = "College or Company Name is required.";
    if (empty($event_id)) $errors[] = "Please select an Event.";
    if (!$terms) $errors[] = "You must agree to the Terms and Conditions.";

    // Check duplicate registration for same email & event
    if (empty($errors)) {
        $chk_stmt = $pdo->prepare("SELECT id FROM participants WHERE email = ? AND event_id = ?");
        $chk_stmt->execute([$email, $event_id]);
        if ($chk_stmt->fetch()) {
            $errors[] = "You have already registered for this event with email: " . $email;
        }
    }

    // Photo Upload Handling
    $photo_name = 'default_user.png';
    if (empty($errors) && isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['photo']['tmp_name'];
        $file_orig = $_FILES['photo']['name'];
        $ext = strtolower(pathinfo($file_orig, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed)) {
            $photo_name = 'user_' . time() . '_' . rand(100,999) . '.' . $ext;
            $upload_dir = __DIR__ . '/uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            move_uploaded_file($file_tmp, $upload_dir . $photo_name);
        } else {
            $errors[] = "Invalid profile photo format. Allowed formats: JPG, JPEG, PNG, WEBP.";
        }
    }

    // Process Registration if no errors
    if (empty($errors)) {
        $reg_id = generate_reg_id();

        try {
            $insert_sql = "INSERT INTO participants 
            (registration_id, fullname, email, phone, dob, gender, college, department, year, event_id, food_preference, experience_level, address, emergency_contact, photo) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($insert_sql);
            $stmt->execute([
                $reg_id, $fullname, $email, $phone, $dob, $gender, 
                $college, $department, $year, $event_id, 
                $food_preference, $experience_level, $address, $emergency_contact, $photo_name
            ]);

            // Deduct available seats
            $pdo->prepare("UPDATE events SET available_seats = available_seats - 1 WHERE id = ? AND available_seats > 0")->execute([$event_id]);

            header("Location: success.php?reg_id=" . urlencode($reg_id));
            exit();
        } catch (PDOException $e) {
            $errors[] = "Database Registration Error: " . $e->getMessage();
        }
    }
}

$page_title = "Event Registration | Royal Event System";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="py-5" style="margin-top: 80px;">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="badge bg-glass border-gold text-gold px-3 py-2 rounded-pill mb-2">Delegate Pass Reservation</span>
            <h1 class="display-4 fw-bold text-white mb-2">Royal Event <span class="text-gradient-gold">Registration</span></h1>
            <p class="text-muted">Fill out the official delegate form to generate your encrypted VIP pass with QR code.</p>
        </div>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger bg-glass border-danger text-white mb-4" role="alert">
            <h5 class="h6 text-danger fw-bold"><i class="fas fa-exclamation-triangle me-2"></i> Registration Could Not Be Completed:</h5>
            <ul class="mb-0 small">
                <?php foreach ($errors as $err): ?>
                    <li><?php echo $err; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <form action="register.php" method="POST" enctype="multipart/form-data" id="royalRegistrationForm" class="bg-glass p-4 p-md-5 border-gold">
                    <!-- Section 1: Event Selection -->
                    <div class="border-bottom border-gold pb-3 mb-4">
                        <h4 class="h5 text-gold mb-1"><i class="fas fa-ticket-alt me-2"></i> 1. Select Event</h4>
                        <p class="text-muted small mb-0">Choose your targeted summit or masterclass.</p>
                    </div>

                    <div class="mb-4">
                        <label for="event_id" class="form-label">Event Selection *</label>
                        <select name="event_id" id="event_id" class="form-select form-select-royal" required>
                            <option value="">-- Choose an Event --</option>
                            <?php foreach ($events_list as $ev): ?>
                                <option value="<?php echo $ev['id']; ?>" <?php echo ($selected_event_id == $ev['id'] || (isset($_POST['event_id']) && $_POST['event_id'] == $ev['id'])) ? 'selected' : ''; ?>>
                                    <?php echo sanitize($ev['event_name']); ?> (₹<?php echo number_format($ev['fee'], 2); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Section 2: Personal Details -->
                    <div class="border-bottom border-gold pb-3 mb-4 mt-5">
                        <h4 class="h5 text-gold mb-1"><i class="fas fa-user me-2"></i> 2. Delegate Profile</h4>
                        <p class="text-muted small mb-0">Enter your personal contact details.</p>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="fullname" class="form-label">Full Name *</label>
                            <input type="text" name="fullname" id="fullname" class="form-control form-control-royal" value="<?php echo sanitize($_POST['fullname'] ?? ''); ?>" placeholder="e.g. Dr. Alexander Wright" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" name="email" id="email" class="form-control form-control-royal" value="<?php echo sanitize($_POST['email'] ?? ''); ?>" placeholder="name@company.com" required>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number *</label>
                            <input type="text" name="phone" id="phone" class="form-control form-control-royal" value="<?php echo sanitize($_POST['phone'] ?? ''); ?>" placeholder="+1 555-019-2831" required>
                        </div>
                        <div class="col-md-3">
                            <label for="dob" class="form-label">Date of Birth *</label>
                            <input type="date" name="dob" id="dob" class="form-control form-control-royal" value="<?php echo sanitize($_POST['dob'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label for="gender" class="form-label">Gender *</label>
                            <select name="gender" id="gender" class="form-select form-select-royal" required>
                                <option value="">Select</option>
                                <option value="Male" <?php echo (($_POST['gender'] ?? '') == 'Male') ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo (($_POST['gender'] ?? '') == 'Female') ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo (($_POST['gender'] ?? '') == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>

                    <!-- Section 3: Academic & Professional Info -->
                    <div class="border-bottom border-gold pb-3 mb-4 mt-5">
                        <h4 class="h5 text-gold mb-1"><i class="fas fa-graduation-cap me-2"></i> 3. Institution / Organization</h4>
                        <p class="text-muted small mb-0">Affiliation details for your delegate badge.</p>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="college" class="form-label">College or Company Name *</label>
                            <input type="text" name="college" id="college" class="form-control form-control-royal" value="<?php echo sanitize($_POST['college'] ?? ''); ?>" placeholder="e.g. Imperial Tech Institute" required>
                        </div>
                        <div class="col-md-3">
                            <label for="department" class="form-label">Department</label>
                            <input type="text" name="department" id="department" class="form-control form-control-royal" value="<?php echo sanitize($_POST['department'] ?? ''); ?>" placeholder="e.g. Computer Science">
                        </div>
                        <div class="col-md-3">
                            <label for="year" class="form-label">Year / Role</label>
                            <select name="year" id="year" class="form-select form-select-royal">
                                <option value="1st Year">1st Year</option>
                                <option value="2nd Year">2nd Year</option>
                                <option value="3rd Year">3rd Year</option>
                                <option value="Final Year">Final Year</option>
                                <option value="Corporate Executive">Corporate Executive</option>
                                <option value="Passed Out">Alumni / Graduate</option>
                            </select>
                        </div>
                    </div>

                    <!-- Section 4: Preferences & Upload -->
                    <div class="border-bottom border-gold pb-3 mb-4 mt-5">
                        <h4 class="h5 text-gold mb-1"><i class="fas fa-sliders-h me-2"></i> 4. Preferences & Verification</h4>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="food_preference" class="form-label">Food Preference</label>
                            <select name="food_preference" id="food_preference" class="form-select form-select-royal">
                                <option value="Non-Vegetarian">Non-Vegetarian</option>
                                <option value="Vegetarian">Vegetarian</option>
                                <option value="Vegan">Vegan</option>
                                <option value="Gluten-Free">Gluten-Free</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="experience_level" class="form-label">Experience Level</label>
                            <select name="experience_level" id="experience_level" class="form-select form-select-royal">
                                <option value="Beginner">Beginner</option>
                                <option value="Intermediate">Intermediate</option>
                                <option value="Advanced">Advanced / Expert</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="emergency_contact" class="form-label">Emergency Contact Phone</label>
                            <input type="text" name="emergency_contact" id="emergency_contact" class="form-control form-control-royal" value="<?php echo sanitize($_POST['emergency_contact'] ?? ''); ?>" placeholder="+1 555-019-0000">
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label">Residential / Office Address</label>
                            <textarea name="address" id="address" rows="2" class="form-control form-control-royal" placeholder="Full street address..."><?php echo sanitize($_POST['address'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="photo" class="form-label">Upload Profile Photo (For Delegate Badge)</label>
                            <input type="file" name="photo" id="photo" class="form-control form-control-royal" accept="image/*">
                        </div>
                        <div class="col-md-6 text-center text-md-start">
                            <img id="photoPreview" src="#" alt="Photo Preview" class="img-thumbnail bg-dark border-gold" style="display:none; max-height:100px;">
                        </div>
                    </div>

                    <!-- Terms & Submit -->
                    <div class="form-check mb-4">
                        <input class="form-check-input border-gold" type="checkbox" name="terms" id="terms" required>
                        <label class="form-check-label text-muted small" for="terms">
                            I accept the <a href="#" class="text-gold">Terms and Conditions</a> and authorize Royal Event to process my delegate registration.
                        </label>
                    </div>

                    <div class="text-center pt-3">
                        <button type="submit" class="btn btn-gold btn-lg px-5">
                            <i class="fas fa-check-circle me-2"></i> Submit & Generate Pass
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
