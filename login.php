<?php
session_start();
ob_start();
include("connect.php"); // Ensure this file contains the database connection logic

// Initialize error messages
$errors = array(); // Use old array syntax

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form values
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Regular expressions for validation
    $emailPattern = '/^[^\s@]+@[^\s@]+\.[^\s@]+$/'; // Basic email pattern

    // Validate the email
    if (!preg_match($emailPattern, $email)) {
        $errors['email'] = "Please enter a valid email address.";
    }

    // If there are no errors, proceed with login
    if (empty($errors)) {
        // Prepare the SQL query to check for the user
        $q = "SELECT * FROM register WHERE email = '$email' AND password = '$password' LIMIT 1"; // Direct comparison (not recommended)
        $result = mysqli_query($conn, $q);

        if ($result) {
            if (mysqli_num_rows($result) > 0) {
                $user = mysqli_fetch_assoc($result);
                // Password is correct, set session variables
                $_SESSION['user_id'] = $user['id']; // Assuming you have an 'id' column
                $_SESSION['success'] = "Login successful!";
                // Redirect to home page
                header("Location: booking.php");
                exit();
            } else {
                $errors['login'] = "Invalid email or password.";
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
       
           
            body{
  text-align: center;
  margin: 0;
  padding: 0;
  font-family: Roboto;
  background-repeat: no-repeat;
  background-size: cover;
  background: linear-gradient(to top,rgb(185, 39, 180),rgb(83, 214, 240));
  height: 100vh;
  overflow: hidden;
}

.center{
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 40vw;
  background: white;
  border-radius: 20px;
}

.center h1{
  text-align: center;
  padding: 0 0 20px 0;
  border-bottom: 1px solid rgb(19, 19, 19);
}

.center form{
  padding: 0 40px;
  box-sizing: border-box;
}

form .txt_field{
  position: relative;
  border-bottom:3px solid #2a2929;
  margin: 25px 0;
}

.txt_field input{
  width: 100%;
  padding: 0 10px;
  height: 40px;
  font-size: 16px;
  border: none;
  background: none;
  outline: none;
}

.txt_field label{
  position: absolute;
  top: 50%;
  left: 5px;
  color: #908d8d;
  transform: translateY(-50%);
  font-size: 16px;
  pointer-events: none;
}

.txt_field span::before{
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
.txt_field input:valid ~ label{
  top: -5px;
  color: #2691d9;
}

.txt_field input:focus ~ span::before,
.txt_field input:Valid ~ span::before{
  width: 100%;
}

.pass{
  margin: -5px 0 20px 5px;
  color: #a6a6a6;
  cursor: pointer;
}

.pass:hover{
  text-decoration: underline;
}

input[type="Submit"]{
  width: 100%;
  height: 50px;
  border: 1px solid;
  border-radius: 25px;
  font-size: 18px;
  font-weight: 700;
  cursor: pointer;

}

input[type="Submit"]:hover{
  background: #2691d9;
  color: #e9f4fb;
  transition: .5s;
}

.signup_link{
  margin: 30px 0;
  text-align: center;
  font-size: 16px;
  color: #666666;
}

.signup_link a{
  color: #ea0d0d;
  text-decoration: none;
}

.signup_link a:hover{
  text-decoration: underline;
}

.HomeAbout{
  width: 100vw;
  height: 25vh;
}
    </style>
</head>




<!-- Display error messages -->
<div style="text-align: center;">
    <?php
    foreach ($errors as $error) {
        echo "<p class='error'>$error</p>";
    }
    ?>
</div>





<!DOCTYPE html>
<html lang="en">
  <head>
    <title>LOGIN PAGE </title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width" />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    
    <div class="container">
      <div class="center">
          <h1>Login</h1>
          <form action="" method="POST">
              <div class="txt_field">
                  <input type="text" name="email" required>
                  <span></span>
                  <label>Email id</label>
              </div>
              <div class="txt_field">
                  <input type="password" name="password" required>
                  <span></span>
                  <label>Password</label>
              </div>
              
              <input name="login" type="Submit" value="Login">
              <p align="center">Don't have an account? <a href="register1.php">Register here</a>.</p>
              </div>
          </form>
      </div>
    </div>
  </body>
</html>