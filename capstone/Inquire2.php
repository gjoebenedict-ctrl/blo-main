<?php 
include 'connection.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquire</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <button class="close-btn" onclick="window.history.back()">X</button>

    <div class="logo">
        <img src="logos.png" alt="Logo">
    </div>

    <div class="content">
        <h1>Tell us more about you.</h1>
        
        <form action="quescontroller.php" method="POST">
            <!-- Pass client ID from URL -->
            <input type="hidden" name="client_id" value="<?php echo htmlspecialchars($_GET['client_id']); ?>">

            <!-- Lawyer Selection -->
            <label for="attorney">Select your attorney</label>
            <select name="employee_id" id="attorney" required>
                <option value="">-- Select an Attorney --</option>
                <?php
                $query = "SELECT employee_id, full_name FROM employees WHERE role = 'attorney'";
                $result = mysqli_query($conn, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    $id = htmlspecialchars($row['employee_id']);
                    $name = htmlspecialchars($row['full_name']);
                    echo "<option value=\"$id\">$name</option>";
                }
                ?>
            </select>

            <label for="representation">What Company/Organization do you represent?</label>
            <input type="text" id="representation" name="representation" required>

            <label for="concerns">What are your main concerns and goals regarding this legal matter?</label>
            <input type="text" id="concerns" name="concerns" required>

            <label for="outcome">What outcome are you hoping to achieve?</label>
            <input type="text" id="outcome" name="outcome" required>

            <button type="submit" name="submit" class="ok-btn">OK</button>
        </form>
    </div>
</body>
</html>
