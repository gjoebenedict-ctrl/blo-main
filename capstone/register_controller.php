<?php
declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();
require_once __DIR__ . '/connection.php';

/* ---------- Require login + Secretary/Admin ---------- */
if (!isset($_SESSION['employee_id'])) {
    header('Location: login.php');
    exit;
}
$CURRENT_ROLE  = (string)($_SESSION['role'] ?? '');
$ALLOWED_ROLES = ['Secretary','Admin'];
if (!in_array($CURRENT_ROLE, $ALLOWED_ROLES, true)) {
    http_response_code(403);
    echo "Forbidden: Only Secretary or Admin can register employees.";
    exit;
}

/* ---------- CSRF ---------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Invalid request.";
    exit;
}
if (!isset($_POST['_csrf']) || !hash_equals($_SESSION['_csrf'] ?? '', $_POST['_csrf'])) {
    http_response_code(419);
    echo "CSRF token mismatch.";
    exit;
}

/* ---------- Helpers ---------- */
function gp(string $k): string { return trim($_POST[$k] ?? ''); }
function norm_ws(string $s): string { return preg_replace('/\s+/', ' ', trim($s)) ?? ''; }

$errors = [];
$old    = [];

/* collect */
$role                    = gp('role');
$workemail               = gp('workemail');
$password_raw            = $_POST['password'] ?? '';
$full_name               = norm_ws(gp('full_name'));
$date_of_birth           = gp('date_of_birth');
$place_of_birth          = norm_ws(gp('place_of_birth'));
$gender                  = gp('gender');
$civil_status            = gp('civil_status');
$date_of_hire            = gp('date_of_hire');
$position                = norm_ws(gp('position'));
$area_of_expertise       = norm_ws(gp('area_of_expertise'));
$workcontactnumber       = gp('work_contact_number');
$personalcontactnumber   = gp('personal_contact_number');
$mailing_address         = norm_ws(gp('mailing_address'));
$address                 = norm_ws(gp('address'));
$personalemail           = gp('personal_email_address');
$about                   = norm_ws(gp('about'));
$tin                     = gp('tin');
$social_security_number  = gp('social_security_number');
$philhealth_number       = gp('philhealth_number');
$ibp_number              = gp('ibp_number');
$bar_admission_date      = gp('bar_admission_date');
$college_university      = norm_ws(gp('college_university'));
$year_graduated_college  = gp('year_graduated_college');
$law_school              = norm_ws(gp('law_school'));
$year_graduated_law      = gp('year_graduated_law');
$emergency_contact_name  = norm_ws(gp('emergency_contact_name'));
$emergency_contact_rel   = norm_ws(gp('emergency_contact_relationship'));
$emergency_contact_num   = gp('emergency_contact_number');

/* persist old */
foreach ([
    'role','workemail','full_name','date_of_birth','place_of_birth','gender','civil_status',
    'date_of_hire','position','area_of_expertise','work_contact_number','personal_contact_number',
    'mailing_address','address','personal_email_address','about','tin','social_security_number',
    'philhealth_number','ibp_number','bar_admission_date','college_university','year_graduated_college',
    'law_school','year_graduated_law','emergency_contact_name','emergency_contact_relationship',
    'emergency_contact_number'
] as $k) { $old[$k] = $_POST[$k] ?? ''; }

/* ---------- Validation ---------- */
if (!in_array($role, ['Owner','Admin','Attorney','Secretary'], true)) {
    $errors['role'] = 'Invalid role.';
}
if ($workemail === '' || !filter_var($workemail, FILTER_VALIDATE_EMAIL)) {
    $errors['workemail'] = 'Work email is invalid.';
}
if ($personalemail === '' || !preg_match('/^[^\s@]+@(yahoo\.com|gmail\.com)$/i', $personalemail)) {
    $errors['personal_email_address'] = 'Personal email must be @yahoo.com or @gmail.com.';
}
if (!preg_match(
    '/^(?=\S{8,12}$)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+={}\[\]|\\\\:;"\'<>,.?\/~`-]).+$/',
    $password_raw
)) {
    $errors['password'] = 'Password must be 8–12 chars, no spaces, with upper, lower, digit, symbol.';
}

