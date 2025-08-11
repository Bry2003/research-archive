<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page
    header("Location: login.php");
    exit();
}

// Get user information from session
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'] ?? 'User';
$user_email = $_SESSION['email'] ?? '';
$user_role = $_SESSION['role'] ?? 'user';
$profile_picture = $_SESSION['profile_picture'] ?? 'assets/images/default-profile.png';

// In a real application, you would fetch user's repositories and statistics from the database
// For demo purposes, we'll use sample data
$user_repositories = [
    [
        'id' => 1,
        'title' => 'Implementation of Machine Learning Algorithms for Student Performance Prediction',
        'category' => 'Computer Science',
        'year' => '2023',
        'views' => 120,
        'downloads' => 45,
        'status' => 'published'
    ],
    [
        'id' => 2,
        'title' => 'Analysis of Sustainable Energy Solutions for Campus Buildings',
        'category' => 'Engineering',
        'year' => '2022',
        'views' => 85,
        'downloads' => 32,
        'status' => 'published'
    ],
    [
        'id' => 3,
        'title' => 'Effects of Online Learning on Student Engagement During the Pandemic',
        'category' => 'Education',
        'year' => '2021',
        'views' => 210,
        'downloads' => 78,
        'status' => 'published'
    ]
];

// User statistics
$total_repositories = count($user_repositories);
$total_views = array_sum(array_column($user_repositories, 'views'));
$total_downloads = array_sum(array_column($user_repositories, 'downloads'));
$account_created = '2021-09-15'; // In a real app, this would come from the database
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - IntelHub | PUP Biñan Research Repository</title>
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
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-downloads.php">
                            <i class="fas fa-download"></i> Download Requests
                            <span class="badge bg-danger rounded-pill" id="pending-requests-count">0</span>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                <div class="d-flex">
                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle d-flex align-items-center" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="<?php echo $profile_picture; ?>" alt="Profile" class="rounded-circle me-2" width="32" height="32">
                            <span><?php echo $user_name; ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item active" href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
                            <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="my-repositories.php"><i class="fas fa-folder me-2"></i> My Repositories</a></li>
                            <li><a class="dropdown-item" href="upload.php"><i class="fas fa-upload me-2"></i> Upload Research</a></li>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="admin-downloads.php"><i class="fas fa-download me-2"></i> Download Requests</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <div class="container py-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <img src="<?php echo $profile_picture; ?>" alt="Profile Picture" class="rounded-circle mb-3" width="100" height="100">
                        <h5 class="card-title"><?php echo $user_name; ?></h5>
                        <p class="card-text text-muted"><?php echo $user_email; ?></p>
                        <div class="d-grid gap-2">
                            <a href="profile.php" class="btn btn-outline-primary"><i class="fas fa-user-edit me-2"></i> Edit Profile</a>
                        </div>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item active bg-primary text-white">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </li>
                        <li class="list-group-item">
                            <a href="my-repositories.php" class="text-decoration-none text-dark d-block">
                                <i class="fas fa-folder me-2"></i> My Repositories
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="upload.php" class="text-decoration-none text-dark d-block">
                                <i class="fas fa-upload me-2"></i> Upload Research
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="bookmarks.php" class="text-decoration-none text-dark d-block">
                                <i class="fas fa-bookmark me-2"></i> Bookmarks
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="notifications.php" class="text-decoration-none text-dark d-block">
                                <i class="fas fa-bell me-2"></i> Notifications
                                <span class="badge bg-danger float-end">3</span>
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="settings.php" class="text-decoration-none text-dark d-block">
                                <i class="fas fa-cog me-2"></i> Settings
                            </a>
                        </li>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li class="list-group-item">
                            <a href="admin-downloads.php" class="text-decoration-none text-dark d-block">
                                <i class="fas fa-download me-2"></i> Download Requests
                                <span class="badge bg-danger float-end" id="sidebar-pending-requests">0</span>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Welcome Banner -->
                <div class="card mb-4 bg-primary text-white shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div>
                                <h2 class="mb-1">Welcome back, <?php echo $user_name; ?>!</h2>
                                <p class="mb-0">Here's an overview of your research activities and statistics.</p>
                            </div>
                            <div class="ms-auto">
                                <a href="upload.php" class="btn btn-light"><i class="fas fa-upload me-2"></i> Upload New Research</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3 mb-md-0">
                        <div class="dashboard-card">
                            <div class="card-body text-center">
                                <div class="icon-box mx-auto">
                                    <i class="fas fa-folder fa-2x"></i>
                                </div>
                                <h3 class="counter"><?php echo $total_repositories; ?></h3>
                                <p class="text-muted">Repositories</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <div class="dashboard-card">
                            <div class="card-body text-center">
                                <div class="icon-box mx-auto" style="background-color: rgba(40, 167, 69, 0.1); color: #28a745;">
                                    <i class="fas fa-eye fa-2x"></i>
                                </div>
                                <h3 class="counter"><?php echo $total_views; ?></h3>
                                <p class="text-muted">Total Views</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <div class="dashboard-card">
                            <div class="card-body text-center">
                                <div class="icon-box mx-auto" style="background-color: rgba(23, 162, 184, 0.1); color: #17a2b8;">
                                    <i class="fas fa-download fa-2x"></i>
                                </div>
                                <h3 class="counter"><?php echo $total_downloads; ?></h3>
                                <p class="text-muted">Downloads</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="dashboard-card">
                            <div class="card-body text-center">
                                <div class="icon-box mx-auto" style="background-color: rgba(255, 193, 7, 0.1); color: #ffc107;">
                                    <i class="fas fa-calendar-alt fa-2x"></i>
                                </div>
                                <h3 class="counter"><?php echo date('Y') - date('Y', strtotime($account_created)); ?></h3>
                                <p class="text-muted">Years Active</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Repositories -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">My Recent Repositories</h5>
                        <a href="my-repositories.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Year</th>
                                        <th>Views</th>
                                        <th>Downloads</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($user_repositories as $repo): ?>
                                    <tr>
                                        <td>
                                            <a href="view-repository.php?id=<?php echo $repo['id']; ?>" class="text-decoration-none text-dark">
                                                <?php echo $repo['title']; ?>
                                            </a>
                                        </td>
                                        <td><?php echo $repo['category']; ?></td>
                                        <td><?php echo $repo['year']; ?></td>
                                        <td><?php echo $repo['views']; ?></td>
                                        <td><?php echo $repo['downloads']; ?></td>
                                        <td>
                                            <span class="badge bg-success"><?php echo ucfirst($repo['status']); ?></span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="view-repository.php?id=<?php echo $repo['id']; ?>" class="btn btn-outline-primary" data-bs-toggle="tooltip" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="edit-repository.php?id=<?php echo $repo['id']; ?>" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="#" class="btn btn-outline-danger" data-bs-toggle="tooltip" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Activity and Notifications -->
                <div class="row">
                    <!-- Recent Activity -->
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-header">
                                <h5 class="mb-0">Recent Activity</h5>
                            </div>
                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-upload text-primary"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="mb-1">You uploaded a new research paper</p>
                                                <small class="text-muted">2 days ago</small>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-eye text-success"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="mb-1">Your repository received 15 new views</p>
                                                <small class="text-muted">5 days ago</small>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-download text-info"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="mb-1">Your research was downloaded 5 times</p>
                                                <small class="text-muted">1 week ago</small>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-user-edit text-warning"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="mb-1">You updated your profile information</p>
                                                <small class="text-muted">2 weeks ago</small>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-footer text-center">
                                <a href="activity.php" class="text-decoration-none">View All Activity</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Notifications -->
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Notifications</h5>
                                <span class="badge bg-danger">3 New</span>
                            </div>
                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item bg-light">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-bell text-danger"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="mb-1"><strong>System Update:</strong> New features added to the repository system</p>
                                                <small class="text-muted">Just now</small>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <span class="badge bg-danger">New</span>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item bg-light">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-comment text-primary"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="mb-1"><strong>New Comment:</strong> Dr. Santos commented on your research</p>
                                                <small class="text-muted">2 hours ago</small>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <span class="badge bg-danger">New</span>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item bg-light">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-star text-warning"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="mb-1"><strong>Featured:</strong> Your research has been featured on the homepage</p>
                                                <small class="text-muted">1 day ago</small>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <span class="badge bg-danger">New</span>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-certificate text-success"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="mb-1"><strong>Achievement:</strong> Your account has been verified</p>
                                                <small class="text-muted">1 week ago</small>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-footer text-center">
                                <a href="notifications.php" class="text-decoration-none">View All Notifications</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <!-- Admin Requests JS -->
    <script src="assets/js/admin-requests.js"></script>
    <?php endif; ?>
    
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>