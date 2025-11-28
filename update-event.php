<?php
require_once 'config.php';

// Check if admin is logged in
requireAdminLogin();

header('Content-Type: application/json');

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

$id = intval($input['id'] ?? 0);
$status = sanitizeInput($input['status'] ?? '');

// Validation
if ($id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid registration ID'
    ]);
    exit();
}

$validStatuses = ['registered', 'confirmed', 'attended', 'cancelled'];
if (!in_array($status, $validStatuses)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid status'
    ]);
    exit();
}

try {
    $conn = getDBConnection();
    
    if (!$conn) {
        throw new Exception('Database connection failed');
    }
    
    // Update event registration status
    $sql = "UPDATE event_registrations SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Failed to prepare statement');
    }
    
    $stmt->bind_param("si", $status, $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Status updated successfully'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Registration not found'
            ]);
        }
    } else {
        throw new Exception('Failed to update status');
    }
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    error_log($e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while updating status'
    ]);
}
?>