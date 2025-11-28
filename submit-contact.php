<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit();
}

// Get and sanitize form data
$name = isset($_POST['name']) ? sanitizeInput($_POST['name']) : '';
$email = isset($_POST['email']) ? sanitizeInput($_POST['email']) : '';
$phone = isset($_POST['phone']) ? sanitizeInput($_POST['phone']) : '';
$company = isset($_POST['company']) ? sanitizeInput($_POST['company']) : '';
$country = isset($_POST['country']) ? sanitizeInput($_POST['country']) : '';
$jobTitle = isset($_POST['jobTitle']) ? sanitizeInput($_POST['jobTitle']) : '';
$jobDetails = isset($_POST['jobDetails']) ? sanitizeInput($_POST['jobDetails']) : '';
$inquiryType = isset($_POST['inquiry_type']) ? sanitizeInput($_POST['inquiry_type']) : 'general';
$preferredDate = isset($_POST['preferredDate']) ? $_POST['preferredDate'] : null;

// Validation
$errors = [];

if (empty($name)) $errors[] = 'Name is required';
if (empty($email) || !validateEmail($email)) $errors[] = 'Valid email is required';
if (empty($phone) || !validatePhone($phone)) $errors[] = 'Valid phone number is required';
if (empty($company)) $errors[] = 'Company name is required';
if (empty($country)) $errors[] = 'Country is required';
if (empty($jobTitle)) $errors[] = 'Job title is required';
if (empty($jobDetails)) $errors[] = 'Job details are required';

if (!empty($errors)) {
    echo json_encode([
        'success' => false,
        'message' => implode(', ', $errors)
    ]);
    exit();
}

// Convert preferred date to MySQL format
$preferredDemoDate = null;
if ($preferredDate && $inquiryType === 'demo_request') {
    $preferredDemoDate = date('Y-m-d H:i:s', strtotime($preferredDate));
}

try {
    $conn = getDBConnection();
    
    if (!$conn) {
        throw new Exception('Database connection failed');
    }
    
    $sql = "INSERT INTO inquiries (name, email, phone, company, country, job_title, job_details, inquiry_type, preferred_demo_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Failed to prepare statement: ' . $conn->error);
    }
    
    $stmt->bind_param("sssssssss", $name, $email, $phone, $company, $country, $jobTitle, $jobDetails, $inquiryType, $preferredDemoDate);
    
    if ($stmt->execute()) {
        $message = $inquiryType === 'demo_request' 
            ? 'Thank you! Your demo request has been received. We will contact you shortly to confirm the schedule.'
            : 'Thank you for your inquiry! We will get back to you shortly.';
            
        echo json_encode([
            'success' => true,
            'message' => $message,
            'inquiry_id' => $stmt->insert_id
        ]);
    } else {
        throw new Exception('Failed to save inquiry: ' . $stmt->error);
    }
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    error_log("Contact form error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while processing your request. Please try again later.'
    ]);
}
?>