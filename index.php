<?php
// Start session
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IntelHub - PUP Biñan Research Repository</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Favicon -->
    <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
</head>
<body>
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
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="repositories.php">Repositories</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Browse by Year
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <?php
                            $currentYear = date('Y');
                            for ($year = $currentYear; $year >= $currentYear - 10; $year--) {
                                echo "<li><a class='dropdown-item' href='repositories.php?year=$year'>$year</a></li>";
                            }
                            ?>
                            <li><a class="dropdown-item" href="repositories.php">All Years</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <form class="d-flex me-2" action="search.php" method="GET">
                        <input class="form-control me-2" type="search" name="query" placeholder="Search repositories..." aria-label="Search">
                        <button class="btn btn-outline-light" type="submit"><i class="fas fa-search"></i></button>
                    </form>
                    <?php if ($isLoggedIn): ?>
                        <div class="dropdown">
                            <button class="btn btn-outline-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle"></i> My Account
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                                <li><a class="dropdown-item" href="my-repositories.php"><i class="fas fa-folder"></i> My Repositories</a></li>
                                <li><a class="dropdown-item" href="upload.php"><i class="fas fa-upload"></i> Upload Research</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-light me-2"><i class="fas fa-sign-in-alt"></i> Login</a>
                        <a href="register.php" class="btn btn-light me-2"><i class="fas fa-user-plus"></i> Sign Up</a>
                        <a href="login.php?admin=1" class="btn btn-danger"><i class="fas fa-lock"></i> Admin Only</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section text-white text-center py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3">PUP Biñan Campus Research Repository</h1>
                    <p class="lead mb-4">Access, explore, and contribute to the intellectual output of the Polytechnic University of the Philippines - Biñan Campus community.</p>
                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                        <a href="repositories.php" class="btn btn-primary btn-lg px-4 me-sm-3">Browse Repositories</a>
                        <?php if (!$isLoggedIn): ?>
                            <a href="register.php" class="btn btn-outline-light btn-lg px-4">Join IntelHub</a>
                        <?php else: ?>
                            <a href="upload.php" class="btn btn-outline-light btn-lg px-4">Upload Research</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Featured Repositories Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Featured Research Works</h2>
            <div class="row">
                <!-- This will be populated from the database. For now, showing placeholder content -->
                <?php for ($i = 1; $i <= 3; $i++): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary">2023</span>
                                    <span class="text-muted">Computer engeneering</span>
                                </div>
                                <h5 class="card-title">Sample Research Title <?php echo $i; ?></h5>
                                <p class="card-text text-muted">Authors: John Doe, Jane Smith</p>
                                <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod metus at risus tristique, quis aliquam nunc sagittis.</p>
                            </div>
                            <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center">
                                <small class="text-muted">Published: June 2023</small>
                                <a href="view-repository.php?id=<?php echo $i; ?>" class="btn btn-sm btn-outline-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
            <div class="text-center mt-4">
                <a href="repositories.php" class="btn btn-outline-primary">View All Repositories</a>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <h2 class="text-center mb-5">Repository Statistics</h2>
            <div class="row g-4 text-center">
                <div class="col-md-3">
                    <div class="stat-card p-4 rounded shadow-sm">
                        <i class="fas fa-book fa-3x mb-3 text-primary"></i>
                        <h3 class="counter">500+</h3>
                        <p class="text-muted">Total Research Works</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card p-4 rounded shadow-sm">
                        <i class="fas fa-users fa-3x mb-3 text-success"></i>
                        <h3 class="counter">300+</h3>
                        <p class="text-muted">Registered Users</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card p-4 rounded shadow-sm">
                        <i class="fas fa-download fa-3x mb-3 text-info"></i>
                        <h3 class="counter">10,000+</h3>
                        <p class="text-muted">Downloads</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card p-4 rounded shadow-sm">
                        <i class="fas fa-graduation-cap fa-3x mb-3 text-warning"></i>
                        <h3 class="counter">15+</h3>
                        <p class="text-muted">Academic Programs</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Browse by Category</h2>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm category-card">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-laptop-code fa-3x mb-3 text-primary"></i>
                            <h5 class="card-title">Information technolgy</h5>
                            <p class="card-text">Explore research in programming, algorithms, artificial intelligence, and more.</p>
                            <a href="repositories.php?category=computer-science" class="btn btn-sm btn-outline-primary mt-2">Browse</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm category-card">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-chart-line fa-3x mb-3 text-success"></i>
                            <h5 class="card-title">Business Administration</h5>
                            <p class="card-text">Discover research in management, marketing, finance, and entrepreneurship.</p>
                            <a href="repositories.php?category=business-administration" class="btn btn-sm btn-outline-primary mt-2">Browse</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm category-card">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-cogs fa-3x mb-3 text-danger"></i>
                            <h5 class="card-title">Engineering</h5>
                            <p class="card-text">Access research in mechanical, electrical, civil engineering, and related fields.</p>
                            <a href="repositories.php?category=engineering" class="btn btn-sm btn-outline-primary mt-2">Browse</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="categories.php" class="btn btn-outline-primary">View All Categories</a>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 bg-primary text-white text-center">
        <div class="container">
            <h2 class="mb-3">Ready to Contribute?</h2>
            <p class="lead mb-4">Share your research work with the academic community and gain recognition.</p>
            <?php if ($isLoggedIn): ?>
                <a href="upload.php" class="btn btn-light btn-lg px-4">Upload Your Research</a>
            <?php else: ?>
                <a href="register.php" class="btn btn-light btn-lg px-4 me-2">Sign Up Now</a>
                <a href="login.php" class="btn btn-outline-light btn-lg px-4">Login</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3 mb-md-0">
                    <h5>IntelHub</h5>
                    <p class="text-muted">The official research repository of the Polytechnic University of the Philippines - Biñan Campus.</p>
                    <div class="social-icons">
                        <a href="#" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-3 mb-md-0">
                    <h5>Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-muted">Home</a></li>
                        <li><a href="repositories.php" class="text-muted">Repositories</a></li>
                        <li><a href="about.php" class="text-muted">About</a></li>
                        <li><a href="contact.php" class="text-muted">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <h5>Resources</h5>
                    <ul class="list-unstyled">
                        <li><a href="faq.php" class="text-muted">FAQ</a></li>
                        <li><a href="guidelines.php" class="text-muted">Submission Guidelines</a></li>
                        <li><a href="privacy-policy.php" class="text-muted">Privacy Policy</a></li>
                        <li><a href="terms-of-service.php" class="text-muted">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Contact</h5>
                    <address class="text-muted">
                        <p><i class="fas fa-map-marker-alt me-2"></i> PUP Biñan Campus, Biñan, Laguna</p>
                        <p><i class="fas fa-phone me-2"></i> (123) 456-7890</p>
                        <p><i class="fas fa-envelope me-2"></i> intelhub@pup.edu.ph</p>
                    </address>
                </div>
            </div>
            <hr class="my-4 bg-secondary">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 text-muted">&copy; <?php echo date('Y'); ?> IntelHub - PUP Biñan Campus. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0 text-muted">Designed with <i class="fas fa-heart text-danger"></i> for the academic community</p>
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