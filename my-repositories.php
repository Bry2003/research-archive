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
$user_email = $_SESSION['email'] ?? 'user@example.com';
$profile_picture = $_SESSION['profile_picture'] ?? 'assets/images/default-profile.png';

// In a real application, you would fetch the user's repositories from the database
// For demo purposes, we'll create sample data
$repositories = [
    [
        'id' => 1,
        'title' => 'Implementation of Machine Learning Algorithms for Student Performance Prediction',
        'category' => 'Computer Science',
        'year' => 2023,
        'abstract' => 'This research explores the application of various machine learning algorithms to predict student academic performance based on historical data and behavioral patterns.',
        'file_path' => 'uploads/research/sample-research-1.pdf',
        'status' => 'published',
        'views' => 145,
        'downloads' => 67,
        'date_uploaded' => '2023-05-15',
        'thumbnail' => 'assets/images/research-thumbnail-1.jpg'
    ],
    [
        'id' => 2,
        'title' => 'The Impact of Social Media on Student Mental Health: A Case Study',
        'category' => 'Psychology',
        'year' => 2022,
        'abstract' => 'This study investigates the relationship between social media usage patterns and mental health indicators among university students, with a focus on anxiety and depression.',
        'file_path' => 'uploads/research/sample-research-2.pdf',
        'status' => 'published',
        'views' => 98,
        'downloads' => 42,
        'date_uploaded' => '2022-11-20',
        'thumbnail' => 'assets/images/research-thumbnail-2.jpg'
    ],
    [
        'id' => 3,
        'title' => 'Sustainable Energy Solutions for Campus Buildings',
        'category' => 'Engineering',
        'year' => 2023,
        'abstract' => 'This research proposes cost-effective renewable energy implementations for university campus buildings, with a focus on solar power integration and energy efficiency measures.',
        'file_path' => 'uploads/research/sample-research-3.pdf',
        'status' => 'under_review',
        'views' => 0,
        'downloads' => 0,
        'date_uploaded' => '2023-09-05',
        'thumbnail' => 'assets/images/research-thumbnail-3.jpg'
    ],
    [
        'id' => 4,
        'title' => 'Effectiveness of Online Learning During the COVID-19 Pandemic',
        'category' => 'Education',
        'year' => 2021,
        'abstract' => 'This study evaluates the effectiveness of online learning methodologies implemented during the COVID-19 pandemic, with recommendations for improving distance education practices.',
        'file_path' => 'uploads/research/sample-research-4.pdf',
        'status' => 'published',
        'views' => 210,
        'downloads' => 118,
        'date_uploaded' => '2021-08-12',
        'thumbnail' => 'assets/images/research-thumbnail-4.jpg'
    ],
    [
        'id' => 5,
        'title' => 'Draft: Economic Impact of Local Tourism Development',
        'category' => 'Business Administration',
        'year' => 2023,
        'abstract' => 'This ongoing research examines the economic benefits of developing local tourism attractions and their impact on community development and employment.',
        'file_path' => 'uploads/research/sample-research-5.pdf',
        'status' => 'draft',
        'views' => 0,
        'downloads' => 0,
        'date_uploaded' => '2023-10-01',
        'thumbnail' => 'assets/images/research-thumbnail-5.jpg'
    ]
];

// Calculate repository statistics
$total_repositories = count($repositories);
$published_repositories = 0;
$under_review_repositories = 0;
$draft_repositories = 0;
$total_views = 0;
$total_downloads = 0;

foreach ($repositories as $repo) {
    if ($repo['status'] === 'published') {
        $published_repositories++;
    } elseif ($repo['status'] === 'under_review') {
        $under_review_repositories++;
    } elseif ($repo['status'] === 'draft') {
        $draft_repositories++;
    }
    
    $total_views += $repo['views'];
    $total_downloads += $repo['downloads'];
}

