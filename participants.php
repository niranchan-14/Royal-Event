<?php
require_once 'config.php';

if (!is_admin_logged_in()) {
    header("Location: login.php");
    exit();
}

$search = sanitize($_GET['search'] ?? '');
$event_filter = intval($_GET['event_id'] ?? 0);

// Check if CSV Export requested
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=RoyalEvent_Participants_' . date('Y-m-d') . '.csv');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Reg ID', 'Full Name', 'Email', 'Phone', 'DOB', 'Gender', 'College/Company', 'Department', 'Year', 'Event Name', 'Food Pref', 'Experience', 'Registration Date']);

    $csv_sql = "SELECT p.*, e.event_name FROM participants p JOIN events e ON p.event_id = e.id WHERE 1=1";
    $params = [];
    if (!empty($search)) {
        $csv_sql .= " AND (p.fullname LIKE ? OR p.email LIKE ? OR p.registration_id LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    if ($event_filter > 0) {
        $csv_sql .= " AND p.event_id = ?";
        $params[] = $event_filter;
    }
    $csv_sql .= " ORDER BY p.registration_date DESC";

    $stmt = $pdo->prepare($csv_sql);
    $stmt->execute($params);
    while ($row = $stmt->fetch()) {
        fputcsv($output, [
            $row['registration_id'],
            $row['fullname'],
            $row['email'],
            $row['phone'],
            $row['dob'],
            $row['gender'],
            $row['college'],
            $row['department'],
            $row['year'],
            $row['event_name'],
            $row['food_preference'],
            $row['experience_level'],
            $row['registration_date']
        ]);
    }
    fclose($output);
    exit();
}

// Fetch Events List for Dropdown
try {
    $events_list = $pdo->query("SELECT id, event_name FROM events ORDER BY event_name ASC")->fetchAll();
} catch (PDOException $e) {
    $events_list = [];
}

// Fetch Participants with filters
$sql = "SELECT p.*, e.event_name FROM participants p JOIN events e ON p.event_id = e.id WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (p.fullname LIKE ? OR p.email LIKE ? OR p.registration_id LIKE ? OR p.college LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($event_filter > 0) {
    $sql .= " AND p.event_id = ?";
    $params[] = $event_filter;
}

$sql .= " ORDER BY p.registration_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$participants = $stmt->fetchAll();

$page_title = "Participants Management | Royal Event Admin";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="py-5" style="margin-top: 80px;">
    <div class="container py-3">
        <!-- Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <span class="badge bg-glass border-gold text-gold px-3 py-2 rounded-pill mb-2">Delegate Registry</span>
                <h1 class="display-5 fw-bold text-white mb-0">Registered <span class="text-gradient-gold">Participants</span></h1>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="participants.php?export=csv&search=<?php echo urlencode($search); ?>&event_id=<?php echo $event_filter; ?>" class="btn btn-gold">
                    <i class="fas fa-file-csv me-1"></i> Export to CSV
                </a>
            </div>
        </div>

        <!-- Filter & Search Controls -->
        <div class="bg-glass p-4 border-gold rounded-4 mb-4">
            <form action="participants.php" method="GET" class="row g-3">
                <div class="col-md-6 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-gold text-gold"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control form-control-royal" value="<?php echo sanitize($search); ?>" placeholder="Search name, email, reg ID, college...">
                    </div>
                </div>

                <div class="col-md-4 col-lg-4">
                    <select name="event_id" class="form-select form-select-royal">
                        <option value="0">-- All Events --</option>
                        <?php foreach ($events_list as $ev): ?>
                            <option value="<?php echo $ev['id']; ?>" <?php echo ($event_filter == $ev['id']) ? 'selected' : ''; ?>>
                                <?php echo sanitize($ev['event_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2 col-lg-3 d-flex gap-2">
                    <button type="submit" class="btn btn-gold w-100">Filter</button>
                    <a href="participants.php" class="btn btn-outline-gold"><i class="fas fa-sync-alt"></i></a>
                </div>
            </form>
        </div>

        <!-- Participants Directory Table -->
        <div class="bg-glass p-4 border-gold rounded-4">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0" style="background: transparent;">
                    <thead>
                        <tr class="border-gold text-gold">
                            <th>Reg ID</th>
                            <th>Delegate</th>
                            <th>Email & Phone</th>
                            <th>Institution/Company</th>
                            <th>Event</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($participants)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No participants found matching criteria.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($participants as $part): ?>
                            <tr>
                                <td><span class="badge bg-gold text-dark fw-bold"><?php echo sanitize($part['registration_id']); ?></span></td>
                                <td>
                                    <div class="fw-bold text-white"><?php echo sanitize($part['fullname']); ?></div>
                                    <span class="small text-muted"><?php echo sanitize($part['gender']); ?> | <?php echo sanitize($part['year']); ?></span>
                                </td>
                                <td>
                                    <div class="small text-white"><i class="fas fa-envelope me-1 text-gold"></i> <?php echo sanitize($part['email']); ?></div>
                                    <div class="small text-muted"><i class="fas fa-phone me-1 text-gold"></i> <?php echo sanitize($part['phone']); ?></div>
                                </td>
                                <td>
                                    <div class="small text-white"><?php echo sanitize($part['college']); ?></div>
                                    <span class="small text-muted"><?php echo sanitize($part['department']); ?></span>
                                </td>
                                <td><span class="badge bg-secondary"><?php echo sanitize($part['event_name']); ?></span></td>
                                <td>
                                    <a href="success.php?reg_id=<?php echo urlencode($part['registration_id']); ?>" target="_blank" class="btn btn-gold btn-sm me-1" title="View Digital Pass">
                                        <i class="fas fa-qrcode"></i>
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
