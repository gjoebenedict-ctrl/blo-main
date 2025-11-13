<?php
include "connection.php";

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['client_id'])) {
    die("Client ID is missing.");
}

$client_id = $_GET['client_id'];

$sql = "SELECT * FROM clients WHERE client_id = ?";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Prepare failed: " . htmlspecialchars($conn->error));
}

$stmt->bind_param("i", $client_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Client not found.");
}

$client = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Client Profile</title>

</head>
<body>

  <h2>Client Profile</h2>

  <div class="profile-box">
    <p><strong>Full Name:</strong> <?php echo htmlspecialchars($client['first_name'] . ' ' . $client['last_name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($client['email']); ?></p>
    <p><strong>Phone (Home/Office):</strong> <?php echo htmlspecialchars($client['home_office_no']); ?></p>
    <p><strong>Cellphone No.:</strong> <?php echo htmlspecialchars($client['cellphone_no']); ?></p>
    <p><strong>Address:</strong> 
      <?php 
        echo htmlspecialchars(
          $client['bldg_no'] . ' ' . 
          $client['street'] . ', ' . 
          $client['barangay'] . ', ' . 
          $client['city'] . ', ' . 
          $client['region'] . ' ' . 
          $client['zip_code']
        ); 
      ?>
    </p>
    <p><strong>Agreed to Terms:</strong> <?php echo ($client['agreed_to_terms'] ? "Yes" : "No"); ?></p>
    <p><strong>Created At:</strong> <?php echo htmlspecialchars($client['created_at']); ?></p>
  </div>

  <a class="back" href="clienttable.php">← Back to Client List</a>

</body>
</html>
