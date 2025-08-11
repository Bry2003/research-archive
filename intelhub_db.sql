-- IntelHub Database Schema
-- This SQL script creates the database structure for the IntelHub Research Repository System
-- Created for Polytechnic University of the Philippines (Binan Campus)

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `intelhub_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE `intelhub_db`;

-- Drop tables if they exist to avoid conflicts
DROP TABLE IF EXISTS `repository_tags`;
DROP TABLE IF EXISTS `repository_files`;
DROP TABLE IF EXISTS `favorites`;
DROP TABLE IF EXISTS `ratings`;
DROP TABLE IF EXISTS `comments`;
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `repositories`;
DROP TABLE IF EXISTS `tags`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `user_roles`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `roles`;
DROP TABLE IF EXISTS `permissions`;
DROP TABLE IF EXISTS `role_permissions`;
DROP TABLE IF EXISTS `settings`;

-- Create users table
CREATE TABLE `users` (
  `user_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `profile_picture` VARCHAR(255) DEFAULT NULL,
  `bio` TEXT DEFAULT NULL,
  `department` VARCHAR(100) DEFAULT NULL,
  `position` VARCHAR(100) DEFAULT NULL,
  `google_id` VARCHAR(100) DEFAULT NULL,
  `status` ENUM('active', 'inactive', 'suspended') NOT NULL DEFAULT 'active',
  `email_verified` TINYINT(1) NOT NULL DEFAULT 0,
  `verification_token` VARCHAR(100) DEFAULT NULL,
  `reset_token` VARCHAR(100) DEFAULT NULL,
  `reset_token_expires` DATETIME DEFAULT NULL,
  `last_login` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create roles table
