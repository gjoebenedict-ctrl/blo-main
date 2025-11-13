<?php
session_start();
include "connection.php";

// Check if user is logged in
if (!isset($_SESSION['employee_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_POST['employee_id']) || empty(trim($_POST['employee_id']))) {
        die("Error: Employee ID is missing or invalid.");
    }

    $employee_id = trim($_POST['employee_id']);
    
    // Verify that the logged-in user is editing their own profile
    if ($_SESSION['employee_id'] != $employee_id) {
        die("Error: You can only edit your own profile.");
    }

    // Sanitize inputs - Only fields employees can edit
    $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $date_of_birth = filter_input(INPUT_POST, 'date_of_birth', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $place_of_birth = filter_input(INPUT_POST, 'place_of_birth', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $civil_status = filter_input(INPUT_POST, 'civil_status', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    
    // Contact Information
    $workcontactnumber = filter_input(INPUT_POST, 'workcontactnumber', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $workemail = filter_input(INPUT_POST, 'workemail', FILTER_SANITIZE_EMAIL);
    $personalcontactnumber = filter_input(INPUT_POST, 'personalcontactnumber', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $personalemail = filter_input(INPUT_POST, 'personalemail', FILTER_SANITIZE_EMAIL);
    $mailing_address = filter_input(INPUT_POST, 'mailing_address', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    
    // Government & Educational Information
    $tin = filter_input(INPUT_POST, 'tin', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $social_security_number = filter_input(INPUT_POST, 'social_security_number', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $philhealth_number = filter_input(INPUT_POST, 'philhealth_number', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $ibp_number = filter_input(INPUT_POST, 'ibp_number', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $bar_admission_date = filter_input(INPUT_POST, 'bar_admission_date', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $college_university = filter_input(INPUT_POST, 'college_university', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $year_graduated_college = filter_input(INPUT_POST, 'year_graduated_college', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $law_school = filter_input(INPUT_POST, 'law_school', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $year_graduated_law = filter_input(INPUT_POST, 'year_graduated_law', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    
    // About & Emergency Contact
    $about = filter_input(INPUT_POST, 'about', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $emergency_contact_name = filter_input(INPUT_POST, 'emergency_contact_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $emergency_contact_relationship = filter_input(INPUT_POST, 'emergency_contact_relationship', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $emergency_contact_number = filter_input(INPUT_POST, 'emergency_contact_number', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // Handle profile picture upload
    $profile_picture = null;
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (in_array($_FILES['profile_picture']['type'], $allowed_types) && $_FILES['profile_picture']['size'] <= $max_size) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_extension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
            $new_filename = 'profile_' . $employee_id . '_' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $upload_path)) {
                $profile_picture = $upload_path;
            }
        }
    }

    // Build SQL - Only update fields employees can edit (NOT employment details)
    if ($profile_picture !== null) {
        $sql = "UPDATE employees SET 
            profile_picture = ?,
            address = ?,
            date_of_birth = ?,
            place_of_birth = ?,
            gender = ?,
            civil_status = ?,
            workcontactnumber = ?,
            workemail = ?,
            personalcontactnumber = ?,
            personalemail = ?,
            mailing_address = ?,
            tin = ?,
            social_security_number = ?,
            philhealth_number = ?,
            ibp_number = ?,
            bar_admission_date = ?,
            college_university = ?,
            year_graduated_college = ?,
            law_school = ?,
            year_graduated_law = ?,
            about = ?,
            emergency_contact_name = ?,
            emergency_contact_relationship = ?,
            emergency_contact_number = ?
            WHERE employee_id = ?";
    } else {
        $sql = "UPDATE employees SET 
            address = ?,
            date_of_birth = ?,
            place_of_birth = ?,
            gender = ?,
            civil_status = ?,
            workcontactnumber = ?,
            workemail = ?,
            personalcontactnumber = ?,
            personalemail = ?,
            mailing_address = ?,
            tin = ?,
            social_security_number = ?,
            philhealth_number = ?,
            ibp_number = ?,
            bar_admission_date = ?,
            college_university = ?,
            year_graduated_college = ?,
            law_school = ?,
            year_graduated_law = ?,
            about = ?,
            emergency_contact_name = ?,
            emergency_contact_relationship = ?,
            emergency_contact_number = ?
            WHERE employee_id = ?";
    }

    try {
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception("Database error: " . $conn->error);
        }

        if ($profile_picture !== null) {
            $stmt->bind_param(
                "sssssssssssssssssssssssss",
                $profile_picture,
                $address,
                $date_of_birth,
                $place_of_birth,
                $gender,
                $civil_status,
                $workcontactnumber,
                $workemail,
                $personalcontactnumber,
                $personalemail,
                $mailing_address,
                $tin,
                $social_security_number,
                $philhealth_number,
                $ibp_number,
                $bar_admission_date,
                $college_university,
                $year_graduated_college,
                $law_school,
                $year_graduated_law,
                $about,
                $emergency_contact_name,
                $emergency_contact_relationship,
                $emergency_contact_number,
                $employee_id
            );
        } else {
            $stmt->bind_param(
                "ssssssssssssssssssssssss",
                $address,
                $date_of_birth,
                $place_of_birth,
                $gender,
                $civil_status,
                $workcontactnumber,
                $workemail,
                $personalcontactnumber,
                $personalemail,
                $mailing_address,
                $tin,
                $social_security_number,
                $philhealth_number,
                $ibp_number,
                $bar_admission_date,
                $college_university,
                $year_graduated_college,
                $law_school,
                $year_graduated_law,
                $about,
                $emergency_contact_name,
                $emergency_contact_relationship,
                $emergency_contact_number,
                $employee_id
            );
        }

        if ($stmt->execute()) {
            $_SESSION['update_success'] = "Profile updated successfully!";
            header("Location: eprof2.php");
            exit();
        } else {
            echo "Error updating record: " . $stmt->error;
        }

        $stmt->close();
    } catch (Exception $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    echo "Invalid request method.";
}

$conn->close();
?>
