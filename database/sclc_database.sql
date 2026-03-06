-- ============================================================
-- SHINYANGA CONFESSIONAL LUTHERAN COLLEGE (SCLC)
-- Complete Database Schema
-- Version: 1.0
-- Database: MySQL 5.7+ / MariaDB 10.3+
-- ============================================================

CREATE DATABASE IF NOT EXISTS `sclc_cms` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sclc_cms`;

-- ============================================================
-- 1. ADMIN USERS & AUTHENTICATION
-- ============================================================

CREATE TABLE `admin_users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(150) NOT NULL,
    `role` ENUM('super_admin', 'admin', 'editor', 'moderator') NOT NULL DEFAULT 'editor',
    `avatar` VARCHAR(255) DEFAULT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `last_login` DATETIME DEFAULT NULL,
    `login_attempts` INT UNSIGNED DEFAULT 0,
    `locked_until` DATETIME DEFAULT NULL,
    `password_reset_token` VARCHAR(255) DEFAULT NULL,
    `password_reset_expires` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_role` (`role`),
    INDEX `idx_active` (`is_active`)
) ENGINE=InnoDB;

CREATE TABLE `admin_activity_log` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `action` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `user_agent` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `admin_users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_action` (`user_id`, `action`),
    INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB;

-- ============================================================
-- 2. SITE SETTINGS & CONFIGURATION
-- ============================================================

CREATE TABLE `site_settings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(100) NOT NULL UNIQUE,
    `setting_value` TEXT,
    `setting_type` ENUM('text', 'textarea', 'image', 'boolean', 'number', 'email', 'url', 'json') DEFAULT 'text',
    `setting_group` VARCHAR(50) NOT NULL DEFAULT 'general',
    `label` VARCHAR(150) NOT NULL,
    `description` VARCHAR(255) DEFAULT NULL,
    `updated_by` INT UNSIGNED DEFAULT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`updated_by`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL,
    INDEX `idx_group` (`setting_group`),
    INDEX `idx_key` (`setting_key`)
) ENGINE=InnoDB;

-- ============================================================
-- 3. HERO SLIDERS / BANNERS
-- ============================================================

CREATE TABLE `sliders` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `subtitle` VARCHAR(255) DEFAULT NULL,
    `description` TEXT DEFAULT NULL,
    `image` VARCHAR(255) NOT NULL,
    `button_text` VARCHAR(100) DEFAULT NULL,
    `button_url` VARCHAR(255) DEFAULT NULL,
    `button2_text` VARCHAR(100) DEFAULT NULL,
    `button2_url` VARCHAR(255) DEFAULT NULL,
    `sort_order` INT UNSIGNED DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `start_date` DATE DEFAULT NULL,
    `end_date` DATE DEFAULT NULL,
    `created_by` INT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`created_by`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL,
    INDEX `idx_active_order` (`is_active`, `sort_order`)
) ENGINE=InnoDB;

-- ============================================================
-- 4. PAGES (Static Content Management)
-- ============================================================

CREATE TABLE `pages` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `content` LONGTEXT,
    `excerpt` TEXT DEFAULT NULL,
    `featured_image` VARCHAR(255) DEFAULT NULL,
    `meta_title` VARCHAR(255) DEFAULT NULL,
    `meta_description` TEXT DEFAULT NULL,
    `meta_keywords` VARCHAR(255) DEFAULT NULL,
    `template` VARCHAR(100) DEFAULT 'default',
    `status` ENUM('published', 'draft', 'archived') NOT NULL DEFAULT 'draft',
    `sort_order` INT UNSIGNED DEFAULT 0,
    `show_in_menu` TINYINT(1) DEFAULT 0,
    `parent_id` INT UNSIGNED DEFAULT NULL,
    `created_by` INT UNSIGNED DEFAULT NULL,
    `published_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`parent_id`) REFERENCES `pages`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL,
    INDEX `idx_slug` (`slug`),
    INDEX `idx_status` (`status`),
    INDEX `idx_menu` (`show_in_menu`, `sort_order`)
) ENGINE=InnoDB;

-- ============================================================
-- 5. DEPARTMENTS / FACULTIES
-- ============================================================

CREATE TABLE `departments` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `short_name` VARCHAR(50) DEFAULT NULL,
    `description` TEXT,
    `icon` VARCHAR(100) DEFAULT NULL COMMENT 'FontAwesome icon class',
    `image` VARCHAR(255) DEFAULT NULL,
    `head_of_department` VARCHAR(150) DEFAULT NULL,
    `email` VARCHAR(150) DEFAULT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `sort_order` INT UNSIGNED DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_slug` (`slug`),
    INDEX `idx_active` (`is_active`, `sort_order`)
) ENGINE=InnoDB;

