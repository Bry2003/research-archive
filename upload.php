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
$profile_picture = $_SESSION['profile_picture'] ?? 'assets/images/default-profile.png';

// Initialize variables for form data
$title = $abstract = $authors = $keywords = $category = $year = $file_path = "";
$title_err = $abstract_err = $authors_err = $keywords_err = $category_err = $year_err = $file_err = "";
$upload_success = false;

// Define categories (in a real app, these would come from the database)
$categories = [
    'Computer Science',
    'Business Administration',
    'Engineering',
    'Education',
    'Arts and Humanities',
    'Social Sciences',
    'Natural Sciences',
    'Mathematics',
    'Health Sciences',
    'Other'
];

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate title
    if (empty(trim($_POST["title"]))) {
        $title_err = "Please enter a title for your research.";
    } else {
        $title = trim($_POST["title"]);
    }
    
    // Validate abstract
    if (empty(trim($_POST["abstract"]))) {
        $abstract_err = "Please enter an abstract for your research.";
    } else {
        $abstract = trim($_POST["abstract"]);
    }
    
    // Validate authors
    if (empty(trim($_POST["authors"]))) {
        $authors_err = "Please enter the authors of the research.";
    } else {
        $authors = trim($_POST["authors"]);
    }
    
    // Validate keywords
    if (empty(trim($_POST["keywords"]))) {
        $keywords_err = "Please enter keywords for your research.";
    } else {
        $keywords = trim($_POST["keywords"]);
    }
    
    // Validate category
    if (empty(trim($_POST["category"]))) {
        $category_err = "Please select a category.";
    } else {
        $category = trim($_POST["category"]);
    }
    
    // Validate year
    if (empty(trim($_POST["year"]))) {
        $year_err = "Please select the publication year.";
    } else {
        $year = trim($_POST["year"]);
    }
    
    // Validate file upload
    if (!isset($_FILES["researchFile"]) || $_FILES["researchFile"]["error"] != 0) {
        $file_err = "Please upload a research file.";
    } else {
        // Check file type (allow only PDF, DOC, DOCX)
        $allowed_types = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        $file_type = $_FILES["researchFile"]["type"];
        
        if (!in_array($file_type, $allowed_types)) {
            $file_err = "Only PDF, DOC, and DOCX files are allowed.";
        } else {
            // In a real application, you would move the uploaded file to a permanent location
            // and store the file path in the database
            // For demo purposes, we'll just simulate a successful upload
            $file_path = "uploads/" . $year . "/" . basename($_FILES["researchFile"]["name"]);
        }
    }
    
    // If there are no errors, process the upload
    if (empty($title_err) && empty($abstract_err) && empty($authors_err) && empty($keywords_err) && 
        empty($category_err) && empty($year_err) && empty($file_err)) {
        
        // In a real application, you would:
        // 1. Move the uploaded file to the appropriate directory
        // 2. Insert the research metadata into the database
        // 3. Associate the research with the current user
        
        // For demo purposes, we'll just set a success flag
        $upload_success = true;
        
        // Clear form data
        $title = $abstract = $authors = $keywords = $category = $year = $file_path = "";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Research - IntelHub | PUP Biñan Research Repository</title>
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
                            <li><a class="dropdown-item" href="my-repositories.php"><i class="fas fa-folder me-2"></i> My Repositories</a></li>
                            <li><a class="dropdown-item active" href="upload.php"><i class="fas fa-upload me-2"></i> Upload Research</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Upload Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h2 class="text-center mb-4">Upload Research</h2>
                    
                    <?php if ($upload_success): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Success!</strong> Your research has been uploaded successfully.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
                    <div class="upload-form-container">
                        <!-- Progress Bar -->
                        <div class="mb-4">
                            <div class="progress" style="height: 5px;">
                                <div id="uploadProgressBar" class="progress-bar bg-primary" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <div class="progress-step active" data-step="1">1. Basic Info</div>
                                <div class="progress-step" data-step="2">2. Details</div>
                                <div class="progress-step" data-step="3">3. Upload File</div>
                                <div class="progress-step" data-step="4">4. Review</div>
                            </div>
                        </div>
                        
                        <!-- Multi-step Form -->
                        <form id="uploadForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
                            <!-- Step 1: Basic Information -->
                            <div class="form-step">
                                <h4 class="mb-3">Basic Information</h4>
                                
                                <div class="mb-3">
                                    <label for="title" class="form-label">Research Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?php echo (!empty($title_err)) ? 'is-invalid' : ''; ?>" id="title" name="title" value="<?php echo $title; ?>" required>
                                    <div class="invalid-feedback"><?php echo $title_err; ?></div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="authors" class="form-label">Authors <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?php echo (!empty($authors_err)) ? 'is-invalid' : ''; ?>" id="authors" name="authors" value="<?php echo $authors; ?>" placeholder="e.g. John Doe, Jane Smith" required>
                                    <div class="invalid-feedback"><?php echo $authors_err; ?></div>
                                    <small class="form-text text-muted">Separate multiple authors with commas.</small>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                                        <select class="form-select <?php echo (!empty($category_err)) ? 'is-invalid' : ''; ?>" id="category" name="category" required>
                                            <option value="" selected disabled>Select a category</option>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?php echo $cat; ?>" <?php echo ($category === $cat) ? 'selected' : ''; ?>>
                                                    <?php echo $cat; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div class="invalid-feedback"><?php echo $category_err; ?></div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="year" class="form-label">Publication Year <span class="text-danger">*</span></label>
                                        <select class="form-select <?php echo (!empty($year_err)) ? 'is-invalid' : ''; ?>" id="year" name="year" required>
                                            <option value="" selected disabled>Select year</option>
                                            <?php 
                                            $currentYear = date('Y');
                                            for ($y = $currentYear; $y >= $currentYear - 10; $y--): 
                                            ?>
                                                <option value="<?php echo $y; ?>" <?php echo ($year == $y) ? 'selected' : ''; ?>>
                                                    <?php echo $y; ?>
                                                </option>
                                            <?php endfor; ?>
                                        </select>
                                        <div class="invalid-feedback"><?php echo $year_err; ?></div>
                                    </div>
                                </div>
                                
                                <div class="form-navigation mt-4">
                                    <button type="button" class="btn btn-primary btn-next">Next <i class="fas fa-arrow-right ms-2"></i></button>
                                </div>
                            </div>
                            
                            <!-- Step 2: Research Details -->
                            <div class="form-step">
                                <h4 class="mb-3">Research Details</h4>
                                
                                <div class="mb-3">
                                    <label for="abstract" class="form-label">Abstract <span class="text-danger">*</span></label>
                                    <textarea class="form-control <?php echo (!empty($abstract_err)) ? 'is-invalid' : ''; ?>" id="abstract" name="abstract" rows="6" required><?php echo $abstract; ?></textarea>
                                    <div class="invalid-feedback"><?php echo $abstract_err; ?></div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="keywords" class="form-label">Keywords <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?php echo (!empty($keywords_err)) ? 'is-invalid' : ''; ?>" id="keywords" name="keywords" value="<?php echo $keywords; ?>" placeholder="e.g. machine learning, education, technology" required>
                                    <div class="invalid-feedback"><?php echo $keywords_err; ?></div>
                                    <small class="form-text text-muted">Separate keywords with commas.</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="additionalInfo" class="form-label">Additional Information (Optional)</label>
                                    <textarea class="form-control" id="additionalInfo" name="additional_info" rows="3" placeholder="Any additional information about your research..."></textarea>
                                </div>
                                
                                <div class="form-navigation mt-4 d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary btn-prev"><i class="fas fa-arrow-left me-2"></i> Previous</button>
                                    <button type="button" class="btn btn-primary btn-next">Next <i class="fas fa-arrow-right ms-2"></i></button>
                                </div>
                            </div>
                            
                            <!-- Step 3: File Upload -->
                            <div class="form-step">
                                <h4 class="mb-3">Upload Research File</h4>
                                
                                <div class="mb-4">
                                    <label for="researchFile" class="form-label">Research File <span class="text-danger">*</span></label>
                                    <div class="dropzone <?php echo (!empty($file_err)) ? 'is-invalid' : ''; ?>" id="fileDropzone">
                                        <input type="file" class="form-control d-none" id="researchFile" name="researchFile" accept=".pdf,.doc,.docx" required>
                                        <div class="text-center">
                                            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                            <h5>Drag and drop your file here</h5>
                                            <p class="text-muted">or</p>
                                            <button type="button" class="btn btn-outline-primary" id="browseButton">Browse Files</button>
                                            <p class="mt-2 text-muted small">Supported formats: PDF, DOC, DOCX (Max size: 10MB)</p>
                                        </div>
                                    </div>
                                    <div class="invalid-feedback d-block"><?php echo $file_err; ?></div>
                                </div>
                                
                                <div id="filePreview" class="mb-3"></div>
                                
                                <div class="form-navigation mt-4 d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary btn-prev"><i class="fas fa-arrow-left me-2"></i> Previous</button>
                                    <button type="button" class="btn btn-primary btn-next">Next <i class="fas fa-arrow-right ms-2"></i></button>
                                </div>
                            </div>
                            
                            <!-- Step 4: Review and Submit -->
                            <div class="form-step">
                                <h4 class="mb-3">Review and Submit</h4>
                                
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <h5 class="card-title">Research Information</h5>
                                        <div class="row mb-2">
                                            <div class="col-md-3 fw-bold">Title:</div>
                                            <div class="col-md-9" id="reviewTitle"></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3 fw-bold">Authors:</div>
                                            <div class="col-md-9" id="reviewAuthors"></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3 fw-bold">Category:</div>
                                            <div class="col-md-9" id="reviewCategory"></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3 fw-bold">Year:</div>
                                            <div class="col-md-9" id="reviewYear"></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3 fw-bold">Keywords:</div>
                                            <div class="col-md-9" id="reviewKeywords"></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3 fw-bold">Abstract:</div>
                                            <div class="col-md-9" id="reviewAbstract"></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3 fw-bold">File:</div>
                                            <div class="col-md-9" id="reviewFile"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="termsCheck" required>
                                    <label class="form-check-label" for="termsCheck">
                                        I confirm that I have the right to upload this research and agree to the <a href="terms-of-service.php" target="_blank">Terms of Service</a>.
                                    </label>
                                </div>
                                
                                <div class="form-navigation mt-4 d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary btn-prev"><i class="fas fa-arrow-left me-2"></i> Previous</button>
                                    <button type="submit" class="btn btn-success"><i class="fas fa-check me-2"></i> Submit Research</button>
                                </div>
                            </div>
                        </form>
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
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // File dropzone functionality
            const dropzone = document.getElementById('fileDropzone');
            const fileInput = document.getElementById('researchFile');
            const browseButton = document.getElementById('browseButton');
            
            // Browse button click handler
            browseButton.addEventListener('click', function() {
                fileInput.click();
            });
            
            // Drag and drop events
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropzone.addEventListener(eventName, preventDefaults, false);
            });
            
            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }
            
            ['dragenter', 'dragover'].forEach(eventName => {
                dropzone.addEventListener(eventName, highlight, false);
            });
            
            ['dragleave', 'drop'].forEach(eventName => {
                dropzone.addEventListener(eventName, unhighlight, false);
            });
            
            function highlight() {
                dropzone.classList.add('border-primary');
            }
            
            function unhighlight() {
                dropzone.classList.remove('border-primary');
            }
            
            dropzone.addEventListener('drop', handleDrop, false);
            
            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                
                if (files.length > 0) {
                    fileInput.files = files;
                    updateFilePreview(files[0]);
                }
            }
            
            // File input change handler
            fileInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    updateFilePreview(this.files[0]);
                }
            });
            
            // Update file preview
            function updateFilePreview(file) {
                const filePreview = document.getElementById('filePreview');
                const fileSize = formatFileSize(file.size);
                let fileIcon = 'fa-file';
                
                // Determine file icon based on extension
                const extension = file.name.split('.').pop().toLowerCase();
                
                if (extension === 'pdf') {
                    fileIcon = 'fa-file-pdf';
                } else if (['doc', 'docx'].includes(extension)) {
                    fileIcon = 'fa-file-word';
                }
                
                filePreview.innerHTML = `
                    <div class="alert alert-success d-flex align-items-center">
                        <i class="fas ${fileIcon} fa-2x me-3"></i>
                        <div>
                            <div class="fw-bold">${file.name}</div>
                            <div class="small">${fileSize}</div>
                        </div>
                        <button type="button" class="btn-close ms-auto" id="removeFile" aria-label="Remove"></button>
                    </div>
                `;
                
                // Remove file button
                document.getElementById('removeFile').addEventListener('click', function() {
                    fileInput.value = '';
                    filePreview.innerHTML = '';
                });
            }
            
            // Format file size
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }
            
            // Update review information
            document.querySelector('.btn-next:last-of-type').addEventListener('click', function() {
                document.getElementById('reviewTitle').textContent = document.getElementById('title').value;
                document.getElementById('reviewAuthors').textContent = document.getElementById('authors').value;
                document.getElementById('reviewCategory').textContent = document.getElementById('category').options[document.getElementById('category').selectedIndex].text;
                document.getElementById('reviewYear').textContent = document.getElementById('year').options[document.getElementById('year').selectedIndex].text;
                document.getElementById('reviewKeywords').textContent = document.getElementById('keywords').value;
                document.getElementById('reviewAbstract').textContent = document.getElementById('abstract').value;
                
                const fileInput = document.getElementById('researchFile');
                if (fileInput.files.length > 0) {
                    document.getElementById('reviewFile').textContent = fileInput.files[0].name;
                } else {
                    document.getElementById('reviewFile').textContent = 'No file selected';
                }
            });
        });
    </script>
</body>
</html>