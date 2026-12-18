<?php
// Database connection (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data (example: get the number of users)
$sql = "SELECT COUNT(*) AS ragister FROM ragister";  // Replace with your table
$result = $conn->query($sql);

// Check if there are results
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $totalUsers = $row['ragister'];
} else {
    $totalUsers = 0;
}

// Fetch total orders
$sqlOrders = "SELECT COUNT(*) AS trains FROM trains";  // Replace with your table
$resultOrders = $conn->query($sqlOrders);
if ($resultOrders->num_rows > 0) {
    $rowOrders = $resultOrders->fetch_assoc();
    $totalOrders = $rowOrders['trains'];
} else {
    $totalOrders = 0;
}

// Fetch total trains
$sqlTrains = "SELECT COUNT(*) AS ticket FROM ticket1";  // Replace with your table
$resultTrains = $conn->query($sqlTrains);
if ($resultTrains->num_rows > 0) {
    $rowTrains = $resultTrains->fetch_assoc();
    $totalTrains = $rowTrains['ticket1'];
} else {
    $totalTrains = 0;
}

// Fetch total stations
$sqlStations = "SELECT COUNT(*) AS totalticket FROM cancel";  // Replace with your table
$resultStations = $conn->query($sqlStations);
if ($resultStations->num_rows > 0) {
    $rowStations = $resultStations->fetch_assoc();
    $totalStations = $rowStations['totalticket'];
} else {
    $totalStations = 0;
}

// Fetch total tickets
$sqlTickets = "SELECT COUNT(*) AS totalcontact FROM feedback";  // Replace with your table
$resultTickets = $conn->query($sqlTickets);
if ($resultTickets->num_rows > 0) {
    $rowTickets = $resultTickets->fetch_assoc();
    $totalTickets = $rowTickets['totalcontact'];
} else {
    $totalTickets = 0;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0px;
        }
        .container {
            display: flex;
            gap: 20px;
        }
        .report-card {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .report-card h3 {
            margin: 0 0 10px;
        }
        .report-card p {
            font-size: 15px;
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <h1 align="center" style="padding-left:180px;">Admin Dashboard - Report</h1>

    <div class="container" style="padding-left:70px">
        <div class="report-card">
            <h3>Total Users</h3>
            <p>Number of users registered: <?php echo  $totalUsers ; ?></p>
        </div>
        
        <div class="report-card">
            <h3>Total trains</h3>
            <p>Number of all Trains: <?php echo $totalOrders; ?></p>
        </div>

        <div class="report-card">
            <h3>Booked trains</h3>
            <p>Number of Booked trains: <?php echo $totalTrains; ?></p>
        </div>

        <div class="report-card">
            <h3>Cancel Ticket</h3>
            <p>Number of cancel ticket: <?php echo $totalStations; ?></p>
        </div>

        <div class="report-card">
            <h3>Feed Backs</h3>
            <p>Number of Feed Back: <?php echo $totalTickets; ?></p>
        </div>
    </div>
</body>
</html>