-- ============================================================
-- 6. ACADEMIC PROGRAMS / COURSES
-- ============================================================

CREATE TABLE `programs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `department_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `code` VARCHAR(20) DEFAULT NULL COMMENT 'e.g., DIP-THEO, CERT-ED',
    `level` ENUM('certificate', 'diploma', 'advanced_diploma', 'bachelor', 'postgraduate', 'short_course') NOT NULL,
    `description` TEXT,
    `requirements` TEXT COMMENT 'Admission requirements',
    `career_prospects` TEXT,
    `duration` VARCHAR(50) DEFAULT NULL COMMENT 'e.g., 2 Years, 6 Months',
    `tuition_fee` DECIMAL(12,2) DEFAULT NULL,
    `fee_currency` VARCHAR(10) DEFAULT 'TZS',
    `credit_hours` INT UNSIGNED DEFAULT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `syllabus_file` VARCHAR(255) DEFAULT NULL,
    `is_featured` TINYINT(1) DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `intake_start` VARCHAR(50) DEFAULT NULL COMMENT 'e.g., September, January',
    `max_students` INT UNSIGNED DEFAULT NULL,
    `sort_order` INT UNSIGNED DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE CASCADE,
    INDEX `idx_slug` (`slug`),
    INDEX `idx_dept` (`department_id`),
    INDEX `idx_level` (`level`),
    INDEX `idx_active_featured` (`is_active`, `is_featured`)
) ENGINE=InnoDB;

CREATE TABLE `program_modules` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `program_id` INT UNSIGNED NOT NULL,
    `module_name` VARCHAR(255) NOT NULL,
    `module_code` VARCHAR(20) DEFAULT NULL,
    `description` TEXT DEFAULT NULL,
    `credit_hours` INT UNSIGNED DEFAULT NULL,
    `semester` TINYINT UNSIGNED DEFAULT NULL,
    `year` TINYINT UNSIGNED DEFAULT NULL,
    `is_elective` TINYINT(1) DEFAULT 0,
    `sort_order` INT UNSIGNED DEFAULT 0,
    FOREIGN KEY (`program_id`) REFERENCES `programs`(`id`) ON DELETE CASCADE,
    INDEX `idx_program` (`program_id`),
    INDEX `idx_semester_year` (`program_id`, `year`, `semester`)
) ENGINE=InnoDB;

-- ============================================================
-- 7. NEWS / ANNOUNCEMENTS / BLOG
-- ============================================================

CREATE TABLE `news_categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `description` VARCHAR(255) DEFAULT NULL,
    `color` VARCHAR(20) DEFAULT '#7B1113' COMMENT 'Badge color hex',
    `sort_order` INT UNSIGNED DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `news` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category_id` INT UNSIGNED DEFAULT NULL,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `excerpt` TEXT DEFAULT NULL,
    `content` LONGTEXT,
    `featured_image` VARCHAR(255) DEFAULT NULL,
    `image_caption` VARCHAR(255) DEFAULT NULL,
    `author_id` INT UNSIGNED DEFAULT NULL,
    `status` ENUM('published', 'draft', 'archived') NOT NULL DEFAULT 'draft',
    `is_featured` TINYINT(1) DEFAULT 0,
    `is_pinned` TINYINT(1) DEFAULT 0,
    `views` INT UNSIGNED DEFAULT 0,
    `published_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`category_id`) REFERENCES `news_categories`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`author_id`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL,
    INDEX `idx_slug` (`slug`),
    INDEX `idx_status_date` (`status`, `published_at`),
    INDEX `idx_category` (`category_id`),
    INDEX `idx_featured` (`is_featured`, `is_pinned`)
) ENGINE=InnoDB;

CREATE TABLE `news_tags` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE `news_tag_map` (
    `news_id` INT UNSIGNED NOT NULL,
    `tag_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`news_id`, `tag_id`),
    FOREIGN KEY (`news_id`) REFERENCES `news`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`tag_id`) REFERENCES `news_tags`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 8. EVENTS / CALENDAR
