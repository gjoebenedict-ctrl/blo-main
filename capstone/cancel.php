<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointmentId = $_POST['appointment_id'];

    // Step 1: Update the appointment status to Cancelled
    $updateSql = "UPDATE appointments SET status = 'Cancelled' WHERE appointment_id = ?";
    $stmt = $conn->prepare($updateSql);
    $stmt->bind_param("i", $appointmentId);

    if ($stmt->execute()) {
        // Step 2: Fetch appointment, client, and employee details
        $infoSql = "SELECT 
                        a.appointment_date, 
                        a.time_slot, 
                        c.first_name AS client_fname,
                        c.middle_initial AS client_mname,
                        c.last_name AS client_lname, 
                        c.email AS client_email,
                        e.full_name AS lawyer_name, 
                        e.workemail AS lawyer_email
                    FROM appointments a
                    JOIN clients c ON a.client_id = c.client_id
                    LEFT JOIN employees e ON a.employee_id = e.employee_id
                    WHERE a.appointment_id = ?";
        $infoStmt = $conn->prepare($infoSql);
        $infoStmt->bind_param("i", $appointmentId);
        $infoStmt->execute();
        $result = $infoStmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $date = $row['appointment_date'];
            $timeSlot = $row['time_slot'];
            $clientName = $row['client_fname'] . ' ' . $row['client_mname'] . ' ' . $row['client_lname'];
            $clientEmail = $row['client_email'];
            $lawyerName = $row['lawyer_name'];
            $lawyerEmail = $row['lawyer_email'];

            $subject = "Appointment Cancelled";
            $clientMessage = "Your appointment with $lawyerName on $date ($timeSlot) has been cancelled.";
            $lawyerMessage = "Your appointment with $clientName on $date ($timeSlot) has been cancelled.";

            sendEmail($clientEmail, $clientName, $subject, $clientMessage);
            if (!empty($lawyerEmail)) {
                sendEmail($lawyerEmail, $lawyerName, $subject, $lawyerMessage);
            }

            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Appointment details not found.']);
        }

        $infoStmt->close();
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }

    $stmt->close();
    $conn->close();
}

function sendEmail($to, $name, $subject, $body) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'banicolawoffice2@gmail.com';
        $mail->Password   = 'fyyr ucqo rfdq wmkh';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('banicolawoffice2@gmail.com', 'Banico Law Office');
        $mail->addAddress($to, $name);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }
}
?>