<?php
require_once 'config.php';

if (!is_admin_logged_in()) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
        $stmt->execute([$id]);
        set_flash_message('warning', 'Event #' . $id . ' has been removed.');
    } catch (PDOException $e) {
        set_flash_message('danger', 'Deletion Failed: ' . $e->getMessage());
    }
}

header("Location: dashboard.php");
exit();
?>
