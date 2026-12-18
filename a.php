<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Trains</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
        }

        .navbar {
            position: fixed;
            height: 80px;
            width: 100%;
            background: gray;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 1000;
        }

        .navbar h3 {
            margin-right: auto;
            color: white;
        }

        .navbar ul {
            list-style: none;
            display: flex;
            align-items: center;
        }

        .navbar ul li {
            margin: 0 8px;
        }

        .navbar ul li a {
            text-decoration: none;
            color: white;
            font-size: 20px;
            padding: 6px 13px;
            transition: background 0.3s;
        }

        .navbar ul li a:hover {
            background: red;
            border-radius: 2px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            padding: 100px 20px 20px; /* Added top padding to avoid overlap with navbar */
            background: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
        }

        form {
            margin-bottom: 20px;
        }

        input[type="text"] {
            padding: 10px;
            margin: 5px;
            width: calc(50% - 22px);
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 10px 15px;
            background-color: #5cb85c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #4cae4c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<div class="navbar">
    <h3>Train Reservation System</h3>
    <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">About</a></li>
        <li><a href="#">Contact</a></li>
    </ul>
</div>

<div class="container">
    <h2>Search for Available Trains</h2>
    
    <form action="" method="post">
        <input type="text" name="from" placeholder="From" value="<?php echo isset($_POST['from']) ? htmlspecialchars($_POST['from']) : ''; ?>" required>
        <input type="text" name="to" placeholder="To" value="<?php echo isset($_POST['to']) ? htmlspecialchars($_POST['to']) : ''; ?>" required>
        <button type="submit">Search</button>
    </form>

    <?php
// Database connection parameters (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user input
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $src = ucwords(trim($_POST['from']));
    $dest = ucwords(trim($_POST['to']));

    // Prepare the SQL query without using train_no
    $sql = "SELECT 
                t.train_number,
                t.train_name,
                t.departure_time,
                t.arrival_time,
                t.duration,
                t.price
            FROM 
                trains t
            JOIN 
                station s ON t.source = s.source AND t.destination = s.destination
            WHERE 
                s.source = ? AND s.destination = ?";

    // Prepare and bind
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param("ss", $src, $dest);

    // Execute the statement
    $stmt->execute();

    // Bind the result variables
    $stmt->bind_result($train_number, $train_name, $departure_time, $arrival_time, $duration, $price);

    // Check if there are results
    if ($stmt->store_result() && $stmt->num_rows > 0) {
        echo '<table>';
        echo '<tr>
                <th>Train Number</th>
                <th>Train Name</th>
                <th>Departure Time</th>
                <th>Arrival Time</th>
                <th>Duration</th>
                <th>Price</th>
              </tr>';
        
        // Fetch data and display in table rows
        while ($stmt->fetch()) {
            echo '<tr>
                    <td>' . htmlspecialchars($train_number) . '</td>
                    <td>' . htmlspecialchars($train_name) . '</td>
                    <td>' . htmlspecialchars($departure_time) . '</td>
                    <td>' . htmlspecialchars($arrival_time) . '</td>
                    <td>' . htmlspecialchars($duration) . '</td>
                    <td>' . htmlspecialchars($price) . '</td>
                  </tr>';
        }
        echo '</table>';
    } else {
        echo "No trains found for the selected route.";
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>