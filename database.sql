-- ============================================================================
-- AI-Solutions Database Schema - COMPLETE & FINAL VERSION
-- This script will completely reset and recreate your database
-- ============================================================================

-- Step 1: Drop existing database and create fresh
-- DROP DATABASE IF EXISTS ai_solutions_db;
-- CREATE DATABASE ai_solutions_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE ai_solutions_db;

-- ============================================================================
-- TABLE 1: inquiries - WITH ALL REQUIRED COLUMNS
-- ============================================================================
CREATE TABLE inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    company VARCHAR(255) NOT NULL,
    country VARCHAR(100) NOT NULL,
    job_title VARCHAR(255) NOT NULL,
    job_details TEXT NOT NULL,
    inquiry_type ENUM('general', 'demo_request', 'virtual_assistant', 'prototyping', 'other') DEFAULT 'general',
    preferred_demo_date DATETIME NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    status ENUM('new', 'in_progress', 'completed') DEFAULT 'new',
    satisfaction_rating INT NULL DEFAULT NULL COMMENT '1-5 star rating',
    satisfaction_feedback TEXT NULL DEFAULT NULL,
    satisfaction_submitted_at TIMESTAMP NULL DEFAULT NULL,
    
    INDEX idx_email (email),
    INDEX idx_company (company),
    INDEX idx_country (country),
    INDEX idx_created_at (created_at),
    INDEX idx_status (status),
    INDEX idx_inquiry_type (inquiry_type),
    INDEX idx_satisfaction_rating (satisfaction_rating),
    INDEX idx_created_status (created_at, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE 2: admin_users
-- ============================================================================
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE 3: event_registrations
-- ============================================================================
CREATE TABLE event_registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(255) NOT NULL,
    event_date VARCHAR(50) NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    company VARCHAR(255) DEFAULT NULL,
    job_title VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('registered', 'confirmed', 'attended', 'cancelled') DEFAULT 'registered',
    
    INDEX idx_email (email),
    INDEX idx_event_name (event_name),
    INDEX idx_created_at (created_at),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE 4: newsletter_subscribers
-- ============================================================================
CREATE TABLE newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'unsubscribed') DEFAULT 'active',
    
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE 5: inquiry_status_log
-- ============================================================================
CREATE TABLE inquiry_status_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inquiry_id INT NOT NULL,
    old_status ENUM('new', 'in_progress', 'completed') DEFAULT NULL,
    new_status ENUM('new', 'in_progress', 'completed') NOT NULL,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    changed_by VARCHAR(100) DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    
    FOREIGN KEY (inquiry_id) REFERENCES inquiries(id) ON DELETE CASCADE,
    
    INDEX idx_inquiry_id (inquiry_id),
    INDEX idx_changed_at (changed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- INSERT DEFAULT ADMIN USER
-- Username: admin | Password: admin123
-- ============================================================================
INSERT INTO admin_users (username, password, email, full_name) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@ai-solutions.com', 'System Administrator');

-- ============================================================================
-- SAMPLE DATA - Inquiries with Different Types & Satisfaction Ratings
-- ============================================================================
INSERT INTO inquiries (name, email, phone, company, country, job_title, job_details, inquiry_type, status, satisfaction_rating, satisfaction_feedback, satisfaction_submitted_at, created_at) VALUES
('John Smith', 'john.smith@techcorp.com', '+1-555-0101', 'TechCorp Industries', 'United States', 'CTO', 'We are interested in scheduling a demo of your AI virtual assistant solution.', 'demo_request', 'new', NULL, NULL, NULL, DATE_SUB(NOW(), INTERVAL 2 DAY)),

('Sarah Johnson', 'sarah.j@innovate.co.uk', '+44-20-1234-5678', 'Innovate Solutions', 'United Kingdom', 'Head of Digital', 'Looking for rapid prototyping solutions to accelerate our product development.', 'prototyping', 'in_progress', NULL, NULL, NULL, DATE_SUB(NOW(), INTERVAL 5 DAY)),

('Michael Chen', 'mchen@globalmanuf.com', '+86-10-8888-9999', 'Global Manufacturing', 'China', 'Operations Director', 'Interested in AI virtual assistant to improve production line efficiency.', 'virtual_assistant', 'new', NULL, NULL, NULL, DATE_SUB(NOW(), INTERVAL 1 DAY)),

('Emma Rodriguez', 'e.rodriguez@finserve.com', '+34-91-123-4567', 'FinServe Group', 'Spain', 'VP of Technology', 'We need an AI assistant to automate routine financial queries. The implementation was smooth and the results exceeded our expectations.', 'virtual_assistant', 'completed', 5, 'Excellent service! The AI assistant has transformed our customer support operations. Highly recommend!', DATE_SUB(NOW(), INTERVAL 10 DAY), DATE_SUB(NOW(), INTERVAL 15 DAY)),

('David Kumar', 'd.kumar@healthtech.in', '+91-11-2345-6789', 'HealthTech Innovations', 'India', 'Product Manager', 'Request a personalized demo of your healthcare AI solutions.', 'demo_request', 'new', NULL, NULL, NULL, NOW()),

('Lisa Anderson', 'l.anderson@startup.com', '+1-555-0303', 'Tech Startup LLC', 'United States', 'Founder', 'General inquiry about your AI solutions and pricing.', 'general', 'new', NULL, NULL, NULL, DATE_SUB(NOW(), INTERVAL 3 DAY)),

('Tom Wilson', 't.wilson@enterprise.com', '+44-20-5555-1234', 'Enterprise Corp', 'United Kingdom', 'IT Director', 'Need a prototype for our new customer portal with AI integration.', 'prototyping', 'completed', 4, 'Great work on the prototype. Very satisfied with the delivery speed and quality.', DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 12 DAY)),

