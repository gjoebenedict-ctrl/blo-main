<?php
include "connection.php"; 

$clients = [];
$error = '';

try {
    $sql = "SELECT 
                client_id,
                first_name,
                last_name,
                email,
                street,
                region,
                city,
                barangay,
                zip_code,
                home_office_no AS home_number,
                cellphone_no AS phone_number
            FROM Clients
            ORDER BY last_name, first_name ASC";
    
    $result = $conn->query($sql);

    if ($result === false) {
        throw new Exception("Database error: " . $conn->error);
    }

    $clients = $result->fetch_all(MYSQLI_ASSOC);
    
} catch (Exception $e) {
    $error = $e->getMessage();
    error_log($error); 
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
if (!empty($error)) {
    echo "<script>console.error('Error: " . addslashes($error) . "');</script>";
}
?>