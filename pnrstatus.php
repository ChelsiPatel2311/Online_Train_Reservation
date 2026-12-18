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

// Fetch last inserted ticket data
$result2 = mysqli_query($conn, "SELECT train_number, train_name FROM ticket ORDER BY ticket_id DESC LIMIT 1");
if (!$result2) {
    die("Query failed: " . mysqli_error($conn));
}
$last_ticket = mysqli_fetch_assoc($result2);

// Fetch last inserted station data
$result3 = mysqli_query($conn, "SELECT date, source, destination FROM station ORDER BY station_id DESC LIMIT 1");
if (!$result3) {
    die("Query failed: " . mysqli_error($conn));
}
$last_station = mysqli_fetch_assoc($result3);

// Function to display last inserted tickets and prepare for insertion
function display_last_inserted_tickets($conn, $count) {
    $result = $conn->query("SELECT ticket_no FROM ticket1 ORDER BY ticket_no DESC LIMIT $count");

    if ($result && $result->num_rows > 0) {
        $tickets = array(); // Use array() for compatibility
        while ($row = $result->fetch_assoc()) {
            $tickets[] = $row; // Store each row in the tickets array
        }

        // Reverse the array to display in ascending order
        $tickets = array_reverse($tickets);
        return $tickets; // Return the ticket numbers for insertion
    } else {
        return array(); // Return an empty array if no tickets found
    }
}

// If there are passengers in the session, display their tickets
if (isset($_SESSION['passengers']) && !empty($_SESSION['passengers'])) {
    $tickets = display_last_inserted_tickets($conn, count($_SESSION['passengers']));
} else {
    // No output for no passengers in session
    $tickets = array(); // No tickets to insert
}

// Prepare data for insertion into the pnr table
$train_number = $last_ticket['train_number'];
$train_name = $last_ticket['train_name'];
$date = $last_station['date'];
$source = $last_station['source'];
$destination = $last_station['destination'];

// Prepare an array to hold the values for the insert query
$values = array(); // Use array() instead of []

// Loop through the fetched ticket numbers and prepare the insert values
foreach ($tickets as $ticket) {
    $ticket_no = $ticket['ticket_no']; // Assuming ticket_no is the key in the associative array
    $values[] = "('$train_number', '$train_name', '$date', '$source', '$destination', '$ticket_no')";
}

// Store the last ticket numbers in the session
$_SESSION['last_ticket_numbers'] = $values;

// Create the insert query
if (!empty($values)) {
    $sql_insert = "INSERT INTO pnr (train_number, train_name, date, source, destination, ticket_no) VALUES " . implode(", ", $values);

    if ($conn->query($sql_insert) === TRUE) {
        // Optionally, you can display a success message here if needed
    } else {
        // Optionally, you can handle the error here if needed
    }
}

// Display tickets with cancel buttons
if (!empty($tickets)) {
    echo "<h2>Your Tickets</h2>";
    echo "<table border='1'><tr><th>Ticket No</th><th>Action</th></tr>";
    foreach ($tickets as $ticket) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($ticket['ticket_no']) . "</td>";
        echo "<td><form method='POST' action='cancel_ticket.php'>
                <input type='hidden' name='ticket_no' value='" . htmlspecialchars($ticket['ticket_no']) . "'>
                <button type='submit'>Cancel</button>
              </form></td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Close connection
$conn->close();
?>