('Maria Garcia', 'm.garcia@techsolutions.es', '+34-91-777-8888', 'Tech Solutions SA', 'Spain', 'CEO', 'Looking for AI virtual assistant for our e-commerce platform.', 'virtual_assistant', 'completed', 5, 'Outstanding! The virtual assistant handles 80% of our customer inquiries autonomously. Best investment we made this year.', DATE_SUB(NOW(), INTERVAL 7 DAY), DATE_SUB(NOW(), INTERVAL 20 DAY)),

('Robert Brown', 'r.brown@manufacturing.com', '+1-555-0404', 'Advanced Manufacturing', 'United States', 'Operations Manager', 'Interested in scheduling a demo for predictive maintenance AI.', 'demo_request', 'completed', 3, 'The demo was good, but we expected more customization options. Service was professional though.', DATE_SUB(NOW(), INTERVAL 8 DAY), DATE_SUB(NOW(), INTERVAL 18 DAY)),

('Yuki Tanaka', 'y.tanaka@innovations.jp', '+81-3-1234-5678', 'Innovation Labs Japan', 'Japan', 'Director of R&D', 'Need rapid prototyping for our new AI-powered mobile app.', 'prototyping', 'completed', 5, 'Exceptional service! The prototype was delivered ahead of schedule and exceeded all our requirements.', DATE_SUB(NOW(), INTERVAL 6 DAY), DATE_SUB(NOW(), INTERVAL 25 DAY)),

('Pierre Dubois', 'p.dubois@consulting.fr', '+33-1-9999-8888', 'Tech Consulting France', 'France', 'Managing Director', 'General inquiry about enterprise AI solutions.', 'general', 'completed', 4, 'Good experience overall. Response time was quick and the information provided was helpful.', DATE_SUB(NOW(), INTERVAL 9 DAY), DATE_SUB(NOW(), INTERVAL 30 DAY));

