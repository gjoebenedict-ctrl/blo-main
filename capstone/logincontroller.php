<?php
// Determine if request is over HTTPS (including common proxy header)
$isHttps = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
);

// Secure session cookie settings MUST be set before session_start()
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => $isHttps,
    'httponly' => true,   // session cookie not readable by JS
    'samesite' => 'Lax',
]);

session_start();
include "connection.php";

// Settings
define('MAX_ATTEMPTS', 5);
define('LOCKOUT_TIME', 600); // 10 minutes

// Require POST; do not rely on name="submit"
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

// ---- CSRF validation ----
if (!isset($_POST['csrf_token'], $_SESSION['csrf_login']) || !hash_equals($_SESSION['csrf_login'], $_POST['csrf_token'])) {
    unset($_SESSION['csrf_login']); // clear stale token
    $_SESSION['login_error'] = 'Your session expired. Please try again.';
    header("Location: login.php");
    exit;
}
// Single-use token: clear after validation
unset($_SESSION['csrf_login']);

// Normalize inputs
$email    = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

// Basic validation
if ($email === '' || $password === '') {
    $_SESSION['login_error'] = 'Invalid email or password.';
    header("Location: login.php");
    exit;
}

// Initialize login attempts tracking (per-session)
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = [];
}

// Get attempts for this email
$attempts = $_SESSION['login_attempts'][$email] ?? ['count' => 0, 'last_attempt' => 0];

// Check if user is locked out (session-scoped)
if ($attempts['count'] >= MAX_ATTEMPTS && (time() - $attempts['last_attempt']) < LOCKOUT_TIME) {
    $_SESSION['login_error'] = 'Too many failed login attempts. Please try again after 10 minutes.';
    header("Location: login.php");
    exit;
}

$loggedIn = false;

// Helper: set/unset the "remember_email" cookie consistently
$rememberCookieOpts = [
    'path'     => '/',
    'secure'   => $isHttps,
    // HttpOnly TRUE is fine here because server-side reads the cookie to prefill.
    'httponly' => true,
    'samesite' => 'Lax',
];

// === CLIENT LOGIN ===
$stmt = $conn->prepare("SELECT client_id, email, password FROM clients WHERE email = ?");
if ($stmt) {
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $clientResult = $stmt->get_result();

    if ($clientResult && $clientResult->num_rows === 1) {
        $client = $clientResult->fetch_assoc();

        if (password_verify($password, $client['password'])) {
            // Prevent session fixation
            session_regenerate_id(true);

            $_SESSION['client_id'] = $client['client_id'];
            $_SESSION['email']     = $client['email'];
            $loggedIn = true;

            // Optional: upgrade hash if algorithm/cost changed
            if (password_needs_rehash($client['password'], PASSWORD_DEFAULT)) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                if ($upd = $conn->prepare("UPDATE clients SET password=? WHERE client_id=?")) {
                    $upd->bind_param("si", $newHash, $client['client_id']);
                    $upd->execute();
                    $upd->close();
                }
            }

            // Remember email cookie
            if ($remember) {
                setcookie(
                    "remember_email",
                    $email,
                    array_merge($rememberCookieOpts, ['expires' => time() + (86400 * 30)])
                );
            } else {
                setcookie(
                    "remember_email",
                    '',
                    array_merge($rememberCookieOpts, ['expires' => time() - 3600])
                );
            }

            // Reset attempts
            unset($_SESSION['login_attempts'][$email]);

            header("Location: homepage.php");
            $stmt->close();
            exit;
        }
    }
    $stmt->close();
}

// === EMPLOYEE LOGIN ===
if (!$loggedIn) {
    $stmt = $conn->prepare("SELECT employee_id, workemail, password, role FROM employees WHERE workemail = ?");
    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $empResult = $stmt->get_result();

        if ($empResult && $empResult->num_rows === 1) {
            $employee = $empResult->fetch_assoc();

            if (password_verify($password, $employee['password'])) {
                // Prevent session fixation
                session_regenerate_id(true);

                $_SESSION['employee_id'] = $employee['employee_id'];
                $_SESSION['workemail']   = $employee['workemail'];
                $_SESSION['role']        = $employee['role'];
                $loggedIn = true;

                // Optional: upgrade hash if needed
                if (password_needs_rehash($employee['password'], PASSWORD_DEFAULT)) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    if ($upd = $conn->prepare("UPDATE employees SET password=? WHERE employee_id=?")) {
                        $upd->bind_param("si", $newHash, $employee['employee_id']);
                        $upd->execute();
                        $upd->close();
                    }
                }

                // Remember email cookie
                if ($remember) {
                    setcookie(
                        "remember_email",
                        $email,
                        array_merge($rememberCookieOpts, ['expires' => time() + (86400 * 30)])
                    );
                } else {
                    setcookie(
                        "remember_email",
                        '',
                        array_merge($rememberCookieOpts, ['expires' => time() - 3600])
                    );
                }

                unset($_SESSION['login_attempts'][$email]);

                if (strtolower(trim($employee['role'])) === "admin") {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: dashboard.php");
                }
                $stmt->close();
                exit;
            }
        }
        $stmt->close();
    }
}

$attempts['count']++;
$attempts['last_attempt'] = time();
$_SESSION['login_attempts'][$email] = $attempts;

if ($attempts['count'] >= MAX_ATTEMPTS) {
    $_SESSION['login_error'] = 'Too many failed attempts. Please try again after 10 minutes.';
} else {
    $_SESSION['login_error'] = 'Invalid email or password. Attempt ' . $attempts['count'] . ' of ' . MAX_ATTEMPTS . '.';
}

$fake_hash = '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
if (function_exists('password_verify')) {
    @password_verify($password, $fake_hash);
}

header("Location: login.php");
exit;
