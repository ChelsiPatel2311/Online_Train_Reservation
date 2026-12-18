<?php
// Database connection parameters (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ticket_no = intval($_POST['ticket_no']);

    // Check if the ticket exists before canceling
    $checkTicketQuery = "SELECT passenger.id, passenger.status FROM ticket1 
                         JOIN passenger ON ticket1.passenger_id = passenger.id 
                         WHERE ticket_no = ?";
    $stmt = $conn->prepare($checkTicketQuery);
    
    if (!$stmt) {
        die("Preparation failed: " . $conn->error);
    }
    
    $stmt->bind_param("i", $ticket_no);
    $stmt->execute();
    
    // Bind the result variables
    $stmt->bind_result($passenger_id, $status);
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        // Fetch the passenger ID and status
        $stmt->fetch();
        
        // Insert into cancel table
        $insertCancelQuery = "INSERT INTO cancel (ticket_no, passenger_id, status) VALUES (?, ?, ?)";
        $insertStmt = $conn->prepare($insertCancelQuery);
        
        if (!$insertStmt) {
            die("Preparation failed: " . $conn->error);
        }
        
        $insertStmt->bind_param("iis", $ticket_no, $passenger_id, $status);
        
        if ($insertStmt->execute()) {
            // Update status in passenger table
            $updateStatusQuery = "UPDATE passenger SET status = 'Canceled' WHERE id = ?";
            $updateStmt = $conn->prepare($updateStatusQuery);
            $updateStmt->bind_param("i", $passenger_id);
            
            if ($updateStmt->execute()) {
                echo "Ticket canceled successfully. Passenger ID: $passenger_id, Status: Canceled.";
            } else {
                echo "Error updating status: " . $conn->error;
            }
            
            $updateStmt->close();
        } else {
            echo "Error canceling ticket: " . $conn->error;
        }
        
        $insertStmt->close();
    } else {
        echo "Ticket not found.";
    }

    $stmt->close();
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cancel Ticket</title>
</head>
<body>
    <form method="POST" action="">
        <label for="ticket_no">Enter Ticket Number to Cancel:</label>
        <input type="number" id="ticket_no" name="ticket_no" required>
        <input type="submit" value="Cancel Ticket">
    </form>
</body>
</html>
