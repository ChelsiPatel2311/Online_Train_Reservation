<?php

include("connect.php");

$r = mysqli_query($conn, "SELECT train_number, train_name, source, destination, departure_time, arrival_time FROM ticket ORDER BY ticket_id DESC LIMIT 1");

    while ($row = mysqli_fetch_array($r)) {
        echo "Train Number: " . $row["train_number"] . "<br>";
        echo "Train Name: " . $row["train_name"] . "<br>";
        echo "Source: " . $row["source"] . "<br>";
        echo "Destination: " . $row["destination"] . "<br>";
        echo "Departure Time: " . $row["departure_time"] . "<br>";
        echo "Arrival Time: " . $row["arrival_time"] . "<br><br>";
    }

?>