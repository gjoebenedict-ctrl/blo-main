<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

include "connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    if (empty($email)) {
        header("Location: forgot.php?error=Please enter your email");
        exit;
    }

    // Check if email exists in clients table
    $stmt = $conn->prepare("SELECT client_id FROM clients WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // If email found
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Generate token
        $token = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Save token to database
        $stmt = $conn->prepare("UPDATE clients SET reset_token = ?, token_expiry = ? WHERE email = ?");
        $stmt->bind_param("sss", $token, $expiry, $email);
        $stmt->execute();

        // Send email with token link
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';      // change to your SMTP
            $mail->SMTPAuth = true;
            $mail->Username = 'banicolawoffice2@gmail.com';   // change to your email
            $mail->Password = 'fyyr ucqo rfdq wmkh';      // change to your email password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            // Recipients
            $mail->setFrom('banicolawoffice2@gmail.com', 'Banico Law Office');
            $mail->addAddress($email);

            $resetLink = "http://localhost:8081/capstone/reset_password.php?token=$token";

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Request';
            $mail->Body = "Click the link below to reset your password:<br><br>
                           <a href='$resetLink'>$resetLink</a><br><br>
                           This link will expire in 1 hour.";

            $mail->send();

            header("Location: reset_sent.php");
            exit;

        } catch (Exception $e) {
            header("Location: forgot.php?error=Email sending failed. Try again.");
            exit;
        }

    } else {
        header("Location: forgot.php?error=Email not found.");
        exit;
    }
}
?>
