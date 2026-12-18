<?php
session_start();
ob_start();



include("f.php");


// Connection to the MySQL database using MySQLi (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if (isset($_REQUEST['insert'])) {
    // Get form data
    $source = $_POST['from'];
    $destination = $_POST['to'];
    $date = $_POST['date'];
    $class = $_POST['class'];

    // Store source and destination in session
    $_SESSION['source'] = $source;
    $_SESSION['destination'] = $destination;

    $q = "INSERT INTO station (source, destination, date, class) VALUES 
    ('".$source."', 
    '".$destination."', 
    '".$date."',  
    '".$class."')";
                                                             
    $result = mysqli_query($conn, $q);
    if (!$result) {
        exit("Error: " . mysqli_error($conn));
    }

    // Redirect to the next page after successful insertion
    echo "<h1>Record inserted successfully</h1>";
    header("Location: tableshow.php");
    exit(); // Ensure no further code is executed after redirection
} 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Online Train Reservation</title>
    <style>
        /* Your existing styles */
    </style>
    <script>
        function validateForm() {
            const from = document.querySelector('input[name="from"]').value.trim();
            const to = document.querySelector('input[name="to"]').value.trim();
            const dateInput = document.querySelector('#date').value;

            // Check if 'From' and 'To' locations are the same
            if (from === to) {
                alert("The 'From' and 'To' locations cannot be the same.");
                return false; // Prevent form submission
            }

            // Check if the selected date is in the past
            const selectedDate = new Date(dateInput);
            const today = new Date();
            today.setHours(0, 0, 0, 0); // Set to the start of today

            if (selectedDate < today) {
                alert("Please select a valid travel date that is not in the past.");
                return false; // Prevent form submission
            }

            return true; // Allow form submission
        }
    </script>
    <style>    
        /* General Reset */
        * {
            padding: 1px; /* Added units for padding */
            margin: 0;
        }

        /* Body Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0; /* Remove default margin */
            padding: 0; /* Remove default padding */
            background-image: url("p.jpg"); /* Set background image for the entire body */
            background-size: cover; /* Cover the entire viewport */
            background-repeat: no-repeat; /* Prevent repeating the background image */
        }

        /* Container Styles */
        .container {
            width: 30%; /* Set the width of the container */
            margin: 90px auto; /* Center the container horizontally */
            background-color: rgba(255, 255, 255, 0.9); /* Slightly transparent white background */
            padding: 50px; /* Padding inside the container */
            border: 5px solid #ddd; /* Border around the container */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
        }

        /* Header Styles */
        .header {
            background-color: #333; /* Dark background for the header */
            color: #fff; /* White text color */
            padding: 10px; /* Padding inside the header */
            text-align: center; /* Center the text */
            margin-bottom: 20px; /* Space below the header */
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px; /* Space between form groups */
        }

        .label {
            display: block; /* Make label a block element */
            margin-bottom: 5px; /* Space below the label */
            font-size: 18px; /* Font size for labels */
        }

        .input-field {
            width: 100%; /* Full width for input fields */
            padding: 10px; /* Padding inside input fields */
            margin-bottom: 20px; /* Space below input fields */
            border: 1px solid #ccc; /* Light gray border */
            border-radius: 4px; /* Rounded corners */
        }

        .button {
            background-color: #4CAF50; /* Green background for buttons */
            color: #fff; /* White text color */
            padding: 10px 20px; /* Padding inside buttons */
            border: none; /* No border */
            border-radius: 5px; /* Rounded corners */
            cursor: pointer; /* Pointer cursor on hover */
            font-size: 16px; /* Font size for buttons */
        }

        .button:hover {
            background-color: #3e8e41; /* Darker green on hover */
        }
        .form-group {
    margin-bottom: 20px; /* Space between form groups */
}

.label {
    display: block; /* Make label a block element */
    margin-bottom: 5px; /* Space below the label */
    font-size: 18px; /* Font size for labels */
}

.input-field {
    width: 100%; /* Full width for input fields */
    padding: 10px; /* Padding inside input fields */
    margin-bottom: 20px; /* Space below input fields */
    border: 1px solid #ccc; /* Light gray border */
    border-radius: 4px; /* Rounded corners */
}

.button {
    background-color: #4CAF50; /* Green background for buttons */
    color: #fff; /* White text color */
    padding: 10px 20px; /* Padding inside buttons */
    border: none; /* No border */
    border-radius: 5px; /* Rounded corners */
    cursor: pointer; /* Pointer cursor on hover */
    font-size: 16px; /* Font size for buttons */
}

