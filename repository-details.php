<?php
// Start session
session_start();

// Check if user is logged in
$logged_in = isset($_SESSION['user_id']);
$user_name = $_SESSION['name'] ?? '';
$profile_picture = $_SESSION['profile_picture'] ?? 'assets/images/default-profile.png';

// Get repository ID from URL parameter
$repo_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// If no ID provided, redirect to repositories page
if ($repo_id === 0) {
    header("Location: repositories.php");
    exit();
}

// Sample repositories data (in a real app, this would come from the database)
$repositories = [
    1 => [
        'id' => 1,
        'title' => 'Machine Learning Applications in Educational Technology',
        'authors' => 'Juan Dela Cruz, Maria Santos',
        'year' => 2023,
        'category' => 'Computer Science',
        'abstract' => 'This research explores the applications of machine learning algorithms in educational technology, focusing on personalized learning experiences and automated assessment systems. The study investigates how artificial intelligence can enhance learning outcomes through adaptive content delivery and real-time feedback mechanisms. Various machine learning models were implemented and tested in educational settings, with results indicating significant improvements in student engagement and knowledge retention. The research also addresses ethical considerations and implementation challenges in educational institutions with varying resource capabilities.',
        'keywords' => ['machine learning', 'education', 'technology', 'AI', 'personalized learning'],
        'views' => 245,
        'downloads' => 87,
        'date_uploaded' => '2023-06-15',
        'file_type' => 'pdf',
        'file_size' => '2.4 MB',
        'uploader' => 'Dr. Juan Dela Cruz',
        'department' => 'College of Computer and Information Sciences',
        'citation' => 'Dela Cruz, J., & Santos, M. (2023). Machine Learning Applications in Educational Technology. Polytechnic University of the Philippines, Biñan Campus.',
        'doi' => '10.1234/pup.2023.0001',
        'related_ids' => [7, 5, 2]
    ],
    2 => [
        'id' => 2,
        'title' => 'Impact of Social Media on Student Academic Performance',
        'authors' => 'Pedro Reyes, Ana Lim',
        'year' => 2022,
        'category' => 'Social Sciences',
        'abstract' => 'This study investigates the relationship between social media usage patterns and academic performance among university students, with a focus on time management and distraction factors. Through a mixed-methods approach combining surveys, interviews, and academic record analysis, the research examines how different social media platforms affect study habits and learning outcomes. The findings reveal complex correlations between usage frequency, content types, and academic metrics. The study also proposes strategies for healthy social media integration in academic environments and provides recommendations for educational institutions to address digital distraction challenges.',
        'keywords' => ['social media', 'academic performance', 'students', 'distraction', 'digital literacy'],
        'views' => 312,
        'downloads' => 156,
        'date_uploaded' => '2022-11-30',
        'file_type' => 'pdf',
        'file_size' => '1.8 MB',
        'uploader' => 'Prof. Pedro Reyes',
        'department' => 'College of Social Sciences and Development',
        'citation' => 'Reyes, P., & Lim, A. (2022). Impact of Social Media on Student Academic Performance. Polytechnic University of the Philippines, Biñan Campus.',
        'doi' => '10.1234/pup.2022.0015',
        'related_ids' => [5, 8, 4]
    ],
    3 => [
        'id' => 3,
        'title' => 'Sustainable Engineering Practices in Urban Development',
        'authors' => 'Roberto Mendoza, Elena Garcia',
        'year' => 2023,
        'category' => 'Engineering',
        'abstract' => 'This research examines sustainable engineering approaches in urban development projects, with case studies from metropolitan areas in the Philippines. The study analyzes various green building technologies, renewable energy integration, and waste management systems implemented in recent urban development initiatives. Through quantitative assessment of environmental impact metrics and qualitative evaluation of stakeholder perspectives, the research identifies best practices and implementation challenges. The findings contribute to a framework for sustainable urban planning that balances economic development, environmental protection, and social equity considerations in the Philippine context.',
        'keywords' => ['sustainable engineering', 'urban development', 'green technology', 'environmental impact', 'Philippines'],
        'views' => 178,
        'downloads' => 62,
        'date_uploaded' => '2023-02-10',
        'file_type' => 'pdf',
        'file_size' => '3.2 MB',
        'uploader' => 'Engr. Roberto Mendoza',
        'department' => 'College of Engineering',
        'citation' => 'Mendoza, R., & Garcia, E. (2023). Sustainable Engineering Practices in Urban Development. Polytechnic University of the Philippines, Biñan Campus.',
        'doi' => '10.1234/pup.2023.0008',
        'related_ids' => [7, 6, 1]
    ],
    4 => [
        'id' => 4,
        'title' => 'Financial Literacy Among College Students',
        'authors' => 'Sofia Reyes, Marco Antonio',
        'year' => 2021,
        'category' => 'Business Administration',
        'abstract' => 'This study assesses the level of financial literacy among college students and proposes educational interventions to improve financial decision-making skills. Through comprehensive surveys and financial knowledge assessments administered to students across different academic disciplines, the research identifies knowledge gaps and misconceptions about personal finance concepts. The study also examines correlations between financial literacy levels and demographic factors, prior education, and family background. Based on the findings, the research proposes a modular financial education program tailored to address the specific needs of college students in the Philippine context.',
        'keywords' => ['financial literacy', 'college students', 'personal finance', 'education', 'money management'],
        'views' => 267,
        'downloads' => 129,
        'date_uploaded' => '2021-09-05',
        'file_type' => 'pdf',
        'file_size' => '1.5 MB',
        'uploader' => 'Dr. Sofia Reyes',
        'department' => 'College of Business Administration',
        'citation' => 'Reyes, S., & Antonio, M. (2021). Financial Literacy Among College Students. Polytechnic University of the Philippines, Biñan Campus.',
        'doi' => '10.1234/pup.2021.0023',
        'related_ids' => [2, 5, 8]
    ],
    5 => [
        'id' => 5,
        'title' => 'Effectiveness of Online Learning During the COVID-19 Pandemic',
        'authors' => 'Juana Magtanggol, Ricardo Dalisay',
        'year' => 2022,
        'category' => 'Education',
        'abstract' => 'This research evaluates the effectiveness of online learning methodologies implemented during the COVID-19 pandemic, with a focus on student engagement and learning outcomes. The study employs a mixed-methods approach, combining quantitative analysis of academic performance metrics and qualitative assessment of student and faculty experiences. Key aspects examined include technology accessibility, pedagogical adaptations, assessment strategies, and social-emotional impacts of remote learning. The findings highlight both challenges and opportunities presented by the rapid transition to online education, offering evidence-based recommendations for improving distance learning frameworks in higher education institutions.',
        'keywords' => ['online learning', 'COVID-19', 'remote education', 'e-learning', 'educational technology'],
        'views' => 423,
        'downloads' => 215,
        'date_uploaded' => '2022-03-18',
        'file_type' => 'pdf',
        'file_size' => '2.7 MB',
        'uploader' => 'Prof. Juana Magtanggol',
        'department' => 'College of Education',
        'citation' => 'Magtanggol, J., & Dalisay, R. (2022). Effectiveness of Online Learning During the COVID-19 Pandemic. Polytechnic University of the Philippines, Biñan Campus.',
        'doi' => '10.1234/pup.2022.0007',
        'related_ids' => [1, 2, 8]
    ],
    6 => [
        'id' => 6,
        'title' => 'Indigenous Knowledge Systems and Environmental Conservation',
        'authors' => 'Manuel Bonifacio, Luisa Cruz',
        'year' => 2021,
        'category' => 'Social Sciences',
        'abstract' => 'This study documents indigenous knowledge systems related to environmental conservation practices in selected communities in the Philippines. Through ethnographic research methods, including participant observation and in-depth interviews with community elders and knowledge holders, the study catalogs traditional ecological knowledge, sustainable resource management practices, and cultural beliefs that promote environmental stewardship. The research analyzes how these indigenous approaches align with contemporary conservation science and explores opportunities for integrating traditional and modern conservation strategies. The findings emphasize the value of preserving indigenous knowledge as both cultural heritage and practical resource for addressing environmental challenges.',
        'keywords' => ['indigenous knowledge', 'environmental conservation', 'traditional practices', 'cultural heritage', 'Philippines'],
        'views' => 189,
        'downloads' => 76,
        'date_uploaded' => '2021-11-12',
        'file_type' => 'pdf',
        'file_size' => '2.1 MB',
        'uploader' => 'Dr. Manuel Bonifacio',
        'department' => 'College of Social Sciences and Development',
        'citation' => 'Bonifacio, M., & Cruz, L. (2021). Indigenous Knowledge Systems and Environmental Conservation. Polytechnic University of the Philippines, Biñan Campus.',
        'doi' => '10.1234/pup.2021.0031',
        'related_ids' => [3, 8, 2]
    ],
    7 => [
        'id' => 7,
        'title' => 'Blockchain Technology in Supply Chain Management',
        'authors' => 'Antonio Mercado, Clara Villanueva',
        'year' => 2023,
        'category' => 'Computer Science',
        'abstract' => 'This research investigates the applications of blockchain technology in enhancing transparency and efficiency in supply chain management systems. The study examines how distributed ledger technology can address key challenges in supply chain operations, including traceability, authentication, and information sharing among stakeholders. Through case studies of pilot implementations and simulation models, the research evaluates the technical feasibility, economic viability, and organizational implications of blockchain adoption in various industry contexts. The findings provide insights into implementation strategies, potential benefits, and limitations of blockchain-based supply chain solutions, with specific considerations for the Philippine business environment.',
        'keywords' => ['blockchain', 'supply chain', 'transparency', 'technology', 'distributed ledger'],
        'views' => 201,
        'downloads' => 94,
        'date_uploaded' => '2023-01-25',
        'file_type' => 'pdf',
        'file_size' => '2.9 MB',
        'uploader' => 'Dr. Antonio Mercado',
        'department' => 'College of Computer and Information Sciences',
        'citation' => 'Mercado, A., & Villanueva, C. (2023). Blockchain Technology in Supply Chain Management. Polytechnic University of the Philippines, Biñan Campus.',
        'doi' => '10.1234/pup.2023.0003',
        'related_ids' => [1, 3, 4]
    ],
    8 => [
        'id' => 8,
        'title' => 'Mental Health Challenges Among University Students',
        'authors' => 'Rosa Dizon, Gabriel Santos',
        'year' => 2022,
        'category' => 'Health Sciences',
        'abstract' => 'This study examines the prevalence of mental health challenges among university students and evaluates the effectiveness of campus support services. Using a comprehensive approach combining anonymous surveys, focus group discussions, and analysis of counseling center utilization data, the research identifies common mental health issues, help-seeking behaviors, and barriers to accessing support services. The study explores correlations between academic pressure, social factors, lifestyle habits, and mental wellbeing indicators. Based on the findings, the research proposes a holistic framework for improving mental health support systems in university settings, emphasizing preventive measures, destigmatization efforts, and accessible intervention strategies.',
        'keywords' => ['mental health', 'university students', 'support services', 'well-being', 'counseling'],
        'views' => 356,
        'downloads' => 187,
        'date_uploaded' => '2022-08-30',
        'file_type' => 'pdf',
        'file_size' => '2.3 MB',
        'uploader' => 'Dr. Rosa Dizon',
        'department' => 'College of Human Kinetics',
        'citation' => 'Dizon, R., & Santos, G. (2022). Mental Health Challenges Among University Students. Polytechnic University of the Philippines, Biñan Campus.',
        'doi' => '10.1234/pup.2022.0019',
        'related_ids' => [5, 2, 4]
    ]
];

