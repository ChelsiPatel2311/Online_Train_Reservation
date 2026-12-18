<?php 
// This page shows admin dashboard
session_start();

include('connect.php');

// Check whether user is logged in or not
//if (!isset($_SESSION["admin_uname"])) {
//    header("location: ./Adminlogin.php?logout=1");
//    exit();
//}

// Check if the connection is valid
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Query for taking different data count from tables
$sql1 = "SELECT COUNT(email) AS users FROM ragister"; // Ensure the table name is correct
$users = queryexe($sql1, $conn);
$sql2 = "SELECT COUNT(train_number) AS trains FROM trains"; // Ensure the table name is correct
$trains = queryexe($sql2, $conn);
$sql3 = "SELECT COUNT(ticket_no) AS booked FROM ticket WHERE status = 'booked'";
$booked = queryexe($sql3, $conn);
$sql4 = "SELECT COUNT(ticket_no) AS cancelled FROM ticket WHERE status = 'cancelled'";
$cancelled = queryexe($sql4, $conn);
$sql5 = "SELECT COUNT(id) AS contact FROM contact"; // Ensure the table name is correct
$contact = queryexe($sql5, $conn);

function queryexe($sql, $conn) {
    // Execute the query
    $result = $conn->query($sql);

    // Check for errors in the query execution
    if (!$result) {
        // Output the error message
        die("Query failed: " . $conn->error);
    }

    // Check if there are any results
    if ($result->num_rows > 0) {
        // Fetch the associative array
        $data = $result->fetch_assoc();
        // Return the first value from the associative array
        return reset($data); // Using reset() to get the first value
    }

    // Return 0 if no results
    return 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            background-color: black;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            width: 80%;
        }
        .card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            color: black;
        }
        .card i {
            font-size: 2rem;
        }
        .card .text-right {
            text-align: right;
        }
        .card .text-right .number {
            font-size: 1.5rem;
            color: white;
        }
        .card .text-right .label {
            font-size: 1rem;
            color: white;
        }
        .card-1 {
            background: linear-gradient(to right, orange, yellow);
        }
        .card-2 {
            background: linear-gradient(to right, green, yellow);
        }
        .card-3 {
            background: linear-gradient(to right, yellow, blue);
        }
        .card-4 {
            background: linear-gradient(to right, blue, purple);
        }
        .card-5 {
            background: linear-gradient(to right, green, yellow);
            grid-column: span 2;
        }
    </style>
</head>
<body>
    <div class="grid">
        <div class="card card-1">
            <i class="fas fa-user-plus"></i>
            <div class="text-right">
                <div class="number"><?php echo $registered_users; ?></div>
                <div class="label">Registered Users</div>
            </div>
        </div>
        <div class="card card-2">
            <i class="fas fa-train"></i>
            <div class="text-right">
                <div class="number"><?php echo $available_trains; ?></div>
                <div class="label">Available Trains</div>
            </div>
        </div>
        <div class="card card-3">
            <i class="fas fa-ticket-alt"></i>
            <div class="text-right">
                <div class="number"><?php echo $booked_tickets; ?></div>
                <div class="label">Booked Tickets</div>
            </div>
        </div>
        <div class="card card-4">
            <i class="fas fa-ban"></i>
            <div class="text-right">
                <div class="number"><?php echo $cancelled_tickets; ?></div>
                <div class="label">Cancelled Tickets</div>
            </div>
        </div>
        <div class="card card-5">
            <i class="fas fa-comments"></i>
            <div class="text-right">
                <div class="number"><?php echo $feedbacks; ?></div>
                <div class="label">Feedbacks</div>
            </div>
        </div>
   