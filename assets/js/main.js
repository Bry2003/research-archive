/**
 * IntelHub - PUP Biñan Research Repository
 * Main JavaScript File
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Animate elements on scroll
    const animateElements = document.querySelectorAll('.animate-on-scroll');
    
    if (animateElements.length > 0) {
        const animateElementsOnScroll = function() {
            animateElements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                
                if (elementPosition < windowHeight - 50) {
                    element.classList.add('animate-fadeIn');
                }
            });
        };
        
        // Run once on page load
        animateElementsOnScroll();
        
        // Run on scroll
        window.addEventListener('scroll', animateElementsOnScroll);
    }

    // Form validation for login and registration forms
    const validateForm = function(formId, rules) {
        const form = document.getElementById(formId);
        
        if (form) {
            form.addEventListener('submit', function(event) {
                let isValid = true;
                
                // Clear previous error messages
                form.querySelectorAll('.is-invalid').forEach(el => {
                    el.classList.remove('is-invalid');
                });
                form.querySelectorAll('.invalid-feedback').forEach(el => {
                    el.remove();
                });
                
                // Validate each field based on rules
                for (const fieldName in rules) {
                    const field = form.querySelector(`[name="${fieldName}"]`);
                    const rule = rules[fieldName];
                    
                    if (field) {
                        let fieldIsValid = true;
                        let errorMessage = '';
                        
                        // Required validation
                        if (rule.required && field.value.trim() === '') {
                            fieldIsValid = false;
                            errorMessage = rule.requiredMessage || 'This field is required';
                        }
                        // Email validation
                        else if (rule.email && field.value.trim() !== '') {
                            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                            if (!emailRegex.test(field.value.trim())) {
                                fieldIsValid = false;
                                errorMessage = rule.emailMessage || 'Please enter a valid email address';
                            }
                        }
                        // Minimum length validation
                        else if (rule.minLength && field.value.length < rule.minLength) {
                            fieldIsValid = false;
                            errorMessage = rule.minLengthMessage || `Minimum ${rule.minLength} characters required`;
                        }
                        // Password match validation
                        else if (rule.match && field.value !== form.querySelector(`[name="${rule.match}"]`).value) {
                            fieldIsValid = false;
                            errorMessage = rule.matchMessage || 'Passwords do not match';
                        }
                        
                        if (!fieldIsValid) {
                            isValid = false;
                            field.classList.add('is-invalid');
                            
                            // Create error message element
                            const errorDiv = document.createElement('div');
                            errorDiv.className = 'invalid-feedback';
                            errorDiv.textContent = errorMessage;
                            
                            // Insert error message after the field
                            field.parentNode.insertBefore(errorDiv, field.nextSibling);
                        }
                    }
                }
                
                if (!isValid) {
                    event.preventDefault();
                }
            });
        }
    };
    
    // Login form validation rules
    validateForm('loginForm', {
        email: {
            required: true,
            requiredMessage: 'Please enter your email address',
            email: true,
            emailMessage: 'Please enter a valid email address'
        },
        password: {
            required: true,
            requiredMessage: 'Please enter your password'
        }
    });
    
    // Registration form validation rules
    validateForm('registerForm', {
        name: {
            required: true,
            requiredMessage: 'Please enter your full name'
        },
        email: {
            required: true,
            requiredMessage: 'Please enter your email address',
            email: true,
            emailMessage: 'Please enter a valid email address'
        },
        password: {
            required: true,
            requiredMessage: 'Please enter a password',
            minLength: 8,
            minLengthMessage: 'Password must be at least 8 characters long'
        },
        confirm_password: {
            required: true,
            requiredMessage: 'Please confirm your password',
            match: 'password',
            matchMessage: 'Passwords do not match'
        }
    });

    // Multi-step form for upload page
    const uploadForm = document.getElementById('uploadForm');
    
    if (uploadForm) {
        const formSteps = uploadForm.querySelectorAll('.form-step');
        const nextButtons = uploadForm.querySelectorAll('.btn-next');
        const prevButtons = uploadForm.querySelectorAll('.btn-prev');
        const progressBar = document.getElementById('uploadProgressBar');
        const progressSteps = document.querySelectorAll('.progress-step');
        
        let currentStep = 0;
        
        // Initialize the form
        formSteps[currentStep].classList.add('active');
        progressSteps[currentStep].classList.add('active');
        
        // Next button click handler
        nextButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Validate current step
                const currentFormStep = formSteps[currentStep];
                const inputs = currentFormStep.querySelectorAll('input, select, textarea');
                let stepIsValid = true;
                
                inputs.forEach(input => {
                    if (input.hasAttribute('required') && input.value.trim() === '') {
                        stepIsValid = false;
                        input.classList.add('is-invalid');
                    } else {
                        input.classList.remove('is-invalid');
                    }
                });
                
                if (stepIsValid) {
                    formSteps[currentStep].classList.remove('active');
                    currentStep++;
                    formSteps[currentStep].classList.add('active');
                    
                    // Update progress bar
                    progressSteps[currentStep].classList.add('active');
                    progressBar.style.width = `${(currentStep / (formSteps.length - 1)) * 100}%`;
                }
            });
        });
        
        // Previous button click handler
        prevButtons.forEach(button => {
            button.addEventListener('click', function() {
                formSteps[currentStep].classList.remove('active');
                progressSteps[currentStep].classList.remove('active');
                currentStep--;
                formSteps[currentStep].classList.add('active');
                
                // Update progress bar
                progressBar.style.width = `${(currentStep / (formSteps.length - 1)) * 100}%`;
            });
        });
        
        // File upload preview
        const fileInput = document.getElementById('researchFile');
        const filePreview = document.getElementById('filePreview');
        
        if (fileInput && filePreview) {
            fileInput.addEventListener('change', function() {
                filePreview.innerHTML = '';
                
                if (this.files && this.files.length > 0) {
                    for (let i = 0; i < this.files.length; i++) {
                        const file = this.files[i];
                        const fileItem = document.createElement('div');
                        fileItem.className = 'file-item d-flex align-items-center p-2 mb-2 bg-light rounded';
                        
                        // Determine file icon based on extension
                        let fileIcon = 'fa-file';
                        const extension = file.name.split('.').pop().toLowerCase();
                        
                        if (['pdf'].includes(extension)) {
                            fileIcon = 'fa-file-pdf';
                        } else if (['doc', 'docx'].includes(extension)) {
                            fileIcon = 'fa-file-word';
                        } else if (['xls', 'xlsx'].includes(extension)) {
                            fileIcon = 'fa-file-excel';
                        } else if (['ppt', 'pptx'].includes(extension)) {
                            fileIcon = 'fa-file-powerpoint';
                        } else if (['jpg', 'jpeg', 'png', 'gif'].includes(extension)) {
                            fileIcon = 'fa-file-image';
                        }
                        
                        fileItem.innerHTML = `
                            <i class="fas ${fileIcon} fa-2x me-3 text-primary"></i>
                            <div class="file-info flex-grow-1">
                                <div class="file-name">${file.name}</div>
                                <div class="file-size text-muted">${formatFileSize(file.size)}</div>
                            </div>
                        `;
                        
                        filePreview.appendChild(fileItem);
                    }
                }
            });
        }
    }
    
    // Helper function to format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Search functionality
    const searchForm = document.getElementById('searchForm');
    const searchResults = document.getElementById('searchResults');
    
    if (searchForm && searchResults) {
        searchForm.addEventListener('submit', function(event) {
            event.preventDefault();
            
            const searchQuery = this.querySelector('input[name="query"]').value.trim();
            
            if (searchQuery !== '') {
                // Show loading indicator
                searchResults.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-3">Searching repositories...</p></div>';
                
                // In a real application, this would be an AJAX request to the server
                // For demo purposes, we'll simulate a response after a delay
                setTimeout(function() {
                    // Simulate search results
                    searchResults.innerHTML = `
                        <div class="search-summary mb-4">
                            <p>Found 3 results for "${searchQuery}"</p>
                        </div>
                        <div class="list-group">
                            <a href="view-repository.php?id=1" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary">2023</span>
                                    <span class="text-muted">Computer Science</span>
                                </div>
                                <h5 class="mb-1">Implementation of Machine Learning Algorithms for Student Performance Prediction</h5>
                                <p class="mb-1 text-muted">Authors: John Doe, Jane Smith</p>
                                <p class="mb-1">This research explores the use of various machine learning algorithms to predict student academic performance based on historical data and behavioral patterns.</p>
                            </a>
                            <a href="view-repository.php?id=2" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary">2022</span>
                                    <span class="text-muted">Business Administration</span>
                                </div>
                                <h5 class="mb-1">Impact of Digital Marketing Strategies on Small Businesses in the Philippines</h5>
                                <p class="mb-1 text-muted">Authors: Maria Santos, Pedro Reyes</p>
                                <p class="mb-1">A comprehensive analysis of how digital marketing strategies affect small business growth and customer acquisition in the Philippine context.</p>
                            </a>
                            <a href="view-repository.php?id=3" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary">2021</span>
                                    <span class="text-muted">Engineering</span>
                                </div>
                                <h5 class="mb-1">Sustainable Energy Solutions for Rural Communities in Laguna</h5>
                                <p class="mb-1 text-muted">Authors: Roberto Cruz, Elena Gomez</p>
                                <p class="mb-1">This study examines cost-effective and sustainable energy solutions that can be implemented in rural communities across Laguna province.</p>
                            </a>
                        </div>
                    `;
                }, 1500);
            }
        });
    }

    // Repository filter functionality
    const filterForm = document.getElementById('repositoryFilterForm');
    const repositoriesList = document.getElementById('repositoriesList');
    
    if (filterForm && repositoriesList) {
        filterForm.addEventListener('submit', function(event) {
            event.preventDefault();
            
            // Get filter values
            const year = this.querySelector('select[name="year"]').value;
            const category = this.querySelector('select[name="category"]').value;
            const sortBy = this.querySelector('select[name="sort_by"]').value;
            
            // Show loading indicator
            repositoriesList.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-3">Filtering repositories...</p></div>';
            
            // In a real application, this would be an AJAX request to the server
            // For demo purposes, we'll simulate a response after a delay
            setTimeout(function() {
                // Simulate filtered results
                let filterText = 'Showing all repositories';
                
                if (year !== 'all') {
                    filterText = `Showing repositories from ${year}`;
                }
                
                if (category !== 'all') {
                    filterText += year !== 'all' ? ` in ${category}` : ` for ${category}`;
                }
                
                repositoriesList.innerHTML = `
                    <div class="filter-summary mb-4">
                        <p>${filterText}</p>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary">2023</span>
                                        <span class="text-muted">Computer Science</span>
                                    </div>
                                    <h5 class="card-title">Implementation of Machine Learning Algorithms for Student Performance Prediction</h5>
                                    <p class="card-text text-muted">Authors: John Doe, Jane Smith</p>
                                    <p class="card-text">This research explores the use of various machine learning algorithms to predict student academic performance.</p>
                                </div>
                                <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Published: June 2023</small>
                                    <a href="view-repository.php?id=1" class="btn btn-sm btn-outline-primary">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary">2022</span>
                                        <span class="text-muted">Business Administration</span>
                                    </div>
                                    <h5 class="card-title">Impact of Digital Marketing Strategies on Small Businesses in the Philippines</h5>
                                    <p class="card-text text-muted">Authors: Maria Santos, Pedro Reyes</p>
                                    <p class="card-text">A comprehensive analysis of how digital marketing strategies affect small business growth.</p>
                                </div>
                                <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Published: November 2022</small>
                                    <a href="view-repository.php?id=2" class="btn btn-sm btn-outline-primary">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary">2021</span>
                                        <span class="text-muted">Engineering</span>
                                    </div>
                                    <h5 class="card-title">Sustainable Energy Solutions for Rural Communities in Laguna</h5>
                                    <p class="card-text text-muted">Authors: Roberto Cruz, Elena Gomez</p>
                                    <p class="card-text">This study examines cost-effective and sustainable energy solutions for rural communities.</p>
                                </div>
                                <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Published: March 2021</small>
                                    <a href="view-repository.php?id=3" class="btn btn-sm btn-outline-primary">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }, 1000);
        });
    }
});