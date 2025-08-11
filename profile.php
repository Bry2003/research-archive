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
$user_role = $_SESSION['role'] ?? 'Student';
$user_department = $_SESSION['department'] ?? 'Not specified';

// Initialize variables for form data
$name = $user_name;
$email = $user_email;
$department = $user_department;
$current_password = $new_password = $confirm_password = "";
$name_err = $email_err = $current_password_err = $new_password_err = $confirm_password_err = "";
$profile_update_success = $password_update_success = false;

// Process profile update form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_profile"])) {
    // Validate name
    if (empty(trim($_POST["name"]))) {
        $name_err = "Please enter your name.";
    } else {
        $name = trim($_POST["name"]);
    }
    
    // Validate email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter your email.";
    } else {
        $email = trim($_POST["email"]);
        // Check if email is valid
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $email_err = "Please enter a valid email address.";
        }
    }
    
    // Get department
    $department = trim($_POST["department"]);
    
    // If there are no errors, update profile
    if (empty($name_err) && empty($email_err)) {
        // In a real application, you would update the user's profile in the database
        // For demo purposes, we'll just update the session variables
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        $_SESSION['department'] = $department;
        
        // Handle profile picture upload
        if (isset($_FILES["profile_picture"]) && $_FILES["profile_picture"]["error"] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $file_type = $_FILES["profile_picture"]["type"];
            
            if (in_array($file_type, $allowed_types)) {
                // In a real application, you would move the uploaded file to a permanent location
                // and update the file path in the database
                // For demo purposes, we'll just update the session variable
                $profile_picture = 'assets/images/uploaded-profile.jpg'; // Simulated path
                $_SESSION['profile_picture'] = $profile_picture;
            }
        }
        
        $profile_update_success = true;
    }
}

