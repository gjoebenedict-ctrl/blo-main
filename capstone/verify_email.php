<?php
// verify_email.php — DB-backed verification (no session dependency)

session_start();
include "connection.php";

// Helper to flash a message on the registration page
function flash_and_back(string $msg) {
    $_SESSION['reg_flash'] = $msg;
    header("Location: clientreg.php");
    exit;
}

$token = $_GET['token'] ?? '';
// Basic token sanity: 64 hex chars from bin2hex(random_bytes(32))
if ($token === '' || !preg_match('/^[a-f0-9]{64}$/i', $token)) {
    flash_and_back('Invalid or expired verification link.');
}

// 1) Fetch pending row by token
$sel = $conn->prepare(
    "SELECT token, email, first_name, middle_initial, last_name, bldg_no, street,
            region, city, barangay, zip_code, home_office_no, cellphone_no,
            password_hash, agreed_to_terms, expires_at
     FROM pending_registrations
     WHERE token = ?
     LIMIT 1"
);
$sel->bind_param("s", $token);
$sel->execute();
$res = $sel->get_result();
if ($res->num_rows !== 1) {
    // No such token (already used or never existed)
    $sel->close();
    flash_and_back('Invalid or expired verification link.');
}
$row = $res->fetch_assoc();
$sel->close();

// 2) Check expiry
if (time() > (int)$row['expires_at']) {
    // Clean up expired token so user can re-register cleanly
    $del = $conn->prepare("DELETE FROM pending_registrations WHERE token = ?");
    $del->bind_param("s", $token);
    $del->execute();
    $del->close();
    flash_and_back('Verification link has expired. Please register again.');
}

// 3) If email already verified, consume token and send them to login or success
$exists = $conn->prepare("SELECT 1 FROM clients WHERE email = ? LIMIT 1");
$exists->bind_param("s", $row['email']);
$exists->execute();
$exists->store_result();
if ($exists->num_rows > 0) {
    $exists->close();
    // Remove the stale token
    $del = $conn->prepare("DELETE FROM pending_registrations WHERE token = ?");
    $del->bind_param("s", $token);
    $del->execute();
    $del->close();

    // Already verified before
    header("Location: registered_success.php");
    exit;
}
$exists->close();

// 4) Insert into clients inside a transaction, then delete pending row
$conn->begin_transaction();
try {
    $ins = $conn->prepare(
        "INSERT INTO clients (
            first_name, middle_initial, last_name, bldg_no, street,
            region, city, barangay, zip_code, email,
            home_office_no, password, cellphone_no, agreed_to_terms
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    // middle_initial may be NULL/empty; normalize to NULL for DB if blank
    $mi = trim((string)$row['middle_initial']) !== '' ? strtoupper($row['middle_initial']) : null;
    $agree = (int)$row['agreed_to_terms']; // 0/1

    $ins->bind_param(
        "sssssssssssssi",
        $row['first_name'],
        $mi,
        $row['last_name'],
        $row['bldg_no'],
        $row['street'],
        $row['region'],
        $row['city'],
        $row['barangay'],
        $row['zip_code'],
        $row['email'],
        $row['home_office_no'],
        $row['password_hash'],    // maps to clients.password
        $row['cellphone_no'],
        $agree
    );
    $ins->execute();
    $ins->close();

    // Consume the token
    $del = $conn->prepare("DELETE FROM pending_registrations WHERE token = ?");
    $del->bind_param("s", $token);
    $del->execute();
    $del->close();

    $conn->commit();

    header("Location: registered_success.php");
    exit;

} catch (Throwable $e) {
    // If unique(email) constraint or any error hits, roll back & show a safe message
    $conn->rollback();

    // Best effort: if client already exists now, treat as success
    $chk = $conn->prepare("SELECT 1 FROM clients WHERE email = ? LIMIT 1");
    $chk->bind_param("s", $row['email']);
    $chk->execute();
    $chk->store_result();
    $already = $chk->num_rows > 0;
    $chk->close();

    if ($already) {
        // Remove token just in case
        $del = $conn->prepare("DELETE FROM pending_registrations WHERE token = ?");
        $del->bind_param("s", $token);
        $del->execute();
        $del->close();

        header("Location: registered_success.php");
        exit;
    }

    error_log("verify_email error: " . $e->getMessage());
    flash_and_back('Something went wrong while verifying your account. Please try again.');
}
