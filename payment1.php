<?php
// Connection to the MySQL database (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";
$con = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

session_start();
//$id = $_SESSION['id'];

// Debugging: Check if booking_id is provided in the URL
if (!isset($_GET['booking_id']) || empty($_GET['booking_id'])) {
    echo "No booking provided";
    exit; // Stop the script if no booking_id is passed
}

$booking_id = $_GET['booking_id'];

// Fetch booking details based on the booking_id
$sql = "SELECT name, email, total_price FROM booking WHERE booking_id='" . $booking_id . "'";
$r = mysqli_query($con, $sql);

// Check if the booking exists
if (mysqli_num_rows($r) == 0) {
    echo "Invalid booking ID.";
    exit;
}

$ans = mysqli_fetch_array($r);

$name = $ans['name'];
$email = $ans['email'];
$amount = $ans['total_price'];

// Check if the form is submitted
if (isset($_POST['submit'])) {
    // Retrieve form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];

    // Initialize variables for payment method-specific fields
    $card_number = $exp_date = $cvv = "";
    $upi_id = "";
    $bank_name = $transaction_id = "";

    // Process payment method-specific fields
    if ($payment_method == "Credit Card" || $payment_method == "Debit Card") {
        $card_number = $_POST['card_number'];
        $exp_date = $_POST['exp_date'];
        $cvv = $_POST['cvv'];
    } elseif ($payment_method == "UPI") {
        $upi_id = $_POST['upi_id'];
    } elseif ($payment_method == "Net Banking") {
        $bank_name = $_POST['bank_name'];
        $transaction_id = $_POST['transaction_id'];
    }

    // Insert the data into the 'payments' table (including the booking_id)
    $query = "INSERT INTO payments (id, booking_id, name, email, amount, pay_method, card_number, exp_date, cvv, upi_id, bank_name, transaction_id, status)
              VALUES ('$id', '$booking_id', '$name', '$email', '$amount', '$payment_method', '$card_number', '$exp_date', '$cvv', '$upi_id', '$bank_name', '$transaction_id', 'pending')";

    // Execute the query and check for errors
    if (mysqli_query($con, $query)) {
        // Get the payment_id for the inserted payment record
        $payment_id = mysqli_insert_id($con);

        // Redirect to payment history page after payment
        header("Location: payment_history.php?payment_id=" . $payment_id);
        exit; // Make sure to exit after the redirect
    } else {
        echo "<h1>Error: " . mysqli_error($con) . "</h1>";
    }
}
?>

<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function showPaymentDetails() {
        var paymentMethod = document.getElementById("payment_method").value;

        var creditCardDetails = document.getElementById("credit_card_details");
        var upiDetails = document.getElementById("upi_details");
        var netBankingDetails = document.getElementById("net_banking_details");
        var container = document.querySelector(".payment-container");

        // Reset styles
        container.classList.remove("credit-card-mode", "upi-mode", "net-banking-mode");
        creditCardDetails.style.display = "none";
        upiDetails.style.display = "none";
        netBankingDetails.style.display = "none";

        if (paymentMethod == "Credit Card" || paymentMethod == "Debit Card") {
            container.classList.add("credit-card-mode");
            creditCardDetails.style.display = "block";
        } else if (paymentMethod == "UPI") {
            container.classList.add("upi-mode");
            upiDetails.style.display = "block";
        } else if (paymentMethod == "Net Banking") {
            container.classList.add("net-banking-mode");
            netBankingDetails.style.display = "block";
        }
    }

    document.getElementById("payment_method").addEventListener('change', showPaymentDetails);
});
</script>

<body>
    <div class="payment-container">
        <h2>Payment Form</h2>
        <form action="payment-3.php?booking_id=<?php echo $booking_id; ?>" method="POST">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" required value="<?php echo $name; ?>">
            
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required value="<?php echo $email; ?>">
            
            <label for="amount">Amount</label>
            <input type="number" id="amount" name="amount" required value="<?php echo $amount; ?>">

            <label for="payment_method">Payment Method</label>
            <select name="payment_method" id="payment_method" required>
                <option value="Credit Card">Credit Card <i class="fas fa-credit-card" style="color:#007BFF;"></i></option>
                <option value="Debit Card">Debit Card <i class="fas fa-credit-card" style="color:#007BFF;"></i></option>
                <option value="Net Banking">Net Banking <i class="fas fa-university" style="color:#FF8C00;"></i></option>
                <option value="UPI">UPI <i class="fas fa-mobile-alt" style="color:#28a745;"></i></option>
            </select>

            <div id="credit_card_details" style="display:none;">
                <label for="card_number">Card Number</label>
                <input type="text" id="card_number" name="card_number" placeholder="Enter Card Number" >
                <label for="exp_date">Expiration Date (MM/YY)</label>
                <input type="text" id="exp_date" name="exp_date" placeholder="MM/YY">
                <label for="cvv">CVV</label>
                <input type="text" id="cvv" name="cvv" placeholder="CVV" >
            </div>

            <div id="upi_details" style="display:none;">
                <label for="upi_id">UPI ID</label>
                <input type="text" id="upi_id" name="upi_id" placeholder="Enter UPI ID" >
            </div>

            <div id="net_banking_details" style="display:none;">
                <label for="bank_name">Bank Name</label>
                <select id="bank_name" name="bank_name" >
                    <option value="Bank A">Bank A</option>
                    <option value="Bank B">Bank B</option>
                    <option value="Bank C">Bank C</option>
                </select>
                <label for="transaction_id">Transaction ID</label>
                <input type="text" id="transaction_id" name="transaction_id" placeholder="Enter Transaction ID" >
            </div>

            <button type="submit" name="submit">Proceed to Payment</button>
        </form>
    </div>
</body>
</html>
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
    margin-bottom: 20px;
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
    background-color: #007BFF;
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

.payment-container.upi-mode {
    background-color: #e7ffe7; /* Light green background for UPI */
}

.payment-container.net-banking-mode {
    background-color: #fff3e7; /* Light orange background for Net Banking */
}

/* Additional Payment Method Sections */
#credit_card_details, 
#upi_details, 
#net_banking_details {
    display: none;
    padding: 15px;
    border-radius: 5px;
    margin-top: 10px;
}

/* Credit Card Specific Fields */
#credit_card_details {
    background-color: #e7f4fe;
    border: 1px solid #cce1f9;
}

#credit_card_details input[type="text"],
#credit_card_details input[type="number"] {
    margin-bottom:   

