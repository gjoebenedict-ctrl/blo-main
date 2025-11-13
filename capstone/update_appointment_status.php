<?php
// update_queue_status.php
declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

header('Content-Type: application/json');

session_start();

require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/philsms.php';

if (!function_exists('sendPhilSMS')) {
    if (function_exists('sendSMS')) {
        function sendPhilSMS(string $phone, string $message): bool {
            return (bool) sendSMS($phone, $message);
        }
    } else {
        function sendPhilSMS(string $phone, string $message): bool {
            error_log('sendPhilSMS called but no SMS provider is available.');
            return false;
        }
    }
}

function mapEmployeeRoleToEnum(?string $role): string {
    $r = strtolower(trim((string)$role));
    if (strpos($r, 'attorney') !== false || strpos($r, 'lawyer') !== false) {
        return 'lawyer';
    }
    if (strpos($r, 'admin') !== false || strpos($r, 'secretary') !== false) {
        return 'secretary';
    }
    return 'secretary';
}

// Check authorization - allow both clients and employees
if (!isset($_SESSION['employee_id']) && !isset($_SESSION['client_id'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Not authorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$id    = isset($input['id'])    ? (int)$input['id']    : 0;
$action= isset($input['action'])? strtolower(trim($input['action'])) : '';
$notes = isset($input['notes']) ? trim($input['notes']) : '';
$csrf  = isset($input['csrf'])  ? $input['csrf']       : '';

// Validate inputs
if (!$id || !$action || !$csrf) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Missing required fields']);
    exit;
}

// CSRF protection
if (!hash_equals($_SESSION['csrf_token'] ?? '', $csrf)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'CSRF token mismatch']);
    exit;
}

// Determine status based on action
$status = null;
if ($action === 'complete') {
    $status = 'Completed';
} elseif ($action === 'cancel') {
    $status = 'Cancelled';
} else {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid action. Use "complete" or "cancel"']);
    exit;
}

// Validate notes based on action
if ($action === 'cancel' && $notes === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Please provide a cancellation reason']);
    exit;
}

try {
    if ($action === 'cancel') {
        // compute cancelled_by_role and id with ENUM-safe values
        $cancelled_by_role = 'secretary';
        $cancelled_by_id   = null;

        if (isset($_SESSION['client_id'])) {
            $cancelled_by_role = 'client';
            $cancelled_by_id   = (int)$_SESSION['client_id'];
        } elseif (isset($_SESSION['employee_id'])) {
            $empId = (int)$_SESSION['employee_id'];

            $empStmt = $conn->prepare("SELECT role FROM employees WHERE employee_id = ? LIMIT 1");
            if ($empStmt) {
                $empStmt->bind_param("i", $empId);
                $empStmt->execute();
                $empRes = $empStmt->get_result();

                if ($empRes && $empRow = $empRes->fetch_assoc()) {
                    $cancelled_by_role = mapEmployeeRoleToEnum($empRow['role'] ?? '');
                }
                $empStmt->close();
            }
            $cancelled_by_id = $empId;
        }

        $sql = "UPDATE appointments 
                SET status = 'Cancelled',
                    reason = ?,
                    cancelled_by_role = ?, 
                    cancelled_by_id = ?, 
                    cancelled_at = NOW()
                WHERE appointment_id = ? 
                LIMIT 1";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("ssii", $notes, $cancelled_by_role, $cancelled_by_id, $id);

    } else {
        $sql = "UPDATE appointments 
                SET status = 'Completed', 
                    outcome = ?
                WHERE appointment_id = ? 
                LIMIT 1";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("si", $notes, $id);
    }

    $stmt->execute();

    if ($stmt->affected_rows === 0) {
        echo json_encode(['ok' => false, 'error' => 'No appointment found or already updated']);
    } else {
        // If CANCELLED BY EMPLOYEE → send SMS to client
        if ($action === 'cancel' && isset($_SESSION['employee_id'])) {
            try {
                $infoSql = "SELECT 
                                c.cellphone_no,
                                c.first_name,
                                c.middle_initial,
                                c.last_name,
                                a.appointment_date,
                                a.time_slot
                            FROM appointments a
                            JOIN clients c ON a.client_id = c.client_id
                            WHERE a.appointment_id = ?
                            LIMIT 1";

                $infoStmt = $conn->prepare($infoSql);
                if ($infoStmt) {
                    $infoStmt->bind_param("i", $id);
                    $infoStmt->execute();
                    $infoRes = $infoStmt->get_result();

                    if ($infoRes && $row = $infoRes->fetch_assoc()) {
                        $phone = trim((string)($row['cellphone_no'] ?? ''));

                        if (!empty($phone)) {
                            $fname = trim((string)($row['first_name'] ?? ''));
                            $m     = trim((string)($row['middle_initial'] ?? ''));
                            $lname = trim((string)($row['last_name'] ?? ''));

                            $nameParts = [];
                            if (!empty($fname)) $nameParts[] = $fname;
                            if (!empty($m))     $nameParts[] = $m . '.';
                            if (!empty($lname)) $nameParts[] = $lname;

                            $name = trim(implode(' ', $nameParts));
                            if (empty($name)) $name = 'Client';

                            $date = (string)($row['appointment_date'] ?? '');
                            $slot = (string)($row['time_slot'] ?? '');
                            $reasonTxt = !empty($notes) ? " Reason: {$notes}" : '';

                            $formattedDate = date('F j, Y', strtotime($date));
                            $byLabel = 'Secretary'; // default SMS label

                            if (isset($cancelled_by_role) && $cancelled_by_role !== '') {
                                $byLabel = ucfirst($cancelled_by_role); // Client/Lawyer/Secretary
                            }

                            $message = "Dear {$name}, your appointment with Banico Law Office on {$formattedDate} ({$slot}) has been cancelled by {$byLabel}.{$reasonTxt}";

                            try {
                                if (function_exists('sendPhilSMS')) {
                                    sendPhilSMS($phone, $message);
                                } elseif (function_exists('sendSMS')) {
                                    sendSMS($phone, $message);
                                } else {
                                    error_log('SMS function not found in philsms.php');
                                }
                            } catch (Throwable $smsEx) {
                                error_log('SMS send failed for appointment ' . $id . ': ' . $smsEx->getMessage());
                            }
                        }
                    }
                    $infoStmt->close();
                }
            } catch (Throwable $lookupEx) {
                error_log('SMS lookup failed for appointment ' . $id . ': ' . $lookupEx->getMessage());
            }
        }

        $response = [
            'ok'      => true,
            'status'  => $status,
            'message' => 'Appointment ' . strtolower($status) . ' successfully',
        ];

        if ($action === 'complete') {
            if ($notes !== '') {
                $response['outcome'] = $notes;
            }
        } else {
            $response['reason']            = $notes;
            $response['cancelled_by_role'] = $cancelled_by_role ?? null;
            $response['cancelled_by_id']   = $cancelled_by_id   ?? null;
        }

        echo json_encode($response);
    }

    $stmt->close();

} catch (Throwable $e) {
    error_log("Database error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage() ]);
}

$conn->close();
