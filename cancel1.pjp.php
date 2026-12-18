<?php
// Database connection parameters (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle ticket cancellation
if (isset($_POST['cancellation_id'])) {
    $cancellation_id = $_POST['cancellation_id'];

    // Delete the cancellation record
    $sql = "DELETE FROM cancellation WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $cancellation_id);

    if ($stmt->execute()) {
        echo "<script>alert('Ticket cancelled successfully.');</script>";
    } else {
        echo "<script>alert('Error cancelling ticket: " . $conn->error . "');</script>";
    }

    $stmt->close();
}

// Fetch cancellation records
$sql = "SELECT 
            c.id AS cancellation_id,
            p.name AS passenger_name,
            t.ticket_no AS ticket_number,
            c.cancellation_date
        FROM 
            cancellation c
        JOIN 
            passenger p ON c.passenger_id = p.id
        JOIN 
            ticket1 t ON c.ticket_id = t.id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Ticket</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Cancel Ticket</h1>
    <table>
        <tr>
            <th>Cancellation ID</th>
            <th>Passenger Name</th>
            <th>Ticket Number</th>
            <th>Cancellation Date</th>
            <th>Action</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['cancellation_id']}</td>
                        <td>{$row['passenger_name']}</td>
                        <td>{$row['ticket_number']}</td>
                        <td>{$row['cancellation_date']}</td>
                        <td>
                            <form method='POST' action=''>
                                <input type='hidden' name='cancellation_id' value='{$row['cancellation_id']}'>
                                <input type='submit' value='Cancel Ticket'>
                            </form>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No records found</td></tr>";
        }
        ?>
    </table>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>