-- ============================================================

CREATE TABLE `events` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `description` TEXT,
    `content` LONGTEXT DEFAULT NULL,
    `featured_image` VARCHAR(255) DEFAULT NULL,
    `location` VARCHAR(255) DEFAULT NULL,
    `event_type` ENUM('academic', 'spiritual', 'social', 'conference', 'workshop', 'sports', 'other') DEFAULT 'academic',
    `start_date` DATETIME NOT NULL,
    `end_date` DATETIME DEFAULT NULL,
    `is_all_day` TINYINT(1) DEFAULT 0,
    `registration_required` TINYINT(1) DEFAULT 0,
    `registration_url` VARCHAR(255) DEFAULT NULL,
    `max_attendees` INT UNSIGNED DEFAULT NULL,
    `status` ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    `is_featured` TINYINT(1) DEFAULT 0,
    `created_by` INT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`created_by`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL,
    INDEX `idx_slug` (`slug`),
    INDEX `idx_dates` (`start_date`, `end_date`),
    INDEX `idx_type_status` (`event_type`, `status`)
) ENGINE=InnoDB;

-- ============================================================
-- 9. STAFF / FACULTY
-- ============================================================

CREATE TABLE `staff` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `department_id` INT UNSIGNED DEFAULT NULL,
    `first_name` VARCHAR(100) NOT NULL,
    `last_name` VARCHAR(100) NOT NULL,
    `title` VARCHAR(50) DEFAULT NULL COMMENT 'e.g., Rev., Dr., Prof.',
    `position` VARCHAR(150) NOT NULL,
    `qualification` VARCHAR(255) DEFAULT NULL,
    `bio` TEXT DEFAULT NULL,
    `email` VARCHAR(150) DEFAULT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `photo` VARCHAR(255) DEFAULT NULL,
    `specialization` VARCHAR(255) DEFAULT NULL,
    `staff_type` ENUM('academic', 'administrative', 'support', 'pastoral') NOT NULL DEFAULT 'academic',
    `is_leadership` TINYINT(1) DEFAULT 0,
    `sort_order` INT UNSIGNED DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `joined_date` DATE DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL,
    INDEX `idx_dept` (`department_id`),
    INDEX `idx_type` (`staff_type`),
    INDEX `idx_active` (`is_active`, `sort_order`)
) ENGINE=InnoDB;

-- ============================================================
-- 10. GALLERY / MEDIA
-- ============================================================

