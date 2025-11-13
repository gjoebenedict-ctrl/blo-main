    <?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';

    include 'connection.php';

    $targetDate = date('Y-m-d', strtotime('+1 day'));
    $timeSlot = 'AM';

    $sql = "SELECT a.appointment_id, a.appointment_date, a.time_slot,
                   c.email AS client_email, c.first_name AS client_fname, c.middle_initial AS client_mname, c.last_name AS client_lname,
                   e.workemail AS employee_email, e.full_name AS employee_name
            FROM appointments a
            JOIN clients c ON a.client_id = c.client_id
            JOIN employees e ON a.employee_id = e.employee_id
            WHERE a.appointment_date = ? AND a.time_slot = ? AND a.status = 'Pending'";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $targetDate, $timeSlot);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $clientEmail = $row['client_email'];
        $clientName = $row['client_fname'] . ' ' . $row['client_mname'] . ' ' . $row['client_lname'];
        $employeeEmail = $row['employee_email'];
        $employeeName = $row['employee_name'];
        $date = $row['appointment_date'];
        $slot = $row['time_slot'];

        $mailClient = new PHPMailer(true);
        try {
            $mailClient->isSMTP();
            $mailClient->Host = 'smtp.gmail.com';
            $mailClient->SMTPAuth = true;
            $mailClient->Username = 'banicolawoffice2@gmail.com';
            $mailClient->Password = 'fyyr ucqo rfdq wmkh';
            $mailClient->SMTPSecure = 'tls';
            $mailClient->Port = 587;

            $mailClient->setFrom('banicolawoffice2@gmail.com', 'Banico Law Office');
            $mailClient->addAddress($clientEmail, $clientName);
            $mailClient->isHTML(true);
            $mailClient->Subject = 'Appointment Reminder';
            $mailClient->Body = "This is a reminder for your appointment on <strong>$date</strong>, <strong>$slot</strong> with <strong>$employeeName</strong>.";

            $mailClient->send();
        } catch (Exception $e) {
            echo "Client reminder error: {$mailClient->ErrorInfo}<br>";
        }

        // --- Send to Employee ---
        $mailEmployee = new PHPMailer(true);
        try {
            $mailEmployee->isSMTP();
            $mailEmployee->Host = 'smtp.gmail.com'; // Replace with your SMTP server
            $mailEmployee->SMTPAuth = true;
            $mailEmployee->Username = 'banicolawoffice2@gmail.com';
            $mailEmployee->Password = 'fyyr ucqo rfdq wmkh';
            $mailEmployee->SMTPSecure = 'tls';
            $mailEmployee->Port = 587;

            $mailEmployee->setFrom('banicolawoffice2@gmail.com', 'Banico Law Office');
            $mailEmployee->addAddress($employeeEmail, $employeeName);
            $mailEmployee->isHTML(true);
            $mailEmployee->Subject = 'Appointment Reminder';
            $mailEmployee->Body = "This is a reminder for your appointment on <strong>$date</strong>, <strong>$slot</strong> with <strong>$clientName</strong>.";

            $mailEmployee->send();
        } catch (Exception $e) {
            echo "Employee reminder error: {$mailEmployee->ErrorInfo}<br>";
        }
    }
    ?>
