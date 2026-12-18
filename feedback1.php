<?php


// Database connection (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$feedback_results = $conn->query("SELECT name, email, rating, comment FROM feedback");

// Initialize arrays using array() for older PHP compatibility
$feedback_by_rating = array(
    5 => array(),
    4 => array(),
    3 => array(),
    2 => array(),
    1 => array()
);

if ($feedback_results->num_rows > 0) {
    while ($row = $feedback_results->fetch_assoc()) {
        $feedback_by_rating[$row['rating']][] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Grouped Feedback</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f1f1f1;
            padding: 0px;
        }
        .rating-group {
            background: #ffffff;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .rating-group h3 {
            margin-top: 0;
            font-size: 22px;
            color: #fff;
            padding: 10px;
            border-radius: 4px;
        }
        .rating-5 h3 { background: #28a745; }
        .rating-4 h3 { background: #17a2b8; }
        .rating-3 h3 { background: #ffc107; }
        .rating-2 h3 { background: #fd7e14; }
        .rating-1 h3 { background: #dc3545; }

        .feedback-item {
            background: #fafafa;
            border-left: 4px solid #007bff;
            padding: 10px 15px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .feedback-item strong {
            font-size: 16px;
            color: #333;
        }
        .feedback-item em {
            color: #666;
            font-size: 14px;
        }
        .feedback-item p {
            margin: 5px 0 0;
            color: #444;
        }
        .stars {
            color: #f39c12;
            font-size: 18px;
            margin: 3px 0;
        }
    </style>
</head>
<body>

<?php
// Display the feedback grouped by rating
foreach ($feedback_by_rating as $rating => $feedbacks) {
    if (!empty($feedbacks)) {
        echo "<div class='rating-group rating-$rating'>";
        echo "<h3>Rating: $rating Star" . ($rating > 1 ? "s" : "") . "</h3>";
        foreach ($feedbacks as $feedback) {
            echo "<div class='feedback-item'>";
            echo "<strong>" . htmlspecialchars($feedback['name']) . "</strong><br>";
            echo "<em>" . htmlspecialchars($feedback['email']) . "</em><br>";
            echo "<div class='stars'>" . str_repeat("&#9733;", $feedback['rating']) . str_repeat("&#9734;", 5 - $feedback['rating']) . "</div>";
            echo "<p>" . htmlspecialchars($feedback['comment']) . "</p>";
            echo "</div>";
        }
        echo "</div>";
    }
}
?>

</body>
</html>