CREATE TABLE `gallery_albums` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `description` TEXT DEFAULT NULL,
    `cover_image` VARCHAR(255) DEFAULT NULL,
    `sort_order` INT UNSIGNED DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_active` (`is_active`, `sort_order`)
) ENGINE=InnoDB;

CREATE TABLE `gallery_images` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `album_id` INT UNSIGNED DEFAULT NULL,
    `title` VARCHAR(255) DEFAULT NULL,
    `caption` VARCHAR(255) DEFAULT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `thumbnail_path` VARCHAR(255) DEFAULT NULL,
    `file_size` INT UNSIGNED DEFAULT NULL COMMENT 'bytes',
    `mime_type` VARCHAR(50) DEFAULT NULL,
    `width` INT UNSIGNED DEFAULT NULL,
    `height` INT UNSIGNED DEFAULT NULL,
    `alt_text` VARCHAR(255) DEFAULT NULL,
    `sort_order` INT UNSIGNED DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `uploaded_by` INT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`album_id`) REFERENCES `gallery_albums`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`uploaded_by`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL,
    INDEX `idx_album` (`album_id`),
    INDEX `idx_active` (`is_active`, `sort_order`)
) ENGINE=InnoDB;

-- ============================================================
-- 11. STUDENT APPLICATIONS (Online Admission)
-- ============================================================

CREATE TABLE `applications` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `application_number` VARCHAR(20) NOT NULL UNIQUE COMMENT 'Auto-generated e.g., SCLC-2026-0001',
    `program_id` INT UNSIGNED DEFAULT NULL,
    `academic_year` VARCHAR(20) DEFAULT NULL COMMENT 'e.g., 2026/2027',

    -- Personal Information
    `first_name` VARCHAR(100) NOT NULL,
    `middle_name` VARCHAR(100) DEFAULT NULL,
    `last_name` VARCHAR(100) NOT NULL,
    `gender` ENUM('male', 'female') DEFAULT NULL,
    `date_of_birth` DATE DEFAULT NULL,
    `nationality` VARCHAR(100) DEFAULT 'Tanzanian',
    `national_id` VARCHAR(50) DEFAULT NULL,
    `marital_status` ENUM('single', 'married', 'widowed', 'divorced') DEFAULT NULL,
    `religion` VARCHAR(50) DEFAULT 'Lutheran',
    `denomination` VARCHAR(100) DEFAULT NULL,
    `parish` VARCHAR(150) DEFAULT NULL,
    `district_church` VARCHAR(150) DEFAULT NULL,
    `diocese` VARCHAR(150) DEFAULT 'SELVD',

    -- Contact Information
    `email` VARCHAR(150) DEFAULT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `alt_phone` VARCHAR(20) DEFAULT NULL,
    `address` TEXT DEFAULT NULL,
    `region` VARCHAR(100) DEFAULT NULL,
    `district` VARCHAR(100) DEFAULT NULL,

    -- Education Background
    `education_level` ENUM('form_iv', 'form_vi', 'certificate', 'diploma', 'degree', 'other') DEFAULT NULL,
    `school_name` VARCHAR(255) DEFAULT NULL,
    `year_completed` YEAR DEFAULT NULL,
    `index_number` VARCHAR(50) DEFAULT NULL,
    `gpa_or_division` VARCHAR(20) DEFAULT NULL,

    -- Guardian / Sponsor
    `guardian_name` VARCHAR(150) DEFAULT NULL,
    `guardian_phone` VARCHAR(20) DEFAULT NULL,
    `guardian_relationship` VARCHAR(50) DEFAULT NULL,
    `sponsor_type` ENUM('self', 'parent', 'church', 'government', 'ngo', 'other') DEFAULT NULL,

    -- Documents
    `certificate_file` VARCHAR(255) DEFAULT NULL,
    `birth_certificate_file` VARCHAR(255) DEFAULT NULL,
    `recommendation_letter_file` VARCHAR(255) DEFAULT NULL,
    `photo_file` VARCHAR(255) DEFAULT NULL,
    `other_documents` VARCHAR(255) DEFAULT NULL,

    -- Application Status
    `status` ENUM('pending', 'under_review', 'accepted', 'conditionally_accepted', 'rejected', 'waitlisted', 'enrolled', 'withdrawn') NOT NULL DEFAULT 'pending',
    `review_notes` TEXT DEFAULT NULL,
    `reviewed_by` INT UNSIGNED DEFAULT NULL,
    `reviewed_at` DATETIME DEFAULT NULL,
    `admission_letter_sent` TINYINT(1) DEFAULT 0,

    -- Metadata
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `source` ENUM('website', 'walk_in', 'mail', 'phone', 'referral') DEFAULT 'website',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (`program_id`) REFERENCES `programs`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`reviewed_by`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL,
    INDEX `idx_app_number` (`application_number`),
    INDEX `idx_status` (`status`),
    INDEX `idx_program` (`program_id`),
    INDEX `idx_year` (`academic_year`),
    INDEX `idx_name` (`last_name`, `first_name`)
) ENGINE=InnoDB;

-- ============================================================
-- 12. CONTACT MESSAGES / INQUIRIES
-- ============================================================

CREATE TABLE `contact_messages` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `subject` VARCHAR(255) NOT NULL,
    `message` TEXT NOT NULL,
    `type` ENUM('general', 'admission', 'academic', 'complaint', 'feedback', 'other') DEFAULT 'general',
    `status` ENUM('unread', 'read', 'replied', 'archived') NOT NULL DEFAULT 'unread',
    `reply` TEXT DEFAULT NULL,
    `replied_by` INT UNSIGNED DEFAULT NULL,
    `replied_at` DATETIME DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`replied_by`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL,
    INDEX `idx_status` (`status`),
    INDEX `idx_type` (`type`),
    INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB;

-- ============================================================
-- 13. TESTIMONIALS
-- ============================================================

CREATE TABLE `testimonials` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `role` VARCHAR(100) DEFAULT NULL COMMENT 'e.g., Student, Alumni, Parent',
    `program` VARCHAR(150) DEFAULT NULL,
    `content` TEXT NOT NULL,
    `photo` VARCHAR(255) DEFAULT NULL,
    `rating` TINYINT UNSIGNED DEFAULT NULL COMMENT '1-5',
    `is_featured` TINYINT(1) DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `sort_order` INT UNSIGNED DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_active_featured` (`is_active`, `is_featured`)
) ENGINE=InnoDB;

