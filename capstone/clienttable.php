<?php
session_start();
include "connection.php";

if (!isset($_SESSION['employee_id'])) {
    header("Location: login.php");
    exit;
}

$employee_id = $_SESSION['employee_id'];

try {
    // Get employee details
    $sql = "SELECT * FROM employees WHERE employee_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) throw new Exception("Prepare failed: " . $conn->error);

    $stmt->bind_param("s", $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("Employee not found with ID: " . htmlspecialchars($employee_id));
    }
    $employee = $result->fetch_assoc();

    // Get clients assigned to this employee via appointments
    $sql_clients = "SELECT DISTINCT c.*
                    FROM clients c
                    JOIN appointments a ON c.client_id = a.client_id
                    WHERE a.employee_id = ?";
    $stmt_clients = $conn->prepare($sql_clients);
    if (!$stmt_clients) throw new Exception("Prepare failed (clients): " . $conn->error);

    $stmt_clients->bind_param("i", $employee_id);
    $stmt_clients->execute();
    $result_clients = $stmt_clients->get_result();
    $clients = $result_clients->fetch_all(MYSQLI_ASSOC);

    // Get appointments of this employee with client names
    $appointment_sql = "SELECT 
                            a.appointment_id,
                            a.appointment_date,
                            a.time_slot AS timeslot, 
                            a.status,
                            CONCAT(c.first_name, ' ', c.middle_initial, '. ', c.last_name) AS client_name
                        FROM appointments a
                        JOIN clients c ON a.client_id = c.client_id
                        WHERE a.employee_id = ?
                        ORDER BY a.appointment_date ASC
                        LIMIT 10";
    $appointment_stmt = $conn->prepare($appointment_sql);
    if (!$appointment_stmt) throw new Exception("Prepare failed (appointments): " . $conn->error);

    $appointment_stmt->bind_param("i", $employee_id);
    $appointment_stmt->execute();
    $appointment_result = $appointment_stmt->get_result();

} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Banico Law Office - Client List</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="sidebarextra.css">
  <script type="text/javascript" src="app.js" defer></script>
  <link rel="stylesheet" href="clienttable.css" />
</head>
<body onload="updateDateTime(); setInterval(updateDateTime, 1000);">
<?php include 'sidebar.php'; ?>
    <main class="main-content">
      <header>
        <p id="datetime"></p>
      </header>

      <section class="client-section">
        <h1>Client List</h1>
        <input type="text" class="search-input" id="searchInput" placeholder="Search clients..." onkeyup="searchTable()" />

        <table id="clientTable">
          <thead>
            <tr>
              <th onclick="sortTable()" style="cursor: pointer;"><center>Client Name &#x25B2;&#x25BC;</center></th>
              <th style="width: 1100px;"><center>Address</center></th>
              <th style="width: 180px;"><center>E-Mail Address</center></th>
              <th style="width: 140px;"><center>Home / Office Number</center></th>
              <th style="width: 140px;"><center>Cellphone Number</center></th>
            </tr>
          </thead>
          <tbody id="clientBody">
            <!-- Filled by JavaScript -->
          </tbody>
        </table>

        <div class="pagination" id="paginationControls"></div>
      </section>
    </main>
  </div>

  <script>
    function updateDateTime() {
      const now = new Date();
      const formattedDateTime = now.toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
        second: '2-digit'
      });
      document.getElementById('datetime').textContent = formattedDateTime;
    }

    const clients = <?php echo json_encode(array_map(function($client) {
      return [
        'id' => $client['client_id'],
        'name' => $client['first_name'] . ' ' . $client['last_name'],
        'address' => trim(
          ($client['street'] ?? '') . ', ' .
          ($client['barangay'] ?? '') . ', ' .
          ($client['city'] ?? '') . ', ' .
          ($client['region'] ?? '') . ' ' .
          ($client['zip_code'] ?? '')
        , ', '),
        'email' => $client['email'] ?? 'N/A',
        'home' => $client['home_number'] ?? 'N/A',
        'cell' => $client['phone_number'] ?? 'N/A'
      ];
    }, $clients)); ?>;

    let currentPage = 1;
    const rowsPerPage = 10;
    let filteredClients = clients;

    function displayClients(data, page) {
      const tableBody = document.getElementById("clientBody");
      tableBody.innerHTML = "";
      page--;

      const start = page * rowsPerPage;
      const end = start + rowsPerPage;
      const paginatedClients = data.slice(start, end);

      for (const client of paginatedClients) {
        const row = document.createElement("tr");
        row.innerHTML = `
          <td><center><a href="client_profile.php?client_id=${client.id}">${client.name}</a></center></td>
          <td><center>${client.address}</center></td>
          <td><center>${client.email}</center></td>
          <td><center>${client.home}</center></td>
          <td><center>${client.cell}</center></td>
        `;
        tableBody.appendChild(row);
      }

      setupPagination(data);
    }

    function setupPagination(data) {
      const pagination = document.getElementById("paginationControls");
      pagination.innerHTML = "";

      const pageCount = Math.ceil(data.length / rowsPerPage);
      for (let i = 1; i <= pageCount; i++) {
        const btn = document.createElement("button");
        btn.textContent = i;
        btn.className = i === currentPage ? "active" : "";
        btn.addEventListener("click", () => {
          currentPage = i;
          displayClients(filteredClients, currentPage);
        });
        pagination.appendChild(btn);
      }
    }

    function searchTable() {
      const input = document.getElementById("searchInput").value.toLowerCase();
      filteredClients = clients.filter(client =>
        Object.values(client).some(val =>
          val.toLowerCase().includes(input)
        )
      );
      currentPage = 1;
      displayClients(filteredClients, currentPage);
    }

    function sortTable() {
      const header = document.querySelector("th");
      const isAsc = header.classList.toggle("asc");

      filteredClients.sort((a, b) => {
        const nameA = a.name.toLowerCase();
        const nameB = b.name.toLowerCase();
        return isAsc ? nameA.localeCompare(nameB) : nameB.localeCompare(nameA);
      });

      currentPage = 1;
      displayClients(filteredClients, currentPage);

      header.innerHTML = isAsc
        ? '<center>Client Name &#x25B2;</center>'
        : '<center>Client Name &#x25BC;</center>';
    }

    // Initial render
    displayClients(filteredClients, currentPage);
  </script>
</body>
</html>
