<?php
ob_start();
include("connect.php"); // Ensure this file contains the database connection logic

// Initialize error messages
$errors = array(); // Use old array syntax

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form values
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $mobileno = trim($_POST['mobileno']); // Ensure this matches the input name
    $password = trim($_POST['password']);

    // Regular expressions for validation
    $namePattern = '/^[A-Za-z\s]+$/'; // Only letters and spaces
    $emailPattern = '/^[^\s@]+@[^\s@]+\.[^\s@]+$/'; // Basic email pattern
    $addressPattern = '/^[A-Za-z0-9\s,.-]+$/'; // Basic address pattern
    $mobilenoPattern = '/^\d{10}$/'; // 10 digit mobile number
    $passwordPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/'; // Password pattern

    // Validate the name
    if (!preg_match($namePattern, $name)) {
        $errors['name'] = "Please enter a valid name (letters and spaces only).";
    }

    // Validate the email
    if (!preg_match($emailPattern, $email)) {
        $errors['email'] = "Please enter a valid email address.";
    }

    // Validate the address
    if (!preg_match($addressPattern, $address)) {
        $errors['address'] = "Please enter a valid address.";
    }

    // Validate the mobile number
    if (!preg_match($mobilenoPattern, $mobileno)) { // Use $mobileno here
        $errors['mobileno'] = "Please enter a valid mobile number (10 digits).";
    }

    // Validate the password
    if (!preg_match($passwordPattern, $password)) {
        $errors['password'] = "Password must be at least 8 characters long, contain at least one uppercase letter, one lowercase letter, one number, and one special character.";
    }

    // If there are no errors, proceed with registration (e.g., save to database)
    if (empty($errors)) {
        // Prepare the SQL query
        $q = "INSERT INTO register (name, email, address, mobileno, password) VALUES ('".$name."', '".$email."', '".$address."', '".$mobileno."', '".$password."')";;

        // Execute the query
        if (mysqli_query($conn, $q)) {
            $_SESSION['success'] = "Registration successful!";
            header("Location: login.php"); // Redirect to a success page
            exit();
        } else {
            echo "<h1>Error inserting record: " . mysqli_error($conn) . "</h1>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <script>
        function validateForm(event) {
            // Prevent form submission
            event.preventDefault();

            // Get form values
            var name = document.forms["registerForm"]["name"].value;
            var email = document.forms["registerForm"]["email"].value;
            var address = document.forms["registerForm"]["address"].value;
            var mobileno = document.forms["registerForm"]["mobileno"].value; // Ensure this matches the input name
            var password = document.forms["registerForm"]["password"].value;

            // Regular expressions for validation
            var namePattern = /^[A-Za-z\s]+$/; // Only letters and spaces
            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // Basic email pattern
            var addressPattern = /^[A-Za-z0-9\s,.-]+$/; // Basic address pattern
            var mobilenoPattern = /^\d{10}$/; // 10 digit mobile number
            var passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/; // Password pattern

            // Clear previous error messages
            document.getElementById("nameError").textContent = "";
            document.getElementById("emailError").textContent = "";
            document.getElementById("addressError").textContent = "";
            document.getElementById("mobilenoError").textContent = ""; // Ensure this matches the PHP variable
            document.getElementById("passwordError").textContent = "";

            // Validate the name
            if (!namePattern.test(name)) {
                document.getElementById("nameError").textContent = "Please enter a valid name (letters and spaces only).";
                return false;
            }

            // Validate the email
            if (!emailPattern.test(email)) {
                document.getElementById("emailError").textContent = "Please enter a valid email address.";
                return false;
            }

            // Validate the address
            if (!addressPattern.test(address)) {
                document.getElementById("addressError").textContent = "Please enter a valid address.";
                return false;
            }

            // Validate the mobile number
            if (!mobilenoPattern.test(mobileno)) { // Use mobileno here
                document.getElementById("mobilenoError").textContent = "Please enter a valid mobile number (10 digits).";
                return false;
            }

            // Validate the password
            if (!passwordPattern.test(password)) {
                document.getElementById("passwordError").textContent = "Password must be at least 8 characters long, contain at least one uppercase letter, one lowercase letter, one number, and one special character.";
                return false;
            }

            // If all validations pass, submit the form
            document.forms["registerForm"].submit();
        }
    </script>
    <style>
        body {
            background-image: url(5.jpg);
            background-size: 1700px 1000px;
            margin: 10px;
        }
        table {
            background-image: url(b.jpg);
            margin: 40px auto;
            border-collapse: collapse;
            border: 10px solid #ddd;
        }

        form {
            text-align: center;
        }

        h1 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        tr, th {
            height: 40px;
        }

        td {
            padding: 10px;
        }

        input[type="text"], input[type="password"] {
            width: 200px;
            height: 30px;
            padding: 10px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            width: 100px;
            height: 30px;
            background-color: #4CAF50;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 30px;
        }

        input[type="submit"]:hover {
            background-color: #3e8e41;
        }

        caption {
            font-size: 24px;
            background: linear-gradient(to right, #87CEEB, #6495ED, #800080);
        }

        .error {
            color: red;
            font-size: 12px;
        }
    </style>
</head>
<body>

<form name="registerForm" method="post" action="" onsubmit="validateForm(event)">
    <table border=10 align="center" height="300" width="400">
        <caption>REGISTER</caption>
        <tr>
            <td><b><label>Name:</label></b></td>
            <td><input type="text" name="name" required></td>
        </tr>
        <tr>
            <td><b><label>E-mail:</label></b></td>
            <td><input type="text" name="email" required></td>
        </tr>
        <tr>
            <td><b><label>Address:</label></b></td>
            <td><input type="text" name="address" required></td>
        </tr>
        <tr>
            <td><b><label>Mobile no:</label></b></td>
            <td><input type="text" name="mobileno" required></td> <!-- Ensure this matches the PHP variable -->
        </tr>
        <tr>
            <td><b><label>Password:</label></b></td>
            <td><input type="password" name="password" required></td>
        </tr>
        <tr>
            <td></td>
            <td><button type="submit" name="insert">Register</button></td>
        </tr>
    </table>
</form>

<p align="center">Already have an account? <a href="login.php">Log in here</a>.</p>

<!-- Display error messages -->
<div style="text-align: center;">
    <p id="nameError" class="error"></p>
    <p id="emailError" class="error"></p>
    <p id="addressError" class="error"></p>
    <p id="mobilenoError" class="error"></p> <!-- Ensure this matches the PHP variable -->
    <p id="passwordError" class="error"></p>
    <?php
    foreach ($errors as $error) {
        echo "<p class='error'>$error</p>";
    }
    ?>
</div>

</body>
</html>