<?php
// Start the session
session_start();


// If the user is logged in, you can include the header
include("header1.html");

// You can also display a welcome message or the user's email
//echo "Welcome, " . htmlspecialchars($_SESSION['email']) . "!";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Passenger Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            
            margin: 0;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
            padding: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #007BFF; /* Bootstrap primary color */
            color: white;
        }
        td {
            background-color: #DAF7A6;
        }
        td input, td select {
            width: calc(100% - 20px); /* Adjust width to account for padding */
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; /* Include padding in width */
        }
        button {
            background-color: #4CAF50;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px; /* Add some space above buttons */
        }
        button:hover {
            background-color: #3e8e41;
        }
        /* Responsive Design */
        @media (max-width: 600px) {
            table, th, td {
                display: block;
                width: 100%;
            }
            th, td {
                box-sizing: border-box;
            }
            td {
                margin-bottom: 10px;
            }
        }
        /* Hover effect for table rows */
        tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
    <h1>Add Passenger Details</h1>
    <form action="passengerdetails.php" method="post">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Contact No.</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="passenger-details">
                <!-- Passenger details will be added here -->
            </tbody>
        </table>
        <button type="button" id="add-passenger-btn">Add Passenger Details</button>
        <button type="submit" id="submit-btn" name="insert">Submit Data</button>
    </form>

    <script>
        const maxPassengers = 8;

        document.getElementById('add-passenger-btn').addEventListener('click', addPassengerDetails);

        function addPassengerDetails() {
            const rows = document.querySelectorAll('#passenger-details tr');
            if (rows.length < maxPassengers) {
                const newRow = document.createElement('tr');
                newRow.innerHTML = `
                    <td><input type="text" name="no[]" required></td> <!-- Input for passenger number -->
                    <td><input type="text" name="name[]" required></td>
                    <td><input type="number" name="age[]" required min="1"></td>
                    <td>
                        <select name="gender[]" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </td>
                    <td><input type="tel" name="con[]" required pattern="[0-9]{10}" title="Please enter a valid 10-digit contact number"></td>
                    <td><button type="button" onclick="removePassenger(this)">Remove</button></td>
                `;
                document.getElementById('passenger-details').appendChild(newRow);
            } else {
                alert('Maximum 8 passengers allowed!');
            }
        }

        function removePassenger(button) {
            const row = button.parentNode.parentNode;
            row.parentNode.removeChild(row);
            updatePassengerNumbers(); // Update the passenger numbers after removal
        }

        function updatePassengerNumbers() {
            const rows = document.querySelectorAll('#passenger-details tr');
            rows.forEach((row, index) => {
                row.cells[0].querySelector('input').value = index + 1; // Update the passenger number input
            });
        }
    </script>
</body>
</html>