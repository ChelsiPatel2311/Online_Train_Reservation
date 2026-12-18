<?php
session_start(); // Start session if needed

// Include header or nav (optional)
//nclude("header2.html");

// DB connection (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$successMsg = '';
$errorMsg = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '';
    $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
    $comment = isset($_POST['comment']) ? htmlspecialchars($_POST['comment']) : '';

    if (!empty($name) && !empty($email) && $rating > 0 && !empty($comment)) {
        $stmt = $conn->prepare("INSERT INTO feedback (name, email, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $name, $email, $rating, $comment);

        if ($stmt->execute()) {
            $successMsg = "Feedback submitted successfully!";
        } else {
            $errorMsg = "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $errorMsg = "Please fill in all fields.";
    }
}

// Fetch and group feedback by rating
$feedback_by_rating = array(5 => array(), 4 => array(), 3 => array(), 2 => array(), 1 => array());

$feedback_results = $conn->query("SELECT name, email, rating, comment FROM feedback");
if ($feedback_results->num_rows > 0) {
    while ($row = $feedback_results->fetch_assoc()) {
        $feedback_by_rating[$row['rating']][] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feedback Form & Grouped Display</title>
    <style>
        
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin:0;
            padding: 0px;
        }

        .feedback-form {
            background: #fff;
            padding: 20px;
            margin: 0 auto 40px;
            margin-top: 110px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            max-width: 500px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        input[type="text"], input[type="email"], textarea {
            width: 100%;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        .star-rating {
            display: flex;
            justify-content: center;
            direction: rtl;
            margin-bottom: 15px;
        }

        .star-rating input {
            display: none;
        }

        .star-rating label {
            font-size: 30px;
            color: #ccc;
            cursor: pointer;
        }

        .star-rating input:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: #f39c12;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            border: none;
            width: 100%;
            padding: 10px;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .success-message {
            text-align: center;
            color: green;
        }

        .error-message {
            text-align: center;
            color: red;
        }

        .rating-group {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .rating-group h3 {
            margin: 0 0 10px;
            padding: 10px;
            color: #fff;
            border-radius: 4px;
        }

        .rating-5 h3 { background: #28a745; }
        .rating-4 h3 { background: #17a2b8; }
        .rating-3 h3 { background: #ffc107; }
        .rating-2 h3 { background: #fd7e14; }
        .rating-1 h3 { background: #dc3545; }

        .feedback-item {
            background: #f9f9f9;
            border-left: 4px solid #007bff;
            padding: 10px 15px;
            margin: 10px 0;
            border-radius: 4px;
        }

        .feedback-item strong {
            color: #333;
        }

        .feedback-item em {
            font-size: 14px;
            color: #666;
        }

        .stars {
            color: #f39c12;
            margin: 5px 0;
        }

        .feedback-item p {
            color: #444;
        }
    </style>
</head>
<body>

<div class="feedback-form">
    <h2>Feedback Form</h2>
    <?php if (!empty($successMsg)) echo "<div class='success-message'>$successMsg</div>"; ?>
    <?php if (!empty($errorMsg)) echo "<div class='error-message'>$errorMsg</div>"; ?>
    <form method="POST">
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Rating:</label>
            <div class="star-rating">
                <input type="radio" id="star5" name="rating" value="5" required><label for="star5">&#9733;</label>
                <input type="radio" id="star4" name="rating" value="4"><label for="star4">&#9733;</label>
                <input type="radio" id="star3" name="rating" value="3"><label for="star3">&#9733;</label>
                <input type="radio" id="star2" name="rating" value="2"><label for="star2">&#9733;</label>
                <input type="radio" id="star1" name="rating" value="1"><label for="star1">&#9733;</label>
            </div>
        </div>
        <div class="form-group">
            <label for="comment">Comment:</label>
            <textarea id="comment" name="comment" rows="4" required></textarea>
        </div>
        <input type="submit" value="Submit Feedback">
    </form>
</div>

<!-- Grouped Feedback Display -->
<?php
foreach ($feedback_by_rating as $rating => $feedbacks) {
    if (!empty($feedbacks)) {
        echo "<div class='rating-group rating-$rating'>";
        echo "<h3>Rating: $rating Star" . ($rating > 1 ? "s" : "") . "</h3>";
        foreach ($feedbacks as $feedback) {
            echo "<div class='feedback-item'>";
            echo "<strong>" . htmlspecialchars($feedback['name']) . "</strong><br>";
            echo "<em>" . htmlspecialchars($feedback['email']) . "</em><br>";
            echo "<div class='stars'>" . str_repeat("&#9733;", $rating) . str_repeat("&#9734;", 5 - $rating) . "</div>";
            echo "<p>" . htmlspecialchars($feedback['comment']) . "</p>";
            echo "</div>";
        }
        echo "</div>";
    }
}
?>

</body>
</html>
