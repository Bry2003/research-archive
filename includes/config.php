<?php
/**
 * Database Configuration File
 * 
 * This file contains the database connection settings and other configuration
 * parameters for the IntelHub Research Repository System.
 */

// Database connection parameters
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); // Default XAMPP password is empty
define('DB_NAME', 'intelhub_db');

// Attempt to connect to MySQL database
try {
    $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // Set character set to UTF-8
    $pdo->exec("SET NAMES utf8mb4");
} catch(PDOException $e) {
    // If there is an error with the connection, stop the script and display the error
    die("ERROR: Could not connect to the database. " . $e->getMessage());
}

// Application settings
define('SITE_NAME', 'IntelHub');
define('SITE_URL', 'http://localhost/pupbinanrepositoriesweb');
define('UPLOAD_DIR', $_SERVER['DOCUMENT_ROOT'] . '/pupbinanrepositoriesweb/uploads/');
define('MAX_FILE_SIZE', 10485760); // 10MB in bytes

// Session settings - must be set before session_start()

// Error reporting settings
ini_set('display_errors', 0); // Set to 1 during development, 0 in production
ini_set('display_startup_errors', 0); // Set to 1 during development, 0 in production
error_reporting(E_ALL); // Report all PHP errors

// Time zone setting
date_default_timezone_set('Asia/Manila'); // Set the default timezone for Philippines

// Function to sanitize user input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Function to generate a random token
function generate_token($length = 32) {
    return bin2hex(random_bytes($length));
}

// Function to check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Function to check user role
function has_role($role) {
    if (!is_logged_in()) {
        return false;
    }
    return $_SESSION['role'] === $role;
}

// Function to redirect with a message
function redirect_with_message($url, $message, $type = 'success') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
    header("Location: $url");
    exit;
}

// Function to display flash messages
function display_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'success';
        
        echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>";
        echo $message;
        echo "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>";
        echo "</div>";
        
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
    }
}

// Function to log user activity
function log_activity($user_id, $action, $entity_type, $entity_id, $description = '') {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, entity_type, entity_id, description, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $user_id,
            $action,
            $entity_type,
            $entity_id,
            $description,
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
        return true;
    } catch (PDOException $e) {
        // Log the error but don't stop execution
        error_log("Activity logging error: " . $e->getMessage());
        return false;
    }
}

// Function to create a notification
function create_notification($user_id, $type, $message, $link = '') {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO notifications (user_id, type, message, link) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $type, $message, $link]);
        return true;
    } catch (PDOException $e) {
        // Log the error but don't stop execution
        error_log("Notification creation error: " . $e->getMessage());
        return false;
    }
}

// Function to get a system setting
function get_setting($key, $default = null) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        
        return $result ? $result['setting_value'] : $default;
    } catch (PDOException $e) {
        // Log the error and return default
        error_log("Setting retrieval error: " . $e->getMessage());
        return $default;
    }
}

// Function to update a system setting
function update_setting($key, $value) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
        $stmt->execute([$value, $key]);
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        // Log the error
        error_log("Setting update error: " . $e->getMessage());
        return false;
    }
}

// Function to format date
function format_date($date, $format = 'F j, Y') {
    return date($format, strtotime($date));
}

// Function to truncate text
function truncate_text($text, $length = 100, $append = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    
    $text = substr($text, 0, $length);
    $text = substr($text, 0, strrpos($text, ' '));
    
    return $text . $append;
}

// Function to get user information
function get_user($user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("User retrieval error: " . $e->getMessage());
        return false;
    }
}

// Function to get repository information
function get_repository($repository_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT r.*, c.name as category_name, u.name as user_name 
                              FROM repositories r 
                              LEFT JOIN categories c ON r.category_id = c.category_id 
                              LEFT JOIN users u ON r.user_id = u.user_id 
                              WHERE r.repository_id = ?");
        $stmt->execute([$repository_id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Repository retrieval error: " . $e->getMessage());
        return false;
    }
}

// Function to increment repository views
function increment_repository_views($repository_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE repositories SET views = views + 1 WHERE repository_id = ?");
        $stmt->execute([$repository_id]);
        return true;
    } catch (PDOException $e) {
        error_log("View increment error: " . $e->getMessage());
        return false;
    }
}

