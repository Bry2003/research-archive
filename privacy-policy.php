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
    <title>Privacy Policy - IntelHub | PUP Biñan Research Repository</title>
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

    <!-- Privacy Policy Header -->
    <section class="bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Privacy Policy</h1>
                    <p class="lead">Last Updated: <?php echo date('F d, Y'); ?></p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Privacy Policy Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5">
                            <div class="privacy-content">
                                <div class="mb-5">
                                    <h2 class="mb-4">1. Introduction</h2>
                                    <p>Welcome to IntelHub ("we," "our," or "us"), the web-based research repository system of the Polytechnic University of the Philippines (Biñan Campus). We are committed to protecting your privacy and ensuring the security of your personal information.</p>
                                    <p>This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website or use our services. Please read this Privacy Policy carefully. By accessing or using our service, you acknowledge that you have read, understood, and agree to be bound by all the terms outlined in this Privacy Policy.</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">2. Information We Collect</h2>
                                    <p>We collect several types of information from and about users of our website, including:</p>
                                    
                                    <h5 class="mt-4">2.1 Personal Information</h5>
                                    <p>When you register for an account, upload research papers, or contact us, we may collect personally identifiable information, such as:</p>
                                    <ul>
                                        <li>Full name</li>
                                        <li>Email address</li>
                                        <li>Profile picture</li>
                                        <li>Academic information (department, course, year level)</li>
                                        <li>Contact information</li>
                                    </ul>
                                    
                                    <h5 class="mt-4">2.2 Research Information</h5>
                                    <p>When you upload research papers or other academic content, we collect information related to your submissions, including:</p>
                                    <ul>
                                        <li>Research title, abstract, and keywords</li>
                                        <li>Author information</li>
                                        <li>Publication date</li>
                                        <li>Research category and field</li>
                                        <li>Uploaded files and documents</li>
                                    </ul>
                                    
                                    <h5 class="mt-4">2.3 Usage Information</h5>
                                    <p>We automatically collect certain information about your device and how you interact with our website, including:</p>
                                    <ul>
                                        <li>IP address</li>
                                        <li>Browser type and version</li>
                                        <li>Operating system</li>
                                        <li>Pages visited and time spent on those pages</li>
                                        <li>Referring website addresses</li>
                                        <li>Search terms used to reach our website</li>
                                    </ul>
                                    
                                    <h5 class="mt-4">2.4 Information from Third-Party Services</h5>
                                    <p>If you choose to log in using Google authentication, we may receive certain information from your Google account, such as:</p>
                                    <ul>
                                        <li>Name</li>
                                        <li>Email address</li>
                                        <li>Profile picture</li>
                                    </ul>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">3. How We Use Your Information</h2>
                                    <p>We use the information we collect for various purposes, including:</p>
                                    
                                    <h5 class="mt-4">3.1 Provide and Maintain the Service</h5>
                                    <ul>
                                        <li>Create and manage user accounts</li>
                                        <li>Process and display uploaded research papers</li>
                                        <li>Enable search and discovery of research content</li>
                                        <li>Facilitate communication between users</li>
                                    </ul>
                                    
                                    <h5 class="mt-4">3.2 Improve and Personalize the Service</h5>
                                    <ul>
                                        <li>Analyze usage patterns to enhance user experience</li>
                                        <li>Develop new features and functionality</li>
                                        <li>Personalize content recommendations</li>
                                        <li>Troubleshoot and fix issues</li>
                                    </ul>
                                    
                                    <h5 class="mt-4">3.3 Communication</h5>
                                    <ul>
                                        <li>Send administrative emails (e.g., account verification, password reset)</li>
                                        <li>Provide updates about the service</li>
                                        <li>Respond to inquiries and support requests</li>
                                        <li>Send notifications about activity related to your account or content</li>
                                    </ul>
                                    
                                    <h5 class="mt-4">3.4 Security and Compliance</h5>
                                    <ul>
                                        <li>Protect against unauthorized access and misuse</li>
                                        <li>Detect and prevent fraudulent activities</li>
                                        <li>Comply with legal obligations</li>
                                        <li>Enforce our Terms of Service</li>
                                    </ul>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">4. How We Share Your Information</h2>
                                    <p>We may share your information in the following circumstances:</p>
                                    
                                    <h5 class="mt-4">4.1 Public Content</h5>
                                    <p>Research papers and associated metadata that you choose to make public will be accessible to all users of the service. Your name as the author or contributor will be displayed alongside the content you upload.</p>
                                    
                                    <h5 class="mt-4">4.2 Service Providers</h5>
                                    <p>We may share your information with third-party service providers who perform services on our behalf, such as:</p>
                                    <ul>
                                        <li>Hosting and cloud storage providers</li>
                                        <li>Email and communication service providers</li>
                                        <li>Analytics providers</li>
                                        <li>Security and fraud prevention services</li>
                                    </ul>
                                    <p>These service providers are contractually obligated to use your information only for the purposes of providing services to us and in accordance with this Privacy Policy.</p>
                                    
                                    <h5 class="mt-4">4.3 Legal Requirements</h5>
                                    <p>We may disclose your information if required to do so by law or in response to valid requests by public authorities (e.g., a court or government agency).</p>
                                    
                                    <h5 class="mt-4">4.4 Protection of Rights</h5>
                                    <p>We may disclose your information when we believe in good faith that disclosure is necessary to protect our rights, enforce our Terms of Service, investigate fraud, or protect the safety of our users or the public.</p>
                                    
                                    <h5 class="mt-4">4.5 Academic and Research Purposes</h5>
                                    <p>With your consent, we may share anonymized or aggregated data with academic institutions or research organizations for educational and research purposes.</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">5. Data Security</h2>
                                    <p>We implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. These measures include:</p>
                                    <ul>
                                        <li>Encryption of sensitive data</li>
                                        <li>Secure user authentication</li>
                                        <li>Regular security assessments</li>
                                        <li>Access controls and authorization procedures</li>
                                        <li>Secure backup systems</li>
                                    </ul>
                                    <p>However, no method of transmission over the Internet or electronic storage is 100% secure. While we strive to use commercially acceptable means to protect your personal information, we cannot guarantee its absolute security.</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">6. Data Retention</h2>
                                    <p>We will retain your personal information only for as long as necessary to fulfill the purposes outlined in this Privacy Policy, unless a longer retention period is required or permitted by law. The criteria used to determine our retention periods include:</p>
                                    <ul>
                                        <li>The length of time we have an ongoing relationship with you</li>
                                        <li>Whether there is a legal obligation to which we are subject</li>
                                        <li>Whether retention is advisable in light of our legal position (such as for statutes of limitations, litigation, or regulatory investigations)</li>
                                    </ul>
                                    <p>Research papers and academic content may be retained indefinitely as part of the permanent repository collection, unless you specifically request their removal.</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">7. Your Rights and Choices</h2>
                                    <p>Depending on your location, you may have certain rights regarding your personal information, including:</p>
                                    
                                    <h5 class="mt-4">7.1 Access and Update</h5>
                                    <p>You can access and update your personal information through your account settings. If you need assistance, please contact us using the information provided in the "Contact Us" section.</p>
                                    
                                    <h5 class="mt-4">7.2 Data Portability</h5>
                                    <p>You may request a copy of your personal information in a structured, commonly used, and machine-readable format.</p>
                                    
                                    <h5 class="mt-4">7.3 Deletion</h5>
                                    <p>You may request the deletion of your personal information, subject to certain exceptions provided by law. Note that we may need to retain certain information for record-keeping purposes, to complete transactions, or to comply with our legal obligations.</p>
                                    
                                    <h5 class="mt-4">7.4 Objection and Restriction</h5>
                                    <p>You may object to the processing of your personal information or request that we restrict the processing of your personal information in certain circumstances.</p>
                                    
                                    <h5 class="mt-4">7.5 Withdraw Consent</h5>
                                    <p>If we rely on your consent to process your personal information, you have the right to withdraw your consent at any time. However, this will not affect the lawfulness of processing based on consent before its withdrawal.</p>
                                    
                                    <h5 class="mt-4">7.6 Opt-Out of Communications</h5>
                                    <p>You can opt out of receiving promotional communications from us by following the unsubscribe instructions included in each communication or by adjusting your notification preferences in your account settings.</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">8. Cookies and Tracking Technologies</h2>
                                    <p>We use cookies and similar tracking technologies to collect information about your browsing activities and to improve your experience on our website. Cookies are small text files that are stored on your device when you visit a website.</p>
                                    <p>We use the following types of cookies:</p>
                                    <ul>
                                        <li><strong>Essential Cookies:</strong> Necessary for the website to function properly.</li>
                                        <li><strong>Analytical/Performance Cookies:</strong> Help us understand how visitors interact with our website.</li>
                                        <li><strong>Functionality Cookies:</strong> Allow the website to remember choices you make and provide enhanced features.</li>
                                        <li><strong>Targeting Cookies:</strong> Record your visit to the website, the pages you have visited, and the links you have followed.</li>
                                    </ul>
                                    <p>You can control cookies through your browser settings. However, if you disable cookies, some features of our website may not function properly.</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">9. Third-Party Links</h2>
                                    <p>Our website may contain links to third-party websites, plugins, and applications. Clicking on those links or enabling those connections may allow third parties to collect or share data about you. We do not control these third-party websites and are not responsible for their privacy statements. We encourage you to read the privacy policy of every website you visit.</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">10. Children's Privacy</h2>
                                    <p>Our service is not intended for individuals under the age of 18. We do not knowingly collect personal information from children under 18. If we become aware that we have collected personal information from a child under 18 without verification of parental consent, we will take steps to remove that information from our servers.</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">11. Changes to This Privacy Policy</h2>
                                    <p>We may update our Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page and updating the "Last Updated" date at the top of this Privacy Policy.</p>
                                    <p>You are advised to review this Privacy Policy periodically for any changes. Changes to this Privacy Policy are effective when they are posted on this page.</p>
                                </div>
                                
                                <div class="mb-5">
                                    <h2 class="mb-4">12. Contact Us</h2>
                                    <p>If you have any questions about this Privacy Policy, please contact us at:</p>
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
                                <p>By using the IntelHub service, you acknowledge that you have read and understood this Privacy Policy and agree to its terms.</p>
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