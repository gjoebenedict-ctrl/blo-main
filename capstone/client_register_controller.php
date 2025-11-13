<?php
// Secure session cookie before session_start
$isHttps = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
);
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();
include "connection.php";

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: clientreg.php'); exit;
}

// ---- CSRF check ----
if (!isset($_POST['csrf_token'], $_SESSION['csrf_reg']) ||
    !hash_equals($_SESSION['csrf_reg'], $_POST['csrf_token'])) {
    unset($_SESSION['csrf_reg']);
    $_SESSION['reg_flash'] = 'Your session expired. Please try again.';
    header("Location: clientreg.php");
    exit;
}
unset($_SESSION['csrf_reg']);

// Helper: push error to a field
$errors = []; // associative: field => [messages...]
$addErr = function(string $field, string $msg) use (&$errors) {
    $errors[$field][] = $msg;
};

// Sanitize / normalize input
$firstName       = trim($_POST['first_name'] ?? '');
$middleInitial   = trim($_POST['middle_initial'] ?? '');
$lastName        = trim($_POST['last_name'] ?? '');
$bldgNo          = trim($_POST['bldg_no'] ?? '');
$street          = trim($_POST['street'] ?? '');
$region          = trim($_POST['region'] ?? '');
$city            = trim($_POST['city'] ?? '');
$barangay        = trim($_POST['barangay'] ?? '');
$zipCode         = trim($_POST['zip_code'] ?? '');
$email           = strtolower(trim($_POST['email'] ?? ''));
$homeOfficeNo    = trim($_POST['home_office_no'] ?? '');
$cellphoneNo     = trim($_POST['cellphone_no'] ?? '');
$rawPassword     = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';
$agreedToTerms   = isset($_POST['agreed_to_terms']);

// Server-side validations mirroring client rules
$reName    = '/^[A-Za-z\s.\-]{1,50}$/';
$reBldg    = '/^[A-Za-z0-9]{1,10}$/';
$reZip     = '/^\d{4}$/';
$rePhone   = '/^\d{7,11}$/';
$reEmailYX = '/^[^\s@]+@(yahoo|gmail)\.com$/i'; // keep if intentional

if (!preg_match($reName, $firstName))                           { $addErr('first_name', 'Invalid first name.'); }
if ($middleInitial !== '' && !preg_match('/^[A-Za-z]$/', $middleInitial)) { $addErr('middle_initial', 'Middle initial must be one letter.'); }
if (!preg_match($reName, $lastName))                            { $addErr('last_name', 'Invalid last name.'); }
if (!preg_match($reBldg, $bldgNo))                              { $addErr('bldg_no', 'Home number must be letters/numbers only (max 10).'); }
if ($street === '' || strlen($street) > 100)                    { $addErr('street', 'Invalid street name.'); }

if ($region === '')   { $addErr('region', 'Please select a province.'); }
if ($city === '')     { $addErr('city', 'Please select a city.'); }
if ($barangay === '') { $addErr('barangay', 'Please select a barangay.'); }

if (!preg_match($reZip, $zipCode))                              { $addErr('zip_code', 'Zip code must be 4 digits.'); }

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)){ $addErr('email', 'Invalid email format.'); }
if (!preg_match($reEmailYX, $email))                            { $addErr('email', 'Only Yahoo or Gmail addresses are allowed.'); }

if ($homeOfficeNo !== '' && !preg_match($rePhone, $homeOfficeNo)){ $addErr('home_office_no', 'Home/office number must be 7–11 digits.'); }
if ($cellphoneNo === '' || !preg_match($rePhone, $cellphoneNo)) { $addErr('cellphone_no', 'Cellphone number must be 7–11 digits.'); }

// Strong password (8–12, upper, lower, digit, special) + match confirm
if ($rawPassword === '' || strlen($rawPassword) < 8 || strlen($rawPassword) > 12) {
    $addErr('password', 'Password must be 8–12 characters long.');
}
if (!preg_match('/[A-Z]/', $rawPassword))       { $addErr('password', 'Password must include an uppercase letter.'); }
if (!preg_match('/[a-z]/', $rawPassword))       { $addErr('password', 'Password must include a lowercase letter.'); }
if (!preg_match('/\d/',    $rawPassword))       { $addErr('password', 'Password must include a digit.'); }
if (!preg_match('/[^\w\s]/',$rawPassword))      { $addErr('password', 'Password must include a special character.'); }
if ($confirmPassword === '' || $confirmPassword !== $rawPassword) {
    $addErr('confirm_password', 'Passwords do not match.');
}

if (!$agreedToTerms) {
    $addErr('agreed_to_terms', 'You must agree to the Privacy Policy.');
}