-- ============================================================
-- 14. PARTNERS / AFFILIATIONS
-- ============================================================

CREATE TABLE `partners` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `logo` VARCHAR(255) DEFAULT NULL,
    `website_url` VARCHAR(255) DEFAULT NULL,
    `description` VARCHAR(255) DEFAULT NULL,
    `partner_type` ENUM('church', 'academic', 'government', 'ngo', 'corporate', 'international') DEFAULT 'academic',
    `sort_order` INT UNSIGNED DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_type_active` (`partner_type`, `is_active`)
) ENGINE=InnoDB;

-- ============================================================
-- 15. ACADEMIC CALENDAR / TIMETABLE
-- ============================================================

CREATE TABLE `academic_calendar` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `academic_year` VARCHAR(20) NOT NULL,
    `semester` TINYINT UNSIGNED NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE DEFAULT NULL,
    `event_type` ENUM('registration', 'lectures', 'exams', 'holiday', 'graduation', 'orientation', 'break', 'other') NOT NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_year_semester` (`academic_year`, `semester`),
    INDEX `idx_dates` (`start_date`, `end_date`)
) ENGINE=InnoDB;

-- ============================================================
-- 16. DOWNLOADS / RESOURCES
-- ============================================================

CREATE TABLE `downloads` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `description` VARCHAR(255) DEFAULT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `file_size` INT UNSIGNED DEFAULT NULL,
    `file_type` VARCHAR(50) DEFAULT NULL,
    `category` ENUM('forms', 'prospectus', 'timetable', 'syllabus', 'policy', 'report', 'other') DEFAULT 'other',
    `download_count` INT UNSIGNED DEFAULT 0,
    `is_public` TINYINT(1) DEFAULT 1,
    `is_active` TINYINT(1) DEFAULT 1,
    `uploaded_by` INT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`uploaded_by`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL,
    INDEX `idx_category` (`category`),
    INDEX `idx_active` (`is_active`)
) ENGINE=InnoDB;

-- ============================================================
-- 17. FEES STRUCTURE
-- ============================================================

CREATE TABLE `fee_structures` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `program_id` INT UNSIGNED NOT NULL,
    `academic_year` VARCHAR(20) NOT NULL,
    `fee_type` ENUM('tuition', 'registration', 'examination', 'library', 'ict', 'hostel', 'medical', 'student_union', 'graduation', 'other') NOT NULL,
    `fee_name` VARCHAR(150) NOT NULL,
    `amount` DECIMAL(12,2) NOT NULL,
    `currency` VARCHAR(10) DEFAULT 'TZS',
    `semester` TINYINT UNSIGNED DEFAULT NULL COMMENT 'NULL = per year',
    `is_mandatory` TINYINT(1) DEFAULT 1,
    `notes` VARCHAR(255) DEFAULT NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`program_id`) REFERENCES `programs`(`id`) ON DELETE CASCADE,
    INDEX `idx_program_year` (`program_id`, `academic_year`)
) ENGINE=InnoDB;

-- ============================================================
-- 18. NEWSLETTER SUBSCRIBERS
-- ============================================================

