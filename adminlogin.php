<?php
session_start();
ob_start();
session_start();
ob_start();

// Redirect if already logged in
if (isset($_SESSION['username'])) {
    header("Location: adminlogin.php");
    exit();
}
include("connect.php"); // Ensure this file contains the database connection logic

// Initialize error messages
$errors = array(); // Use old array syntax

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form values
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Regular expressions for validation
    $usernamePattern = '/^[a-zA-Z0-9_]{1,20}$/'; // Basic username pattern (3-20 characters)

    // Validate the username
    if (!preg_match($usernamePattern, $username)) {
        $errors['username'] = "Please enter a valid username (3-20 characters).";
    }

    // If there are no errors, proceed with login
    if (empty($errors)) {
        // Prepare the SQL query to check for the user
        $q = "SELECT * FROM admin WHERE username = '$username' AND password = '$password' LIMIT 1"; // Direct comparison (not recommended)
        $result = mysqli_query($conn, $q);

        if ($result) {
            if (mysqli_num_rows($result) > 0) {
                $user = mysqli_fetch_assoc($result);
                // Password is correct, set session variables
                $_SESSION['user_id'] = $user['id']; // Assuming you have an 'id' column
                $_SESSION['success'] = "Login successful!";
                // Redirect to home page
                header("Location: adminheader1.php");
                exit();
            } else {
                $errors['login'] = "Invalid username or password.";
            }
        } else {
            $errors['login'] = "Error querying the database: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
       body {
    background-color: #ffcccb; /* Light pink background */
    margin: 20px;
    font-family: 'Arial', sans-serif;
}

table {
    background: linear-gradient(to bottom, #e6a1e1, #ffffff); /* Softer gradient */
    margin: 40px auto;
    border-collapse: collapse;
    border: 5px solid #ddd; /* Thinner border */
    border-radius: 8px; /* Rounded corners */
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
}

form {
    text-align: center;
}

h1 {
    font-size: 28px; /* Larger title */
    margin-bottom: 20px;
    color: #4a4a4a; /* Darker color for contrast */
}

tr, th {
    height: 50px; /* Taller rows */
}

td {
    padding: 12px; /* More padding for cells */
    text-align: left; /* Left-align text */
}

input[type="text"], input[type="password"] {
    width: 220px; /* Slightly wider */
    height: 35px; /* Taller input fields */
    padding: 8px; /* Reduced padding */
    border: 2px solid #ccc; /* Thinner border */
    border-radius: 4px; /* Rounded edges */
    transition: border-color 0.3s; /* Smooth border transition */
}

input[type="text"]:focus, input[type="password"]:focus {
    border-color: #4CAF50; /* Green border on focus */
}

input[type="submit"] {
    width: 120px; /* Wider submit button */
    height: 35px; /* Taller button */
    background-color: #5cb85c; /* Brighter green */
    color: #fff;
    padding: 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin: 20px;
    transition: background-color 0.3s; /* Smooth background transition */
}

input[type="submit"]:hover {
    background-color: #4cae4c; /* Darker green on hover */
}

caption {
    font-size: 26px; /* Slightly larger caption */
    background: linear-gradient(to right, #87CEEB, #6495ED, #800080);
    padding: 10px; /* Add padding for better spacing */
    color: #fff; /* White text */
    border-radius: 5px; /* Rounded corners */
}

.error {
    color: #dc3545; /* Bootstrap danger color for errors */
    font-size: 14px; /* Slightly larger font for better readability */
}

    </style>
</head>
<body>

<form method="post" action="">
    <table border=10 align="center" height="300" width="400">
        <caption>LOGIN FORM</caption>
        <tr>
            <td><b><label>Username:</label></b></td>
            <td><input type="text" name="username" required></td>
        </tr>
        <tr>
            <td><b><label>Password:</label></b></td>
            <td><input type="password" name="password" required></td>
        </tr>
        <tr>
            <td></td>
            <td><button type="submit" name="login">Login</button></td>
        </tr>
    </table>
</form>

<p align="center">Don't have an account? <a href="adminragister.php">Register here</a>.</p>

<!-- Display error messages -->
<div style="text-align: center;">
    <?php
    foreach ($errors as $error) {
        echo "<p class='error'>$error</p>";
    }
    ?>
</div>

</body>
</html>
