<?php
session_start();
include "connection.php";

// Check if user is logged in
if (!isset($_SESSION['employee_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Check if employee_id is provided
if (!isset($input['employee_id']) || empty(trim($input['employee_id']))) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Employee ID is required']);
    exit;
}

$employee_id = (int)trim($input['employee_id']);

// Prevent deleting yourself
if ($_SESSION['employee_id'] == $employee_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'You cannot delete your own account']);
    exit;
}

try {
    // Check if employee exists
    $check_sql = "SELECT employee_id, full_name FROM employees WHERE employee_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    if (!$check_stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    $check_stmt->bind_param("i", $employee_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows === 0) {
        $check_stmt->close();
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Employee not found']);
        exit;
    }
    
    $employee = $check_result->fetch_assoc();
    $check_stmt->close();

    // Start transaction to ensure data consistency
    $conn->begin_transaction();

    try {
        // Step 1: Set preferred_lawyer_id to NULL in appointments (if exists)
        $update_preferred_sql = "UPDATE appointments SET preferred_lawyer_id = NULL WHERE preferred_lawyer_id = ?";
        $update_preferred_stmt = $conn->prepare($update_preferred_sql);
        if (!$update_preferred_stmt) {
            throw new Exception("Prepare failed for preferred_lawyer update: " . $conn->error);
        }
        $update_preferred_stmt->bind_param("i", $employee_id);
        $update_preferred_stmt->execute();
        $update_preferred_stmt->close();

        // Step 2: Set attorney_id to NULL in appointments (if exists)
        $update_attorney_sql = "UPDATE appointments SET attorney_id = NULL WHERE attorney_id = ?";
        $update_attorney_stmt = $conn->prepare($update_attorney_sql);
        if (!$update_attorney_stmt) {
            throw new Exception("Prepare failed for attorney_id update: " . $conn->error);
        }
        $update_attorney_stmt->bind_param("i", $employee_id);
        $update_attorney_stmt->execute();
        $update_attorney_stmt->close();

        // Step 3: Now delete the employee
        // Note: employee_id in appointments has ON DELETE CASCADE, so those will be deleted automatically
        $delete_sql = "DELETE FROM employees WHERE employee_id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        if (!$delete_stmt) {
            throw new Exception("Prepare failed for delete: " . $conn->error);
        }
        $delete_stmt->bind_param("i", $employee_id);
        
        if (!$delete_stmt->execute()) {
            throw new Exception("Delete failed: " . $delete_stmt->error);
        }
        $delete_stmt->close();

        // Commit transaction
        $conn->commit();

        echo json_encode([
            'success' => true, 
            'message' => 'Employee deleted successfully',
            'employee_name' => $employee['full_name']
        ]);

    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        throw $e;
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>

