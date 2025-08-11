<?php
// Start session
session_start();

// Check if user is logged in
$logged_in = isset($_SESSION['user_id']);
$user_name = $_SESSION['name'] ?? '';
$profile_picture = $_SESSION['profile_picture'] ?? 'assets/images/default-profile.png';

// Define categories (in a real app, these would come from the database)
$categories = [
    'Psychology',
    'Secondary Education Major in English',
    'Secondary Education Major in Social Studies',
    'Elementary Education',
    'Information Technology',
    'Computer Engineering',
    'lndustrial Engineering',
    'Business Administration Major in Human Resource Management',
    'Diploma in Computer Engineering Technology',
    'Diploma in Information Technology',
];

// Define years for filtering (in a real app, these would be dynamically generated)
$years = range(date('Y'), date('Y') - 10);

// Sample repositories data (in a real app, this would come from the database)
$repositories = [
    [
        'id' => 1,
        'title' => 'Machine Learning Applications in Educational Technology',
        'authors' => 'Juan Dela Cruz, Maria Santos',
        'year' => 2023,
        'category' => 'Computer Engineering',
        'abstract' => 'This research explores the applications of machine learning algorithms in educational technology, focusing on personalized learning experiences and automated assessment systems.',
        'keywords' => 'machine learning, education, technology, AI',
        'views' => 245,
        'downloads' => 87,
        'date_uploaded' => '2023-06-15'
    ],
    [
        'id' => 2,
        'title' => 'Impact of Social Media on Student Academic Performance',
        'authors' => 'Pedro Reyes, Ana Lim',
        'year' => 2022,
        'category' => 'Secondary Education Major in Social Studies',
        'abstract' => 'This study investigates the relationship between social media usage patterns and academic performance among university students, with a focus on time management and distraction factors.',
        'keywords' => 'social media, academic performance, students, distraction',
        'views' => 312,
        'downloads' => 156,
        'date_uploaded' => '2022-11-30'
    ],
    [
        'id' => 3,
        'title' => 'Sustainable Engineering Practices in Urban Development',
        'authors' => 'Roberto Mendoza, Elena Garcia',
        'year' => 2023,
        'category' => 'Computer Engineering',
        'abstract' => 'This research examines sustainable engineering approaches in urban development projects, with case studies from metropolitan areas in the Philippines.',
        'keywords' => 'sustainable engineering, urban development, green technology',
        'views' => 178,
        'downloads' => 62,
        'date_uploaded' => '2023-02-10'
    ],
    [
        'id' => 4,
        'title' => 'Financial Literacy Among College Students',
        'authors' => 'Sofia Reyes, Marco Antonio',
        'year' => 2021,
        'category' => 'Business Administration Major in Human Resource Management',
        'abstract' => 'This study assesses the level of financial literacy among college students and proposes educational interventions to improve financial decision-making skills.',
        'keywords' => 'financial literacy, college students, personal finance, education',
        'views' => 267,
        'downloads' => 129,
        'date_uploaded' => '2021-09-05'
    ],
    [
        'id' => 5,
        'title' => 'Effectiveness of Online Learning During the COVID-19 Pandemic',
        'authors' => 'Juana Magtanggol, Ricardo Dalisay',
        'year' => 2022,
        'category' => 'Secondary Education Major in English',
        'abstract' => 'This research evaluates the effectiveness of online learning methodologies implemented during the COVID-19 pandemic, with a focus on student engagement and learning outcomes.',
        'keywords' => 'online learning, COVID-19, remote education, e-learning',
        'views' => 423,
        'downloads' => 215,
        'date_uploaded' => '2022-03-18'
    ],
    [
        'id' => 6,
        'title' => 'Indigenous Knowledge Systems and Environmental Conservation',
        'authors' => 'Manuel Bonifacio, Luisa Cruz',
        'year' => 2021,
        'category' => 'Secondary Education Major in Social Studies',
        'abstract' => 'This study documents indigenous knowledge systems related to environmental conservation practices in selected communities in the Philippines.',
        'keywords' => 'indigenous knowledge, environmental conservation, traditional practices',
        'views' => 189,
        'downloads' => 76,
        'date_uploaded' => '2021-11-12'
    ],
    [
        'id' => 7,
        'title' => 'Blockchain Technology in Supply Chain Management',
        'authors' => 'Antonio Mercado, Clara Villanueva',
        'year' => 2023,
        'category' => 'Computer Engineering',
        'abstract' => 'This research investigates the applications of blockchain technology in enhancing transparency and efficiency in supply chain management systems.',
        'keywords' => 'blockchain, supply chain, transparency, technology',
        'views' => 201,
        'downloads' => 94,
        'date_uploaded' => '2023-01-25'
    ],
    [
        'id' => 8,
        'title' => 'Mental Health Challenges Among University Students',
        'authors' => 'Rosa Dizon, Gabriel Santos',
        'year' => 2022,
        'category' => 'Secondary Education Major in Social Studies',
        'abstract' => 'This study examines the prevalence of mental health challenges among university students and evaluates the effectiveness of campus support services.',
        'keywords' => 'mental health, university students, support services, well-being',
        'views' => 356,
        'downloads' => 187,
        'date_uploaded' => '2022-08-30'
    ]
];

// Handle search and filtering
$search_query = $_GET['search'] ?? '';
$category_filter = $_GET['category'] ?? '';
$year_filter = $_GET['year'] ?? '';
$sort_by = $_GET['sort'] ?? 'date';