// If any field invalid → flash to session and redirect back (inline errors)
if (!empty($errors)) {
    $_SESSION['reg_errors'] = $errors;
    // Old values to repopulate (never include passwords)
    $_SESSION['reg_old'] = [
        'first_name'     => $firstName,
        'middle_initial' => $middleInitial,
        'last_name'      => $lastName,
        'bldg_no'        => $bldgNo,
        'street'         => $street,
        'region'         => $region,
        'city'           => $city,
        'barangay'       => $barangay,
        'zip_code'       => $zipCode,
        'email'          => $email,
        'home_office_no' => $homeOfficeNo,
        'cellphone_no'   => $cellphoneNo,
        'agreed_to_terms'=> $agreedToTerms ? '1' : '0',
    ];
    header("Location: clientreg.php");
    exit;
}

// Duplicate email check
$stmt = $conn->prepare("SELECT email FROM clients WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $stmt->close();
    $_SESSION['reg_errors'] = ['email' => ['Email is already registered.']];
    $_SESSION['reg_old'] = [
        'first_name'     => $firstName,
        'middle_initial' => $middleInitial,
        'last_name'      => $lastName,
        'bldg_no'        => $bldgNo,
        'street'         => $street,
        'region'         => $region,
        'city'           => $city,
        'barangay'       => $barangay,
        'zip_code'       => $zipCode,
        'email'          => $email,
        'home_office_no' => $homeOfficeNo,
        'cellphone_no'   => $cellphoneNo,
        'agreed_to_terms'=> $agreedToTerms ? '1' : '0',
    ];
    header("Location: clientreg.php");
    exit;
}
$stmt->close();

// Hash password
$algo = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_DEFAULT;
$passwordHash = password_hash($rawPassword, $algo);

// Create verification token + expiry
$token  = bin2hex(random_bytes(32));
$expiry = time() + 3600; // 1 hour

// ---- DB-backed pending row (instead of session) ----
$pend = $conn->prepare(
  "INSERT INTO pending_registrations (
     token, email, first_name, middle_initial, last_name, bldg_no, street,
     region, city, barangay, zip_code, home_office_no, cellphone_no,
     password_hash, agreed_to_terms, expires_at
   ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
$middleInitialUp = ($middleInitial !== '') ? strtoupper($middleInitial) : null;
$agreedInt = $agreedToTerms ? 1 : 0;

$pend->bind_param(
  "ssssssssssssssii",
  $token,
  $email,
  $firstName,
  $middleInitialUp,
  $lastName,
  $bldgNo,
  $street,
  $region,
  $city,
  $barangay,
  $zipCode,
  $homeOfficeNo,
  $cellphoneNo,
  $passwordHash,
  $agreedInt,
  $expiry
);
$pend->execute();
$pend->close();

$baseUrl    = rtrim(getenv('APP_BASE_URL') ?: 'http://localhost/capstone', '/');
$verifyLink = $baseUrl . '/verify_email.php?token=' . urlencode($token);

use PHPMailer\PHPMailer\SMTP;
$mail = new PHPMailer(true);
try {
    $smtpUser = getenv('SMTP_USER') ?: '';
    $smtpPass = getenv('SMTP_PASS') ?: '';

    $mail->isSMTP();
    $mail->Host       = getenv('SMTP_HOST') ?: 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtpUser ?: 'banicolawoffice2@gmail.com';
    $mail->Password   = $smtpPass ?: 'fyyr ucqo rfdq wmkh';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = (int)(getenv('SMTP_PORT') ?: 587);
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom($mail->Username, 'Banico Law Office');
    $mail->addAddress($email);
    $mail->addReplyTo($mail->Username, 'Banico Law Office');

    $mail->isHTML(true);
    $mail->Subject = 'Email Verification - Banico Law Office';
    $mail->Body    = "
        <h3>Thank you for registering, " . htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8') . "!</h3>
        <p>To complete your registration, please verify your email by clicking the button below:</p>
        <p><a href='" . htmlspecialchars($verifyLink, ENT_QUOTES, 'UTF-8') . "' style='background:#123458;color:#F1EFEC;padding:10px 20px;text-decoration:none;border-radius:5px;'>Verify My Email</a></p>
        <p>If the button doesn't work, copy and paste this URL into your browser:</p>
        <p>" . htmlspecialchars($verifyLink, ENT_QUOTES, 'UTF-8') . "</p>
    ";
    $mail->AltBody = "Thank you for registering!\n\nVerify your email: $verifyLink\n";

    $mail->send();
    header("Location: register_notice.php");
    exit();

} catch (Exception $e) {
    error_log("PHPMailer error: " . $mail->ErrorInfo);
    $_SESSION['reg_flash'] = 'We could not send the verification email right now. Please try again later.';
    $_SESSION['reg_old'] = [
        'first_name'     => $firstName,
        'middle_initial' => $middleInitial,
        'last_name'      => $lastName,
        'bldg_no'        => $bldgNo,
        'street'         => $street,
        'region'         => $region,
        'city'           => $city,
        'barangay'       => $barangay,
        'zip_code'       => $zipCode,
        'email'          => $email,
        'home_office_no' => $homeOfficeNo,
        'cellphone_no'   => $cellphoneNo,
        'agreed_to_terms'=> $agreedToTerms ? '1' : '0',
    ];
    header("Location: clientreg.php");
    exit();
}
