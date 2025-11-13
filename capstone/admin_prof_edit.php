<?php
session_start();
include "connection.php";

// Check if user is logged in
if (!isset($_SESSION['employee_id'])) {
    header("Location: login.php");
    exit;
}

// Use GET parameter or fallback to session employee_id
if (isset($_GET['employee_id']) && !empty(trim($_GET['employee_id']))) {
    $employee_id = trim($_GET['employee_id']);
} else {
    $employee_id = $_SESSION['employee_id'];
}
$edit_mode = isset($_GET['edit']) && $_GET['edit'] === 'true'; // Check if edit mode is requested

// Use try-catch for database operations
try {
    $sql = "SELECT * FROM employees WHERE employee_id = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        throw new Exception("Database error: " . $conn->error);
    }

    $stmt->bind_param("s", $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("Error: Employee not found.");
    }

    $employee = $result->fetch_assoc();
    $stmt->close();
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($employee['full_name'] ?? 'Employee') ?> - Profile</title>
    <link rel="stylesheet" href="modal.css">
</head>
<body>
    <div class="container">
        <div class="back-button-container">
            <a href="admin_prof.php" class="back-button">Back to Profile</a>
        </div>

        <h1>
            <?= htmlspecialchars($employee['full_name'] ?? 'N/A') ?>'s Profile
            <?php if (!$edit_mode): ?>
                <div class="header-buttons">
                    <button onclick="window.location.href='?employee_id=<?= htmlspecialchars($employee_id) ?>&edit=true'">Edit Profile</button>
                </div>
            <?php endif; ?>
        </h1>

        <div class="profile-header">
            <img src="<?= htmlspecialchars($employee['profile_picture'] ?? 'default.jpg') ?>"
                 alt="Profile Picture"
                 class="profile-pic"
                 width="150"
                 onerror="this.src='default.jpg'">
            <div class="profile-info">
                <?php if ($edit_mode): ?>
                    <form action="admin_employee_update.php" method="POST" class="edit-form" enctype="multipart/form-data">
                        <input type="hidden" name="employee_id" value="<?= htmlspecialchars($employee_id) ?>">
                        <div class="info-row">
                            <span class="info-label">Full Name:</span>
                            <input type="text" name="full_name" value="<?= htmlspecialchars($employee['full_name'] ?? '') ?>">
                        </div>
                        <div class="info-row">
                            <span class="info-label">Profile Picture:</span>
                            <input type="file" name="profile_picture">
                            <small>(Leave blank to keep current picture)</small>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Position:</span>
                            <input type="text" name="position" value="<?= htmlspecialchars($employee['position'] ?? '') ?>">
                        </div>
                        <div class="info-row">
                            <span class="info-label">Department/Role:</span>
                            <input type="text" name="role" value="<?= htmlspecialchars($employee['role'] ?? '') ?>">
                        </div>
                <?php else: ?>
                    <h2><?= htmlspecialchars($employee['full_name'] ?? 'N/A') ?></h2>
                    <div class="info-row">
                        <span class="info-label">Position:</span>
                        <span><?= htmlspecialchars($employee['position'] ?? 'N/A') ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Department:</span>
                        <span><?= htmlspecialchars($employee['role'] ?? 'N/A') ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="section">
            <h3>Personal Information</h3>
            <?php if ($edit_mode): ?>
                <div class="info-row">
                    <span class="info-label">Date of Birth:</span>
                    <input type="date" name="date_of_birth" value="<?= htmlspecialchars($employee['date_of_birth'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">Place of Birth:</span>
                    <input type="text" name="place_of_birth" value="<?= htmlspecialchars($employee['place_of_birth'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">Gender:</span>
                    <select name="gender">
                        <option value="">Select</option>
                        <option value="Male" <?= ($employee['gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= ($employee['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                        <option value="Other" <?= ($employee['gender'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>
                <div class="info-row">
                    <span class="info-label">Civil Status:</span>
                    <select name="civil_status">
                        <option value="">Select</option>
                        <option value="Single" <?= ($employee['civil_status'] ?? '') === 'Single' ? 'selected' : '' ?>>Single</option>
                        <option value="Married" <?= ($employee['civil_status'] ?? '') === 'Married' ? 'selected' : '' ?>>Married</option>
                        <option value="Divorced" <?= ($employee['civil_status'] ?? '') === 'Divorced' ? 'selected' : '' ?>>Divorced</option>
                        <option value="Widowed" <?= ($employee['civil_status'] ?? '') === 'Widowed' ? 'selected' : '' ?>>Widowed</option>
                    </select>
                </div>
            <?php else: ?>
                <div class="info-row">
                    <span class="info-label">Date of Birth:</span>
                    <span><?= !empty($employee['date_of_birth']) ? htmlspecialchars($employee['date_of_birth']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Place of Birth:</span>
                    <span><?= !empty($employee['place_of_birth']) ? htmlspecialchars($employee['place_of_birth']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Gender:</span>
                    <span><?= !empty($employee['gender']) ? htmlspecialchars($employee['gender']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Civil Status:</span>
                    <span><?= !empty($employee['civil_status']) ? htmlspecialchars($employee['civil_status']) : 'N/A' ?></span>
                </div>
            <?php endif; ?>
        </div>

        <div class="section">
            <h3>Employment Details</h3>
            <?php if ($edit_mode): ?>
                <div class="info-row">
                    <span class="info-label">Date of Hire:</span>
                    <input type="date" name="date_of_hire" value="<?= htmlspecialchars($employee['date_of_hire'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">Position:</span>
                    <input type="text" name="position_employment" value="<?= htmlspecialchars($employee['position'] ?? '') ?>">
                    <small>(Duplicate, ensure consistency or clarify use)</small>
                </div>
                <div class="info-row">
                    <span class="info-label">Role:</span>
                    <input type="text" name="role_employment" value="<?= htmlspecialchars($employee['role'] ?? '') ?>">
                    <small>(Duplicate, ensure consistency or clarify use)</small>
                </div>
                <div class="info-row">
                    <span class="info-label">Area of Expertise:</span>
                    <input type="text" name="area_of_expertise" value="<?= htmlspecialchars($employee['area_of_expertise'] ?? '') ?>">
                </div>
            <?php else: ?>
                <div class="info-row">
                    <span class="info-label">Date of Hire:</span>
                    <span><?= !empty($employee['date_of_hire']) ? htmlspecialchars($employee['date_of_hire']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Position:</span>
                    <span><?= !empty($employee['position']) ? htmlspecialchars($employee['position']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Role:</span>
                    <span><?= !empty($employee['role']) ? htmlspecialchars($employee['role']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Area of Expertise:</span>
                    <span><?= !empty($employee['area_of_expertise']) ? htmlspecialchars($employee['area_of_expertise']) : 'N/A' ?></span>
                </div>
            <?php endif; ?>
        </div>

        <div class="section">
            <h3>Contact Information</h3>
            <?php if ($edit_mode): ?>
                <div class="info-row">
                    <span class="info-label">Work Contact Number:</span>
                    <input type="text" name="workcontactnumber" value="<?= htmlspecialchars($employee['workcontactnumber'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">Work Email:</span>
                    <input type="email" name="workemail" value="<?= htmlspecialchars($employee['workemail'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">Personal Contact Number:</span>
                    <input type="text" name="personalcontactnumber" value="<?= htmlspecialchars($employee['personalcontactnumber'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">Personal Email:</span>
                    <input type="email" name="personalemail" value="<?= htmlspecialchars($employee['personalemail'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">Mailing Address:</span>
                    <input type="text" name="mailing_address" value="<?= htmlspecialchars($employee['mailing_address'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">Address:</span>
                    <input type="text" name="address" value="<?= htmlspecialchars($employee['address'] ?? '') ?>">
                </div>
            <?php else: ?>
                <div class="info-row">
                    <span class="info-label">Work Contact Number:</span>
                    <span><?= !empty($employee['workcontactnumber']) ? htmlspecialchars($employee['workcontactnumber']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Work Email:</span>
                    <span><?= !empty($employee['workemail']) ? htmlspecialchars($employee['workemail']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Personal Contact Number:</span>
                    <span><?= !empty($employee['personalcontactnumber']) ? htmlspecialchars($employee['personalcontactnumber']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Personal Email:</span>
                    <span><?= !empty($employee['personalemail']) ? htmlspecialchars($employee['personalemail']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Mailing Address:</span>
                    <span><?= !empty($employee['mailing_address']) ? htmlspecialchars($employee['mailing_address']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Address:</span>
                    <span><?= !empty($employee['address']) ? htmlspecialchars($employee['address']) : 'N/A' ?></span>
                </div>
            <?php endif; ?>
        </div>

        <div class="section">
            <h3>Government & Educational Information</h3>
            <?php if ($edit_mode): ?>
                <div class="info-row">
                    <span class="info-label">TIN:</span>
                    <input type="text" name="tin" value="<?= htmlspecialchars($employee['tin'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">SSS:</span>
                    <input type="text" name="social_security_number" value="<?= htmlspecialchars($employee['social_security_number'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">PhilHealth:</span>
                    <input type="text" name="philhealth_number" value="<?= htmlspecialchars($employee['philhealth_number'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">IBP Number:</span>
                    <input type="text" name="ibp_number" value="<?= htmlspecialchars($employee['ibp_number'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">Bar Admission Date:</span>
                    <input type="date" name="bar_admission_date" value="<?= htmlspecialchars($employee['bar_admission_date'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">College/University:</span>
                    <input type="text" name="college_university" value="<?= htmlspecialchars($employee['college_university'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">Year Graduated (College):</span>
                    <input type="text" name="year_graduated_college" value="<?= htmlspecialchars($employee['year_graduated_college'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">Law School:</span>
                    <input type="text" name="law_school" value="<?= htmlspecialchars($employee['law_school'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">Year Graduated (Law):</span>
                    <input type="text" name="year_graduated_law" value="<?= htmlspecialchars($employee['year_graduated_law'] ?? '') ?>">
                </div>
            <?php else: ?>
                <div class="info-row">
                    <span class="info-label">TIN:</span>
                    <span><?= !empty($employee['tin']) ? htmlspecialchars($employee['tin']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">SSS:</span>
                    <span><?= !empty($employee['social_security_number']) ? htmlspecialchars($employee['social_security_number']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">PhilHealth:</span>
                    <span><?= !empty($employee['philhealth_number']) ? htmlspecialchars($employee['philhealth_number']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">IBP Number:</span>
                    <span><?= !empty($employee['ibp_number']) ? htmlspecialchars($employee['ibp_number']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Bar Admission Date:</span>
                    <span><?= !empty($employee['bar_admission_date']) ? htmlspecialchars($employee['bar_admission_date']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">College/University:</span>
                    <span><?= !empty($employee['college_university']) ? htmlspecialchars($employee['college_university']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Year Graduated (College):</span>
                    <span><?= !empty($employee['year_graduated_college']) ? htmlspecialchars($employee['year_graduated_college']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Law School:</span>
                    <span><?= !empty($employee['law_school']) ? htmlspecialchars($employee['law_school']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Year Graduated (Law):</span>
                    <span><?= !empty($employee['year_graduated_law']) ? htmlspecialchars($employee['year_graduated_law']) : 'N/A' ?></span>
                </div>
            <?php endif; ?>
        </div>

        <div class="section">
            <h3>About</h3>
            <?php if ($edit_mode): ?>
                <textarea name="about"><?= htmlspecialchars($employee['about'] ?? '') ?></textarea>
            <?php else: ?>
                <p><?= nl2br(htmlspecialchars($employee['about'] ?? 'N/A')) ?></p>
            <?php endif; ?>
        </div>

        <div class="section">
            <h3>Emergency Contact</h3>
            <?php if ($edit_mode): ?>
                <div class="info-row">
                    <span class="info-label">Name:</span>
                    <input type="text" name="emergency_contact_name" value="<?= htmlspecialchars($employee['emergency_contact_name'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">Relationship:</span>
                    <input type="text" name="emergency_contact_relationship" value="<?= htmlspecialchars($employee['emergency_contact_relationship'] ?? '') ?>">
                </div>
                <div class="info-row">
                    <span class="info-label">Contact Number:</span>
                    <input type="text" name="emergency_contact_number" value="<?= htmlspecialchars($employee['emergency_contact_number'] ?? '') ?>">
                </div>
            <?php else: ?>
                <div class="info-row">
                    <span class="info-label">Name:</span>
                    <span><?= !empty($employee['emergency_contact_name']) ? htmlspecialchars($employee['emergency_contact_name']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Relationship:</span>
                    <span><?= !empty($employee['emergency_contact_relationship']) ? htmlspecialchars($employee['emergency_contact_relationship']) : 'N/A' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Contact Number:</span>
                    <span><?= !empty($employee['emergency_contact_number']) ? htmlspecialchars($employee['emergency_contact_number']) : 'N/A' ?></span>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($edit_mode): ?>
            <div class="form-actions">
                <button type="submit" class="save-button">Save Changes</button>
                <button type="button" class="cancel-button" onclick="window.location.href='?employee_id=<?= htmlspecialchars($employee_id) ?>'">Cancel</button>
            </div>
            </form> <?php endif; ?>

        <p class="timestamp">Record created at: <?= htmlspecialchars($employee['created_at'] ?? 'Unknown') ?></p>
    </div>
</body>
</html>