// Filter repositories based on search and filters
$filtered_repositories = [];
foreach ($repositories as $repo) {
    // Apply search filter
    if (!empty($search_query)) {
        $search_in = strtolower($repo['title'] . ' ' . $repo['authors'] . ' ' . $repo['abstract'] . ' ' . $repo['keywords']);
        if (strpos($search_in, strtolower($search_query)) === false) {
            continue;
        }
    }
    
    // Apply category filter
    if (!empty($category_filter) && $repo['category'] !== $category_filter) {
        continue;
    }
    
    // Apply year filter
    if (!empty($year_filter) && $repo['year'] != $year_filter) {
        continue;
    }
    
    $filtered_repositories[] = $repo;
}

// Sort repositories
usort($filtered_repositories, function($a, $b) use ($sort_by) {
    switch ($sort_by) {
        case 'title':
            return strcmp($a['title'], $b['title']);
        case 'views':
            return $b['views'] - $a['views'];
        case 'downloads':
            return $b['downloads'] - $a['downloads'];
        case 'date':
        default:
            return strtotime($b['date_uploaded']) - strtotime($a['date_uploaded']);
    }
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repositories - IntelHub | PUP Biñan Research Repository</title>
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
                        <a class="nav-link active" href="repositories.php">Repositories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <?php if ($logged_in): ?>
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
                                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-light me-2"><i class="fas fa-sign-in-alt me-2"></i> Login</a>
                        <a href="register.php" class="btn btn-light"><i class="fas fa-user-plus me-2"></i> Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Repositories Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">Research Repositories</h2>
            
            <!-- Search and Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form action="" method="GET" class="row g-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search repositories..." name="search" value="<?php echo htmlspecialchars($search_query); ?>">
                                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <select class="form-select" name="category" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category; ?>" <?php echo ($category_filter === $category) ? 'selected' : ''; ?>>
                                        <?php echo $category; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="form-select" name="year" onchange="this.form.submit()">
                                <option value="">All Years</option>
                                <?php foreach ($years as $year): ?>
                                    <option value="<?php echo $year; ?>" <?php echo ($year_filter == $year) ? 'selected' : ''; ?>>
                                        <?php echo $year; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="form-select" name="sort" onchange="this.form.submit()">
                                <option value="date" <?php echo ($sort_by === 'date') ? 'selected' : ''; ?>>Newest First</option>
                                <option value="title" <?php echo ($sort_by === 'title') ? 'selected' : ''; ?>>Title</option>
                                <option value="views" <?php echo ($sort_by === 'views') ? 'selected' : ''; ?>>Most Viewed</option>
                                <option value="downloads" <?php echo ($sort_by === 'downloads') ? 'selected' : ''; ?>>Most Downloaded</option>
                            </select>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Results Count -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <p class="mb-0">
                    <strong><?php echo count($filtered_repositories); ?></strong> repositories found
                    <?php if (!empty($search_query)): ?>
                        for "<strong><?php echo htmlspecialchars($search_query); ?></strong>"
                    <?php endif; ?>
                    <?php if (!empty($category_filter)): ?>
                        in <strong><?php echo htmlspecialchars($category_filter); ?></strong>
                    <?php endif; ?>
                    <?php if (!empty($year_filter)): ?>
                        from <strong><?php echo htmlspecialchars($year_filter); ?></strong>
                    <?php endif; ?>
                </p>
                <?php if (!empty($search_query) || !empty($category_filter) || !empty($year_filter)): ?>
                    <a href="repositories.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-times me-2"></i> Clear Filters</a>
                <?php endif; ?>
            </div>
            
            <!-- Repository List -->
            <?php if (empty($filtered_repositories)): ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                    <h5>No repositories found</h5>
                    <p>Try adjusting your search criteria or filters.</p>
                </div>
            <?php else: ?>
                <div class="row row-cols-1 row-cols-md-2 g-4">
                    <?php foreach ($filtered_repositories as $repo): ?>
                        <div class="col">
                            <div class="card h-100 repository-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($repo['category']); ?></span>
                                        <span class="badge bg-secondary"><?php echo htmlspecialchars($repo['year']); ?></span>
                                    </div>
                                    <h5 class="card-title">
                                        <a href="repository-details.php?id=<?php echo $repo['id']; ?>" class="text-decoration-none">
                                            <?php echo htmlspecialchars($repo['title']); ?>
                                        </a>
                                    </h5>
                                    <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($repo['authors']); ?></h6>
                                    <p class="card-text"><?php echo substr(htmlspecialchars($repo['abstract']), 0, 150); ?>...</p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="small text-muted">
                                            <span><i class="fas fa-calendar-alt me-1"></i> <?php echo date('M d, Y', strtotime($repo['date_uploaded'])); ?></span>
                                        </div>
                                        <div>
                                            <span class="badge bg-light text-dark me-2" title="Views">
                                                <i class="fas fa-eye me-1"></i> <?php echo $repo['views']; ?>
                                            </span>
                                            <span class="badge bg-light text-dark" title="Downloads">
                                                <i class="fas fa-download me-1"></i> <?php echo $repo['downloads']; ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <div class="d-flex justify-content-between">
                                        <a href="repository-details.php?id=<?php echo $repo['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-info-circle me-1"></i> View Details
                                        </a>
                                        <a href="download.php?id=<?php echo $repo['id']; ?>" class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-download me-1"></i> Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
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
            <?php endif; ?>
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
</body>
</html>