// Handle repository actions (in a real application)
$action_success = false;
$action_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && isset($_POST['repository_id'])) {
        $action = $_POST['action'];
        $repository_id = $_POST['repository_id'];
        
        // In a real application, you would perform the requested action on the repository
        // For demo purposes, we'll just set a success message
        $action_success = true;
        
        switch ($action) {
            case 'delete':
                $action_message = 'Repository deleted successfully.';
                break;
            case 'publish':
                $action_message = 'Repository published successfully.';
                break;
            case 'unpublish':
                $action_message = 'Repository unpublished successfully.';
                break;
            default:
                $action_success = false;
                $action_message = 'Invalid action.';
                break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Repositories - IntelHub | PUP Biñan Research Repository</title>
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
                            <li><a class="dropdown-item active" href="my-repositories.php"><i class="fas fa-folder me-2"></i> My Repositories</a></li>
                            <li><a class="dropdown-item" href="upload.php"><i class="fas fa-upload me-2"></i> Upload Research</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- My Repositories Section -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>My Repositories</h2>
                <a href="upload.php" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i> Upload New Research
                </a>
            </div>
            
            <?php if ($action_success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $action_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <!-- Repository Statistics -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3 mb-md-0">
                    <div class="card bg-primary text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase">Total Repositories</h6>
                                    <h2 class="mb-0"><?php echo $total_repositories; ?></h2>
                                </div>
                                <i class="fas fa-folder-open fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <div class="card bg-success text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase">Published</h6>
                                    <h2 class="mb-0"><?php echo $published_repositories; ?></h2>
                                </div>
                                <i class="fas fa-check-circle fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <div class="card bg-warning text-dark h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase">Total Views</h6>
                                    <h2 class="mb-0"><?php echo $total_views; ?></h2>
                                </div>
                                <i class="fas fa-eye fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase">Total Downloads</h6>
                                    <h2 class="mb-0"><?php echo $total_downloads; ?></h2>
                                </div>
                                <i class="fas fa-download fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Repository Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" id="searchRepository" placeholder="Search repositories...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="filterCategory">
                                <option value="">All Categories</option>
                                <option value="Computer Science">Computer Science</option>
                                <option value="Psychology">Psychology</option>
                                <option value="Engineering">Engineering</option>
                                <option value="Education">Education</option>
                                <option value="Business Administration">Business Administration</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="form-select" id="filterYear">
                                <option value="">All Years</option>
                                <option value="2023">2023</option>
                                <option value="2022">2022</option>
                                <option value="2021">2021</option>
                                <option value="2020">2020</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="filterStatus">
                                <option value="">All Status</option>
                                <option value="published">Published</option>
                                <option value="under_review">Under Review</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Repository List -->
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" width="50">#</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Year</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Views</th>
                                    <th scope="col">Downloads</th>
                                    <th scope="col">Date Uploaded</th>
                                    <th scope="col" width="150">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($repositories)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <div class="py-5">
                                                <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
                                                <h5>No repositories found</h5>
                                                <p class="text-muted">You haven't uploaded any research papers yet.</p>
                                                <a href="upload.php" class="btn btn-primary">
                                                    <i class="fas fa-upload me-2"></i> Upload Your First Research
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($repositories as $index => $repo): ?>
                                        <tr>
                                            <th scope="row"><?php echo $index + 1; ?></th>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php echo $repo['thumbnail']; ?>" alt="Thumbnail" class="me-2 rounded" width="50" height="50">
                                                    <div>
                                                        <a href="repository-details.php?id=<?php echo $repo['id']; ?>" class="text-decoration-none fw-bold"><?php echo $repo['title']; ?></a>
                                                        <div class="small text-muted"><?php echo substr($repo['abstract'], 0, 60); ?>...</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo $repo['category']; ?></td>
                                            <td><?php echo $repo['year']; ?></td>
                                            <td>
                                                <?php if ($repo['status'] === 'published'): ?>
                                                    <span class="badge bg-success">Published</span>
                                                <?php elseif ($repo['status'] === 'under_review'): ?>
                                                    <span class="badge bg-warning text-dark">Under Review</span>
                                                <?php elseif ($repo['status'] === 'draft'): ?>
                                                    <span class="badge bg-secondary">Draft</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo $repo['views']; ?></td>
                                            <td><?php echo $repo['downloads']; ?></td>
                                            <td><?php echo date('M d, Y', strtotime($repo['date_uploaded'])); ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="repository-details.php?id=<?php echo $repo['id']; ?>" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="edit-repository.php?id=<?php echo $repo['id']; ?>" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <?php if ($repo['status'] === 'published'): ?>
                                                        <form method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to unpublish this repository?');">
                                                            <input type="hidden" name="action" value="unpublish">
                                                            <input type="hidden" name="repository_id" value="<?php echo $repo['id']; ?>">
                                                            <button type="submit" class="btn btn-sm btn-outline-warning" data-bs-toggle="tooltip" title="Unpublish">
                                                                <i class="fas fa-eye-slash"></i>
                                                            </button>
                                                        </form>
                                                    <?php elseif ($repo['status'] === 'under_review' || $repo['status'] === 'draft'): ?>
                                                        <form method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to publish this repository?');">
                                                            <input type="hidden" name="action" value="publish">
                                                            <input type="hidden" name="repository_id" value="<?php echo $repo['id']; ?>">
                                                            <button type="submit" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" title="Publish">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                    <form method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this repository? This action cannot be undone.');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="repository_id" value="<?php echo $repo['id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Pagination -->
            <nav aria-label="Repository pagination" class="mt-4">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </section>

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
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
        
        // Simple repository filtering (client-side)
        $(document).ready(function() {
            $("#searchRepository").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("table tbody tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
            
            $("#filterCategory, #filterYear, #filterStatus").on("change", function() {
                var category = $("#filterCategory").val().toLowerCase();
                var year = $("#filterYear").val().toLowerCase();
                var status = $("#filterStatus").val().toLowerCase();
                
                $("table tbody tr").filter(function() {
                    var rowCategory = $(this).find("td:eq(1)").text().toLowerCase();
                    var rowYear = $(this).find("td:eq(2)").text().toLowerCase();
                    var rowStatus = $(this).find("td:eq(3)").text().toLowerCase();
                    
                    var categoryMatch = category === "" || rowCategory.indexOf(category) > -1;
                    var yearMatch = year === "" || rowYear.indexOf(year) > -1;
                    var statusMatch = status === "" || rowStatus.indexOf(status) > -1;
                    
                    $(this).toggle(categoryMatch && yearMatch && statusMatch);
                });
            });
        });
    </script>
</body>
</html>