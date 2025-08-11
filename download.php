<?php
// Start session
session_start();

// Include database configuration
require_once 'includes/config.php';

// Get repository ID from URL parameter
$repo_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// If no ID provided, redirect to repositories page
if ($repo_id === 0) {
    header("Location: repositories.php");
    exit();
}

// Check if user is logged in
$logged_in = isset($_SESSION['user_id']);
$user_id = $logged_in ? $_SESSION['user_id'] : 0;
$user_role = $_SESSION['role'] ?? '';

// Check if the user is an admin
$is_admin = ($user_role === 'admin');

// Function to get repository with file information
function get_repository_with_file($repo_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT r.*, rf.file_path, rf.original_filename, rf.file_type 
                              FROM repositories r 
                              LEFT JOIN repository_files rf ON r.repository_id = rf.repository_id AND rf.is_primary = 1 
                              WHERE r.repository_id = ?");
        $stmt->execute([$repo_id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Repository retrieval error: " . $e->getMessage());
        return false;
    }
}

// Function to create a download request
function create_download_request($user_id, $repo_id, $status = 'pending') {
    global $pdo;
    
    try {
        // Check if a request already exists
        $check_stmt = $pdo->prepare("SELECT * FROM download_requests WHERE user_id = ? AND repository_id = ? AND status = 'pending'");
        $check_stmt->execute([$user_id, $repo_id]);
        
        if ($check_stmt->rowCount() > 0) {
            // Request already exists
            return ['success' => false, 'message' => 'You already have a pending download request for this research.'];
        }
        
        // Create new request
        $stmt = $pdo->prepare("INSERT INTO download_requests (user_id, repository_id, status, requested_at) 
                              VALUES (?, ?, ?, NOW())");
        $stmt->execute([$user_id, $repo_id, $status]);
        
        return ['success' => true, 'message' => 'Download request submitted successfully. Please wait for admin approval.'];
    } catch (PDOException $e) {
        error_log("Download request creation error: " . $e->getMessage());
        return ['success' => false, 'message' => 'An error occurred while processing your request.'];
    }
}

// Function to check if a download request is approved
function is_download_approved($user_id, $repo_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM download_requests 
                              WHERE user_id = ? AND repository_id = ? AND status = 'approved'");
        $stmt->execute([$user_id, $repo_id]);
        
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        error_log("Download approval check error: " . $e->getMessage());
        return false;
    }
}

// Function to increment download count
function increment_download_count($repo_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE repositories SET downloads = downloads + 1 WHERE repository_id = ?");
        $stmt->execute([$repo_id]);
        return true;
    } catch (PDOException $e) {
        error_log("Download count update error: " . $e->getMessage());
        return false;
    }
}

// Get repository information
$repository = get_repository_with_file($repo_id);

// If repository doesn't exist, redirect to repositories page
if (!$repository) {
    header("Location: repositories.php");
    exit();
}

// Check if the table exists, if not create it
try {
    $tableCheck = $pdo->query("SHOW TABLES LIKE 'download_requests'");
    if ($tableCheck->rowCount() == 0) {
        // Table doesn't exist, create it
        $pdo->exec("CREATE TABLE `download_requests` (
            `request_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `user_id` INT UNSIGNED NOT NULL,
            `repository_id` INT UNSIGNED NOT NULL,
            `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
            `requested_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `processed_at` TIMESTAMP NULL DEFAULT NULL,
            `processed_by` INT UNSIGNED DEFAULT NULL,
            PRIMARY KEY (`request_id`),
            FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
            FOREIGN KEY (`repository_id`) REFERENCES `repositories` (`repository_id`) ON DELETE CASCADE,
            FOREIGN KEY (`processed_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }
} catch (PDOException $e) {
    error_log("Table check/creation error: " . $e->getMessage());
}

// Process download request
if ($logged_in) {
    // If user is admin, allow direct download
    if ($is_admin) {
        // Increment download count
        increment_download_count($repo_id);
        
        // Log activity
        log_activity($user_id, 'download', 'repository', $repo_id, 'Admin downloaded research paper');
        
        // Redirect to file (in a real app, this would serve the actual file)
        // For demo purposes, we'll just redirect back to the repository page with a success message
        $_SESSION['flash_message'] = "Download started successfully.";
        $_SESSION['flash_type'] = "success";
        header("Location: repository-details.php?id={$repo_id}");
        exit();
    } else {
        // Check if download is already approved
        if (is_download_approved($user_id, $repo_id)) {
            // Increment download count
            increment_download_count($repo_id);
            
            // Log activity
            log_activity($user_id, 'download', 'repository', $repo_id, 'User downloaded research paper');
            
            // Redirect to file (in a real app, this would serve the actual file)
            // For demo purposes, we'll just redirect back to the repository page with a success message
            $_SESSION['flash_message'] = "Download started successfully.";
            $_SESSION['flash_type'] = "success";
            header("Location: repository-details.php?id={$repo_id}");
            exit();
        } else {
            // Create a download request
            $result = create_download_request($user_id, $repo_id);
            
            // Set flash message
            $_SESSION['flash_message'] = $result['message'];
            $_SESSION['flash_type'] = $result['success'] ? "info" : "danger";
            
            // Redirect back to repository page
            header("Location: repository-details.php?id={$repo_id}");
            exit();
        }
    }
} else {
    // User is not logged in, redirect to login page
    $_SESSION['flash_message'] = "Please log in to download research papers.";
    $_SESSION['flash_type'] = "warning";
    header("Location: login.php");
    exit();
}