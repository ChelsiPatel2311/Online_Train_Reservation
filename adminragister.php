<?php
session_start();
ob_start();
include("connect.php"); // Include the database connection

// Initialize error messages
$errors = array(); // Use an array to store error messages

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form values
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Regular expressions for validation
    $usernamePattern = '/^[A-Za-z0-9_]{3,20}$/'; // Alphanumeric username with length between 3 and 20
    $passwordPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/'; // Password pattern

    // Validate the username
    if (!preg_match($usernamePattern, $username)) {
        $errors['username'] = "Username must be 3-20 characters long and can only contain letters, numbers, and underscores.";
    }

    // Validate the password
    if (!preg_match($passwordPattern, $password)) {
        $errors['password'] = "Password must be at least 8 characters long, contain at least one uppercase letter, one lowercase letter, one number, and one special character.";
    }

    // If there are no errors, proceed with registration
    if (empty($errors)) {
        // Hash the password for security (using md5 for compatibility)
        $hashed_password = md5($password);

        // Prepare the SQL query
        $query = "INSERT INTO admin (username, password) VALUES ('$username', '$hashed_password')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            $_SESSION['success'] = "Registration successful!";
           header("Location: adminlogin.php"); // Redirect to a success page
            exit();
        } else {
            echo "<h1>Error inserting record: " . mysqli_error($conn) . "</h1>";
        }
    }
}

// Close the connection
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 300px;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .error {
            color: red;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Register</h2>
        <form method="post" action="">
            <label for="username">Username:</label>
            <input type="text" name="username" required>
            <span class="error"><?php echo isset($errors['username']) ? $errors['username'] : ''; ?></span>

            <label for="password">Password:</label>
            <input type="password" name="password" required>
            <span class="error"><?php echo isset($errors['password']) ? $errors['password'] : ''; ?></span>

            <input type="submit" name="register" value="Register">
        </form>
        <p align="center">Already have an account? <a href="adminlogin.php">Login here</a>.</p>
    </div>
</body>
</html>