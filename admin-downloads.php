<?php
// Start session
session_start();

// Include database configuration
require_once 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page
    header("Location: login.php");
    exit();
}

// Check if user is an admin
if ($_SESSION['role'] !== 'admin') {
    // Redirect to dashboard with error message
    $_SESSION['flash_message'] = "You do not have permission to access this page.";
    $_SESSION['flash_type'] = "danger";
    header("Location: dashboard.php");
    exit();
}

// Get user information from session
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'] ?? 'Admin';
$profile_picture = $_SESSION['profile_picture'] ?? 'assets/images/default-profile.png';

// Process approval/rejection actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['request_id'])) {
    $action = $_POST['action'];
    $request_id = intval($_POST['request_id']);
    
    if ($action === 'approve' || $action === 'reject') {
        try {
            // Update request status
            $status = ($action === 'approve') ? 'approved' : 'rejected';
            $stmt = $pdo->prepare("UPDATE download_requests 
                                  SET status = ?, processed_at = NOW(), processed_by = ? 
                                  WHERE request_id = ?");
            $stmt->execute([$status, $user_id, $request_id]);
            
            // Get request details for notification
            $req_stmt = $pdo->prepare("SELECT dr.user_id, r.title 
                                      FROM download_requests dr 
                                      JOIN repositories r ON dr.repository_id = r.repository_id 
                                      WHERE dr.request_id = ?");
            $req_stmt->execute([$request_id]);
            $request = $req_stmt->fetch();
            
            if ($request) {
                // Create notification for the user
                $message = ($action === 'approve') 
                    ? "Your download request for '{$request['title']}' has been approved." 
                    : "Your download request for '{$request['title']}' has been rejected.";
                
                $link = "repository-details.php?id={$request['repository_id']}";
                create_notification($request['user_id'], 'download_request', $message, $link);
                
                // Log activity
                $action_text = ($action === 'approve') ? 'approved' : 'rejected';
                log_activity($user_id, $action_text, 'download_request', $request_id, "Admin {$action_text} download request");
            }
            
            // Set success message
            $_SESSION['flash_message'] = "Download request successfully {$action}d.";
            $_SESSION['flash_type'] = "success";
        } catch (PDOException $e) {
            // Set error message
            $_SESSION['flash_message'] = "An error occurred: " . $e->getMessage();
            $_SESSION['flash_type'] = "danger";
        }
    }
    
    // Redirect to refresh the page
    header("Location: admin-downloads.php");
    exit();
}

// Get download requests with pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Filter options
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$status_clause = ($status_filter !== 'all') ? "AND dr.status = '{$status_filter}'" : "";

// Get total count for pagination
try {
    $count_sql = "SELECT COUNT(*) FROM download_requests dr WHERE 1=1 {$status_clause}";
    $count_stmt = $pdo->query($count_sql);
    $total_requests = $count_stmt->fetchColumn();
} catch (PDOException $e) {
    $total_requests = 0;
    error_log("Count query error: " . $e->getMessage());
}

$total_pages = ceil($total_requests / $limit);

// Get download requests
try {
    $sql = "SELECT dr.*, 
                  r.title as repository_title, 
                  u.name as user_name, 
                  u.email as user_email,
                  a.name as admin_name
           FROM download_requests dr
           JOIN repositories r ON dr.repository_id = r.repository_id
           JOIN users u ON dr.user_id = u.user_id
           LEFT JOIN users a ON dr.processed_by = a.user_id
           WHERE 1=1 {$status_clause}
           ORDER BY dr.requested_at DESC
           LIMIT {$limit} OFFSET {$offset}";
    
    $stmt = $pdo->query($sql);
    $download_requests = $stmt->fetchAll();
} catch (PDOException $e) {
    $download_requests = [];
    error_log("Download requests query error: " . $e->getMessage());
    
    // Set error message
    $_SESSION['flash_message'] = "An error occurred while retrieving download requests.";
    $_SESSION['flash_type'] = "danger";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Download Requests - IntelHub | PUP Biñan Research Repository</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Favicon -->
    <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-maroon sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="assets/images/pup-logo.png" alt="PUP Logo" height="50" class="me-2">
                <span>IntelHub</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="repositories.php">Repositories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle d-flex align-items-center" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="<?php echo $profile_picture; ?>" alt="Profile" class="rounded-circle me-2" width="32" height="32">
                            <span><?php echo $user_name; ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
                            <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="my-repositories.php"><i class="fas fa-folder me-2"></i> My Repositories</a></li>
                            <li><a class="dropdown-item" href="upload.php"><i class="fas fa-upload me-2"></i> Upload Research</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item active" href="admin-downloads.php"><i class="fas fa-download me-2"></i> Download Requests</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-5">
        <div class="row mb-4">
            <div class="col-md-8">
                <h2 class="mb-3">Manage Download Requests</h2>
                <p class="text-muted">Review and approve download requests for research papers.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="dashboard.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
            </div>
        </div>
        
        <?php display_flash_message(); ?>
        
        <!-- Filter Options -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form action="" method="get" class="row g-3">
                    <div class="col-md-4">
                        <label for="status" class="form-label">Filter by Status</label>
                        <select name="status" id="status" class="form-select" onchange="this.form.submit()">
                            <option value="all" <?php echo ($status_filter === 'all') ? 'selected' : ''; ?>>All Requests</option>
                            <option value="pending" <?php echo ($status_filter === 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="approved" <?php echo ($status_filter === 'approved') ? 'selected' : ''; ?>>Approved</option>
                            <option value="rejected" <?php echo ($status_filter === 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Download Requests Table -->
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <?php if (empty($download_requests)): ?>
                    <div class="p-4 text-center">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="mb-0">No download requests found.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Repository</th>
                                    <th>Requested</th>
                                    <th>Status</th>
                                    <th>Processed By</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($download_requests as $request): ?>
                                <tr>
                                    <td><?php echo $request['request_id']; ?></td>
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($request['user_name']); ?></strong>
                                        </div>
                                        <small class="text-muted"><?php echo htmlspecialchars($request['user_email']); ?></small>
                                    </td>
                                    <td>
                                        <a href="repository-details.php?id=<?php echo $request['repository_id']; ?>" class="text-decoration-none">
                                            <?php echo htmlspecialchars($request['repository_title']); ?>
                                        </a>
                                    </td>
                                    <td><?php echo date('M d, Y H:i', strtotime($request['requested_at'])); ?></td>
                                    <td>
                                        <?php if ($request['status'] === 'pending'): ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php elseif ($request['status'] === 'approved'): ?>
                                            <span class="badge bg-success">Approved</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Rejected</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($request['processed_by']): ?>
                                            <?php echo htmlspecialchars($request['admin_name']); ?><br>
                                            <small class="text-muted"><?php echo date('M d, Y H:i', strtotime($request['processed_at'])); ?></small>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($request['status'] === 'pending'): ?>
                                            <div class="btn-group btn-group-sm">
                                                <form action="" method="post" class="d-inline">
                                                    <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                                                    <input type="hidden" name="action" value="approve">
                                                    <button type="submit" class="btn btn-success" data-bs-toggle="tooltip" title="Approve">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                <form action="" method="post" class="d-inline">
                                                    <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                                                    <input type="hidden" name="action" value="reject">
                                                    <button type="submit" class="btn btn-danger" data-bs-toggle="tooltip" title="Reject">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">Processed</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <div class="card-footer">
                <nav aria-label="Download requests pagination">
                    <ul class="pagination justify-content-center mb-0">
                        <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page - 1; ?>&status=<?php echo $status_filter; ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>&status=<?php echo $status_filter; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page + 1; ?>&status=<?php echo $status_filter; ?>" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> IntelHub - PUP Biñan Campus. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="privacy-policy.php" class="text-white text-decoration-none me-3">Privacy Policy</a>
                    <a href="terms-of-service.php" class="text-white text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
    
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>