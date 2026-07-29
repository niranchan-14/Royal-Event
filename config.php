<?php
// Royal Event Configuration & Database Connection Handler

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Credentials
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'royal_event');

// Attempt Database Connection (MySQL PDO with fallback to SQLite for local standalone testing)
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    // Fallback SQLite Database in project root if MySQL service is inactive
    try {
        $sqlite_file = __DIR__ . '/royal_event.db';
        $pdo = new PDO("sqlite:" . $sqlite_file, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        auto_init_sqlite($pdo);
    } catch (PDOException $se) {
        die("Database Connection Error: " . $se->getMessage());
    }
}

// Function to auto-initialize SQLite table schema & seed data if fallback occurs
function auto_init_sqlite($pdo) {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS events (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            event_name TEXT NOT NULL,
            category TEXT NOT NULL,
            description TEXT NOT NULL,
            event_date TEXT NOT NULL,
            event_time TEXT NOT NULL,
            venue TEXT NOT NULL,
            fee REAL NOT NULL DEFAULT 0.00,
            available_seats INTEGER NOT NULL DEFAULT 100,
            image TEXT DEFAULT 'default_event.jpg',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS participants (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            registration_id TEXT UNIQUE NOT NULL,
            fullname TEXT NOT NULL,
            email TEXT NOT NULL,
            phone TEXT NOT NULL,
            dob TEXT NOT NULL,
            gender TEXT NOT NULL,
            college TEXT NOT NULL,
            department TEXT NOT NULL,
            year TEXT NOT NULL,
            event_id INTEGER NOT NULL,
            food_preference TEXT NOT NULL,
            experience_level TEXT NOT NULL,
            address TEXT NOT NULL,
            emergency_contact TEXT NOT NULL,
            photo TEXT DEFAULT 'default_user.png',
            registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
        );
    ");

    // Check if events seeded
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM events");
    if ($stmt->fetch()['count'] == 0) {
        $pdo->exec("
            INSERT INTO events (id, event_name, category, description, event_date, event_time, venue, fee, available_seats, image) VALUES
            (1, 'Global Tech Conference 2026', 'Technology', 'Join industry pioneers as we explore quantum computing, cloud architecture, and high-performance engineering in corporate IT.', '2026-09-15', '09:00:00', 'Royal Grand Ballroom, City Center', 1500.00, 120, 'tech_conference.jpg'),
            (2, 'NextGen AI & ML Summit', 'Artificial Intelligence', 'Delve into Large Language Models, autonomous agentic workflows, computer vision, and the future of enterprise generative AI.', '2026-09-22', '10:00:00', 'Innovation Dome, Tech Park', 2000.00, 85, 'ai_summit.jpg'),
            (3, 'Full-Stack Web Dev Workshop', 'Web Development', 'Hands-on intensive masterclass on modern frontend architectures, progressive web apps, micro-frontends, and cloud deployment.', '2026-10-05', '09:30:00', 'Royal Tech Hub Auditorium A', 800.00, 50, 'web_dev_workshop.jpg'),
            (4, 'National Corporate Hackathon', 'Hackathon', '48-hour continuous coding marathon with high-stakes prizes, mentor sessions, and direct hiring opportunities by Fortune 500 companies.', '2026-10-18', '08:00:00', 'Apex Arena & Expo Center', 500.00, 200, 'hackathon.jpg'),
            (5, 'Venture & Startup Meetup', 'Entrepreneurship', 'Network with venture capitalists, angel investors, key founders, and ecosystem leaders. Pitch your startup idea live.', '2026-11-02', '14:00:00', 'Skyline Lounge & Business Club', 1200.00, 90, 'startup_meetup.jpg'),
            (6, 'Engineering & Project Expo', 'Exhibition', 'Showcase of groundbreaking final year hardware, software, IoT, and robotics research projects before industry experts.', '2026-11-20', '10:00:00', 'Royal Exhibition Center Hall 3', 300.00, 300, 'project_expo.jpg');
        ");
    }
}

// Sanitization Helper
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Generate Unique Registration ID (e.g., REG-2026-X89B)
function generate_reg_id() {
    return 'REG-' . date('Y') . '-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 5));
}

// Admin Auth Helper
function is_admin_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Flash Message Helper
function set_flash_message($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash_message() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
?>