// Check if repository exists
if (!isset($repositories[$repo_id])) {
    header("Location: repositories.php");
    exit();
}

// Get repository data
$repository = $repositories[$repo_id];

// Get related repositories
$related_repositories = [];
foreach ($repository['related_ids'] as $related_id) {
    if (isset($repositories[$related_id])) {
        $related_repositories[] = $repositories[$related_id];
    }
}

// Increment view count (in a real app, this would update the database)
// $repositories[$repo_id]['views']++;

// Format keywords as string if it's an array
if (is_array($repository['keywords'])) {
    $keywords_string = implode(', ', $repository['keywords']);
} else {
    $keywords_string = $repository['keywords'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($repository['title']); ?> - IntelHub | PUP Biñan Research Repository</title>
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

    <!-- Repository Details Section -->
    <section class="py-5">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="repositories.php">Repositories</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($repository['title']); ?></li>
                </ol>
            </nav>
            
            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-primary"><?php echo htmlspecialchars($repository['category']); ?></span>
                                <span class="badge bg-secondary"><?php echo htmlspecialchars($repository['year']); ?></span>
                            </div>
                            <h2 class="card-title mb-3"><?php echo htmlspecialchars($repository['title']); ?></h2>
                            <h5 class="card-subtitle mb-3 text-muted"><?php echo htmlspecialchars($repository['authors']); ?></h5>
                            
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="small text-muted">
                                    <span><i class="fas fa-calendar-alt me-1"></i> Published: <?php echo date('M d, Y', strtotime($repository['date_uploaded'])); ?></span>
                                </div>
                                <div>
                                    <span class="badge bg-light text-dark me-2" title="Views">
                                        <i class="fas fa-eye me-1"></i> <?php echo $repository['views']; ?> views
                                    </span>
                                    <span class="badge bg-light text-dark" title="Downloads">
                                        <i class="fas fa-download me-1"></i> <?php echo $repository['downloads']; ?> downloads
                                    </span>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <h5>Abstract</h5>
                                <p class="card-text"><?php echo nl2br(htmlspecialchars($repository['abstract'])); ?></p>
                            </div>
                            
                            <div class="mb-4">
                                <h5>Keywords</h5>
                                <p>
                                    <?php 
                                    $keywords = is_array($repository['keywords']) ? $repository['keywords'] : explode(', ', $repository['keywords']);
                                    foreach ($keywords as $keyword): 
                                    ?>
                                        <span class="badge bg-light text-dark me-2 mb-2"><?php echo htmlspecialchars($keyword); ?></span>
                                    <?php endforeach; ?>
                                </p>
                            </div>
                            
                            <div class="mb-4">
                                <h5>Citation</h5>
                                <div class="citation-box p-3 bg-light rounded">
                                    <p class="mb-0"><?php echo htmlspecialchars($repository['citation']); ?></p>
                                </div>
                                <div class="d-flex justify-content-end mt-2">
                                    <button class="btn btn-sm btn-outline-secondary" onclick="copyToClipboard('<?php echo addslashes($repository['citation']); ?>')">
                                        <i class="fas fa-copy me-1"></i> Copy Citation
                                    </button>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                                <?php if ($logged_in): ?>
                                    <a href="download.php?id=<?php echo $repository['id']; ?>" class="btn btn-primary">
                                        <i class="fas fa-download me-2"></i> Download Research Paper
                                    </a>
                                    <?php if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'): ?>
                                        <small class="text-muted text-center mt-1">Note: Download requests require admin approval</small>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-primary">
                                        <i class="fas fa-sign-in-alt me-2"></i> Login to Download
                                    </a>
                                <?php endif; ?>
                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#shareModal">
                                    <i class="fas fa-share-alt me-2"></i> Share
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- File Information -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">File Information</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="fas fa-file me-2"></i> File Type</span>
                                    <span class="badge bg-light text-dark"><?php echo strtoupper($repository['file_type']); ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="fas fa-weight-hanging me-2"></i> File Size</span>
                                    <span class="badge bg-light text-dark"><?php echo $repository['file_size']; ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="fas fa-user me-2"></i> Uploaded By</span>
                                    <span class="badge bg-light text-dark"><?php echo $repository['uploader']; ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="fas fa-university me-2"></i> Department</span>
                                    <span class="badge bg-light text-dark"><?php echo $repository['department']; ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="fas fa-fingerprint me-2"></i> DOI</span>
                                    <span class="badge bg-light text-dark"><?php echo $repository['doi']; ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Related Repositories -->
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Related Research</h5>
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush">
                                <?php foreach ($related_repositories as $related): ?>
                                    <li class="list-group-item">
                                        <a href="repository-details.php?id=<?php echo $related['id']; ?>" class="text-decoration-none">
                                            <h6 class="mb-1"><?php echo htmlspecialchars($related['title']); ?></h6>
                                        </a>
                                        <p class="small text-muted mb-1"><?php echo htmlspecialchars($related['authors']); ?></p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="badge bg-secondary"><?php echo $related['year']; ?></span>
                                            <span class="small text-muted">
                                                <i class="fas fa-eye me-1"></i> <?php echo $related['views']; ?>
                                                <i class="fas fa-download ms-2 me-1"></i> <?php echo $related['downloads']; ?>
                                            </span>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Share Modal -->
    <div class="modal fade" id="shareModal" tabindex="-1" aria-labelledby="shareModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="shareModalLabel">Share This Research</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Share this research paper with your colleagues:</p>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="shareUrl" value="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>" readonly>
                        <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard(document.getElementById('shareUrl').value)">
                            <i class="fas fa-copy"></i>
                        </button>
                    </div>
                    <div class="d-flex justify-content-center mt-4">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="btn btn-outline-primary mx-2">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($repository['title']); ?>" target="_blank" class="btn btn-outline-info mx-2">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&title=<?php echo urlencode($repository['title']); ?>" target="_blank" class="btn btn-outline-secondary mx-2">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="mailto:?subject=<?php echo urlencode('Research Paper: ' . $repository['title']); ?>&body=<?php echo urlencode('Check out this research paper: ' . 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" class="btn btn-outline-danger mx-2">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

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
        // Function to copy text to clipboard
        function copyToClipboard(text) {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
            
            // Show toast notification
            const toastContainer = document.createElement('div');
            toastContainer.className = 'position-fixed bottom-0 end-0 p-3';
            toastContainer.style.zIndex = '5';
            
            toastContainer.innerHTML = `
                <div class="toast align-items-center text-white bg-success" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="fas fa-check-circle me-2"></i> Copied to clipboard!
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            `;
            
            document.body.appendChild(toastContainer);
            const toast = new bootstrap.Toast(toastContainer.querySelector('.toast'));
            toast.show();
            
            setTimeout(() => {
                document.body.removeChild(toastContainer);
            }, 3000);
        }
    </script>
</body>
</html>