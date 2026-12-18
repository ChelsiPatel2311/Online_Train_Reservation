<?php
session_start(); // Start the session

// Database configuration (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";

// Connect to database 
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if ticket_no is provided
if (isset($_POST['ticket_no'])) {
    $ticket_no = $_POST['ticket_no'];

    // Get passenger ID based on ticket number
    $passenger_result = $conn->query("SELECT passenger_id FROM ticket1 WHERE ticket_no='$ticket_no'");

    if ($passenger_result && $row = $passenger_result->fetch_assoc()) {
        $id = $row['passenger_id']; // Make sure to get the correct field

        // Update passenger status using a join query
        $sql = "
   UPDATE passenger 
SET status = 'canceled' 
WHERE id IN (SELECT ticket_no FROM ticket1 WHERE ticket_no = '$ticket_no');

        ";

        if (!$conn->query($sql)) {
            $_SESSION['message'] = "Error updating passenger status: " . $conn->error;
            header("Location: pnr1.php");
            exit();
        }

        // Update PNR status
        if (!$conn->query("UPDATE pnr SET status='canceled' WHERE ticket_no='$ticket_no'")) {
            $_SESSION['message'] = "Error updating PNR status: " . $conn->error;
            header("Location: pnr1.php");
            exit();
        }

        $_SESSION['message'] = "Ticket canceled successfully.";
    } else {
        $_SESSION['message'] = "Ticket not found.";
    }
} else {
    $_SESSION['message'] = "No ticket number provided.";
}

// Redirect back to the search page
header("Location: pnr1.php");
exit();
?>
