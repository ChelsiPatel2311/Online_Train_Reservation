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
    <title>Registration Form</title>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="styles.css" />
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Roboto;
            background-repeat: no-repeat;
            background-size: cover;
            background: linear-gradient(120deg, #007bff, #d0314c);
            height: 100vh;
            overflow: hidden;
        }

        .center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 29vw;
            background: white;
            border-radius: 10px;
        }

        .center h1 {
            text-align: center;
            padding: 0 0 20px 0;
            border-bottom: 1px solid silver;
        }

        .center form {
            padding: 0 40px;
            box-sizing: border-box;
        }

        form .txt_field {
            position: relative;
            border-bottom: 2px solid #adadad;
            margin: 30px 0;
        }

        .txt_field input {
            width: 100%;
            padding: 0 5px;
            height: 40px;
            font-size: 16px;
            border: none;
            background: none;
            outline: none;
        }

        .txt_field label {
            position: absolute;
            top: 50%;
            left: 5px;
            color: #adadad;
            transform: translateY(-50%);
            font-size: 16px;
            pointer-events: none;
        }

        .txt_field span::before {
            content: '';
            position: absolute;
            top: 40px;
            left: 0;
            width: 0px;
            height: 2px;
            background: #2691d9;
            transition: .5s;
        }

        .txt_field input:focus ~ label,
        .txt_field input:valid ~ label {
            top: -5px;
            color: #2691d9;
        }

        .txt_field input:focus ~ span::before,
        .txt_field input:valid ~ span::before {
            width: 100%;
        }

        .pass {
            margin: -5px 0 20px 5px;
            color: #a6a6a6;
            cursor: pointer;
        }

        .pass:hover {
            text-decoration: underline;
        }

        input[type="Submit"] {
            width: 100%;
            height: 50px;
            border: 1px solid;
            border-radius: 25px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
        }

        input[type="Submit"]:hover {
            background: #2691d9;
            color: #e9f4fb;
            transition: .5s;
        }

        .signup_link {
            margin: 30px 0;
            text-align: center;
            font-size: 16px;
            color: #666666;
        }

        .signup_link a {
            color: #2691d9;
            text-decoration: none;
        }

        .signup_link a:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            font-size: 12px;
        }
    </style>
    <script>
        function validateForm(event) {
            event.preventDefault(); // Prevent form submission

            // Get form values
            var name = document.forms[0]["name"].value;
            var email = document.forms[0]["email"].value;
            var address = document.forms[0]["address"].value;
            var mobileno = document.forms[0]["mobileno"].value;
            var password = document.forms[0]["password"].value;

            // Regular expressions for validation
            var namePattern = /^[A-Za-z\s]+$/; // Only letters and spaces
            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // Basic email pattern
            var mobilenoPattern = /^\d{10}$/; // 10 digit mobile number
            var passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/; // Password pattern

            // Clear previous error messages
            document.getElementById("nameError").textContent = "";
            document.getElementById("emailError").textContent = "";
            document.getElementById("addressError").textContent = "";
            document.getElementById("mobilenoError").textContent = "";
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
            if (address.trim() === "") {
                document.getElementById("addressError").textContent = "Address cannot be empty.";
                return false;
            }

            // Validate the mobile number
            if (!mobilenoPattern.test(mobileno)) {
                document.getElementById("mobilenoError").textContent = "Please enter a valid mobile number (10 digits).";
                return false;
            }

            // Validate the password
            if (!passwordPattern.test(password)) {
                document.getElementById("passwordError").textContent = "Password must be at least 8 characters long, contain at least one uppercase letter, one lowercase letter, one number, and one special character.";
                return false;
            }

            // If all validations pass, submit the form
            document.forms[0].submit();
        }
    </script>
</head>
<body>
    <div class="container">
        <div class="center">
            <h1>Register</h1>
            <form method="POST" action="" onsubmit="validateForm(event)">
                <div class="txt_field">
                    <input type="text" name="name" required>
                    <span></span>
                    <label>Name</label>
                </div>
                <p id="nameError" class="error"></p> <!-- Error message for name -->

                <div class="txt_field">
                    <input type="email" name="email" required>
                    <span></span>
                    <label>Email</label>
                </div>
                <p id="emailError" class="error"></p> <!-- Error message for email -->

                <div class="txt_field">
                    <input type="text" name="address" required>
                    <span></span>
                    <label>Address</label>
                </div>
                <p id="addressError" class="error"></p> <!-- Error message for address -->

                <div class="txt_field">
                    <input type="text" name="mobileno" required>
                    <span></span>
                    <label>Mobile No</label>
                </div>
                <p id="mobilenoError" class="error"></p> <!-- Error message for mobile number -->

                <div class="txt_field">
                    <input type="password" name="password" required>
                    <span></span>
                    <label>Password</label>
                </div>
                <p id="passwordError" class="error"></p> <!-- Error message for password -->

                <input name="insert" type="submit" value="Sign Up">
                <div class="signup_link">
                    Have an Account? <a href="#">Login Here</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>