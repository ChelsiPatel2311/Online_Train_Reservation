<?php
// Start the session
session_start();
ob_start();

// Database configuration (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";

// Connect to database 
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection 
if ($conn->connect_error) {     
    die("Connection failed: " . $conn->connect_error); 
}

// Handle form submission for the "Continue" button
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['continue'])) {
    if (isset($_SESSION['passengers']) && !empty($_SESSION['passengers'])) {
        foreach ($_SESSION['passengers'] as $passenger) {
            // Prepare and bind for ticket1 table
            $ticket_stmt = $conn->prepare("INSERT INTO ticket1 (passenger_id, name, age, gender) VALUES (?, ?, ?, ?)");
            
            // Check if prepare() was successful
            if ($ticket_stmt === false) {
                die("Prepare failed: " . htmlspecialchars($conn->error));
            }
            
            // Bind parameters (no contact field)
            $ticket_stmt->bind_param("ssis", $passenger['no'], $passenger['name'], $passenger['age'], $passenger['gender']);
            
            // Execute the statement
            if (!$ticket_stmt->execute()) {
                echo "Error adding ticket for " . htmlspecialchars($passenger['name']) . ": " . $ticket_stmt->error . "<br>";
            }
            
            // Close the ticket statement
            $ticket_stmt->close();
        }
        echo "<div class='success-message'>All tickets added successfully!</div>";
        header("Location: payment2.php");
        include("pnrstatus.php");
        exit();
    } else {
        echo "<div class='error-message'>No passengers found in the session.</div>";
    }
}

// Close database connection 
$conn->close(); 
?>
