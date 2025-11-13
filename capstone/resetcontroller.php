<?php
session_start();
include 'connection.php';

$errors = [];
$token = $_POST['token'] ?? '';
$new_password = $_POST['new_password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$is_employee = isset($_POST['is_employee']) && $_POST['is_employee'] === '1';

// Validation
if (empty($new_password)) {
    $errors['new_password'] = "New password is required.";
} elseif (strlen($new_password) < 8 ||
    !preg_match('/[A-Z]/', $new_password) ||
    !preg_match('/[a-z]/', $new_password) ||
    !preg_match('/[0-9]/', $new_password) ||
    !preg_match('/[!@#$%^&*()_+\-=\[\]{};:\'",.<>\/?\\|`~]/', $new_password)) {
    $errors['new_password'] = "Password must be at least 8 characters and include uppercase, lowercase, number, and special character.";
}

if (empty($confirm_password)) {
    $errors['confirm_password'] = "Please confirm your password.";
} elseif ($new_password !== $confirm_password) {
    $errors['confirm_password'] = "Passwords do not match.";
}

if (!empty($errors)) {
    $_SESSION['reset_errors'] = $errors;
    $_SESSION['reset_old'] = [
        'token' => $token,
        'is_employee' => $is_employee
    ];
    header("Location: reset_password.php?token=$token");
    exit();
}

// Password update
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
$table = $is_employee ? "employees" : "clients";

$stmt = $conn->prepare("UPDATE $table SET password = ?, reset_token = NULL, token_expiry = NULL WHERE reset_token = ?");
$stmt->bind_param("ss", $hashed_password, $token);

if ($stmt->execute()) {
    $_SESSION['success_reset'] = true;
    header("Location: login.php");
    exit();
} else {
    $_SESSION['reset_errors'] = ['form' => 'Something went wrong. Please try again.'];
    $_SESSION['reset_old'] = [
        'token' => $token,
        'is_employee' => $is_employee
    ];
    header("Location: reset_password.php?token=$token");
    exit();
}