// Function to increment repository downloads
function increment_repository_downloads($repository_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE repositories SET downloads = downloads + 1 WHERE repository_id = ?");
        $stmt->execute([$repository_id]);
        return true;
    } catch (PDOException $e) {
        error_log("Download increment error: " . $e->getMessage());
        return false;
    }
}

// Function to check if a repository is favorited by a user
function is_repository_favorited($repository_id, $user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM favorites WHERE repository_id = ? AND user_id = ?");
        $stmt->execute([$repository_id, $user_id]);
        return (int)$stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        error_log("Favorite check error: " . $e->getMessage());
        return false;
    }
}

// Function to get repository rating
function get_repository_rating($repository_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT AVG(rating) as average, COUNT(*) as count FROM ratings WHERE repository_id = ?");
        $stmt->execute([$repository_id]);
        $result = $stmt->fetch();
        
        return [
            'average' => round($result['average'] ?? 0, 1),
            'count' => (int)$result['count']
        ];
    } catch (PDOException $e) {
        error_log("Rating retrieval error: " . $e->getMessage());
        return ['average' => 0, 'count' => 0];
    }
}

// Function to get repository tags
function get_repository_tags($repository_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT t.* FROM tags t 
                              JOIN repository_tags rt ON t.tag_id = rt.tag_id 
                              WHERE rt.repository_id = ?");
        $stmt->execute([$repository_id]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Tags retrieval error: " . $e->getMessage());
        return [];
    }
}

// Function to get repository files
function get_repository_files($repository_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM repository_files WHERE repository_id = ? ORDER BY is_primary DESC");
        $stmt->execute([$repository_id]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Files retrieval error: " . $e->getMessage());
        return [];
    }
}

// Function to get repository comments
function get_repository_comments($repository_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT c.*, u.name, u.profile_picture 
                              FROM comments c 
                              JOIN users u ON c.user_id = u.user_id 
                              WHERE c.repository_id = ? AND c.parent_id IS NULL AND c.status = 'approved' 
                              ORDER BY c.created_at DESC");
        $stmt->execute([$repository_id]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Comments retrieval error: " . $e->getMessage());
        return [];
    }
}

// Function to get related repositories
function get_related_repositories($repository_id, $category_id, $limit = 4) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT r.*, c.name as category_name 
                              FROM repositories r 
                              LEFT JOIN categories c ON r.category_id = c.category_id 
                              WHERE r.repository_id != ? AND r.category_id = ? AND r.status = 'published' 
                              ORDER BY r.views DESC 
                              LIMIT ?");
        $stmt->execute([$repository_id, $category_id, $limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Related repositories retrieval error: " . $e->getMessage());
        return [];
    }
}

