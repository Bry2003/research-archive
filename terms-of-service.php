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
    <title>Terms of Service - IntelHub | PUP Biñan Research Repository</title>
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

    <!-- Terms of Service Header -->
    <section class="bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Terms of Service</h1>
                    <p class="lead">Last Updated: <?php echo date('F d, Y'); ?></p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Terms of Service</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Terms of Service Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5">
                            <div class="terms-content">
                                <div class="mb-5">
                                    <h2 class="mb-4">1. Introduction</h2>
                                    <p>Welcome to IntelHub, the web-based research repository system of the Polytechnic University of the Philippines (Biñan Campus). These Terms of Service ("Terms") govern your access to and use of the IntelHub website, services, and applications (collectively, the "Service").</p>
                                    <p>By accessing or using the Service, you agree to be bound by these Terms. If you disagree with any part of the Terms, you may not access the Service. The Service is owned and operated by the Polytechnic University of the Philippines - Biñan Campus ("PUP Biñan", "we", "us", or "our").</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">2. Definitions</h2>
                                    <p>Throughout these Terms, we use certain defined terms:</p>
                                    <ul>
                                        <li><strong>"Content"</strong> refers to all research papers, theses, dissertations, articles, data, text, images, videos, audio, and other materials that are uploaded, submitted, or otherwise made available through the Service.</li>
                                        <li><strong>"User"</strong> refers to any individual who accesses or uses the Service, including registered and unregistered users.</li>
                                        <li><strong>"Account"</strong> refers to a registered user's profile and associated information on the Service.</li>
                                        <li><strong>"Contributor"</strong> refers to a User who uploads or submits Content to the Service.</li>
                                    </ul>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">3. Account Registration and Security</h2>
                                    <p>To access certain features of the Service, you may be required to register for an account. When you register, you agree to provide accurate, current, and complete information about yourself as prompted by the registration form.</p>
                                    <p>You are responsible for:</p>
                                    <ul>
                                        <li>Maintaining the confidentiality of your account password and login information.</li>
                                        <li>All activities that occur under your account.</li>
                                        <li>Notifying us immediately of any unauthorized use of your account or any other breach of security.</li>
                                    </ul>
                                    <p>We reserve the right to disable any user account if we believe you have violated any provision of these Terms or if your account has been inactive for an extended period.</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">4. Content Submission and Licensing</h2>
                                    <p>By submitting Content to the Service, you:</p>
                                    <ul>
                                        <li>Represent and warrant that you own or have the necessary rights, licenses, consents, and permissions to use and authorize us to use the Content.</li>
                                        <li>Grant PUP Biñan a non-exclusive, royalty-free, worldwide, perpetual license to use, store, display, reproduce, modify, create derivative works, and distribute the Content for the purposes of operating, developing, and improving the Service.</li>
                                        <li>Understand that your Content may be viewed by other users of the Service according to the privacy settings you select.</li>
                                    </ul>
                                    <p>You retain all ownership rights to your Content. However, by submitting Content to the Service, you acknowledge that it may be made available to other users in accordance with the purpose of the Service and your account settings.</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">5. Acceptable Use Policy</h2>
                                    <p>You agree not to use the Service to:</p>
                                    <ul>
                                        <li>Upload, submit, or otherwise make available any Content that is unlawful, harmful, threatening, abusive, harassing, defamatory, vulgar, obscene, invasive of another's privacy, or otherwise objectionable.</li>
                                        <li>Impersonate any person or entity, or falsely state or otherwise misrepresent your affiliation with a person or entity.</li>
                                        <li>Upload, submit, or otherwise make available any Content that infringes any patent, trademark, trade secret, copyright, or other proprietary rights of any party.</li>
                                        <li>Upload, submit, or otherwise make available any unsolicited or unauthorized advertising, promotional materials, "junk mail," "spam," "chain letters," or any other form of solicitation.</li>
                                        <li>Upload, submit, or otherwise make available any material that contains software viruses or any other computer code, files, or programs designed to interrupt, destroy, or limit the functionality of any computer software or hardware or telecommunications equipment.</li>
                                        <li>Interfere with or disrupt the Service or servers or networks connected to the Service.</li>
                                        <li>Violate any applicable local, state, national, or international law.</li>
                                    </ul>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">6. Intellectual Property Rights</h2>
                                    <p>The Service and its original content (excluding Content submitted by users), features, and functionality are and will remain the exclusive property of PUP Biñan and its licensors. The Service is protected by copyright, trademark, and other laws of both the Philippines and foreign countries.</p>
                                    <p>Our trademarks and trade dress may not be used in connection with any product or service without the prior written consent of PUP Biñan.</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">7. Copyright Infringement</h2>
                                    <p>If you believe that any Content on the Service infringes upon your copyright, please notify us by providing the following information:</p>
                                    <ul>
                                        <li>A physical or electronic signature of the copyright owner or a person authorized to act on their behalf.</li>
                                        <li>Identification of the copyrighted work claimed to have been infringed.</li>
                                        <li>Identification of the material that is claimed to be infringing or to be the subject of infringing activity and that is to be removed.</li>
                                        <li>Information reasonably sufficient to permit us to contact you, such as an address, telephone number, and email address.</li>
                                        <li>A statement that you have a good faith belief that use of the material in the manner complained of is not authorized by the copyright owner, its agent, or the law.</li>
                                        <li>A statement that the information in the notification is accurate, and, under penalty of perjury, that you are authorized to act on behalf of the copyright owner.</li>
                                    </ul>
                                    <p>Notices of copyright infringement should be sent to <a href="mailto:intelhub@pup.edu.ph">intelhub@pup.edu.ph</a>.</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">8. Termination</h2>
                                    <p>We may terminate or suspend your account and access to the Service immediately, without prior notice or liability, for any reason whatsoever, including without limitation if you breach the Terms.</p>
                                    <p>Upon termination, your right to use the Service will immediately cease. If you wish to terminate your account, you may simply discontinue using the Service or contact us to request account deletion.</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">9. Limitation of Liability</h2>
                                    <p>In no event shall PUP Biñan, its officers, directors, employees, or agents, be liable to you for any direct, indirect, incidental, special, punitive, or consequential damages whatsoever resulting from:</p>
                                    <ul>
                                        <li>Any errors, mistakes, or inaccuracies of Content.</li>
                                        <li>Personal injury or property damage, of any nature whatsoever, resulting from your access to and use of the Service.</li>
                                        <li>Any unauthorized access to or use of our secure servers and/or any and all personal information stored therein.</li>
                                        <li>Any interruption or cessation of transmission to or from the Service.</li>
                                        <li>Any bugs, viruses, trojan horses, or the like, which may be transmitted to or through the Service by any third party.</li>
                                        <li>Any errors or omissions in any Content or for any loss or damage of any kind incurred as a result of your use of any Content posted, emailed, transmitted, or otherwise made available via the Service.</li>
                                    </ul>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">10. Disclaimer</h2>
                                    <p>The Service is provided on an "AS IS" and "AS AVAILABLE" basis. PUP Biñan expressly disclaims all warranties of any kind, whether express or implied, including, but not limited to, the implied warranties of merchantability, fitness for a particular purpose, and non-infringement.</p>
                                    <p>PUP Biñan makes no warranty that:</p>
                                    <ul>
                                        <li>The Service will meet your requirements.</li>
                                        <li>The Service will be uninterrupted, timely, secure, or error-free.</li>
                                        <li>The results that may be obtained from the use of the Service will be accurate or reliable.</li>
                                        <li>The quality of any products, services, information, or other material purchased or obtained by you through the Service will meet your expectations.</li>
                                    </ul>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">11. Governing Law</h2>
                                    <p>These Terms shall be governed and construed in accordance with the laws of the Republic of the Philippines, without regard to its conflict of law provisions.</p>
                                    <p>Our failure to enforce any right or provision of these Terms will not be considered a waiver of those rights. If any provision of these Terms is held to be invalid or unenforceable by a court, the remaining provisions of these Terms will remain in effect.</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">12. Changes to Terms</h2>
                                    <p>We reserve the right, at our sole discretion, to modify or replace these Terms at any time. If a revision is material, we will provide at least 30 days' notice prior to any new terms taking effect. What constitutes a material change will be determined at our sole discretion.</p>
                                    <p>By continuing to access or use our Service after any revisions become effective, you agree to be bound by the revised terms. If you do not agree to the new terms, you are no longer authorized to use the Service.</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">13. Contact Us</h2>
                                    <p>If you have any questions about these Terms, please contact us at:</p>
                                    <address>
                                        <p><strong>IntelHub Administrator</strong><br>
                                        Polytechnic University of the Philippines - Biñan Campus<br>
                                        Biñan City, Laguna, Philippines<br>
                                        Email: <a href="mailto:intelhub@pup.edu.ph">intelhub@pup.edu.ph</a><br>
                                        Phone: (123) 456-7890</p>
                                    </address>
                                </div>
                            </div>
                            
                            <div class="text-center mt-5">
                                <p>By using the IntelHub service, you acknowledge that you have read, understood, and agree to be bound by these Terms of Service.</p>
                                <a href="index.php" class="btn btn-primary"><i class="fas fa-home me-2"></i> Return to Home</a>
                            </div>
                        </div>
                    </div>
                </div>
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
                        <li><a href="privacy-policy.php" class="text-white text-decoration-none">Privacy Policy</a></li>
                        <li><a href="terms-of-service.php" class="text-white text-decoration-none">Terms of Service</a></li>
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