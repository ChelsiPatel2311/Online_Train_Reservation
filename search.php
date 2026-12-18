<?php
include("connect.php");

// Fetch all train numbers for the dropdown
$r1 = mysqli_query($conn, "SELECT Train_number FROM trains");

if (!$r1) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<header>
    <form action="search.php" method="get">
        Enter the train no for search:
        <select name="s">
            <?php
            // Populate the dropdown with train numbers
            while ($ans = mysqli_fetch_array($r1)) {
                echo "<option value='" . $ans[0] . "'>" . $ans[0] . "</option>";
            }
            ?>
        </select>
        <input type="submit" name="s1" value="Search" />
    </form>
</header>

<?php
// Check if a search request has been made
if (isset($_GET['s1'])) {
    $v = $_GET['s'];
    $r = mysqli_query($conn, "SELECT * FROM trains WHERE Train_number = " . intval($v)); // Use intval to prevent SQL injection

    if (!$r) {
        die("Query failed: " . mysqli_error($conn));
    }

    echo "<style>
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
            font-family: Arial, sans-serif;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        caption {
            font-size: 1.5em;
            margin: 10px;
            background: linear-gradient(to right, #87CEEB, #6495ED, #800080);
        }
        form {
            text-align: center;
            margin: 20px;
        }
        select, input[type='submit'] {
            padding: 10px;
            font-size: 1em;
        }
    </style>";

    // Display the search results in a table
    echo "<table border='10' height='200px' width='900px' align='center'>";
    echo "<caption>Train Details</caption>";
    echo "<tr>
    <th>id</th>
             <th>Train no</th>
              <th>Train name</th>
              <th>source</th>
              <th>Destination</th>
              <th>departure time</th>
              <th>arrvival time</th>
              <th>duration</th>
              <th>price</th></tr>";

    while ($ans = mysqli_fetch_array($r)) {
        echo "<tr>
                <td>" . $ans['0'] . "</td>
                <td>" . $ans['1'] . "</td>
                <td>" . $ans['2'] . "</td>
                <td>" . $ans['3'] . "</td>
                <td>" . $ans['4'] . "</td>
                <td>" . $ans['5'] . "</td>
                <td>" . $ans['6'] . "</td>
                <td>" . $ans['7'] . "</td>
                <td>" . $ans['8'] . "</td>
              </tr>";
    }
    echo "</table>";
}
?>