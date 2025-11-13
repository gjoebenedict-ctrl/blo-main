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
$CURRENT_EMP_ID = (int)($_SESSION['employee_id'] ?? 0);
$CURRENT_ROLE   = (string)($_SESSION['role'] ?? '');
$ALLOWED_ROLES  = ['Secretary', 'Admin'];
if (!in_array($CURRENT_ROLE, $ALLOWED_ROLES, true)) {
    http_response_code(403);
    echo "Forbidden: Only Secretary or Admin can register employees.";
    exit;
}

/* ---------- Pull flashes (errors/old/flash) ---------- */
$reg_errors = $_SESSION['reg_errors'] ?? [];
$reg_old    = $_SESSION['reg_old']    ?? [];
$reg_flash  = $_SESSION['reg_flash']  ?? '';
unset($_SESSION['reg_errors'], $_SESSION['reg_old'], $_SESSION['reg_flash']);

/* ---------- Helpers ---------- */
function old(string $key, array $old, string $default = ''): string {
    return htmlspecialchars($old[$key] ?? $default, ENT_QUOTES, 'UTF-8');
}
function err(string $key, array $errors): string {
    return isset($errors[$key]) ? '<div class="error-message">'.htmlspecialchars($errors[$key], ENT_QUOTES, 'UTF-8').'</div>' : '';
}

/* ---------- Load current employee (optional for header/sidebar) ---------- */
$fullName = "Employee";
try {
    $stmt = $conn->prepare("SELECT * FROM employees WHERE employee_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $CURRENT_EMP_ID);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            $employee = $result->fetch_assoc();
            $fullName = $employee['full_name'] ?? $fullName;
        }
        $stmt->close();
    }
} catch (Exception $e) {
    // keep page usable
}

/* ---------- CSRF token ---------- */
$_SESSION['_csrf'] = bin2hex(random_bytes(32));
$csrf = $_SESSION['_csrf'];

