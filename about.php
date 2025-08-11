<?php
// Start session
session_start();

// Check if user is logged in
$logged_in = isset($_SESSION['user_id']);
$user_name = $_SESSION['name'] ?? '';
$profile_picture = $_SESSION['profile_picture'] ?? 'assets/images/default-profile.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - IntelHub | PUP Biñan Research Repository</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Favicon -->
    <link rel="icon" href="assets/images/information-about-us-icon-16.png" type="image/x-icon">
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
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="repositories.php">Repositories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="about.php">About</a>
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

    <!-- Hero Section -->
    <section class="bg-maroon text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">About IntelHub</h1>
                    <p class="lead">The premier research repository system of the Polytechnic University of the Philippines - Biñan Campus</p>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="assets/images/about-hero.svg" alt="About IntelHub" class="img-fluid" width="400">
                </div>
            </div>
        </div>
    </section>

    <!-- About IntelHub Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center mb-5">
                    <h2 class="section-title">Our Mission</h2>
                    <p class="lead text-muted">To provide a centralized, accessible, and secure platform for storing, sharing, and discovering academic research produced by the PUP Biñan Campus community.</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon bg-primary bg-gradient text-white rounded-circle mb-3">
                                <i class="fas fa-book"></i>
                            </div>
                            <h4>Knowledge Repository</h4>
                            <p class="text-muted">A comprehensive digital archive of research papers, theses, dissertations, and academic publications from PUP Biñan Campus.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon bg-success bg-gradient text-white rounded-circle mb-3">
                                <i class="fas fa-users"></i>
                            </div>
                            <h4>Collaborative Platform</h4>
                            <p class="text-muted">Facilitating collaboration between students, faculty, and researchers to enhance academic discourse and innovation.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon bg-info bg-gradient text-white rounded-circle mb-3">
                                <i class="fas fa-globe"></i>
                            </div>
                            <h4>Global Access</h4>
                            <p class="text-muted">Making PUP Biñan's research accessible to the global academic community, increasing visibility and impact.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About PUP Biñan Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="assets/images/pup-binan-campus.jpg" alt="PUP Biñan Campus" class="img-fluid rounded shadow">
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title">About PUP Biñan Campus</h2>
                    <p>The Polytechnic University of the Philippines - Biñan Campus is one of the satellite campuses of the premier state university in the Philippines. Located in Biñan City, Laguna, it offers quality education to students in the southern Luzon region.</p>
                    <p>Established to provide accessible education to deserving students, PUP Biñan Campus has grown to become a center of excellence in various academic disciplines, producing graduates who excel in their respective fields.</p>
                    <p>The campus offers undergraduate programs in Business Administration, Computer Science, Engineering, Education, and other fields, with a focus on practical skills development and research.</p>
                    <div class="mt-4">
                        <a href="https://www.pup.edu.ph" target="_blank" class="btn btn-maroon">Visit Official PUP Website</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- IntelHub Features Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Key Features of IntelHub</h2>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="d-flex">
                        <div class="feature-icon-small bg-primary bg-gradient text-white rounded-circle flex-shrink-0 me-3">
                            <i class="fas fa-search"></i>
                        </div>
                        <div>
                            <h5>Advanced Search</h5>
                            <p class="text-muted">Powerful search functionality allowing users to find research papers by keywords, authors, departments, year, and more.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex">
                        <div class="feature-icon-small bg-primary bg-gradient text-white rounded-circle flex-shrink-0 me-3">
                            <i class="fas fa-upload"></i>
                        </div>
                        <div>
                            <h5>Easy Submission</h5>
                            <p class="text-muted">Streamlined process for uploading research papers with comprehensive metadata and file management.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex">
                        <div class="feature-icon-small bg-primary bg-gradient text-white rounded-circle flex-shrink-0 me-3">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div>
                            <h5>Secure Access</h5>
                            <p class="text-muted">Robust authentication system with Google account integration and role-based access control.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex">
                        <div class="feature-icon-small bg-primary bg-gradient text-white rounded-circle flex-shrink-0 me-3">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <div>
                            <h5>Analytics Dashboard</h5>
                            <p class="text-muted">Comprehensive statistics and metrics on research views, downloads, and impact.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex">
                        <div class="feature-icon-small bg-primary bg-gradient text-white rounded-circle flex-shrink-0 me-3">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div>
                            <h5>Year-Based Organization</h5>
                            <p class="text-muted">Chronological organization of research papers for easy browsing and historical reference.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex">
                        <div class="feature-icon-small bg-primary bg-gradient text-white rounded-circle flex-shrink-0 me-3">
                            <i class="fas fa-share-alt"></i>
                        </div>
                        <div>
                            <h5>Social Sharing</h5>
                            <p class="text-muted">Integrated tools for sharing research papers across social media and academic platforms.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center mb-5">Our Team</h2>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h5 class="card-title">Caballero Bryan</h5>
                            <p class="text-muted">Project Director</p>
                            <p class="small">BSIT STUDENT</p>
                            <div class="social-icons">
                                <a href="#" class="text-muted me-2"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="text-muted me-2"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="text-muted"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h5 class="card-title">Cardeno Raven S</h5>
                            <p class="text-muted">Research Coordinator</p>
                            <p class="small">BSIT STUDENT</p>
                            <div class="social-icons">
                                <a href="#" class="text-muted me-2"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="text-muted me-2"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="text-muted"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h5 class="card-title">Mendoza Enzo</h5>
                            <p class="text-muted">System Architect</p>
                            <p class="small">BSIT STUDENT</p>
                            <div class="social-icons">
                                <a href="#" class="text-muted me-2"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="text-muted me-2"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="text-muted"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        
                        <div class="card-body text-center">
                            <h5 class="card-title">Ibarbia Christian</h5>
                            <p class="text-muted">UI/UX Designer</p>
                            <p class="small">BSIT STUDENT</p>
                            <div class="social-icons">
                                <a href="#" class="text-muted me-2"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="text-muted me-2"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="text-muted"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Frequently Asked Questions</h2>
            
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    Who can upload research papers to IntelHub?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Currently, IntelHub accepts research paper submissions from students, faculty, and staff of the Polytechnic University of the Philippines - Biñan Campus. All users must register and have their accounts verified before uploading content.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    What types of research can be uploaded?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>IntelHub accepts various types of academic research including:</p>
                                    <ul>
                                        <li>Undergraduate theses and capstone projects</li>
                                        <li>Graduate theses and dissertations</li>
                                        <li>Faculty research papers</li>
                                        <li>Conference papers and presentations</li>
                                        <li>Published journal articles (where copyright allows)</li>
                                        <li>Technical reports and working papers</li>
                                    </ul>
                                    <p>All submissions must adhere to academic integrity standards and proper citation practices.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    How is research organized in the system?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Research papers in IntelHub are organized using multiple classification methods:</p>
                                    <ul>
                                        <li><strong>By Year:</strong> Chronological organization based on publication date</li>
                                        <li><strong>By Department:</strong> Categorized according to academic departments</li>
                                        <li><strong>By Category:</strong> Grouped by research fields and disciplines</li>
                                        <li><strong>By Author:</strong> Searchable by researcher names</li>
                                        <li><strong>By Keywords:</strong> Tagged with relevant keywords for easy discovery</li>
                                    </ul>
                                    <p>This multi-faceted organization allows for flexible browsing and searching based on user preferences.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    Is there a review process for uploaded research?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Yes, all research papers uploaded to IntelHub undergo a verification process before being published in the repository. This process includes:</p>
                                    <ol>
                                        <li>Initial submission review for completeness</li>
                                        <li>Verification of author credentials</li>
                                        <li>Basic plagiarism check</li>
                                        <li>Metadata validation</li>
                                        <li>Final approval by department coordinators</li>
                                    </ol>
                                    <p>This process ensures the quality and integrity of the research available in the repository.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    How can I cite research papers from IntelHub?
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Each research paper in IntelHub includes recommended citation formats in various styles (APA, MLA, Chicago, etc.). Users can copy these pre-formatted citations or use the DOI (Digital Object Identifier) when available for accurate referencing.</p>
                                    <p>The system also provides integration with citation management tools like Zotero, Mendeley, and EndNote for easy reference management.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-maroon text-white text-center">
        <div class="container">
            <h2 class="mb-4">Ready to contribute to our knowledge repository?</h2>
            <p class="lead mb-4">Join our growing community of researchers and share your academic work with the world.</p>
            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                <?php if ($logged_in): ?>
                    <a href="upload.php" class="btn btn-light btn-lg px-4 gap-3">
                        <i class="fas fa-upload me-2"></i> Upload Your Research
                    </a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-light btn-lg px-4 gap-3">
                        <i class="fas fa-user-plus me-2"></i> Register Now
                    </a>
                    <a href="login.php" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-sign-in-alt me-2"></i> Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5>IntelHub</h5>
                    <p>The premier research repository system of the Polytechnic University of the Philippines - Biñan Campus.</p>
                    <div class="social-icons">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                        <li><a href="repositories.php" class="text-white text-decoration-none">Repositories</a></li>
                        <li><a href="about.php" class="text-white text-decoration-none">About</a></li>
                        <li><a href="contact.php" class="text-white text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                    <h5>Resources</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white text-decoration-none">User Guide</a></li>
                        <li><a href="#" class="text-white text-decoration-none">FAQs</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Privacy Policy</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4">
                    <h5>Contact Us</h5>
                    <address class="mb-0">
                        <p><i class="fas fa-map-marker-alt me-2"></i> PUP Biñan Campus, Biñan City, Laguna</p>
                        <p><i class="fas fa-phone me-2"></i> (123) 456-7890</p>
                        <p><i class="fas fa-envelope me-2"></i> intelhub@pup.edu.ph</p>
                    </address>
                </div>
            </div>
            <hr class="my-4">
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