// Process password change form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["change_password"])) {
    // Validate current password
    if (empty(trim($_POST["current_password"]))) {
        $current_password_err = "Please enter your current password.";
    } else {
        $current_password = trim($_POST["current_password"]);
        // In a real application, you would verify the current password against the stored hash
        // For demo purposes, we'll just check if it's not empty
    }
    
    // Validate new password
    if (empty(trim($_POST["new_password"]))) {
        $new_password_err = "Please enter a new password.";
    } elseif (strlen(trim($_POST["new_password"])) < 6) {
        $new_password_err = "Password must have at least 6 characters.";
    } else {
        $new_password = trim($_POST["new_password"]);
    }
    
    // Validate confirm password
    if (empty(trim($_POST["confirm_password"]))) {
        $confirm_password_err = "Please confirm your password.";
    } else {
        $confirm_password = trim($_POST["confirm_password"]);
        if (empty($new_password_err) && ($new_password != $confirm_password)) {
            $confirm_password_err = "Passwords did not match.";
        }
    }
    
    // If there are no errors, update password
    if (empty($current_password_err) && empty($new_password_err) && empty($confirm_password_err)) {
        // In a real application, you would update the user's password in the database
        // For demo purposes, we'll just set a success flag
        $password_update_success = true;
        
        // Clear form fields
        $current_password = $new_password = $confirm_password = "";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - IntelHub | PUP Biñan Research Repository</title>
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
                            <li><a class="dropdown-item active" href="profile.php"><i class="fas fa-user me-2"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="my-repositories.php"><i class="fas fa-folder me-2"></i> My Repositories</a></li>
                            <li><a class="dropdown-item" href="upload.php"><i class="fas fa-upload me-2"></i> Upload Research</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Profile Section -->
    <?php include 'includes/admin-nav.php'; ?>
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">My Profile</h2>
            
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3 mb-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <img src="<?php echo $profile_picture; ?>" alt="Profile Picture" class="rounded-circle img-thumbnail mb-3" width="150" height="150">
                            <h5><?php echo $user_name; ?></h5>
                            <p class="text-muted"><?php echo $user_role; ?></p>
                            <p class="text-muted small"><?php echo $user_department; ?></p>
                            <div class="d-grid gap-2">
                                <a href="my-repositories.php" class="btn btn-outline-primary">
                                    <i class="fas fa-folder me-2"></i> My Repositories
                                </a>
                                <a href="upload.php" class="btn btn-outline-success">
                                    <i class="fas fa-upload me-2"></i> Upload Research
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Main Content -->
                <div class="col-lg-9">
                    <div class="card mb-4">
                        <div class="card-header">
                            <ul class="nav nav-tabs card-header-tabs" id="profileTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="true">
                                        <i class="fas fa-user me-2"></i> Profile Information
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab" aria-controls="security" aria-selected="false">
                                        <i class="fas fa-lock me-2"></i> Security
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="preferences-tab" data-bs-toggle="tab" data-bs-target="#preferences" type="button" role="tab" aria-controls="preferences" aria-selected="false">
                                        <i class="fas fa-cog me-2"></i> Preferences
                                    </button>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content" id="profileTabsContent">
                                <!-- Profile Information Tab -->
                                <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                    <?php if ($profile_update_success): ?>
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <strong>Success!</strong> Your profile has been updated successfully.
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
                                        <div class="mb-3">
                                            <label for="profilePicture" class="form-label">Profile Picture</label>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo $profile_picture; ?>" alt="Current Profile Picture" class="rounded-circle me-3" width="64" height="64">
                                                <div class="flex-grow-1">
                                                    <input class="form-control" type="file" id="profilePicture" name="profile_picture" accept="image/*">
                                                    <div class="form-text">Recommended size: 300x300 pixels. Max file size: 2MB.</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Full Name</label>
                                            <input type="text" class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" id="name" name="name" value="<?php echo $name; ?>" required>
                                            <div class="invalid-feedback"><?php echo $name_err; ?></div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email Address</label>
                                            <input type="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" id="email" name="email" value="<?php echo $email; ?>" required>
                                            <div class="invalid-feedback"><?php echo $email_err; ?></div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="department" class="form-label">Department</label>
                                            <select class="form-select" id="department" name="department">
                                                <option value="" <?php echo ($department === '') ? 'selected' : ''; ?>>Select Department</option>
                                                <option value="College of Computer and Information Sciences" <?php echo ($department === 'College of Computer and Information Sciences') ? 'selected' : ''; ?>>College of Computer and Information Sciences</option>
                                                <option value="College of Business Administration" <?php echo ($department === 'College of Business Administration') ? 'selected' : ''; ?>>College of Business Administration</option>
                                                <option value="College of Engineering" <?php echo ($department === 'College of Engineering') ? 'selected' : ''; ?>>College of Engineering</option>
                                                <option value="College of Education" <?php echo ($department === 'College of Education') ? 'selected' : ''; ?>>College of Education</option>
                                                <option value="College of Arts and Sciences" <?php echo ($department === 'College of Arts and Sciences') ? 'selected' : ''; ?>>College of Arts and Sciences</option>
                                                <option value="College of Social Sciences and Development" <?php echo ($department === 'College of Social Sciences and Development') ? 'selected' : ''; ?>>College of Social Sciences and Development</option>
                                                <option value="College of Human Kinetics" <?php echo ($department === 'College of Human Kinetics') ? 'selected' : ''; ?>>College of Human Kinetics</option>
                                                <option value="Other" <?php echo ($department === 'Other') ? 'selected' : ''; ?>>Other</option>
                                            </select>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="bio" class="form-label">Bio (Optional)</label>
                                            <textarea class="form-control" id="bio" name="bio" rows="3" placeholder="Tell us about yourself..."></textarea>
                                        </div>
                                        
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <button type="submit" name="update_profile" class="btn btn-primary">
                                                <i class="fas fa-save me-2"></i> Save Changes
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                
                                <!-- Security Tab -->
                                <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="security-tab">
                                    <?php if ($password_update_success): ?>
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <strong>Success!</strong> Your password has been updated successfully.
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <h5 class="mb-4">Change Password</h5>
                                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                                        <div class="mb-3">
                                            <label for="currentPassword" class="form-label">Current Password</label>
                                            <input type="password" class="form-control <?php echo (!empty($current_password_err)) ? 'is-invalid' : ''; ?>" id="currentPassword" name="current_password" required>
                                            <div class="invalid-feedback"><?php echo $current_password_err; ?></div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="newPassword" class="form-label">New Password</label>
                                            <input type="password" class="form-control <?php echo (!empty($new_password_err)) ? 'is-invalid' : ''; ?>" id="newPassword" name="new_password" required>
                                            <div class="invalid-feedback"><?php echo $new_password_err; ?></div>
                                            <div class="form-text">Password must be at least 6 characters long.</div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="confirmPassword" class="form-label">Confirm New Password</label>
                                            <input type="password" class="form-control <?php echo (!empty($confirm_password_err)) ? 'is-invalid' : ''; ?>" id="confirmPassword" name="confirm_password" required>
                                            <div class="invalid-feedback"><?php echo $confirm_password_err; ?></div>
                                        </div>
                                        
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <button type="submit" name="change_password" class="btn btn-primary">
                                                <i class="fas fa-key me-2"></i> Change Password
                                            </button>
                                        </div>
                                    </form>
                                    
                                    <hr class="my-4">
                                    
                                    <h5 class="mb-4">Connected Accounts</h5>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fab fa-google text-danger fa-2x me-3"></i>
                                            <div>
                                                <h6 class="mb-0">Google</h6>
                                                <p class="text-muted mb-0 small">Connected to <?php echo $user_email; ?></p>
                                            </div>
                                        </div>
                                        <button class="btn btn-sm btn-outline-danger">Disconnect</button>
                                    </div>
                                </div>
                                
                                <!-- Preferences Tab -->
                                <div class="tab-pane fade" id="preferences" role="tabpanel" aria-labelledby="preferences-tab">
                                    <h5 class="mb-4">Notification Settings</h5>
                                    <form>
                                        <div class="mb-3 form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                                            <label class="form-check-label" for="emailNotifications">Email Notifications</label>
                                            <div class="form-text">Receive email notifications about new research uploads, comments, and system updates.</div>
                                        </div>
                                        
                                        <div class="mb-3 form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="researchAlerts" checked>
                                            <label class="form-check-label" for="researchAlerts">Research Alerts</label>
                                            <div class="form-text">Get notified when new research is uploaded in your areas of interest.</div>
                                        </div>
                                        
                                        <div class="mb-3 form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="activitySummary" checked>
                                            <label class="form-check-label" for="activitySummary">Weekly Activity Summary</label>
                                            <div class="form-text">Receive a weekly summary of activity related to your research papers.</div>
                                        </div>
                                        
                                        <hr class="my-4">
                                        
                                        <h5 class="mb-4">Privacy Settings</h5>
                                        
                                        <div class="mb-3 form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="publicProfile" checked>
                                            <label class="form-check-label" for="publicProfile">Public Profile</label>
                                            <div class="form-text">Allow other users to view your profile information.</div>
                                        </div>
                                        
                                        <div class="mb-3 form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="showEmail">
                                            <label class="form-check-label" for="showEmail">Show Email Address</label>
                                            <div class="form-text">Display your email address on your public profile.</div>
                                        </div>
                                        
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save me-2"></i> Save Preferences
                                            </button>
                                        </div>
                                    </form>
                                </div>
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