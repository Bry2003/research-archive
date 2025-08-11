<?php
// Start session
session_start();

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    // Redirect to dashboard
    header("Location: dashboard.php");
    exit();
}

// Initialize variables
$email = $password = "";
$email_err = $password_err = $login_err = "";

// Check if this is an admin login attempt
$isAdminLogin = isset($_GET['admin']) && $_GET['admin'] == 1;

// Process form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // For admin login, we only check the password
    if ($isAdminLogin) {
        // Check if password is empty
        if (empty(trim($_POST["password"]))) {
            $password_err = "Please enter the admin password.";
        } else {
            $password = trim($_POST["password"]);
            // Set email to admin email since it's hidden in the form
            $email = "admin@example.com";
        }
        
        // Validate admin password only
        if (empty($password_err)) {
            // In a real application, this would connect to a database and verify the admin password
            // For demo purposes, we'll use a simple check
            if ($password === "admin123") {
                // Password is correct, start a new session
                session_start();
                
                // Store data in session variables
                $_SESSION["loggedin"] = true;
                $_SESSION["user_id"] = 1;
                $_SESSION["email"] = $email;
                $_SESSION["name"] = "Admin User";
                $_SESSION["role"] = "admin";
                
                // Redirect admin to dashboard
                header("Location: admin-downloads.php");
                exit();
            } else {
                // Display an error message if admin password is invalid
                $login_err = "Invalid admin password.";
            }
        }
    } else {
        // Regular user login - check both email and password
        // Check if email is empty
        if (empty(trim($_POST["email"]))) {
            $email_err = "Please enter your email.";
        } else {
            $email = trim($_POST["email"]);
        }
        
        // Check if password is empty
        if (empty(trim($_POST["password"]))) {
            $password_err = "Please enter your password.";
        } else {
            $password = trim($_POST["password"]);
        }
        
        // Validate credentials
        if (empty($email_err) && empty($password_err)) {
            // In a real application, this would connect to a database and verify the user
            // For demo purposes, we'll use a simple check
            if ($email === "admin@example.com" && $password === "admin123") {
                // Password is correct, start a new session
                session_start();
                
                // Store data in session variables
                $_SESSION["loggedin"] = true;
                $_SESSION["user_id"] = 1;
                $_SESSION["email"] = $email;
                $_SESSION["name"] = "Admin User";
                $_SESSION["role"] = "admin";
                
                // Redirect user to dashboard
                header("Location: dashboard.php");
                exit();
            } else {
                // Display an error message if credentials are invalid
                $login_err = "Invalid email or password.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - IntelHub | PUP Biñan Research Repository</title>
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
    <nav class="navbar navbar-expand-lg navbar-dark bg-maroon">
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
            </div>
        </div>
    </nav>

    <!-- Login Section -->
    <section class="py-5">
        <div class="container">
            <div class="auth-container animate-fadeIn">
                <?php if (isset($_GET['admin']) && $_GET['admin'] == 1): ?>
                    <h2 class="card-title">Admin Login</h2>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> You are logging in as an administrator. Admin access is required to approve download requests.
                    </div>
                <?php else: ?>
                    <h2 class="card-title">Login to IntelHub</h2>
                <?php endif; ?>
                
                <?php if (!empty($login_err)): ?>
                    <div class="alert alert-danger"><?php echo $login_err; ?></div>
                <?php endif; ?>
                
                <form id="loginForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>?<?php echo isset($_GET['admin']) ? 'admin=1' : ''; ?>" method="post">
                    <?php if (!isset($_GET['admin']) || $_GET['admin'] != 1): ?>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $email; ?>" required>
                        <div class="invalid-feedback"><?php echo $email_err; ?></div>
                    </div>
                    <?php else: ?>
                    <!-- Hidden field for admin email -->
                    <input type="hidden" name="email" value="admin@example.com">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label"><?php echo (isset($_GET['admin']) && $_GET['admin'] == 1) ? 'Admin Password' : 'Password'; ?></label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                            <div class="invalid-feedback"><?php echo $password_err; ?></div>
                        </div>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="rememberMe" name="remember">
                        <label class="form-check-label" for="rememberMe">Remember me</label>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Login</button>
                    </div>
                    
                    <?php if (!isset($_GET['admin']) || $_GET['admin'] != 1): ?>
                    <div class="text-end mt-2">
                        <a href="forgot-password.php" class="text-decoration-none">Forgot Password?</a>
                    </div>
                    <?php endif; ?>
                </form>
                
                <?php if (!isset($_GET['admin']) || $_GET['admin'] != 1): ?>
                <div class="auth-divider">
                    <span>OR</span>
                </div>
                
                <div class="social-login">
                    <a href="google-auth.php" class="social-login-btn google-btn">
                        <img src="assets/images/google-icon.svg" alt="Google Icon">
                        Sign in with Google
                    </a>
                </div>
                
                <div class="text-center mt-3">
                    <p>Don't have an account? <a href="register.php" class="text-decoration-none">Sign Up</a></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-auto">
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
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    </script>
</body>
</html>