/* names: Unicode letters + space/apostrophe/dot/hyphen */
$nameRegex = '/^[\p{L}][\p{L}\s\.\'\-]*$/u';
if ($full_name === '' || !preg_match($nameRegex, $full_name)) {
    $errors['full_name'] = 'Full name must contain letters/spaces only.';
}
if ($place_of_birth === '' || !preg_match($nameRegex, $place_of_birth)) {
    $errors['place_of_birth'] = 'Place of birth must contain letters/spaces only.';
}
if ($position === '' || !preg_match($nameRegex, $position)) {
    $errors['position'] = 'Position must contain letters/spaces only.';
}
if ($emergency_contact_name === '' || !preg_match($nameRegex, $emergency_contact_name)) {
    $errors['emergency_contact_name'] = 'Emergency name must contain letters/spaces only.';
}
if ($emergency_contact_rel === '' || !preg_match($nameRegex, $emergency_contact_rel)) {
    $errors['emergency_contact_relationship'] = 'Relationship must contain letters/spaces only.';
}

/* required text */
if ($address === '')         { $errors['address'] = 'Address is required.'; }
if ($mailing_address === '') { $errors['mailing_address'] = 'Mailing address is required.'; }

/* enums */
if (!in_array($gender, ['Male','Female','Other'], true)) { $errors['gender'] = 'Invalid gender.'; }
if (!in_array($civil_status, ['Single','Married','Divorced','Widowed'], true)) { $errors['civil_status'] = 'Invalid civil status.'; }

/* dates */
$today  = new DateTimeImmutable('today');
$DOBMAX = new DateTimeImmutable('2007-12-31');

$validDate = static function(string $d): bool {
    if ($d === '') return false;
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) return false;
    [$Y,$m,$d2] = explode('-', $d);
    return checkdate((int)$m,(int)$d2,(int)$Y);
};

if (!$validDate($date_of_birth)) {
    $errors['date_of_birth'] = 'Invalid date of birth.';
} else {
    $dob = new DateTimeImmutable($date_of_birth);
    if ($dob > $DOBMAX) {
        $errors['date_of_birth'] = 'Must be born on or before 2007-12-31.';
    }
}
if (!$validDate($date_of_hire) || new DateTimeImmutable($date_of_hire) > $today) {
    $errors['date_of_hire'] = 'Invalid date of hire.';
}
if ($bar_admission_date !== '' && (!$validDate($bar_admission_date) || new DateTimeImmutable($bar_admission_date) > $today)) {
    $errors['bar_admission_date'] = 'Invalid bar admission date.';
}
if ($year_graduated_college !== '' && (!$validDate($year_graduated_college) || new DateTimeImmutable($year_graduated_college) > $today)) {
    $errors['year_graduated_college'] = 'Invalid graduation date.';
}
if ($year_graduated_law !== '' && (!$validDate($year_graduated_law) || new DateTimeImmutable($year_graduated_law) > $today)) {
    $errors['year_graduated_law'] = 'Invalid graduation date.';
}

/* numbers */
if (!preg_match('/^\d{9}$/', $tin))                     { $errors['tin'] = 'TIN must be 9 digits.'; }
if (!preg_match('/^\d{10}$/', $social_security_number)) { $errors['social_security_number'] = 'SSS must be 10 digits.'; }
if (!preg_match('/^\d{12}$/', $philhealth_number))      { $errors['philhealth_number'] = 'PhilHealth must be 12 digits.'; }

/* phones: 7–15 digits */
$phone_ok = static fn(string $p): bool => (bool)preg_match('/^\d{7,15}$/', $p);
if (!$phone_ok($workcontactnumber))     { $errors['work_contact_number'] = 'Invalid work contact number.'; }
if (!$phone_ok($personalcontactnumber)) { $errors['personal_contact_number'] = 'Invalid personal contact number.'; }
if (!$phone_ok($emergency_contact_num)) { $errors['emergency_contact_number'] = 'Invalid emergency contact number.'; }

/* bounce back with filled values */
if ($errors) {
    $_SESSION['reg_errors'] = $errors;
    $_SESSION['reg_old']    = $old;
    header('Location: emploregister.php');
    exit;
}

/* ---------- Uniqueness: work email ---------- */
$check = $conn->prepare('SELECT 1 FROM employees WHERE workemail = ? LIMIT 1');
$check->bind_param('s', $workemail);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) {
    $_SESSION['reg_errors'] = ['workemail' => 'Work email is already in use.'];
    $_SESSION['reg_old']    = $old;
    header('Location: emploregister.php');
    exit;
}
$check->close();