CREATE TABLE `newsletter_subscribers` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `name` VARCHAR(150) DEFAULT NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `subscribed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `unsubscribed_at` DATETIME DEFAULT NULL,
    INDEX `idx_active` (`is_active`)
) ENGINE=InnoDB;

-- ============================================================
-- 19. FAQ (Frequently Asked Questions)
-- ============================================================

CREATE TABLE `faqs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `question` VARCHAR(255) NOT NULL,
    `answer` TEXT NOT NULL,
    `category` ENUM('general', 'admission', 'academic', 'financial', 'campus', 'spiritual') DEFAULT 'general',
    `sort_order` INT UNSIGNED DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_category` (`category`),
    INDEX `idx_active` (`is_active`, `sort_order`)
) ENGINE=InnoDB;

-- ============================================================
-- DEFAULT DATA INSERTS
-- ============================================================

-- Default Super Admin (password: admin123 - CHANGE THIS!)
INSERT INTO `admin_users` (`username`, `email`, `password`, `full_name`, `role`) VALUES
('admin', 'admin@sclc.ac.tz', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'super_admin');

-- Default Site Settings
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `setting_type`, `setting_group`, `label`, `description`) VALUES
('site_name', 'Shinyanga Confessional Lutheran College', 'text', 'general', 'Site Name', 'The full name of the institution'),
('site_short_name', 'SCLC', 'text', 'general', 'Short Name', 'Abbreviated name'),
('site_tagline', 'A Christ-Centered Institution of Higher Learning', 'text', 'general', 'Tagline', 'Site slogan/tagline'),
('site_description', 'Shinyanga Confessional Lutheran College - ELCT SELVD. Rooted in Lutheran Confessions. Est. 2024.', 'textarea', 'general', 'Site Description', 'Meta description for SEO'),
('site_logo', '/assets/images/logo.png', 'image', 'general', 'Site Logo', 'Main logo image'),
('site_favicon', '/assets/images/favicon.ico', 'image', 'general', 'Favicon', 'Browser tab icon'),
('site_email', 'info@sclc.ac.tz', 'email', 'contact', 'Primary Email', 'Main contact email'),
('admission_email', 'admissions@sclc.ac.tz', 'email', 'contact', 'Admissions Email', 'Admissions office email'),
('site_phone', '+255 XXX XXX XXX', 'text', 'contact', 'Primary Phone', 'Main phone number'),
('site_phone_2', '', 'text', 'contact', 'Secondary Phone', 'Alternative phone number'),
('site_address', 'Shinyanga Region, Tanzania, East Africa', 'textarea', 'contact', 'Physical Address', 'Campus address'),
('site_po_box', '', 'text', 'contact', 'P.O. Box', 'Postal address'),
('working_hours', 'Mon - Fri: 8:00 AM - 5:00 PM', 'text', 'contact', 'Working Hours', 'Office hours'),
('facebook_url', '', 'url', 'social', 'Facebook', 'Facebook page URL'),
('instagram_url', '', 'url', 'social', 'Instagram', 'Instagram profile URL'),
('youtube_url', '', 'url', 'social', 'YouTube', 'YouTube channel URL'),
('twitter_url', '', 'url', 'social', 'Twitter/X', 'Twitter profile URL'),
('whatsapp_number', '', 'text', 'social', 'WhatsApp', 'WhatsApp number'),
('google_maps_embed', '', 'textarea', 'contact', 'Google Maps Embed', 'Google Maps iframe embed code'),
('bible_verse', 'And you shall know the truth, and the truth shall make you free.', 'text', 'spiritual', 'Bible Verse', 'Featured scripture'),
('bible_reference', 'John 8:32', 'text', 'spiritual', 'Bible Reference', 'Scripture reference'),
('mission_statement', 'To provide Christ-centered higher education rooted in the Lutheran Confessions, equipping students with knowledge, skills, and values for faithful service to God, Church, and community.', 'textarea', 'about', 'Mission Statement', 'College mission'),
('vision_statement', 'To be a leading confessional Lutheran institution of higher learning in East Africa, recognized for academic excellence, spiritual formation, and transformative community impact.', 'textarea', 'about', 'Vision Statement', 'College vision'),
('about_text', 'Shinyanga Confessional Lutheran College was established in 2024 by the Evangelical Lutheran Church in Tanzania (ELCT) through the South East of Lake Victoria Diocese (SELVD).', 'textarea', 'about', 'About Text', 'Main about text'),
('founded_year', '2024', 'text', 'about', 'Founded Year', 'Year of establishment'),
('affiliation', 'ELCT-SELVD', 'text', 'about', 'Affiliation', 'Church affiliation'),
('stat_students', '500', 'number', 'stats', 'Total Students', 'Number of enrolled students'),
('stat_programs', '15', 'number', 'stats', 'Total Programs', 'Number of programs offered'),
('stat_faculty', '50', 'number', 'stats', 'Total Faculty', 'Number of qualified faculty'),
('stat_employment_rate', '95', 'number', 'stats', 'Employment Rate', 'Graduate employment rate %'),
('admission_open', '1', 'boolean', 'admission', 'Admissions Open', 'Whether admissions are currently open'),
('current_academic_year', '2026/2027', 'text', 'admission', 'Current Academic Year', 'Active academic year for applications');

-- Default News Categories
INSERT INTO `news_categories` (`name`, `slug`, `color`, `sort_order`) VALUES
('Admissions', 'admissions', '#7B1113', 1),
('Spiritual Life', 'spiritual-life', '#D4A843', 2),
('Academics', 'academics', '#16A34A', 3),
('Campus Life', 'campus-life', '#2563EB', 4),
('Partnerships', 'partnerships', '#7C3AED', 5),
('Events', 'events', '#DC2626', 6),
('Outreach', 'outreach', '#EA580C', 7);

-- Default Departments
INSERT INTO `departments` (`name`, `slug`, `short_name`, `description`, `icon`, `sort_order`) VALUES
('Theology & Religious Studies', 'theology', 'THEO', 'Rooted in the Book of Concord and Holy Scripture, our theology programs prepare faithful pastors, deaconesses, evangelists, and teachers for the Church.', 'fas fa-cross', 1),
('Education & Teaching', 'education', 'EDU', 'Our education programs combine pedagogical excellence with Lutheran values, producing teachers who are both skilled professionals and role models of faith.', 'fas fa-chalkboard-teacher', 2),
('Business & Management', 'business', 'BUS', 'Develop business leaders with integrity. Our programs blend practical skills in management, accounting, and entrepreneurship with ethical Christian principles.', 'fas fa-briefcase', 3),
('Science & Technology', 'science-technology', 'ICT', 'Equipping students with cutting-edge technological skills while fostering responsible innovation guided by Christian ethics and service to humanity.', 'fas fa-laptop-code', 4),
('Community Development', 'community-development', 'CD', 'Prepare compassionate leaders for social transformation. Our programs focus on community empowerment, social justice, and sustainable development.', 'fas fa-users', 5);

-- Default Partners
INSERT INTO `partners` (`name`, `description`, `partner_type`, `sort_order`) VALUES
('ELCT', 'Evangelical Lutheran Church in Tanzania', 'church', 1),
('SELVD', 'South East of Lake Victoria Diocese', 'church', 2),
('TCU', 'Tanzania Commission for Universities', 'government', 3),
('NACTE', 'National Council for Technical Education', 'government', 4),
('Lutheran World Federation', 'Global communion of Lutheran churches', 'international', 5);

-- Default FAQ
INSERT INTO `faqs` (`question`, `answer`, `category`, `sort_order`) VALUES
('When are admissions open?', 'Admissions typically open in March and close in August each year. Check our admissions page for current dates and deadlines.', 'admission', 1),
('What are the entry requirements?', 'Requirements vary by program. Generally, diploma programs require Form IV with at least 3 passes, and certificate programs require Form IV completion. Theology programs also require a church recommendation letter.', 'admission', 2),
('Is hostel accommodation available?', 'Yes, SCLC provides hostel facilities for both male and female students on campus. Accommodation is allocated on a first-come, first-served basis.', 'campus', 3),
('What is the tuition fee structure?', 'Fees vary by program level and type. Please contact our admissions office or visit the fees section on our website for detailed fee structures.', 'financial', 4),
('Are scholarships available?', 'Yes, limited scholarships are available for qualifying students based on academic merit and financial need. Church-sponsored students may also receive partial support.', 'financial', 5),
('Is SCLC accredited?', 'SCLC programs are registered with the relevant national accreditation bodies including TCU and NACTE.', 'general', 6);
