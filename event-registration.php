<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get form data
$eventName = isset($_POST['eventName']) ? sanitizeInput($_POST['eventName']) : '';
$eventDate = isset($_POST['eventDate']) ? sanitizeInput($_POST['eventDate']) : '';
$name = isset($_POST['name']) ? sanitizeInput($_POST['name']) : '';
$email = isset($_POST['email']) ? sanitizeInput($_POST['email']) : '';
$phone = isset($_POST['phone']) ? sanitizeInput($_POST['phone']) : '';
$company = isset($_POST['company']) ? sanitizeInput($_POST['company']) : '';
$jobTitle = isset($_POST['jobTitle']) ? sanitizeInput($_POST['jobTitle']) : '';

// Validation
$errors = [];

if (empty($eventName)) $errors[] = 'Event name is required';
if (empty($eventDate)) $errors[] = 'Event date is required';
if (empty($name)) $errors[] = 'Name is required';
if (empty($email)) $errors[] = 'Email is required';
elseif (!validateEmail($email)) $errors[] = 'Valid email is required';
if (empty($phone)) $errors[] = 'Phone is required';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit();
}

try {
    $conn = getDBConnection();
    
    if (!$conn) {
        throw new Exception('Database connection failed');
    }
    
    $sql = "INSERT INTO event_registrations (event_name, event_date, name, email, phone, company, job_title) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Failed to prepare statement: ' . $conn->error);
    }
    
    $stmt->bind_param("sssssss", $eventName, $eventDate, $name, $email, $phone, $company, $jobTitle);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Registration successful! We will send you confirmation details shortly.'
        ]);
    } else {
        throw new Exception('Failed to save registration: ' . $stmt->error);
    }
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    error_log("Event registration error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred. Please try again later.'
    ]);
}
?>