<?php
// Start session
session_start();

// Include database configuration
require_once 'includes/config.php';

// Set content type to JSON
header('Content-Type: application/json');

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['error' => 'Unauthorized', 'count' => 0]);
    exit();
}

try {
    // Check if the download_requests table exists
    $tableExists = false;
    $tables = $pdo->query("SHOW TABLES LIKE 'download_requests'");
    if ($tables->rowCount() > 0) {
        $tableExists = true;
    }
    
    // If table doesn't exist, create it
    if (!$tableExists) {
        $pdo->exec("CREATE TABLE IF NOT EXISTS download_requests (
            request_id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            repository_id INT NOT NULL,
            requested_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
            processed_at DATETIME NULL,
            processed_by INT NULL,
            INDEX (user_id),
            INDEX (repository_id),
            INDEX (status)
        )");
    }
    
    // Get count of pending download requests
    $stmt = $pdo->query("SELECT COUNT(*) FROM download_requests WHERE status = 'pending'");
    $count = $stmt->fetchColumn();
    
    // Return the count as JSON
    echo json_encode(['success' => true, 'count' => (int)$count]);
} catch (PDOException $e) {
    // Return error message
    echo json_encode(['error' => $e->getMessage(), 'count' => 0]);
}