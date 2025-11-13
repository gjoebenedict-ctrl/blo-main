<?php
include "connection.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_POST['employee_id']) || empty(trim($_POST['employee_id']))) {
        die("Error: Employee ID is missing or invalid.");
    }

    $employee_id = trim($_POST['employee_id']);

    $full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $position = filter_input(INPUT_POST, 'position', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $role = filter_input(INPUT_POST, 'role', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $date_of_birth = filter_input(INPUT_POST, 'date_of_birth', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $place_of_birth = filter_input(INPUT_POST, 'place_of_birth', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $civil_status = filter_input(INPUT_POST, 'civil_status', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $date_of_hire = filter_input(INPUT_POST, 'date_of_hire', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $area_of_expertise = filter_input(INPUT_POST, 'area_of_expertise', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $workcontactnumber = filter_input(INPUT_POST, 'workcontactnumber', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $workemail = filter_input(INPUT_POST, 'workemail', FILTER_SANITIZE_EMAIL);
    $personalcontactnumber = filter_input(INPUT_POST, 'personalcontactnumber', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $personalemail = filter_input(INPUT_POST, 'personalemail', FILTER_SANITIZE_EMAIL);
    $mailing_address = filter_input(INPUT_POST, 'mailing_address', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $tin = filter_input(INPUT_POST, 'tin', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $social_security_number = filter_input(INPUT_POST, 'social_security_number', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $philhealth_number = filter_input(INPUT_POST, 'philhealth_number', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $ibp_number = filter_input(INPUT_POST, 'ibp_number', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $bar_admission_date = filter_input(INPUT_POST, 'bar_admission_date', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $college_university = filter_input(INPUT_POST, 'college_university', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $year_graduated_college = filter_input(INPUT_POST, 'year_graduated_college', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $law_school = filter_input(INPUT_POST, 'law_school', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $year_graduated_law = filter_input(INPUT_POST, 'year_graduated_law', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $about = filter_input(INPUT_POST, 'about', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $emergency_contact_name = filter_input(INPUT_POST, 'emergency_contact_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $emergency_contact_relationship = filter_input(INPUT_POST, 'emergency_contact_relationship', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $emergency_contact_number = filter_input(INPUT_POST, 'emergency_contact_number', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    $profile_picture_path = null;
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/";
        $file_extension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
        $new_file_name = uniqid('profile_') . '.' . $file_extension;
        $target_file = $target_dir . $new_file_name;
        $imageFileType = strtolower($file_extension);

        $check = getimagesize($_FILES['profile_picture']['tmp_name']);
        if ($check !== false) {
            if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            } else {
                if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file)) {
                    $profile_picture_path = $target_file;
                } else {
                    echo "Sorry, there was an error uploading your file.";
                }
            }
        } else {
            echo "File is not an image.";
        }
    }

    $sql_fields = "
        full_name = ?,
        position = ?,
        role = ?,
        date_of_birth = ?,
        place_of_birth = ?,
        gender = ?,
        civil_status = ?,
        date_of_hire = ?,
        area_of_expertise = ?,
        workcontactnumber = ?,
        workemail = ?,
        personalcontactnumber = ?,
        personalemail = ?,
        mailing_address = ?,
        address = ?,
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
    ";

    $params = [
        &$full_name, &$position, &$role, &$date_of_birth, &$place_of_birth, &$gender, &$civil_status,
        &$date_of_hire, &$area_of_expertise, &$workcontactnumber, &$workemail, &$personalcontactnumber,
        &$personalemail, &$mailing_address, &$address, &$tin, &$social_security_number, &$philhealth_number,
        &$ibp_number, &$bar_admission_date, &$college_university, &$year_graduated_college, &$law_school,
        &$year_graduated_law, &$about, &$emergency_contact_name, &$emergency_contact_relationship,
        &$emergency_contact_number
    ];

    $types = "ssssssssssssssssssssssssssss";

    if ($profile_picture_path) {
        $sql_fields .= ", profile_picture = ?";
        $params[] = &$profile_picture_path;
        $types .= "s";
    }

    $sql = "UPDATE employees SET " . $sql_fields . " WHERE employee_id = ?";
    $params[] = &$employee_id;
    $types .= "s";

    try {
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception("Database error: " . $conn->error);
        }

        array_unshift($params, $types);

        call_user_func_array([$stmt, 'bind_param'], $params);

        if ($stmt->execute()) {
            session_start();
            // Check if this is the logged-in user editing their own profile
            if (isset($_SESSION['employee_id']) && $_SESSION['employee_id'] == $employee_id) {
                header("Location: admin_prof.php?status=success");
            } else {
                header("Location: sample.php?employee_id=" . urlencode($employee_id) . "&status=success");
            }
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