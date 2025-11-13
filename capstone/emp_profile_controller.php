<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "connection.php";

if (!isset($_GET['employee_id'])) {
    die("Employee ID is missing. Please provide an employee_id parameter in the URL.");
}

$employee_id = $_GET['employee_id'];

// Debug: Output the received employee_id
echo "<!-- Debug: employee_id = " . htmlspecialchars($employee_id) . " -->\n";

try {
    $sql = "SELECT * FROM employees WHERE employee_id = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("s", $employee_id);
    $executed = $stmt->execute();
    
    if (!$executed) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        die("Employee not found with ID: " . htmlspecialchars($employee_id));
    }
    
    $employee = $result->fetch_assoc();
    
    // Debug: Output the fetched employee data
    echo "<!-- Debug: Employee Data: " . print_r($employee, true) . " -->\n";
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}
?>

