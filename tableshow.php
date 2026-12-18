<?php
session_start();


// Connection to the MySQL database using MySQLi (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve session data
$source = isset($_SESSION['source']) ? $_SESSION['source'] : '';
$destination = isset($_SESSION['destination']) ? $_SESSION['destination'] : '';

// Check if the form is submitted to modify the search
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Update session data based on form input
    $new_source = $_POST['from'];
    $new_destination = $_POST['to'];

    // Check if values have changed
    if ($new_source !== $source || $new_destination !== $destination) {
        // Update session variables
        $_SESSION['source'] = $new_source;
        $_SESSION['destination'] = $new_destination;

        // First, get the station_id using a separate query
        $id_query = $conn->prepare("SELECT station_id FROM station WHERE source = ? AND destination = ? ORDER BY station_id DESC ");
        $id_query->bind_param("ss", $source, $destination);
        $id_query->execute();
        $id_query->bind_result($station_id);
        $id_query->fetch();
        $id_query->close();

        // If a station_id was found, proceed with the update
        if ($station_id) {
            $update_stmt = $conn->prepare("UPDATE station SET source = ?, destination = ? WHERE station_id = ?");
            if ($update_stmt) {
                // Bind parameters: the last parameter is the station_id
                $update_stmt->bind_param("ssi", $new_source, $new_destination, $station_id);
                
                // Execute the update query
                if ($update_stmt->execute()) {
                    $_SESSION['message'] = "Station updated successfully.";
                } else {
                    $_SESSION['message'] = "Error updating station: " . $update_stmt->error;
                }
                $update_stmt->close();
            } else {
                $_SESSION['message'] = "Prepare failed: " . $conn->error;
            }
        } else {
            $_SESSION['message'] = "No station found to update.";
        }
    } else {
        $_SESSION['message'] = "No changes detected. Please modify the values.";
    }

    // Redirect to the same page to refresh the results
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Prepare the SQL statement to prevent SQL injection
$stmt = $conn->prepare("
    SELECT 
        t.train_number, 
        t.train_name, 
        t.arrival_time, 
        t.departure_time, 
        t.duration, 
        t.price
    FROM 
        trains t
    WHERE 
        t.source = ? AND t.destination = ?
");

// Check if the statement was prepared successfully
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind parameters
$stmt->bind_param("ss", $source, $destination); 
$stmt->execute(); // Execute the prepared statement

// Bind the result variables
$stmt->bind_result($train_number, $train_name, $arrival_time, $departure_time, $duration, $price);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Trains</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        button {
            padding: 5px 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        .container {
            margin: 20px 0;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Search for Available Trains</h2>
    
    <form action="" method="post">
        <input type="text" name="from" placeholder="From" value="<?php echo htmlspecialchars($source); ?>" required>
        <input type="text" name="to" placeholder="To" value="<?php echo htmlspecialchars($destination); ?>" required>
        <button type="submit">Modify</button>
    </form>
</div>

<div>
    <h2>Available Trains from <?php echo htmlspecialchars($source); ?> to <?php echo htmlspecialchars($destination); ?></h2>
    
    <?php if ($stmt->execute()): ?>
        <table>
            <tr>
                <th>Train Number</th>
                <th>Train Name</th>
                <th>Departure Time</th>
                <th>Arrival Time</th>
                <th>Duration</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
            <?php while ($stmt->fetch()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($train_number); ?></td>
                    <td><?php echo htmlspecialchars($train_name); ?></td>
                    <td><?php echo htmlspecialchars($departure_time); ?></td>
                    <td><?php echo htmlspecialchars($arrival_time); ?></td>
                    <td><?php echo htmlspecialchars($duration); ?></td>
                    <td><?php echo htmlspecialchars($price); ?></td>
                    <td>
                    <button type='button' name="click" onclick='location.href="m.php?train_number=<?php echo urlencode($train_number); ?>&train_name=<?php echo urlencode($train_name); ?>&departure_time=<?php echo urlencode($departure_time); ?>&arrival_time=<?php echo urlencode($arrival_time); ?>&duration=<?php echo urlencode($duration); ?>&price=<?php echo urlencode($price); ?>"'>Add</button>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No trains available for the selected route.</p>
    <?php endif; ?>
</div>

<?php
// Display any session message
if (isset($_SESSION['message'])) {
    echo "<div>" . htmlspecialchars($_SESSION['message']) . "</div>";
    unset($_SESSION['message']); // Clear the message after displaying
}
?>

</body>
</html>

<?php
$stmt->close(); // Close the statement
$conn->close(); // Close the database connection
?>
