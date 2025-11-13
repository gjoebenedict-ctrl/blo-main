<?php
// employee_list_controller.php — handles employee deletion safely
// Behavior on POST delete:
//   1) Verify login + CSRF
//   2) Verify target employee exists and fallback (ID=1) exists
//   3) Reassign appointments.preferred_lawyer_id / employee_id / attorney_id = 1
//   4) Delete employee
//   5) Commit + redirect back with a message

declare(strict_types=1);

// Start session if not already active
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/connection.php';

const FALLBACK_EMPLOYEE_ID = 1; // <-- default "unassigned / pool" lawyer/staff

// Simple redirect helper
function go_back(string $msg = '', bool $isError = false): void {
    $target = 'employeetable.php';
    if ($msg !== '') {
        $param = $isError ? 'error' : 'msg';
        $target .= '?' . $param . '=' . urlencode($msg);
    }
    header("Location: {$target}");
    exit;
}

// If this file is included by a page via GET, do nothing.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    return;
}

// Must be logged in
if (!isset($_SESSION['employee_id'])) {
    http_response_code(403);
    echo "Not authorized.";
    exit;
}

// CSRF must match the token set in employeetable.php
$csrfForm = $_POST['csrf'] ?? '';
$csrfSess = $_SESSION['csrf_emp_table'] ?? '';
if (!hash_equals((string)$csrfSess, (string)$csrfForm)) {
    http_response_code(400);
    echo "Invalid CSRF token.";
    exit;
}

// Only action supported: delete
$action = $_POST['action'] ?? '';
if ($action !== 'delete') {
    http_response_code(400);
    echo "Unsupported action.";
    exit;
}

// Validate employee_id
$employeeId = isset($_POST['employee_id']) ? (int)$_POST['employee_id'] : 0;
if ($employeeId <= 0) {
    go_back("Invalid employee id.", true);
}

// Optional guardrails (recommended):
// 1) Prevent deleting the fallback user
if ($employeeId === FALLBACK_EMPLOYEE_ID) {
    go_back("Cannot delete the fallback employee (ID " . FALLBACK_EMPLOYEE_ID . ").", true);
}

// 2) (Optional) Prevent deleting yourself while logged in
// if ($employeeId === (int)$_SESSION['employee_id']) {
//     go_back("You cannot delete your own account while logged in.", true);
// }

try {
    // Verify target employee exists (+ get name for logs/message)
    $stmt = $conn->prepare("SELECT full_name FROM employees WHERE employee_id = ?");
    if (!$stmt) { throw new Exception("Prepare failed: " . $conn->error); }
    $stmt->bind_param("i", $employeeId);
    $stmt->execute();
    $stmt->bind_result($fullName);
    if (!$stmt->fetch()) {
        $stmt->close();
        go_back("Employee not found (ID: {$employeeId}).", true);
    }
    $stmt->close();

    // Verify fallback exists
    $stmt = $conn->prepare("SELECT 1 FROM employees WHERE employee_id = ?");
    if (!$stmt) { throw new Exception("Prepare failed: " . $conn->error); }
    $fb = FALLBACK_EMPLOYEE_ID;
    $stmt->bind_param("i", $fb);
    $stmt->execute();
    if (!$stmt->fetch()) {
        $stmt->close();
        go_back("Fallback employee (ID: " . FALLBACK_EMPLOYEE_ID . ") does not exist. Aborting.", true);
    }
    $stmt->close();

    // Begin transaction
    if (!$conn->begin_transaction()) {
        throw new Exception("Failed to start transaction: " . $conn->error);
    }

    // Reassign appointments.preferred_lawyer_id
    $stmt = $conn->prepare("
        UPDATE appointments
           SET preferred_lawyer_id = ?
         WHERE preferred_lawyer_id = ?
    ");
    if (!$stmt) { throw new Exception("Prepare failed: " . $conn->error); }
    $stmt->bind_param("ii", $fb, $employeeId);
    if (!$stmt->execute()) {
        throw new Exception("Update preferred_lawyer_id failed: " . $stmt->error);
    }
    $affectedPreferred = $stmt->affected_rows;
    $stmt->close();

    // Reassign appointments.employee_id
    $stmt = $conn->prepare("
        UPDATE appointments
           SET employee_id = ?
         WHERE employee_id = ?
    ");
    if (!$stmt) { throw new Exception("Prepare failed: " . $conn->error); }
    $stmt->bind_param("ii", $fb, $employeeId);
    if (!$stmt->execute()) {
        throw new Exception("Update employee_id failed: " . $stmt->error);
    }
    $affectedEmp = $stmt->affected_rows;
    $stmt->close();

    // Reassign appointments.attorney_id
    $stmt = $conn->prepare("
        UPDATE appointments
           SET attorney_id = ?
         WHERE attorney_id = ?
    ");
    if (!$stmt) { throw new Exception("Prepare failed: " . $conn->error); }
    $stmt->bind_param("ii", $fb, $employeeId);
    if (!$stmt->execute()) {
        throw new Exception("Update attorney_id failed: " . $stmt->error);
    }
    $affectedAtty = $stmt->affected_rows;
    $stmt->close();

    // Finally, delete employee
    $stmt = $conn->prepare("DELETE FROM employees WHERE employee_id = ?");
    if (!$stmt) { throw new Exception("Prepare failed: " . $conn->error); }
    $stmt->bind_param("i", $employeeId);
    if (!$stmt->execute()) {
        throw new Exception("Delete employee failed: " . $stmt->error);
    }
    $deleted = $stmt->affected_rows;
    $stmt->close();

    // Commit
    if (!$conn->commit()) {
        throw new Exception("Commit failed: " . $conn->error);
    }

    $msg = "Removed '{$fullName}' (ID: {$employeeId}). "
         . "Reassigned {$affectedPreferred} preferred-lawyer, "
         . "{$affectedEmp} employee, and {$affectedAtty} attorney references to ID " . FALLBACK_EMPLOYEE_ID . ".";
    go_back($msg, false);

} catch (Throwable $e) {
    // Try rollback (safe even if not in a transaction)
    if ($conn) { $conn->rollback(); }
    go_back("Error: " . $e->getMessage(), true);
}
