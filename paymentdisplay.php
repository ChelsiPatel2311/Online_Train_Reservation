<form method="POST" action="">
    <label for="payment_id">Enter Payment ID:</label>
    <input type="text" name="payment_id" id="payment_id" required>
    <input type="submit" value="Search">
</form>
<?php
include("connect.php");

// Check if payment_id is submitted
if (isset($_POST['payment_id'])) {
    $payment_id = $_POST['payment_id']; // Get the payment ID entered by the user

    // Modify the query to select only the entered payment_id
    $query = "SELECT payment_id, username, email, pay_method, amount, card_number, exp_date, cvv FROM payments WHERE payment_id = '$payment_id'";

    $a = mysqli_query($conn, $query);
    $t = mysqli_num_rows($a);
    //echo $t;

    if ($t != 0) {
        echo "<html><table align='center'>
                <tr>
                  <th>payment_id</th>
                  <th>username</th>
                  <th>email</th>
                  <th>pay_method</th>
                  <th>amount</th>
                  <th>card_number</th>
                  <th>exp_date</th>
                  <th>cvv</th>
                </tr>";

        while ($result = mysqli_fetch_assoc($a)) {
            echo "<tr>
                    <td>" . $result['payment_id'] . "</td>
                    <td>" . $result['username'] . "</td>
                    <td>" . $result['email'] . "</td>
                    <td>" . $result['pay_method'] . "</td>
                    <td>" . $result['amount'] . "</td>
                    <td>" . $result['card_number'] . "</td>
                    <td>" . $result['exp_date'] . "</td>
                    <td>" . $result['cvv'] . "</td>
                  </tr>";
        }
        echo "</table></html>";
    } else {
        echo "No records found for the entered payment ID.";
    }
}
?>

<!-- Form to enter payment ID -->

<Style>
form {
    text-align: center;
    margin: 20px;
    padding: 10px;
    background-color: #f4f4f9;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

form label {
    font-size: 16px;
    margin-right: 10px;
}

form input[type="text"] {
    padding: 8px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 4px;
    margin-right: 10px;
    width: 200px;
}

form input[type="submit"] {
    padding: 8px 16px;
    background-color: #a404ee;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
}

form input[type="submit"]:hover {
    background-color: #45a049;
}

/* Style for the table */
table {
    width: 80%;
    margin: 20px auto;
    border-collapse: collapse;
    background-color: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

th, td {
    padding: 12px 18px;
    text-align: left;
    border: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    color: #333;
    font-size: 18px;
}

td {
    background-color: #fafafa;
    color: #666;
}

tr:nth-child(even) td {
    background-color: #f9f9f9;
}

tr:hover td {
    background-color: #e9e9e9;
}

@media screen and (max-width: 768px) {
    table {
        width: 100%;
    }

    form input[type="text"],
    form input[type="submit"] {
        width: 100%;
        margin-top: 10px;
    }
}
</style>
