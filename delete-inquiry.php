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

// Validation
if ($id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid inquiry ID'
    ]);
    exit();
}

try {
    $conn = getDBConnection();
    
    if (!$conn) {
        throw new Exception('Database connection failed');
    }
    
    // Delete inquiry
    $sql = "DELETE FROM inquiries WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Failed to prepare statement');
    }
    
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Inquiry deleted successfully'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Inquiry not found'
            ]);
        }
    } else {
        throw new Exception('Failed to delete inquiry');
    }
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    error_log($e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while deleting inquiry'
    ]);
}
?>