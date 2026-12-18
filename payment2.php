<?php
// Start output buffering
ob_start();
session_start();
//include("f.php");



// If the user is logged in, you can include the header
//nclude("header1.html");

// Connection to the MySQL database using MySQLi (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";
$con = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';
$payment_id = '';

// Check if the form is submitted
if (isset($_POST['submit'])) {
    // Retrieve form data
    $customerid = $_POST['customerid'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];

    // Initialize variables for payment method-specific fields
    $card_number = $exp_date = $cvv = "";

    // Process payment method-specific fields
    if ($payment_method == "Credit Card" || $payment_method == "Debit Card") {
        $card_number = $_POST['card_number'];
        $exp_date = $_POST['exp_date'];
        $cvv = $_POST['cvv'];
    }

    // Insert the data into the 'payments' table
    $query = "INSERT INTO payments (customerid, username, email, amount, pay_method, card_number, exp_date, cvv, status)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    // Prepare the statement
    $stmt = $con->prepare($query);
    if (!$stmt) {
        die("Prepare failed: " . $con->error);
    }

    // Bind parameters (now including 'pending' as a variable)
    $status = 'pending'; // Define the status variable
    $stmt->bind_param("sssssssss", $customerid, $username, $email, $amount, $payment_method, $card_number, $exp_date, $cvv, $status);

    // Execute the query and check for errors
    if ($stmt->execute()) {
        // Get the payment_id for the inserted payment record (auto-incremented value)
        $payment_id = $stmt->insert_id;

        // Redirect to payment history page after payment
        header("Location: recipt1.php?payment_id=" . $payment_id);
        exit; // Make sure to exit after the redirect
    } else {
        echo "<h1>Error: " . $stmt->error . "</h1>";
    }
} else {
    // If the form is not submitted, we can retrieve the latest payment_id (just for display, as it is auto-generated)
    $query = "SELECT MAX(payment_id) AS last_payment_id FROM payments"; // Corrected table name
    $result = $con->query($query);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $payment_id = $row['last_payment_id'] + 1; // Display the next auto-increment value
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Form</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        /* Basic Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            
        }

        /* Body Styling */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f7fc;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin-top: 10%;
            margin-bottom: 0px;

        }

        /* Container Styling */
        .payment-container {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
            box-sizing: border-box;
        }

        /* Heading Styling */
        h2 {
            text-align: center;
            margin-bottom: 0px;
            font-size: 24px;
            color: #333;
        }

        /* Form Styling */
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        /* Label Styling */
        label {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }

        /* Input Field Styling */
        input[type="text"],
        input[type="email"],
        input[type="number"],
        select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            color: #333;
            outline: none;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="number"]:focus,
        select:focus {
            border-color: #007BFF;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        }

        /* Button Styling */
        button {
            padding: 10px;
            background-color: #a404ee;
            color: #fff;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        /* Dynamic Payment Method Styles */
        .payment-container.credit-card-mode {
            background-color: #e7f4fe; /* Light blue background for credit/debit card */
        }

        /* Additional Payment Method Sections */
        #credit_card_details {
            display: none;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
            background-color: #e7f4fe;
            border: 1px solid #cce1f9;
        }

        #credit_card_details input[type="text"],
        #credit_card_details input[type="number"] {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="payment-container">
    <h2>Payment Form</h2>
    <form action="" method="POST">
        <!-- Display payment_id (auto-incremented value) -->
        <label for="payment_id">Payment ID</label>
        <input type="text" id="payment_id" name="payment_id" value="<?php echo $payment_id; ?>" required>

        <!-- Display Customer ID from Session -->
        <label for="customerid">Customer ID</label>
        <input type="text" id="customerid" name="customerid" value="<?php echo $customerid; ?>" required>

        <!-- Display Username from Session -->
        <label for="username">Full Name</label>
        <input type="text" id="username" name="username" value="<?php echo $username; ?>" required>

        <!-- Display Email from Session -->
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo $email; ?>" required>

        <!-- The rest of the form remains the same -->
        <label for="amount">Amount</label>
        <input type="number" id="amount" name="amount" required>

        <label for="payment_method">Payment Method</label>
        <select name="payment_method" id="payment_method" required>
            <option value="Credit Card">Credit Card <i class="fas fa-credit-card" style="color:#007BFF;"></i></option>
            <option value="Debit Card">Debit Card <i class="fas fa-credit-card" style="color:#007BFF;"></i></option>
        </select>

        <div id="credit_card_details" style="display:none;">
            <label for="card_number">Card Number</label>
            <input type="text" id="card_number" name="card_number" placeholder="Enter Card Number">
            <label for="exp_date">Expiration Date (MM/YY)</label>
            <input type="text" id="exp_date" name="exp_date" placeholder="MM/YY"><br><br>
            <label for="cvv">CVV</label>
            <input type="text" id="cvv" name="cvv" placeholder="CVV">
        </div>

        <button type="submit" name="submit">Proceed to Payment</button>
    </form>
</div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function showPaymentDetails() {
                var paymentMethod = document.getElementById("payment_method").value;

                var creditCardDetails = document.getElementById("credit_card_details");
                var container = document.querySelector(".payment-container");

                // Reset styles
                container.classList.remove("credit-card-mode");
                creditCardDetails.style.display = "none";

                if (paymentMethod == "Credit Card" || paymentMethod == "Debit Card") {
                    container.classList.add("credit-card-mode");
                    creditCardDetails.style.display = "block";
                }
            }

            document.getElementById("payment_method").addEventListener('change', showPaymentDetails);
        });
    </script>
</body>
</html>