CREATE TABLE `roles` (
  `role_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`role_id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create permissions table
CREATE TABLE `permissions` (
  `permission_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`permission_id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create role_permissions table
CREATE TABLE `role_permissions` (
  `role_id` INT UNSIGNED NOT NULL,
  `permission_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`, `permission_id`),
  FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON DELETE CASCADE,
  FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`permission_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create user_roles table
CREATE TABLE `user_roles` (
  `user_id` INT UNSIGNED NOT NULL,
  `role_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`user_id`, `role_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create categories table
CREATE TABLE `categories` (
  `category_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `icon` VARCHAR(50) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`category_id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create tags table
CREATE TABLE `tags` (
  `tag_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`tag_id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create repositories table
CREATE TABLE `repositories` (
  `repository_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `abstract` TEXT NOT NULL,
  `authors` VARCHAR(255) NOT NULL,
  `publication_year` YEAR NOT NULL,
  `keywords` VARCHAR(255) DEFAULT NULL,
  `doi` VARCHAR(100) DEFAULT NULL,
  `status` ENUM('draft', 'pending', 'published', 'rejected') NOT NULL DEFAULT 'draft',
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `downloads` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`repository_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE RESTRICT,
  FULLTEXT KEY `search` (`title`, `abstract`, `authors`, `keywords`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create repository_files table
CREATE TABLE `repository_files` (
  `file_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `repository_id` INT UNSIGNED NOT NULL,
  `filename` VARCHAR(255) NOT NULL,
  `original_filename` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `file_size` INT UNSIGNED NOT NULL,
  `file_type` VARCHAR(100) NOT NULL,
  `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`file_id`),
  FOREIGN KEY (`repository_id`) REFERENCES `repositories` (`repository_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create repository_tags table
CREATE TABLE `repository_tags` (
  `repository_id` INT UNSIGNED NOT NULL,
  `tag_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`repository_id`, `tag_id`),
  FOREIGN KEY (`repository_id`) REFERENCES `repositories` (`repository_id`) ON DELETE CASCADE,
  FOREIGN KEY (`tag_id`) REFERENCES `tags` (`tag_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create comments table
CREATE TABLE `comments` (
  `comment_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `repository_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `parent_id` INT UNSIGNED DEFAULT NULL,
  `content` TEXT NOT NULL,
  `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'approved',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`comment_id`),
  FOREIGN KEY (`repository_id`) REFERENCES `repositories` (`repository_id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`parent_id`) REFERENCES `comments` (`comment_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create ratings table
CREATE TABLE `ratings` (
  `rating_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `repository_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
  `review` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`rating_id`),
  UNIQUE KEY `user_repository` (`user_id`, `repository_id`),
  FOREIGN KEY (`repository_id`) REFERENCES `repositories` (`repository_id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create favorites table
CREATE TABLE `favorites` (
  `user_id` INT UNSIGNED NOT NULL,
  `repository_id` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`, `repository_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`repository_id`) REFERENCES `repositories` (`repository_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create activity_logs table
CREATE TABLE `activity_logs` (
  `log_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `action` VARCHAR(50) NOT NULL,
  `entity_type` VARCHAR(50) NOT NULL,
  `entity_id` INT UNSIGNED NOT NULL,
  `description` TEXT DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`log_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create notifications table
CREATE TABLE `notifications` (
  `notification_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `type` VARCHAR(50) NOT NULL,
  `message` TEXT NOT NULL,
  `link` VARCHAR(255) DEFAULT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create settings table
CREATE TABLE `settings` (
  `setting_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default roles
INSERT INTO `roles` (`name`, `description`) VALUES
('admin', 'Administrator with full access to all features'),
('faculty', 'Faculty members who can upload and manage their own repositories'),
('student', 'Students who can upload and manage their own repositories'),
('guest', 'Guest users with limited access to view public repositories');

-- Insert default permissions
INSERT INTO `permissions` (`name`, `description`) VALUES
('manage_users', 'Create, update, and delete users'),
('manage_roles', 'Create, update, and delete roles'),
('manage_categories', 'Create, update, and delete categories'),
('manage_tags', 'Create, update, and delete tags'),
('manage_repositories', 'Manage all repositories'),
('manage_comments', 'Approve, reject, and delete comments'),
('manage_settings', 'Update system settings'),
('view_reports', 'View system reports and statistics'),
('upload_repository', 'Upload new repositories'),
('edit_own_repository', 'Edit own repositories'),
('delete_own_repository', 'Delete own repositories'),
('comment_repository', 'Comment on repositories'),
('rate_repository', 'Rate repositories'),
('download_repository', 'Download repository files'),
('view_repository', 'View repository details');

-- Assign permissions to roles
-- Admin role permissions
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 
    (SELECT `role_id` FROM `roles` WHERE `name` = 'admin'),
    `permission_id`
FROM `permissions`;

-- Faculty role permissions
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 
    (SELECT `role_id` FROM `roles` WHERE `name` = 'faculty'),
    `permission_id`
FROM `permissions`
WHERE `name` IN (
    'upload_repository',
    'edit_own_repository',
    'delete_own_repository',
    'comment_repository',
    'rate_repository',
    'download_repository',
    'view_repository'
);

-- Student role permissions
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 
    (SELECT `role_id` FROM `roles` WHERE `name` = 'student'),
    `permission_id`
FROM `permissions`
WHERE `name` IN (
    'upload_repository',
    'edit_own_repository',
    'delete_own_repository',
    'comment_repository',
    'rate_repository',
    'download_repository',
    'view_repository'
);

-- Guest role permissions
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 
    (SELECT `role_id` FROM `roles` WHERE `name` = 'guest'),
    `permission_id`
FROM `permissions`
WHERE `name` IN (
    'view_repository',
    'download_repository'
);

-- Insert default categories based on PUP Biñan academic programs
INSERT INTO `categories` (`name`, `description`, `icon`) VALUES
('Bachelor of Science in Psychology', 'Research related to psychology, human behavior, and mental processes', 'fas fa-brain'),
('Bachelor of Secondary Education Major in English', 'Research related to English education, teaching methodologies, and language learning', 'fas fa-book'),
('Bachelor of Secondary Education Major in Social Studies', 'Research related to social studies education, history, and social sciences', 'fas fa-globe-americas'),
('Bachelor of Elementary Education', 'Research related to elementary education, child development, and teaching methodologies', 'fas fa-child'),
('Bachelor of Science in Information Technology', 'Research related to information technology, software development, and IT systems', 'fas fa-laptop-code'),
('Bachelor of Science in Computer Engineering', 'Research related to computer engineering, hardware systems, and embedded systems', 'fas fa-microchip'),
('Bachelor of Science in Industrial Engineering', 'Research related to industrial engineering, process optimization, and systems efficiency', 'fas fa-industry'),
('Bachelor of Science in Business Administration Major in Human Resource Management', 'Research related to human resource management, organizational behavior, and business administration', 'fas fa-users-cog'),
('Diploma in Computer Engineering Technology', 'Research related to computer engineering technology, technical applications, and practical implementations', 'fas fa-cogs'),
('Diploma in Information Technology', 'Research related to information technology applications, technical solutions, and IT implementations', 'fas fa-server');

-- Insert default tags
INSERT INTO `tags` (`name`) VALUES
('Artificial Intelligence'),
('Machine Learning'),
('Data Science'),
('Web Development'),
('Mobile Development'),
('Cybersecurity'),
('Networking'),
('Database'),
('Cloud Computing'),
('IoT'),
('Blockchain'),
('Robotics'),
('Sustainable Energy'),
('Environmental Science'),
('Climate Change'),
('Education Technology'),
('E-Learning'),
('Digital Marketing'),
('Entrepreneurship'),
('Finance'),
('Healthcare'),
('Psychology'),
('Sociology'),
('Literature'),
('History');

-- Insert default settings
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'IntelHub'),
('site_description', 'Research Repository System for Polytechnic University of the Philippines (Binan Campus)'),
('site_email', 'admin@intelhub.edu.ph'),
('site_logo', 'assets/images/logo.png'),
('site_favicon', 'assets/images/favicon.ico'),
('maintenance_mode', '0'),
('registration_enabled', '1'),
('max_upload_size', '10485760'),
('allowed_file_types', 'pdf,doc,docx'),
('google_analytics_id', ''),
('smtp_host', ''),
('smtp_port', ''),
('smtp_username', ''),
('smtp_password', ''),
('smtp_encryption', 'tls'),
('google_client_id', ''),
('google_client_secret', ''),
('recaptcha_site_key', ''),
('recaptcha_secret_key', ''),
('pagination_limit', '10'),
('comment_moderation', '0'),
('repository_approval', '1');

-- Insert admin user (password: admin123)
INSERT INTO `users` (`name`, `email`, `password`, `status`, `email_verified`, `department`, `position`) VALUES
('Admin User', 'admin@intelhub.edu.ph', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active', 1, 'Administration', 'System Administrator');

-- Assign admin role to admin user
INSERT INTO `user_roles` (`user_id`, `role_id`)
VALUES (
    (SELECT `user_id` FROM `users` WHERE `email` = 'admin@intelhub.edu.ph'),
    (SELECT `role_id` FROM `roles` WHERE `name` = 'admin')
);

-- Insert sample users
INSERT INTO `users` (`name`, `email`, `password`, `status`, `email_verified`, `department`, `position`) VALUES
('Faculty User', 'faculty@intelhub.edu.ph', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active', 1, 'Computer Science', 'Professor'),
('Student User', 'student@intelhub.edu.ph', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active', 1, 'Computer Science', 'Student');

-- Assign roles to sample users
INSERT INTO `user_roles` (`user_id`, `role_id`)
VALUES 
((SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'), (SELECT `role_id` FROM `roles` WHERE `name` = 'faculty')),
((SELECT `user_id` FROM `users` WHERE `email` = 'student@intelhub.edu.ph'), (SELECT `role_id` FROM `roles` WHERE `name` = 'student'));

-- Insert sample repositories
INSERT INTO `repositories` (`user_id`, `category_id`, `title`, `abstract`, `authors`, `publication_year`, `keywords`, `status`, `views`, `downloads`) VALUES
(
    (SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'),
    (SELECT `category_id` FROM `categories` WHERE `name` = 'Bachelor of Science in Information Technology'),
    'Machine Learning Approaches for Predicting Student Performance in Online Learning Environments',
    'This research explores various machine learning algorithms to predict student performance in online learning environments. The study analyzes data from learning management systems, including student engagement metrics, assignment completion rates, and quiz scores. The results show that ensemble methods, particularly Random Forest and Gradient Boosting, outperform traditional regression models in predicting final course grades. The findings can help educators identify at-risk students early and provide timely interventions.',
    'Juan Dela Cruz, Maria Santos',
    2023,
    'machine learning, education technology, student performance, online learning',
    'published',
    125,
    45
),
(
    (SELECT `user_id` FROM `users` WHERE `email` = 'student@intelhub.edu.ph'),
    (SELECT `category_id` FROM `categories` WHERE `name` = 'Bachelor of Science in Computer Engineering'),
    'Developing a Secure Web Application Framework for Educational Institutions',
    'This study presents a secure web application framework designed specifically for educational institutions. The framework incorporates modern security practices, including OAuth 2.0 authentication, role-based access control, and protection against common web vulnerabilities. The implementation was tested in a university setting, demonstrating improved security posture while maintaining usability for students, faculty, and administrators.',
    'Pedro Penduko, Juan Tamad',
    2022,
    'web security, educational technology, framework, OAuth',
    'published',
    87,
    32
),
(
    (SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'),
    (SELECT `category_id` FROM `categories` WHERE `name` = 'Bachelor of Science in Business Administration Major in Human Resource Management'),
    'Impact of Digital Transformation on Small and Medium Enterprises in the Philippines',
    'This research investigates how digital transformation has affected small and medium enterprises (SMEs) in the Philippines. Through surveys and interviews with 150 SME owners, the study identifies key challenges and opportunities in adopting digital technologies. The findings reveal that while initial implementation costs pose barriers, businesses that successfully digitize operations show significant improvements in efficiency, customer reach, and profitability.',
    'Maria Santos, Jose Rizal',
    2023,
    'digital transformation, SMEs, Philippines, business technology',
    'published',
    103,
    38
),
(
    (SELECT `user_id` FROM `users` WHERE `email` = 'student@intelhub.edu.ph'),
    (SELECT `category_id` FROM `categories` WHERE `name` = 'Bachelor of Science in lndustrial Engineering'),
    'Sustainable Urban Transportation: A Case Study of Biñan City',
    'This research examines sustainable transportation initiatives in Biñan City, analyzing their environmental impact and public acceptance. The study employs a mixed-methods approach, combining quantitative data on emissions and traffic flow with qualitative interviews of residents and city planners. Results indicate that recent infrastructure improvements have reduced carbon emissions by 15%, while public satisfaction with transportation options has increased by 22%.',
    'Pedro Penduko, Maria Clara',
    2022,
    'sustainable transportation, urban planning, environmental impact, Biñan City',
    'published',
    76,
    29
),
(
    (SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'),
    (SELECT `category_id` FROM `categories` WHERE `name` = 'Bachelor of Elementary Education'),
    'Effectiveness of Blended Learning Approaches in Higher Education: A Study of PUP Biñan Campus',
    'This research evaluates the effectiveness of blended learning approaches implemented at the Polytechnic University of the Philippines, Biñan Campus. The study collected data from 300 students and 25 faculty members across different academic programs. Results show that blended learning models significantly improved student engagement and learning outcomes, particularly in technical and practical courses. The study also identifies best practices for implementing blended learning in similar educational contexts.',
    'Juan Dela Cruz, Jose Rizal, Maria Clara',
    2023,
    'blended learning, higher education, student engagement, PUP Biñan',
    'published',
    142,
    67
);

-- Assign tags to repositories
INSERT INTO `repository_tags` (`repository_id`, `tag_id`)
VALUES
(1, (SELECT `tag_id` FROM `tags` WHERE `name` = 'Machine Learning')),
(1, (SELECT `tag_id` FROM `tags` WHERE `name` = 'Education Technology')),
(1, (SELECT `tag_id` FROM `tags` WHERE `name` = 'E-Learning')),
(2, (SELECT `tag_id` FROM `tags` WHERE `name` = 'Web Development')),
(2, (SELECT `tag_id` FROM `tags` WHERE `name` = 'Cybersecurity')),
(2, (SELECT `tag_id` FROM `tags` WHERE `name` = 'Education Technology')),
(3, (SELECT `tag_id` FROM `tags` WHERE `name` = 'Digital Marketing')),
(3, (SELECT `tag_id` FROM `tags` WHERE `name` = 'Entrepreneurship')),
(4, (SELECT `tag_id` FROM `tags` WHERE `name` = 'Environmental Science')),
(4, (SELECT `tag_id` FROM `tags` WHERE `name` = 'Sustainable Energy')),
(5, (SELECT `tag_id` FROM `tags` WHERE `name` = 'Education Technology')),
(5, (SELECT `tag_id` FROM `tags` WHERE `name` = 'E-Learning'));

-- Insert sample comments
INSERT INTO `comments` (`repository_id`, `user_id`, `content`, `status`)
VALUES
(1, (SELECT `user_id` FROM `users` WHERE `email` = 'student@intelhub.edu.ph'), 'This research provides valuable insights into how machine learning can be applied in educational contexts. I particularly appreciated the detailed methodology section.', 'approved'),
(1, (SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'), 'Thank you for your comment! We worked hard to ensure our methodology was transparent and reproducible.', 'approved'),
(2, (SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'), 'Excellent work on addressing security concerns in educational web applications. Have you considered implementing FIDO2 authentication as well?', 'approved'),
(3, (SELECT `user_id` FROM `users` WHERE `email` = 'student@intelhub.edu.ph'), 'This research is particularly relevant given the rapid digital transformation happening in the Philippines. The case studies were enlightening.', 'approved'),
(5, (SELECT `user_id` FROM `users` WHERE `email` = 'admin@intelhub.edu.ph'), 'As an administrator at PUP Biñan, I can confirm that the blended learning approach has been well-received by both students and faculty. This research accurately captures our experience.', 'approved');

-- Insert sample ratings
INSERT INTO `ratings` (`repository_id`, `user_id`, `rating`, `review`)
VALUES
(1, (SELECT `user_id` FROM `users` WHERE `email` = 'student@intelhub.edu.ph'), 5, 'Excellent research with practical applications.'),
(1, (SELECT `user_id` FROM `users` WHERE `email` = 'admin@intelhub.edu.ph'), 4, 'Well-structured and informative.'),
(2, (SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'), 5, 'Comprehensive analysis of security considerations.'),
(3, (SELECT `user_id` FROM `users` WHERE `email` = 'student@intelhub.edu.ph'), 4, 'Valuable insights for local businesses.'),
(4, (SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'), 3, 'Good research but could benefit from more quantitative data.'),
(5, (SELECT `user_id` FROM `users` WHERE `email` = 'admin@intelhub.edu.ph'), 5, 'Directly applicable to our institution.');

-- Insert sample favorites
INSERT INTO `favorites` (`user_id`, `repository_id`)
VALUES
((SELECT `user_id` FROM `users` WHERE `email` = 'student@intelhub.edu.ph'), 1),
((SELECT `user_id` FROM `users` WHERE `email` = 'student@intelhub.edu.ph'), 5),
((SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'), 2),
((SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'), 3),
((SELECT `user_id` FROM `users` WHERE `email` = 'admin@intelhub.edu.ph'), 5);

-- Insert sample notifications
INSERT INTO `notifications` (`user_id`, `type`, `message`, `link`, `is_read`)
VALUES
((SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'), 'comment', 'Someone commented on your repository "Machine Learning Approaches for Predicting Student Performance in Online Learning Environments"', 'repository-details.php?id=1', 0),
((SELECT `user_id` FROM `users` WHERE `email` = 'student@intelhub.edu.ph'), 'comment', 'Someone commented on your repository "Developing a Secure Web Application Framework for Educational Institutions"', 'repository-details.php?id=2', 1),
((SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'), 'rating', 'Someone rated your repository "Impact of Digital Transformation on Small and Medium Enterprises in the Philippines"', 'repository-details.php?id=3', 0),
((SELECT `user_id` FROM `users` WHERE `email` = 'student@intelhub.edu.ph'), 'system', 'Your repository "Sustainable Urban Transportation: A Case Study of Biñan City" has been published', 'repository-details.php?id=4', 1),
((SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'), 'favorite', 'Someone added your repository to their favorites', 'repository-details.php?id=5', 0);

-- Insert sample activity logs
INSERT INTO `activity_logs` (`user_id`, `action`, `entity_type`, `entity_id`, `description`)
VALUES
((SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'), 'create', 'repository', 1, 'Created new repository'),
((SELECT `user_id` FROM `users` WHERE `email` = 'student@intelhub.edu.ph'), 'create', 'repository', 2, 'Created new repository'),
((SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'), 'create', 'repository', 3, 'Created new repository'),
((SELECT `user_id` FROM `users` WHERE `email` = 'student@intelhub.edu.ph'), 'create', 'repository', 4, 'Created new repository'),
((SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'), 'create', 'repository', 5, 'Created new repository'),
((SELECT `user_id` FROM `users` WHERE `email` = 'student@intelhub.edu.ph'), 'view', 'repository', 1, 'Viewed repository'),
((SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'), 'view', 'repository', 2, 'Viewed repository'),
((SELECT `user_id` FROM `users` WHERE `email` = 'admin@intelhub.edu.ph'), 'login', 'user', 1, 'User logged in'),
((SELECT `user_id` FROM `users` WHERE `email` = 'faculty@intelhub.edu.ph'), 'login', 'user', 2, 'User logged in'),
((SELECT `user_id` FROM `users` WHERE `email` = 'student@intelhub.edu.ph'), 'login', 'user', 3, 'User logged in');