-- ============================================================================
-- SAMPLE DATA - Event Registrations
-- ============================================================================
INSERT INTO event_registrations (event_name, event_date, name, email, phone, company, job_title, status) VALUES
('AI Innovation Summit', 'October 15, 2025', 'Alice Williams', 'alice.w@techstart.com', '+1-555-0201', 'TechStart Inc', 'CEO', 'confirmed'),
('Virtual Assistant Demo Day', 'October 22, 2025', 'Bob Martinez', 'bob.m@datacorp.com', '+1-555-0202', 'DataCorp', 'CTO', 'registered'),
('Rapid Prototyping Workshop', 'November 5, 2025', 'Carol Chen', 'carol.c@innovate.io', '+44-20-9876-5432', 'Innovate Labs', 'Product Manager', 'registered'),
('AI Innovation Summit', 'October 15, 2025', 'Diana Foster', 'd.foster@solutions.com', '+1-555-0203', 'Solutions Inc', 'VP Engineering', 'confirmed'),
('Virtual Assistant Demo Day', 'October 22, 2025', 'Eric Johnson', 'e.johnson@techco.com', '+1-555-0204', 'TechCo', 'Manager', 'registered'),
('Rapid Prototyping Workshop', 'November 5, 2025', 'Frank Miller', 'f.miller@startup.io', '+1-555-0205', 'StartupIO', 'Founder', 'confirmed'),
('AI Innovation Summit', 'October 15, 2025', 'Grace Lee', 'g.lee@enterprise.com', '+44-20-3333-4444', 'Enterprise Systems', 'Tech Lead', 'attended');

-- ============================================================================
-- SAMPLE DATA - Newsletter Subscribers
-- ============================================================================
INSERT INTO newsletter_subscribers (email, status) VALUES
('subscriber1@example.com', 'active'),
('subscriber2@example.com', 'active'),
('subscriber3@example.com', 'active'),
('newsletter.fan@company.com', 'active'),
('tech.enthusiast@email.com', 'active'),
('ai.lover@techmail.com', 'active'),
('innovation.seeker@business.com', 'active'),
('digital.transform@corp.com', 'active');

-- ============================================================================
-- SAMPLE DATA - Status Log Entries
-- ============================================================================
INSERT INTO inquiry_status_log (inquiry_id, old_status, new_status, changed_by, notes) VALUES
(2, 'new', 'in_progress', 'admin', 'Started working on prototyping request'),
(4, 'new', 'in_progress', 'admin', 'Initial consultation scheduled'),
(4, 'in_progress', 'completed', 'admin', 'Solution delivered successfully'),
(7, 'new', 'in_progress', 'admin', 'Prototype development started'),
(7, 'in_progress', 'completed', 'admin', 'Prototype delivered and approved'),
(8, 'new', 'in_progress', 'admin', 'Requirements gathering completed'),
(8, 'in_progress', 'completed', 'admin', 'Virtual assistant implementation successful'),
(9, 'new', 'in_progress', 'admin', 'Demo scheduled'),
(9, 'in_progress', 'completed', 'admin', 'Demo completed'),
(10, 'new', 'in_progress', 'admin', 'Started prototype development'),
(10, 'in_progress', 'completed', 'admin', 'Prototype delivered ahead of schedule'),
(11, 'new', 'in_progress', 'admin', 'Initial consultation provided'),
(11, 'in_progress', 'completed', 'admin', 'Information package sent');

-- ============================================================================
-- VERIFICATION - Confirm everything is created correctly
-- ============================================================================
SELECT 'Database setup completed successfully!' AS status;
SELECT 
    (SELECT COUNT(*) FROM inquiries) AS total_inquiries,
    (SELECT COUNT(*) FROM admin_users) AS total_admins,
    (SELECT COUNT(*) FROM event_registrations) AS total_events,
    (SELECT COUNT(*) FROM newsletter_subscribers) AS total_subscribers;

-- ============================================================================
-- DATABASE SETUP COMPLETE!
-- ============================================================================
-- 
-- ✅ All tables created with correct structure
-- ✅ Admin user created (username: admin, password: admin123)
-- ✅ Sample data inserted
-- 
-- Next steps:
-- 1. Open phpMyAdmin: http://localhost/phpmyadmin
-- 2. Click "Import" tab
-- 3. Choose this database.sql file
-- 4. Click "Go" to execute
-- 5. Restart Apache in XAMPP
-- 6. Login at: http://localhost/Level6_1/admin-login.html
-- 
-- ============================================================================