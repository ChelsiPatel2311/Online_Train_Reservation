<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Train Reservation</title>
    <style>
        .passenger {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <h1>Train Reservation</h1>
    <form action="reservation.php" method="post">
        <?php
        // Set the maximum number of passengers
        $max_passengers = 8;

        // Loop to create input fields for each passenger
        for ($i = 0; $i < $max_passengers; $i++) {
            echo '<div class="passenger">';
            echo '<h3>Passenger ' . ($i + 1) . '</h3>';
            echo '<label for="name' . $i . '">Name:</label>';
            echo '<input type="text" name="name[]" id="name' . $i . '" required>';
            echo '<label for="age' . $i . '">Age:</label>';
            echo '<input type="number" name="age[]" id="age' . $i . '" required min="1">';
            echo '</div>';
        }
        ?>
        <input type="submit" value="Submit">
    </form>

    <?php
    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $names = $_POST['name'];
        $ages = $_POST['age'];

        echo '<h2>Passenger Details</h2>';
        echo '<table border="1">';
        echo '<tr><th>Name</th><th>Age</th></tr>';
        for ($i = 0; $i < count($names); $i++) {
            if (!empty($names[$i]) && !empty($ages[$i])) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($names[$i]) . '</td>';
                echo '<td>' . htmlspecialchars($ages[$i]) . '</td>';
                echo '</tr>';
            }
        }
        echo '</table>';
    }
    ?>
</body>
</html>