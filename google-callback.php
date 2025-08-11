<?php
// Start session
session_start();

// In a real application, you would use the Google API Client Library for PHP
// For demo purposes, we'll simulate the Google authentication callback

// Configuration (in a real app, these would be your actual Google API credentials)
$google_client_id = 'YOUR_GOOGLE_CLIENT_ID';
$google_client_secret = 'YOUR_GOOGLE_CLIENT_SECRET';
$google_redirect_uri = 'http://localhost/pupbinanrepositoriesweb/google-callback.php';

// Check if the authorization code is present
if (isset($_GET['code'])) {
    $auth_code = $_GET['code'];
    
    // In a real application, you would:
    // 1. Exchange the authorization code for an access token
    // 2. Use the access token to get the user's profile information from Google
    // 3. Check if the user exists in your database, if not create a new account
    // 4. Log the user in
    
    // For demo purposes, we'll simulate a successful authentication
    $simulated_google_user = [
        'id' => 'google_' . rand(100000, 999999),
        'email' => 'user' . rand(1, 100) . '@gmail.com',
        'name' => 'Google User',
        'picture' => 'https://lh3.googleusercontent.com/a/default-user=s96-c'
    ];
    
    // Set session variables
    $_SESSION['loggedin'] = true;
    $_SESSION['user_id'] = $simulated_google_user['id'];
    $_SESSION['email'] = $simulated_google_user['email'];
    $_SESSION['name'] = $simulated_google_user['name'];
    $_SESSION['profile_picture'] = $simulated_google_user['picture'];
    $_SESSION['auth_provider'] = 'google';
    
    // Redirect to dashboard
    header('Location: dashboard.php');
    exit();
} else {
    // If there's no code, redirect to the login page
    header('Location: login.php?error=google_auth_failed');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Google Authentication - IntelHub</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Favicon -->
    <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="card shadow-sm">
                    <div class="card-body p-5">
                        <img src="assets/images/pup-logo.png" alt="PUP Logo" height="80" class="mb-4">
                        <h2 class="mb-4">Processing Google Authentication</h2>
                        <div class="spinner-border text-primary mb-4" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mb-0">Please wait while we verify your Google account...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Automatically redirect after a short delay (for demo purposes)
        setTimeout(function() {
            window.location.href = 'dashboard.php';
        }, 2000);
    </script>
</body>
</html>