.button:hover {
    background-color: #3e8e41; /* Darker green on hover */
}
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Online Train Reservation</h1>
        </div>
        <form name="form1" method="post" action="" onsubmit="return validateForm()">
            <div class="form-group">
                <label for="from" class="label">From:</label>
                <input type="text" name="from" class="input-field" list="places-from" required/>
                <datalist id="places-from">
                    <option value="">Select a state</option>
                    <option value="Andhra Pradesh">
                    <option value="Arunachal Pradesh">
                    <option value="Assam">
                    <option value="Bihar">
                    <option value="Chhattisgarh">
                    <option value="Goa">
                    <option value="Gujarat">
                    <option value="Haryana">
                    <option value="Himachal Pradesh">
                    <option value="Jammu and Kashmir">
                    <option value="Jharkhand">
                    <option value="Karnataka">
                    <option value="Kerala">
                    <option value="Madhya Pradesh">
                    <option value="Maharashtra">
                    <option value="Manipur">
                    <option value="Meghalaya">
                    <option value="Mizoram">
                    <option value="Nagaland">
                    <option value="Odisha">
                    <option value="Punjab">
                    <option value="Rajasthan">
                    <option value="Sikkim">
                    <option value="Tamil Nadu">
                    <option value="Telangana">
                    <option value="Tripura">
                    <option value="Uttar Pradesh">
                    <option value="Uttarakhand">
                    <option value="West Bengal">
                    <option value="Ahmedabad">
                    <option value="Vadodara">
                    <option value="Surat">
                    <option value="Rajkot">
                    <option value="Bhavnagar">
                    <option value="Jamnagar">
                    <option value="Morbi">
                    <option value="Junagadh">
                    <option value="Porbandar">
                    <option value="Dwarka">
                    <option value="Bharuch">
                    <option value="Valsad">
                    <option value="Navsari">
                    <option value="Tapi">
                    <option value="Dang">
                    <option value="Narmada">
                    <option value="Panchmahal">
                    <option value="Dahod">
                    <option value="Mahisagar">
                    <option value="Aravalli">
                    <option value="Sabarkantha">
                    <option value="Banaskantha">
                    <option value="Patan">
                    <option value="Mehsana">
                    <option value="Gandhinagar">
                    <option value="Kheda">
                    <option value="Anand">
                    <option value="Bilimora">
                </datalist>
            </div>
            <div class="form-group">
                <label for="to" class="label">To:</label>
                <input type="text" name="to" class="input-field" list="places-to" required/>
                <datalist id="places-to">
                    <option value="">Select a state</option>
                    <option value="Andhra Pradesh">
                    <option value="Arunachal Pradesh">
                    <option value="Assam">
                    <option value="Bihar">
                    <option value="Chhattisgarh">
                    <option value="Goa">
                    <option value="Gujarat">
                    <option value="Haryana">
                    <option value="Himachal Pradesh">
                    <option value="Jammu and Kashmir">
                    <option value="Jharkhand">
                    <option value="Karnataka">
                    <option value="Kerala">
                    <option value="Madhya Pradesh">
                    <option value="Maharashtra">
                    <option value="Manipur">
                    <option value="Meghalaya">
                    <option value="Mizoram">
                    <option value="Nagaland">
                    <option value="Odisha">
                    <option value="Punjab">
                    <option value="Rajasthan">
                    <option value="Sikkim">
                    <option value="Tamil Nadu">
                    <option value="Telangana">
                    <option value="Tripura">
                    <option value="Uttar Pradesh">
                    <option value="Uttarakhand">
                    <option value="West Bengal">
                    <option value="Ahmedabad">
                    <option value="Vadodara">
                    <option value="Surat">
                    <option value="Rajkot">
                    <option value="Bhavnagar">
                    <option value="Jamnagar">
                    <option value="Morbi">
                    <option value="Junagadh">
                    <option value="Porbandar">
                    <option value="Dwarka">
                    <option value="Bharuch">
                    <option value="Valsad">
                    <option value="Navsari">
                    <option value="Tapi">
                    <option value="Dang">
                    <option value="Narmada">
                    <option value="Panchmahal">
                    <option value="Dahod">
                    <option value="Mahisagar">
                    <option value="Aravalli">
                    <option value="Sabarkantha">
                    <option value="Banaskantha">
                    <option value="Patan">
                    <option value="Mehsana">
                    <option value="Gandhinagar">
                    <option value="Kheda">
                    <option value="Anand">
                    <option value="Bilimora">
                </datalist>
            </div>
            <div class="form-group">
                <label for="date" class="label">Date:</label>
                <input type="date" id="date" class="input-field" name="date" required>
            </div>
            <div class="form-group">
                <label for="class" class="label">Class:</label>
                <select id="class" name="class" class="input-field" required>
                    <option value="">Select Class</option>
                    <option value="Economy">Economy</option>
                    <option value="Business">Business</option>
                    <option value="First Class">First Class</option>
                </select>
            </div>
            <button type="submit" class="button" name="insert">Search Trains</button>
        </form>
    </div>
</body>
</html>
