<?php
session_start(); // Start the session
include("f.php");


// Database configuration (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";

// Connect to database 
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$ticket_no = '';
$result = array();

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ticket_no = $_POST['ticket_no'];

    // Prepare and execute the SQL query
    $stmt = $conn->prepare("SELECT train_number, train_name, status, date, source, destination, ticket_no FROM pnr WHERE ticket_no = ?");
    $stmt->bind_param("s", $ticket_no);
    $stmt->execute();
    $stmt->bind_result($train_number, $train_name, $status, $date, $source, $destination, $ticket_no);

    // Fetch the results
    while ($stmt->fetch()) {
        $result[] = array(
            'train_number' => $train_number,
            'train_name' => $train_name,
            'status' => $status,
            'date' => $date,
            'source' => $source,
            'destination' => $destination,
            'ticket_no' => $ticket_no
        );
    }
}

// Check for messages
$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PNR Status Search</title>
    <style>
body {
    font-family: 'Helvetica Neue', Arial, sans-serif;
    background-color: #eef2f5;
    margin: 0;
    padding: 0px;
}

h1 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 20px;
    font-size: 24px; /* Adjusted size */
}

form {
    margin-top:50px;
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    padding: 20px; /* Reduced padding */
    margin-bottom: 20px;
    display: flex;
    justify-content: center;
    flex-direction: column;
    max-width: 400px; /* Set a maximum width */
    margin-left: auto; /* Center form */
    margin-right: auto; /* Center form */
}

label {
    margin-bottom: 5px;
    font-weight: bold;
    color: #34495e;
    font-size: 14px; /* Adjusted size */
}

input[type="text"] {
    padding: 10px; /* Adjusted padding */
    border: 1px solid #bdc3c7;
    border-radius: 5px;
    margin-bottom: 10px; /* Adjusted margin */
    width: 100%;
    transition: border-color 0.3s;
    font-size: 14px; /* Adjusted size */
}

input[type="text"]:focus {
    border-color: #3498db;
    outline: none;
}

button {
    background-color: #3498db;
    color: white;
    padding: 10px; /* Adjusted padding */
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s, transform 0.2s;
    font-size: 14px; /* Adjusted size */
}

button:hover {
    background-color: #2980b9;
    transform: translateY(-2px);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 10px; /* Adjusted padding */
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #ecf0f1;
    color: #2c3e50;
    font-size: 14px; /* Adjusted size */
}

tr:hover {
    background-color: #dfe6e9;
}

.cancel-button {
    background-color: #e74c3c;
    border: none;
    color: white;
    padding: 8px 12px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s, transform 0.2s;
    font-size: 12px; /* Adjusted size */
}

.cancel-button:hover {
    background-color: #c0392b;
    transform: translateY(-2px);
}

p {
    color: #e74c3c;
    text-align: center;
}

</style>
</head>
<body><br><br><br><br><br><br><br><br><br>
    <h1>PNR Status Search</h1>
    
    <?php if ($message): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="ticket_no">Enter Ticket Number:</label>
        <input type="text" id="ticket_no" name="ticket_no" required>
        <button type="submit">Search</button>
    </form>

    <?php if (!empty($result)): ?>
        <h2>Search Results</h2>
        <table>
            <tr>
                <th>Train Number</th>
                <th>Train Name</th>
                <th>Status</th>
                <th>Date</th>
                <th>Source</th>
                <th>Destination</th>
                <th>Action</th>
            </tr>
            <?php foreach ($result as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['train_number']); ?></td>
                    <td><?php echo htmlspecialchars($row['train_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td><?php echo htmlspecialchars($row['date']); ?></td>
                    <td><?php echo htmlspecialchars($row['source']); ?></td>
                    <td><?php echo htmlspecialchars($row['destination']); ?></td>
                    <td>
                        <form method="POST" action="cancel.php">
                            <input type="hidden" name="ticket_no" value="<?php echo htmlspecialchars($row['ticket_no']); ?>">
                            <button type="submit" class="cancel-button">Cancel</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No results found.</p>
    <?php endif; ?>

    <?php
    // Close the statement and connection
    if (isset($stmt)) {
        $stmt->close();
    }
    $conn->close();
    ?>
</body>
</html>