// Function to search repositories
function search_repositories($query, $filters = [], $page = 1, $per_page = 10) {
    global $pdo;
    
    try {
        $sql = "SELECT r.*, c.name as category_name, u.name as user_name 
                FROM repositories r 
                LEFT JOIN categories c ON r.category_id = c.category_id 
                LEFT JOIN users u ON r.user_id = u.user_id 
                WHERE r.status = 'published' ";
        
        $params = [];
        
        // Add search query
        if (!empty($query)) {
            $sql .= "AND (r.title LIKE ? OR r.abstract LIKE ? OR r.authors LIKE ? OR r.keywords LIKE ?) ";
            $search_term = "%$query%";
            $params[] = $search_term;
            $params[] = $search_term;
            $params[] = $search_term;
            $params[] = $search_term;
        }
        
        // Add category filter
        if (!empty($filters['category_id'])) {
            $sql .= "AND r.category_id = ? ";
            $params[] = $filters['category_id'];
        }
        
        // Add year filter
        if (!empty($filters['year'])) {
            $sql .= "AND r.publication_year = ? ";
            $params[] = $filters['year'];
        }
        
        // Add sorting
        $sort_field = $filters['sort_field'] ?? 'created_at';
        $sort_direction = $filters['sort_direction'] ?? 'DESC';
        
        $allowed_sort_fields = ['title', 'publication_year', 'views', 'downloads', 'created_at'];
        $allowed_sort_directions = ['ASC', 'DESC'];
        
        if (!in_array($sort_field, $allowed_sort_fields)) {
            $sort_field = 'created_at';
        }
        
        if (!in_array($sort_direction, $allowed_sort_directions)) {
            $sort_direction = 'DESC';
        }
        
        $sql .= "ORDER BY r.$sort_field $sort_direction ";
        
        // Add pagination
        $offset = ($page - 1) * $per_page;
        $sql .= "LIMIT ? OFFSET ?";
        $params[] = $per_page;
        $params[] = $offset;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $repositories = $stmt->fetchAll();
        
        // Get total count for pagination
        $count_sql = str_replace('r.*, c.name as category_name, u.name as user_name', 'COUNT(*) as total', $sql);
        $count_sql = preg_replace('/LIMIT\s+\?\s+OFFSET\s+\?/i', '', $count_sql);
        
        $count_stmt = $pdo->prepare($count_sql);
        array_pop($params); // Remove offset
        array_pop($params); // Remove limit
        $count_stmt->execute($params);
        $total = $count_stmt->fetchColumn();
        
        return [
            'repositories' => $repositories,
            'total' => $total,
            'pages' => ceil($total / $per_page),
            'current_page' => $page
        ];
    } catch (PDOException $e) {
        error_log("Repository search error: " . $e->getMessage());
        return [
            'repositories' => [],
            'total' => 0,
            'pages' => 0,
            'current_page' => $page
        ];
    }
}

// Function to get user repositories
function get_user_repositories($user_id, $status = null, $page = 1, $per_page = 10) {
    global $pdo;
    
    try {
        $sql = "SELECT r.*, c.name as category_name 
                FROM repositories r 
                LEFT JOIN categories c ON r.category_id = c.category_id 
                WHERE r.user_id = ? ";
        
        $params = [$user_id];
        
        if ($status !== null) {
            $sql .= "AND r.status = ? ";
            $params[] = $status;
        }
        
        $sql .= "ORDER BY r.created_at DESC ";
        
        // Add pagination
        $offset = ($page - 1) * $per_page;
        $sql .= "LIMIT ? OFFSET ?";
        $params[] = $per_page;
        $params[] = $offset;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $repositories = $stmt->fetchAll();
        
        // Get total count for pagination
        $count_sql = str_replace('r.*, c.name as category_name', 'COUNT(*) as total', $sql);
        $count_sql = preg_replace('/LIMIT\s+\?\s+OFFSET\s+\?/i', '', $count_sql);
        
        $count_stmt = $pdo->prepare($count_sql);
        array_pop($params); // Remove offset
        array_pop($params); // Remove limit
        $count_stmt->execute($params);
        $total = $count_stmt->fetchColumn();
        
        return [
            'repositories' => $repositories,
            'total' => $total,
            'pages' => ceil($total / $per_page),
            'current_page' => $page
        ];
    } catch (PDOException $e) {
        error_log("User repositories retrieval error: " . $e->getMessage());
        return [
            'repositories' => [],
            'total' => 0,
            'pages' => 0,
            'current_page' => $page
        ];
    }
}

// Function to get user statistics
function get_user_statistics($user_id) {
    global $pdo;
    
    try {
        // Get total repositories
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM repositories WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $total_repositories = $stmt->fetchColumn();
        
        // Get published repositories
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM repositories WHERE user_id = ? AND status = 'published'");
        $stmt->execute([$user_id]);
        $published_repositories = $stmt->fetchColumn();
        
        // Get total views
        $stmt = $pdo->prepare("SELECT SUM(views) FROM repositories WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $total_views = $stmt->fetchColumn() ?: 0;
        
        // Get total downloads
        $stmt = $pdo->prepare("SELECT SUM(downloads) FROM repositories WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $total_downloads = $stmt->fetchColumn() ?: 0;
        
        return [
            'total_repositories' => $total_repositories,
            'published_repositories' => $published_repositories,
            'total_views' => $total_views,
            'total_downloads' => $total_downloads
        ];
    } catch (PDOException $e) {
        error_log("User statistics retrieval error: " . $e->getMessage());
        return [
            'total_repositories' => 0,
            'published_repositories' => 0,
            'total_views' => 0,
            'total_downloads' => 0
        ];
    }
}

// Function to get all categories
function get_all_categories() {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM categories ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Categories retrieval error: " . $e->getMessage());
        return [];
    }
}

// Function to get all tags
function get_all_tags() {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM tags ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Tags retrieval error: " . $e->getMessage());
        return [];
    }
}