/* ---------- File upload (secure) ---------- */
$profile_picture = null;
if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] !== UPLOAD_ERR_NO_FILE) {
    $err = $_FILES['profile_picture']['error'];
    if ($err !== UPLOAD_ERR_OK) {
        $_SESSION['reg_errors'] = ['profile_picture' => 'Upload failed (code '.$err.').'];
        $_SESSION['reg_old']    = $old;
        header('Location: emploregister.php');
        exit;
    }
    $maxBytes = 5 * 1024 * 1024;
    if ($_FILES['profile_picture']['size'] > $maxBytes) {
        $_SESSION['reg_errors'] = ['profile_picture' => 'File exceeds 5MB limit.'];
        $_SESSION['reg_old']    = $old;
        header('Location: emploregister.php');
        exit;
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($_FILES['profile_picture']['tmp_name']) ?: '';
    $allowed = ['image/jpeg' => 'jpg','image/png' => 'png','image/gif' => 'gif'];
    if (!isset($allowed[$mime])) {
        $_SESSION['reg_errors'] = ['profile_picture' => 'Only JPG, PNG, GIF allowed.'];
        $_SESSION['reg_old']    = $old;
        header('Location: emploregister.php');
        exit;
    }
    $ext = $allowed[$mime];
    $dir = __DIR__ . '/uploads/profile_pictures';
    if (!is_dir($dir)) { mkdir($dir, 0755, true); }
    $filename = bin2hex(random_bytes(12)) . '.' . $ext;
    $destFs   = $dir . '/' . $filename;
    $destWeb  = 'uploads/profile_pictures/' . $filename;
    if (!move_uploaded_file($_FILES['profile_picture']['tmp_name'], $destFs)) {
        $_SESSION['reg_errors'] = ['profile_picture' => 'Failed to move uploaded file.'];
        $_SESSION['reg_old']    = $old;
        header('Location: emploregister.php');
        exit;
    }
    $profile_picture = $destWeb;
}

/* ---------- Password hashing ---------- */
$hash = password_hash($password_raw, PASSWORD_DEFAULT);

/* ---------- Generate next employee_id safely (transaction) ---------- */
$conn->begin_transaction();
try {
    $q = $conn->prepare("SELECT employee_id FROM employees ORDER BY CAST(employee_id AS UNSIGNED) DESC LIMIT 1 FOR UPDATE");
    $q->execute();
    $res = $q->get_result();
    $lastId = null;
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $lastId = $row['employee_id'];
    }
    $q->close();

    $new_num = ($lastId === null || $lastId === '') ? 1 : ((int)$lastId + 1);
    $employee_id_new = str_pad((string)$new_num, 3, '0', STR_PAD_LEFT);

    $sql = "INSERT INTO employees (
        employee_id, role, workemail, password, full_name, date_of_birth, place_of_birth,
        gender, civil_status, date_of_hire, position, area_of_expertise, workcontactnumber,
        personalcontactnumber, mailing_address, address, personalemail, about, tin,
        social_security_number, philhealth_number, ibp_number, bar_admission_date,
        college_university, year_graduated_college, law_school, year_graduated_law,
        emergency_contact_name, emergency_contact_relationship, emergency_contact_number,
        profile_picture
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) { throw new Exception("SQL prepare error: ".$conn->error); }

    $stmt->bind_param(
        'sssssssssssssssssssssssssssssss',
        $employee_id_new, $role, $workemail, $hash, $full_name, $date_of_birth, $place_of_birth,
        $gender, $civil_status, $date_of_hire, $position, $area_of_expertise, $workcontactnumber,
        $personalcontactnumber, $mailing_address, $address, $personalemail, $about, $tin,
        $social_security_number, $philhealth_number, $ibp_number, $bar_admission_date,
        $college_university, $year_graduated_college, $law_school, $year_graduated_law,
        $emergency_contact_name, $emergency_contact_rel, $emergency_contact_num,
        $profile_picture
    );

    if (!$stmt->execute()) { throw new Exception("Execute error: ".$stmt->error); }
    $stmt->close();

    $conn->commit();

} catch (Throwable $e) {
    $conn->rollback();
    http_response_code(500);
    echo "Registration failed: ".$e->getMessage();
    exit;
}

/* ---------- Success ---------- */
$_SESSION['reg_flash'] = 'Employee registered successfully.';
header('Location: employeetable.php');
exit;
