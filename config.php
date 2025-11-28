<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'level6_1');

// Create database connection
function getDBConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($conn->connect_error) {
            error_log("Connection failed: " . $conn->connect_error);
            return null;
        }
        
        $conn->set_charset("utf8mb4");
        return $conn;
        
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        return null;
    }
}

// Security functions
function sanitizeInput($data) {
    if ($data === null) return '';
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePhone($phone) {
    $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);
    return strlen($cleanPhone) >= 10;
}

// Session management
function startSecureSession() {
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.cookie_secure', 0);
        session_start();
    }
}

function isAdminLoggedIn() {
    startSecureSession();
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: admin-login.html');
        exit();
    }
}

// Initialize database ONLY if tables don't exist
function checkAndInitializeDatabase() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
        
        if ($conn->connect_error) {
            error_log("Connection failed: " . $conn->connect_error);
            return false;
        }
        
        // Create database if not exists
        $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
        $conn->query($sql);
        
        $conn->select_db(DB_NAME);
        
        // Check if tables exist
        $result = $conn->query("SHOW TABLES LIKE 'inquiries'");
        if ($result->num_rows == 0) {
            // Create inquiries table
            $sql = "CREATE TABLE IF NOT EXISTS inquiries (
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
                satisfaction_rating INT NULL DEFAULT NULL,
                satisfaction_feedback TEXT NULL DEFAULT NULL,
                satisfaction_submitted_at TIMESTAMP NULL DEFAULT NULL,
                INDEX idx_email (email),
                INDEX idx_status (status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            $conn->query($sql);
        }
        
        // Check admin_users table
        $result = $conn->query("SHOW TABLES LIKE 'admin_users'");
        if ($result->num_rows == 0) {
            $sql = "CREATE TABLE IF NOT EXISTS admin_users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(100) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL,
                full_name VARCHAR(255) DEFAULT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                last_login TIMESTAMP NULL,
                is_active TINYINT(1) DEFAULT 1,
                INDEX idx_username (username)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            $conn->query($sql);
            
            // Create default admin
            $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $sql = "INSERT INTO admin_users (username, password, email) VALUES ('admin', ?, 'admin@ai-solutions.com')";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $hashedPassword);
            $stmt->execute();
            $stmt->close();
        }
        
        // Check event_registrations table
        $result = $conn->query("SHOW TABLES LIKE 'event_registrations'");
        if ($result->num_rows == 0) {
            $sql = "CREATE TABLE IF NOT EXISTS event_registrations (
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
                INDEX idx_email (email)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            $conn->query($sql);
        }
        
        // Check newsletter_subscribers table
        $result = $conn->query("SHOW TABLES LIKE 'newsletter_subscribers'");
        if ($result->num_rows == 0) {
            $sql = "CREATE TABLE IF NOT EXISTS newsletter_subscribers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(255) UNIQUE NOT NULL,
                subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                status ENUM('active', 'unsubscribed') DEFAULT 'active',
                INDEX idx_email (email)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            $conn->query($sql);
        }
        
        $conn->close();
        return true;
        
    } catch (Exception $e) {
        error_log("Initialize database error: " . $e->getMessage());
        return false;
    }
}

// Run initialization check only once
checkAndInitializeDatabase();
?>