/* ---------- Date caps ---------- */
$DOB_MAX = '2007-12-31';            // must be born on/before this date
$TODAY   = date('Y-m-d');           // cap hire/admission/graduation to today
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banico Law Office - Employee Registration</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="sidebarextra.css">
    <link rel="stylesheet" href="eregister.css">
    <script type="text/javascript" src="app.js" defer></script>
    <style>
        .error-message { color: #c71f1f; font-size: 0.85em; margin-top: 6px; }
        .form-group input.is-invalid, .form-group select.is-invalid, .form-group textarea.is-invalid { border-color: #c71f1f; }
        .flash { background:#e6ffed; border:1px solid #b6f2c5; color:#03543f; padding:.75rem 1rem; border-radius:8px; margin-bottom:1rem; }
    </style>
</head>
<body onload="updateDateTime(); setInterval(updateDateTime, 1000);">
    <?php include 'sidebar_admin.php'; ?>
    <main class="main-content">
        <header>
            <p id="datetime"></p>
        </header>

        <div class="employee-registration-container">
            <h2 class="form-title">Employee Registration Form</h2>

            <?php if ($reg_flash): ?>
                <div class="flash"><?= htmlspecialchars($reg_flash, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form id="employeeRegistrationForm" action="register_controller.php" method="POST" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">

                <section class="personal-details">
                    <h3>Basic Details</h3>

                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <!-- HTML pattern is permissive; server does strict Unicode validation -->
                        <input
                            type="text"
                            id="fullName"
                            name="full_name"
                            placeholder="Juan Dela Cruz"
                            value="<?= old('full_name', $reg_old) ?>"
                            required
                            maxlength="120"
                            pattern="^[A-Za-z .'\-]+$"
                        >
                        <?= err('full_name', $reg_errors) ?>
                    </div>

                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address" placeholder="123 Kalye Sampaguita, Lungsod ng Manila"
                               value="<?= old('address', $reg_old) ?>" required maxlength="255">
                        <?= err('address', $reg_errors) ?>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="dateOfBirth">Date of Birth</label>
                            <input type="date" id="dateOfBirth" name="date_of_birth"
                                   value="<?= old('date_of_birth', $reg_old) ?>" required
                                   max="<?= $DOB_MAX ?>">
                            <?= err('date_of_birth', $reg_errors) ?>
                        </div>
                        <div class="form-group">
                            <label for="placeOfBirth">Place of Birth</label>
                            <input
                                type="text"
                                id="placeOfBirth"
                                name="place_of_birth"
                                placeholder="Marawi City"
                                value="<?= old('place_of_birth', $reg_old) ?>"
                                required
                                maxlength="120"
                                pattern="^[A-Za-z .'\-]+$"
                            >
                            <?= err('place_of_birth', $reg_errors) ?>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender" required>
                                <option value="">-- Select Gender --</option>
                                <option value="Male"   <?= (old('gender',$reg_old)==='Male'?'selected':'') ?>>Male</option>
                                <option value="Female" <?= (old('gender',$reg_old)==='Female'?'selected':'') ?>>Female</option>
                                <option value="Other"  <?= (old('gender',$reg_old)==='Other'?'selected':'') ?>>Other</option>
                            </select>
                            <?= err('gender', $reg_errors) ?>
                        </div>
                        <div class="form-group">
                            <label for="civilStatus">Civil Status</label>
                            <select id="civilStatus" name="civil_status" required>
                                <option value="">-- Select Civil Status --</option>
                                <option value="Single"   <?= (old('civil_status',$reg_old)==='Single'?'selected':'') ?>>Single</option>
                                <option value="Married"  <?= (old('civil_status',$reg_old)==='Married'?'selected':'') ?>>Married</option>
                                <option value="Divorced" <?= (old('civil_status',$reg_old)==='Divorced'?'selected':'') ?>>Divorced</option>
                                <option value="Widowed"  <?= (old('civil_status',$reg_old)==='Widowed'?'selected':'') ?>>Widowed</option>
                            </select>
                            <?= err('civil_status', $reg_errors) ?>
                        </div>
                    </div>
                </section>

                <section class="employment-details">
                    <h3>Employment Information</h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="dateOfHire">Date of Hire</label>
                            <input type="date" id="dateOfHire" name="date_of_hire"
                                   value="<?= old('date_of_hire', $reg_old) ?>" required
                                   max="<?= $TODAY ?>">
                            <?= err('date_of_hire', $reg_errors) ?>
                        </div>
                        <div class="form-group">
                            <label for="position">Position</label>
                            <input
                                type="text"
                                id="position"
                                name="position"
                                placeholder="Junior Attorney"
                                value="<?= old('position', $reg_old) ?>"
                                required maxlength="120"
                                pattern="^[A-Za-z .'\-]+$"
                            >
                            <?= err('position', $reg_errors) ?>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select id="role" name="role" required>
                                <option value="">-- Select Role --</option>
                                <option value="Owner"    <?= (old('role',$reg_old)==='Owner'?'selected':'') ?>>Owner</option>
                                <option value="Admin"    <?= (old('role',$reg_old)==='Admin'?'selected':'') ?>>Admin</option>
                                <option value="Attorney" <?= (old('role',$reg_old)==='Attorney'?'selected':'') ?>>Attorney</option>
                                <option value="Secretary"<?= (old('role',$reg_old)==='Secretary'?'selected':'') ?>>Secretary</option>
                            </select>
                            <?= err('role', $reg_errors) ?>
                        </div>
                        <div class="form-group">
                            <label for="areaOfExpertise">Area of Expertise</label>
                            <input type="text" id="areaOfExpertise" name="area_of_expertise" placeholder="Family Law, Criminal Law"
                                   value="<?= old('area_of_expertise', $reg_old) ?>" maxlength="255">
                            <?= err('area_of_expertise', $reg_errors) ?>
                        </div>
                    </div>
                </section>

                <section class="contact-information">
                    <h3>Contact Information</h3>

                    <div class="form-group">
                        <label for="workEmailAddress">Work E-mail Address</label>
                        <input type="email" id="workEmailAddress" name="workemail" placeholder="juan.delacruz@banicolaw.com"
                               value="<?= old('workemail', $reg_old) ?>" required maxlength="254">
                        <?= err('workemail', $reg_errors) ?>
                    </div>

                    <div class="form-group">
                        <label for="loginPassword">Login Password</label>
                        <input type="password" id="loginPassword" name="password"
                               placeholder="8-12 chars, Uppercase, Lowercase, Number, Symbol" required>
                        <?= err('password', $reg_errors) ?>
                    </div>

                    <?php
                      // Phone pattern: 7–15 digits; restrict typing to digits only
                      $phoneAttrs = 'inputmode="numeric" pattern="[0-9]{7,15}" maxlength="15" oninput=\"this.value=this.value.replace(/[^0-9]/g,\'\')\"';
                    ?>

                    <div class="form-group">
                        <label for="workContactNumber">Work Contact Number</label>
                        <input type="tel" id="workContactNumber" name="work_contact_number" <?= $phoneAttrs ?>
                               placeholder="e.g., 28123456 or 9171234567"
                               value="<?= old('work_contact_number', $reg_old) ?>" required>
                        <?= err('work_contact_number', $reg_errors) ?>
                    </div>

                    <div class="form-group">
                        <label for="personalContactNumber">Personal Contact Number</label>
                        <input type="tel" id="personalContactNumber" name="personal_contact_number" <?= $phoneAttrs ?>
                               placeholder="e.g., 28123456 or 9171234567"
                               value="<?= old('personal_contact_number', $reg_old) ?>" required>
                        <?= err('personal_contact_number', $reg_errors) ?>
                    </div>

                    <div class="form-group">
                        <label for="personalEmailAddress">Personal E-mail Address</label>
                        <input type="email" id="personalEmailAddress" name="personal_email_address"
                               placeholder="must be @yahoo.com or @gmail.com"
                               value="<?= old('personal_email_address', $reg_old) ?>" required maxlength="254">
                        <?= err('personal_email_address', $reg_errors) ?>
                    </div>

                    <div class="form-group">
                        <label for="mailingAddress">Mailing Address</label>
                        <input type="text" id="mailingAddress" name="mailing_address" placeholder="PO Box 123, Manila Central Post Office"
                               value="<?= old('mailing_address', $reg_old) ?>" required maxlength="255">
                        <?= err('mailing_address', $reg_errors) ?>
                    </div>
                </section>

                <section class="other-information">
                    <h3>Other Information</h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="tin">TIN</label>
                            <input type="text" id="tin" name="tin" placeholder="123456789" required pattern="[0-9]{9}" maxlength="9"
                                   value="<?= old('tin', $reg_old) ?>"
                                   oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                            <?= err('tin', $reg_errors) ?>
                        </div>
                        <div class="form-group">
                            <label for="socialSecurityNumber">Social Security Number</label>
                            <input type="text" id="socialSecurityNumber" name="social_security_number" placeholder="1234567890"
                                   required pattern="[0-9]{10}" maxlength="10"
                                   value="<?= old('social_security_number', $reg_old) ?>"
                                   oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                            <?= err('social_security_number', $reg_errors) ?>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="philHealthNumber">PhilHealth Number</label>
                            <input type="text" id="philHealthNumber" name="philhealth_number" placeholder="123456789012"
                                   required pattern="[0-9]{12}" maxlength="12"
                                   value="<?= old('philhealth_number', $reg_old) ?>"
                                   oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                            <?= err('philhealth_number', $reg_errors) ?>
                        </div>
                        <div class="form-group">
                            <label for="ibpNumber">IBP Number</label>
                            <input type="text" id="ibpNumber" name="ibp_number" placeholder="123456"
                                   value="<?= old('ibp_number', $reg_old) ?>" maxlength="20"
                                   oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                            <?= err('ibp_number', $reg_errors) ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="about">About</label>
                        <textarea id="about" name="about" rows="4" cols="50" placeholder="Tell us something about yourself..." maxlength="1000"><?= old('about', $reg_old) ?></textarea>
                        <?= err('about', $reg_errors) ?>
                    </div>
                </section>

                <section class="legal-professional-credentials">
                    <h3>Legal & Professional Credentials</h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="barAdmissionDate">Bar Admission Date</label>
                            <input type="date" id="barAdmissionDate" name="bar_admission_date"
                                   value="<?= old('bar_admission_date', $reg_old) ?>"
                                   max="<?= $TODAY ?>">
                            <?= err('bar_admission_date', $reg_errors) ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="educationalBackground">Educational Background</label>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="college">College/University</label>
                                <input type="text" id="college" name="college_university" placeholder="University of the Philippines"
                                       value="<?= old('college_university', $reg_old) ?>" maxlength="255">
                                <?= err('college_university', $reg_errors) ?>
                            </div>
                            <div class="form-group">
                                <label for="yearGraduatedCollege">Year Graduated</label>
                                <input type="date" id="yearGraduatedCollege" name="year_graduated_college"
                                       value="<?= old('year_graduated_college', $reg_old) ?>"
                                       max="<?= $TODAY ?>">
                                <?= err('year_graduated_college', $reg_errors) ?>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="lawSchool">Law School</label>
                                <input type="text" id="lawSchool" name="law_school" placeholder="Ateneo de Manila University Law School"
                                       value="<?= old('law_school', $reg_old) ?>" maxlength="255">
                                <?= err('law_school', $reg_errors) ?>
                            </div>
                            <div class="form-group">
                                <label for="yearGraduatedLawSchool">Year Graduated</label>
                                <input type="date" id="yearGraduatedLawSchool" name="year_graduated_law"
                                       value="<?= old('year_graduated_law', $reg_old) ?>"
                                       max="<?= $TODAY ?>">
                                <?= err('year_graduated_law', $reg_errors) ?>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="emergency-contact-information">
                    <h3>Emergency Contact Information</h3>

                    <div class="form-group">
                        <label for="emergencyName">Name</label>
                        <input
                            type="text"
                            id="emergencyName"
                            name="emergency_contact_name"
                            placeholder="Maria Dela Cruz"
                            value="<?= old('emergency_contact_name', $reg_old) ?>"
                            required maxlength="120"
                            pattern="^[A-Za-z .'\-]+$"
                        >
                        <?= err('emergency_contact_name', $reg_errors) ?>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="emergencyRelationship">Relationship</label>
                            <input
                                type="text"
                                id="emergencyRelationship"
                                name="emergency_contact_relationship"
                                placeholder="Kapatid"
                                value="<?= old('emergency_contact_relationship', $reg_old) ?>"
                                required maxlength="60"
                                pattern="^[A-Za-z .'\-]+$"
                            >
                            <?= err('emergency_contact_relationship', $reg_errors) ?>
                        </div>
                        <div class="form-group">
                            <label for="emergencyContactNumber">Emergency Contact Number</label>
                            <input type="tel" id="emergencyContactNumber" name="emergency_contact_number" <?= $phoneAttrs ?>
                                   placeholder="e.g., 28123456 or 9171234567"
                                   value="<?= old('emergency_contact_number', $reg_old) ?>" required>
                            <?= err('emergency_contact_number', $reg_errors) ?>
                        </div>
                    </div>
                </section>

                <div class="add-picture">
                    <label for="profilePicture" class="upload-button">Add Profile Picture</label>
                    <input type="file" id="profilePicture" name="profile_picture" accept="image/jpeg,image/png,image/gif" style="display:none;">
                    <div id="profilePreview"></div>
                    <?= err('profile_picture', $reg_errors) ?>
                </div>

                <div class="submit-button-container">
                    <button type="submit" class="submit-button">Register</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        function updateDateTime() {
            const now = new Date();
            const formattedDateTime = now.toLocaleDateString('en-US', {
                weekday: 'long', year: 'numeric', month: 'long', day: 'numeric',
                hour: 'numeric', minute: '2-digit', second: '2-digit'
            });
            const el = document.getElementById('datetime');
            if (el) el.textContent = formattedDateTime;
        }

        // Title-case per word + strip digits, keep caret
        function toTitleCaseWords(v) {
            return v
              .toLowerCase()
              .replace(/(^|[\s\-])([a-zÀ-ÖØ-öø-ÿ])/g, (_, p1, p2) => p1 + p2.toUpperCase());
        }
        function cleanAndTitle(el) {
            const start = el.selectionStart ?? el.value.length;
            const end   = el.selectionEnd   ?? el.value.length;
            const before = el.value;

            let v = before.replace(/[0-9]/g, ''); // no digits
            v = v.replace(/\s+/g, ' ');
            v = toTitleCaseWords(v);
            v = v.replace(/^\s+/, '');

            el.value = v;

            const delta = v.length - before.length;
            try { el.setSelectionRange(Math.max(0, start + delta), Math.max(0, end + delta)); } catch (_) {}
        }

        // Hook name fields
        ['fullName', 'placeOfBirth', 'position', 'emergencyName', 'emergencyRelationship'].forEach(id => {
            const el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('input', () => cleanAndTitle(el));
            el.addEventListener('blur',  () => { el.value = toTitleCaseWords(el.value.trim()); });
        });

        // Profile picture preview
        document.getElementById('profilePicture')?.addEventListener('change', function() {
            const file = this.files && this.files.length > 0 ? this.files.item(0) : null;
            const preview = document.getElementById('profilePreview');
            if (preview) preview.innerHTML = '';
            if (!file) return;

            const allowed = ['image/jpeg','image/png','image/gif'];
            const maxBytes = 5 * 1024 * 1024;

            if (!allowed.includes(file.type)) {
                const div = document.createElement('div');
                div.className = 'error-message';
                div.textContent = 'Only JPG, PNG, GIF allowed.';
                preview?.appendChild(div);
                this.value = '';
                return;
            }
            if (file.size > maxBytes) {
                const div = document.createElement('div');
                div.className = 'error-message';
                div.textContent = 'File size must be less than 5MB.';
                preview?.appendChild(div);
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = e => {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.maxWidth = '100px';
                img.style.maxHeight = '100px';
                img.style.borderRadius = '50%';
                preview?.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    </script>
</body>
</html>
