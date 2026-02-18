<?php
session_start();
include("./config.php");

// Check if the user is logged in
if (!isset($_SESSION['EmailId'])) {
    // Redirect the user to the login page if not logged in
    header("Location: login.php");
    exit(); // Make sure to exit after redirection
}



if (isset($_GET['buid']) && is_numeric($_GET['buid'])) {
    // Include your database connection file

    // Sanitize the ID to prevent SQL injection
    $buid = mysqli_real_escape_string($conn, $_GET['buid']);

    // Select the bus package based on the provided ID
    $sql = "SELECT * FROM bus_package WHERE id = $buid LIMIT 1";
    $result = $conn->query($sql);

    // Check if the query was executed successfully
    if ($result) {
        // Check if any rows were returned
        if ($result->num_rows > 0) {
            // Fetch the row
            $row = $result->fetch_assoc();
        } else {
            // No package found with the provided ID
            echo "No package found with ID: $buid";
            exit; // stop execution if no package found
        }
    } else {
        // Error occurred while executing the query
        echo "Error: " . $conn->error;
        exit; // stop execution if error occurs
    }
} else {
    // Redirect back to the previous page or handle error accordingly
    echo "Invalid ID provided.";
    exit; // stop execution if invalid ID provided
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $status = 0 ;
    $name = $_POST['name'];
    $phoneno = $_POST['phoneno'];
    $bookingno = rand(100000000, 999999999);
    $from_location = $_POST['from_location'];
    $to_location = $_POST['to_location'];
    $no_of_seats = $_POST['no_of_seats'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    // Get the user's email ID from the session
    $emailId = $_SESSION['EmailId'];

    // Insert form data into the database
    $insert_sql = "INSERT INTO bus_booking (`booking_id`,`name`, `phoneno`, `from_location`, `to_location`, `no_of_seats`, `date`, `time`, `userEmail`, `buid`,`status`) 
                   VALUES ('$bookingno','$name', '$phoneno', '$from_location', '$to_location', '$no_of_seats', '$date', '$time', '$emailId', '$buid','$status')";

    // Execute the INSERT query
    if ($conn->query($insert_sql) === TRUE) {
        // Data inserted successfully
        header("Location: bill.php?booking_id=$bookingno");
        exit;
    } else {
        // Error occurred while inserting data
        echo "Error: " . $insert_sql . "<br>" . mysqli_error($conn);
    }
}

// Close the database connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bus.css">
    <title>Bus Booking Form</title>
</head>

<body>
    <div class="bus-booking-form">
        <h2>Bus Booking Form</h2>

        <form id="bus-booking-form" method="post">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name">
            </div>
            <div class="form-group">
                <label for="phoneno">Phone Number:</label>
                <input type="text" id="phoneno" name="phoneno">
            </div>
            <div class="form-group">
                <label for="from">From:</label>
                <input type="text" name="from_location" value="<?php echo isset($row["from_location"]) ? $row["from_location"] : ''; ?>">
            </div>
            <div class="form-group">
                <label for="to">To:</label>
                <input type="text" id="to" name="to_location" value="<?php echo isset($row['to_location']) ? $row['to_location'] : ''; ?>">
            </div>
            <div class="form-group">
                <label for="seats">No of Seats:</label>
                <input type="text" id="seats" name="no_of_seats">
            </div>
            <div class="form-group">
                <label for="date">Date:</label>
                <input type="date" id="date" name="date">
            </div>
            <div class="form-group">
                <label for="time">Time:</label>
                <input type="time" id="time" name="time">
            </div>
            <input type="submit" class="submit" name="book" value="Book bus">
        </form>

    </div>
</body>

</html>