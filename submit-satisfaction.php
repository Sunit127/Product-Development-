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

$inquiryId = isset($_POST['inquiry_id']) ? intval($_POST['inquiry_id']) : 0;
$rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
$feedback = isset($_POST['feedback']) ? sanitizeInput($_POST['feedback']) : '';

// Validation
if ($inquiryId <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid inquiry ID'
    ]);
    exit();
}

if ($rating < 1 || $rating > 5) {
    echo json_encode([
        'success' => false,
        'message' => 'Rating must be between 1 and 5'
    ]);
    exit();
}

try {
    $conn = getDBConnection();
    
    if (!$conn) {
        throw new Exception('Database connection failed');
    }
    
    // Check if inquiry exists and hasn't been rated yet
    $checkSql = "SELECT id, satisfaction_rating FROM inquiries WHERE id = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("i", $inquiryId);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Inquiry not found'
        ]);
        exit();
    }
    
    $inquiry = $result->fetch_assoc();
    
    if ($inquiry['satisfaction_rating'] !== null) {
        echo json_encode([
            'success' => false,
            'message' => 'You have already submitted feedback for this inquiry'
        ]);
        exit();
    }
    
    // Update satisfaction rating
    $sql = "UPDATE inquiries 
            SET satisfaction_rating = ?, 
                satisfaction_feedback = ?, 
                satisfaction_submitted_at = NOW() 
            WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Failed to prepare statement: ' . $conn->error);
    }
    
    $stmt->bind_param("isi", $rating, $feedback, $inquiryId);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Thank you for your feedback! We appreciate your input.'
        ]);
    } else {
        throw new Exception('Failed to save feedback: ' . $stmt->error);
    }
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    error_log("Satisfaction submission error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while submitting your feedback. Please try again later.'
    ]);
}
?>