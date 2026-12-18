<?php
session_start(); // Start the session

// Database configuration (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";

// Connect to database 
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if ticket_no is provided for cancellation
if (isset($_POST['ticket_no'])) {
    $ticket_no = $_POST['ticket_no'];

    // Get passenger ID based on ticket number
    $passenger_result = $conn->query("SELECT passenger_id FROM ticket1 WHERE ticket_no='$ticket_no'");

    if ($passenger_result && $row = $passenger_result->fetch_assoc()) {
        $id = $row['passenger_id'];

        // Update passenger status
        $sql = "
        UPDATE passenger 
        SET status = 'canceled' 
        WHERE id IN (SELECT passenger_id FROM ticket1 WHERE ticket_no = '$ticket_no');
        ";

        if (!$conn->query($sql)) {
            $_SESSION['message'] = "Error updating passenger status: " . $conn->error;
            header("Location: pnr1.php");
            exit();
        }

        // Update PNR status
        if (!$conn->query("UPDATE pnr SET status='canceled' WHERE ticket_no='$ticket_no'")) {
            $_SESSION['message'] = "Error updating PNR status: " . $conn->error;
            header("Location: pnr1.php");
            exit();
        }

        $_SESSION['message'] = "Ticket canceled successfully.";
    } else {
        $_SESSION['message'] = "Ticket not found.";
    }
}

// Process refund when requested
$username = isset($_SESSION['email']) ? $_SESSION['email'] : null;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['request_refund'])) {
    // Check if the user has made a payment
    $payment_check_query = "SELECT status, amount FROM payments WHERE username = '$username'";
    $payment_result = $conn->query($payment_check_query);

    if ($payment_result) {
        if (mysqli_num_rows($payment_result) > 0) {
            // Fetch payment data
            $payment_data = mysqli_fetch_assoc($payment_result);

            if ($payment_data['status'] == 'paid') {
                // Issue a refund
                $refund_query = "UPDATE payments SET status = 'refunded' WHERE username = '$username'";
                $refund_amount = $payment_data['amount'] * 0.90; // 90% refund
                if ($conn->query($refund_query)) {
                    $_SESSION['message'] = "A refund of " . $refund_amount . " has been processed successfully.";
                } else {
                    $_SESSION['message'] = "There was an error processing the refund. Please try again later.";
                }
            } else {
                $_SESSION['message'] = "No payment found for your account, so no refund is applicable.";
            }
        } else {
            $_SESSION['message'] = "No payments found for your account.";
        }
    } else {
        $_SESSION['message'] = "Error checking payment status: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
        }

        form {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 300px;
            margin-bottom: 20px;
        }

        button {
            background-color: #a404ee;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background-color: #8a00d1;
        }

        p {
            color: red;
        }
    </style>
</head>
<body>
    <h2>Cancel Ticket</h2>
    <form method="POST" action="">
        <label for="ticket_no">Ticket Number:</label>
        <input type="text" name="ticket_no" id="ticket_no" required>
        <button type="submit">Cancel Ticket</button>
    </form>

    <h2>Request Refund</h2>
    <form method="POST" action="">
        <button type="submit" name="request_refund">Request Refund</button>
    </form>

    <?php
    // Display messages
    if (isset($_SESSION['message'])) {
        echo "<p>" . $_SESSION['message'] . "</p>";
        unset($_SESSION['message']); // Clear the message after displaying it
    }
    ?>
</body>
</html>