// Function to get user notifications
function get_user_notifications($user_id, $limit = 10, $unread_only = false) {
    global $pdo;
    
    try {
        $sql = "SELECT * FROM notifications WHERE user_id = ? ";
        
        if ($unread_only) {
            $sql .= "AND is_read = 0 ";
        }
        
        $sql .= "ORDER BY created_at DESC LIMIT ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Notifications retrieval error: " . $e->getMessage());
        return [];
    }
}

// Function to mark notification as read
function mark_notification_as_read($notification_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE notification_id = ?");
        $stmt->execute([$notification_id]);
        return true;
    } catch (PDOException $e) {
        error_log("Notification update error: " . $e->getMessage());
        return false;
    }
}

// Function to get unread notification count
function get_unread_notification_count($user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$user_id]);
        return (int)$stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Notification count error: " . $e->getMessage());
        return 0;
    }
}

// Function to get user activity logs
function get_user_activity_logs($user_id, $limit = 10) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$user_id, $limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Activity logs retrieval error: " . $e->getMessage());
        return [];
    }
}

// Function to get popular repositories
function get_popular_repositories($limit = 5) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT r.*, c.name as category_name, u.name as user_name 
                              FROM repositories r 
                              LEFT JOIN categories c ON r.category_id = c.category_id 
                              LEFT JOIN users u ON r.user_id = u.user_id 
                              WHERE r.status = 'published' 
                              ORDER BY r.views DESC 
                              LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Popular repositories retrieval error: " . $e->getMessage());
        return [];
    }
}

// Function to get recent repositories
function get_recent_repositories($limit = 5) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT r.*, c.name as category_name, u.name as user_name 
                              FROM repositories r 
                              LEFT JOIN categories c ON r.category_id = c.category_id 
                              LEFT JOIN users u ON r.user_id = u.user_id 
                              WHERE r.status = 'published' 
                              ORDER BY r.created_at DESC 
                              LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Recent repositories retrieval error: " . $e->getMessage());
        return [];
    }
}

// Function to get repository years
function get_repository_years() {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT DISTINCT publication_year FROM repositories WHERE status = 'published' ORDER BY publication_year DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        error_log("Repository years retrieval error: " . $e->getMessage());
        return [];
    }
}

// Function to get system statistics
function get_system_statistics() {
    global $pdo;
    
    try {
        // Get total repositories
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM repositories WHERE status = 'published'");
        $stmt->execute();
        $total_repositories = $stmt->fetchColumn();
        
        // Get total users
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users");
        $stmt->execute();
        $total_users = $stmt->fetchColumn();
        
        // Get total categories
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM categories");
        $stmt->execute();
        $total_categories = $stmt->fetchColumn();
        
        // Get total downloads
        $stmt = $pdo->prepare("SELECT SUM(downloads) FROM repositories");
        $stmt->execute();
        $total_downloads = $stmt->fetchColumn() ?: 0;
        
        return [
            'total_repositories' => $total_repositories,
            'total_users' => $total_users,
            'total_categories' => $total_categories,
            'total_downloads' => $total_downloads
        ];
    } catch (PDOException $e) {
        error_log("System statistics retrieval error: " . $e->getMessage());
        return [
            'total_repositories' => 0,
            'total_users' => 0,
            'total_categories' => 0,
            'total_downloads' => 0
        ];
    }
}

// Session settings and initialization
if (session_status() === PHP_SESSION_NONE) {
    // Configure session before starting it
    ini_set('session.cookie_httponly', 1); // Prevent JavaScript access to session cookie
    ini_set('session.use_only_cookies', 1); // Force the use of cookies for session
    ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS
    session_name('INTELHUB_SESSION');
    
    // Start the session after configuring it
    session_start();
}