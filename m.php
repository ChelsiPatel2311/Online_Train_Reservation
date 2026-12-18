<?php
session_start();

// Check if the user is logged in by checking if the email session variable is set
// Uncomment the following lines if you want to enforce login
// if (!isset($_SESSION['email'])) {
//     header("Location: login.php");
//     exit();
// }

// Connection to the MySQL database using MySQLi (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve train details from the query parameters
$train_number = isset($_GET['train_number']) ? $_GET['train_number'] : '';
$train_name = isset($_GET['train_name']) ? $_GET['train_name'] : '';
$departure_time = isset($_GET['departure_time']) ? $_GET['departure_time'] : '';
$arrival_time = isset($_GET['arrival_time']) ? $_GET['arrival_time'] : '';

// Retrieve source and destination from session
$source = isset($_SESSION['source']) ? $_SESSION['source'] : '';
$destination = isset($_SESSION['destination']) ? $_SESSION['destination'] : '';

// Prepare the SQL statement to insert ticket data
$stmt = $conn->prepare("INSERT INTO ticket (train_number, train_name, source, destination, departure_time, arrival_time) VALUES (?, ?, ?, ?, ?, ?)");

// Check if the statement was prepared successfully
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind parameters
$stmt->bind_param("ssssss", $train_number, $train_name, $source, $destination, $departure_time, $arrival_time);

// Execute the prepared statement
if ($stmt->execute()) {
    $_SESSION['message'] = "Ticket booked successfully!";
} else {
    $_SESSION['message'] = "Error booking ticket: " . $stmt->error;
}

// Close the statement and connection
$stmt->close();
$conn->close();

// Redirect back to the available trains page or wherever you want
header("Location: harvi.php"); // Change this to your available trains page
exit();
?>