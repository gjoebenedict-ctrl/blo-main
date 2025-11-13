<?php
session_start();
include "connection.php";

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['update_profile'])) {
    // Get current user email from session (to identify record)
    $email = $_SESSION['email'];

    // Get POST data and sanitize
    $first_name = $_POST['first_name'];
    $middle_initial = $_POST['middle_initial'];
    $last_name = $_POST['last_name'];
    $bldg_no = $_POST['bldg_no'];
    $street = $_POST['street'];
    $barangay = $_POST['barangay'];
    $city = $_POST['city'];
    $region = $_POST['region'];
    $zip_code = $_POST['zip_code'];
    $home_office_no = $_POST['home_office_no'];
    $cellphone_no = $_POST['cellphone_no'];

    // Prepare update statement
    $stmt = $conn->prepare("UPDATE clients SET first_name=?, middle_initial=?, last_name=?, bldg_no=?, street=?, barangay=?, city=?, region=?, zip_code=?, home_office_no=?, cellphone_no=? WHERE email=?");
    $stmt->bind_param("ssssssssssss", $first_name, $middle_initial, $last_name, $bldg_no, $street, $barangay, $city, $region, $zip_code, $home_office_no, $cellphone_no, $email);

    if ($stmt->execute()) {
        // Success - optionally update email session if email was editable
        // $_SESSION['email'] = $new_email;

        // Redirect back to profile with success message
        header("Location: profile.php?updated=1");
        exit;
    } else {
        echo "Error updating profile: " . $stmt->error;
    }
    $stmt->close();
} else {
    header("Location: profile.php");
    exit;
}
