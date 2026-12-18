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
            
            // Bind parameters
            $ticket_stmt->bind_param("ssis", $passenger['no'], $passenger['name'], $passenger['age'], $passenger['gender']);
            
            // Execute the statement
            if (!$ticket_stmt->execute()) {
                echo "Error adding ticket for " . htmlspecialchars($passenger['name']) . ": " . $ticket_stmt->error . "<br>";
            }
            
            // Close the ticket statement
            $ticket_stmt->close();
        }
        echo "<div class='success-message'>All tickets added successfully!</div>";

        // Display last inserted tickets
        display_last_inserted_tickets($conn, count($_SESSION['passengers']));

        // Redirect to the payment page after displaying
        // header("Location: payment2.php"); // Uncomment if you want to redirect immediately
    } else {
        echo "<div class='error-message'>No passengers found in the session.</div>";
    }
}

// Function to display the last inserted tickets in ascending order
function display_last_inserted_tickets($conn, $count) {  
    $result = $conn->query("SELECT ticket_no, passenger_id, name, age, gender FROM ticket1 ORDER BY ticket_no DESC LIMIT $count");  

    if ($result && $result->num_rows > 0) {
        // Store the results in an array using the older syntax
        $tickets = array();
        while ($row = $result->fetch_assoc()) {
            $tickets[] = $row;
        }

        // Reverse the array to display in ascending order
        $tickets = array_reverse($tickets);

        echo "<h2>Last Inserted Tickets:</h2>";  
        echo "<table class='passenger-table'>  
                <tr>  
                    <th>Ticket No</th>  
                    <th>Passenger ID</th>  
                    <th>Name</th>  
                    <th>Age</th>  
                    <th>Gender</th>  
                </tr>";  

        foreach ($tickets as $row1) {  
            echo "<tr>  
                    <td>" . htmlspecialchars($row1['ticket_no']) . "</td>  
                    <td>" . htmlspecialchars($row1['passenger_id']) . "</td>  
                    <td>" . htmlspecialchars($row1['name']) . "</td>  
                    <td>" . htmlspecialchars($row1['age']) . "</td>  
                    <td>" . htmlspecialchars($row1['gender']) . "</td>  
                </tr>";  
        }  
        echo "</table>";  
    } else {  
        echo "<h2>No Tickets Found</h2>";  
    }  
}


// Close database connection 
$conn->close(); 
?>
