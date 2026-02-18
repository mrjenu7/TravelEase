<?php
session_start();
include("./config.php");


if (!isset($_SESSION['EmailId'])) {
    header("Location: login.php");
    exit();
}
if (isset($_GET['fid']) && is_numeric($_GET['fid'])) {
    // Include your database conn file
    // Sanitize the ID to prevent SQL injection
    $fid = mysqli_real_escape_string($conn, $_GET['fid']);
    //$from_location = mysqli_real_escape_string($conn, $_GET['from_location']);
    //$to_location = mysqli_real_escape_string($conn, $_GET['to_location']);

    $sql = "SELECT * FROM flight_package WHERE id = $fid  LIMIT 1";
    $result = $conn->query($sql);

    // Execute the query
    if ($result) {
        // Check if any rows were returned
        if ($result->num_rows > 0) {
            // Fetch the row
            $row = $result->fetch_assoc();
        } else {
            // No package found with the provided ID
            $errors = "No package found with ID: $buid";
            exit; // stop execution if no package found
        }
    } else {
        // Error occurred while executing the query
        $errors = "Error: " . $conn->error;
        exit; // stop execution if error occurs
    }
} else {
    // Redirect back to the previous page or handle error accordingly
    $errors = "Invalid ID provided.";
}
?>
<?php

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $status = 0;
    $bookingno = rand(100000000, 999999999);
    $emailId = $_SESSION['EmailId'];
    $errors = array();

    // Validate name
    if (empty($_POST['name'])) {
        $errors[] = "Name is required";
    } else {
        $name = $_POST['name'];
    }

    // Validate email
    if (empty($_POST['email'])) {
        $errors[] = "Email is required";
    } else {
        $email = $_POST['email'];
        // Check if email is valid
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format";
        }
    }

    // Validate phone number
    if (empty($_POST['phoneno'])) {
        $errors[] = "Phone number is required";
    } else {
        $phonno = $_POST['phoneno'];
        // Check if phone number is valid (you may need to adjust this validation depending on your requirements)
        if (!preg_match("/^[0-9]{10}$/", $phonno)) {
            $errors[] = "Invalid phone number format";
        }
    }

    // Validate passport ID
    if (empty($_POST['passportid'])) {
        $errors[] = "Passport ID is required";
    } else {
        $passportid = $_POST['passportid'];
    }

    // Validate number of passengers
    if (empty($_POST['passangers'])) {
        $errors[] = "Number of passengers is required";
    } else {
        $passangers = $_POST['passangers'];
        // Check if number of passengers is numeric
        if (!is_numeric($passangers)) {
            $errors[] = "Number of passengers must be numeric";
        }
    }

    // Validate birthdate
    if (empty($_POST['birthdate'])) {
        $errors[] = "Birthdate is required";
    } else {
        $birthdate = $_POST['birthdate'];
        // You may want to add additional validation for birthdate format
    }

    // Check if there are any errors
    if (empty($errors)) {
        $insert_sql = "INSERT INTO flight_booking  
        (`booking_id`,`name`, `email`, `phoneno`, `passportid`, `passengers`, `birthdate`, `emailId`,`fid`,`status`)
        VALUE ('$bookingno','$name','$email','$phonno','$passportid','$passangers','$birthdate','$emailId','$fid','$status') ";
        if ($conn->query($insert_sql) === TRUE) {
            // Data inserted successfully
            header("Location: bill.php?booking_id=$bookingno");
            exit;
        } else {
            // Error occurred while inserting data
            $errors = "Error: " . $insert_sql . "<br>" . mysqli_error($conn);
        }
    } else {
        // Display validation errors
      
    }
}

?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="book.css">
    <title>Bus Booking Form</title>
    <style>
        .error-message {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 10px 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            width: 30%;
            text-align: center;
            margin-left: 37rem;
            margin-top: 0rem;
            margin-right: auto;
            position: absolute;
        }
    </style>
</head>

<body>
    <?php
    if (!empty($errors) && is_array($errors)) {
        echo "<div class='error-message'>";
        foreach ($errors as $key => $error) {
            echo ($key > 0 ? ' | ' : '') . $error; // Separate errors with a pipe character
        }
        echo "</div>";
    }
    ?>

    <div class="bus-booking-form">
        <h2>Flight Booking Form</h2>

        <form id="bus-booking-form" method="post"  >
            <div class="form-group">
                <label for="name">name:</label>
                <input type="text" id="name" name="name">
            </div>
            <div class="form-group">
                <label for="phoneno">Email:</label>
                <input type="text" id="email" name="email">
            </div>
            <div class="form-group">
                <label for="from">Phone Number:</label>
                <input type="text" name="phoneno" maxlength="13">
            </div>
            <div class="form-group">
                <label for="passportid">Passport ID/Number:</label>
                <input type="text" id="passportid" name="passportid" class="form-input">
            </div>
            <div class="form-group">
                <label for="passengers">seat no of Passengers:</label>
                <input type="number" id="passangers" name="passangers" class="form-input">
            </div>
            <div class="form-group">
                <label for="birthdate">birthdate</label>
                <input type="date" id="birthdate" name="birthdate" class="form-input">
            </div>
            <!-- <button type="submit" name="book">Book Bus</button> -->
            <input type="submit" class="submit-btn" name="book" value="Book Flight">

        </form>

    </div>
    <style>
        /* CSS for the submit button */
        .submit-btn {
            background-color: #203abc;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            width: 100%;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            /* Transition effect for hover */
        }

        /* Hover effect */
        .submit-btn:hover {
            background-color: #2a48a0;
            /* Change the background color on hover */
        }
    </style>
    <script>
        document.getElementById("phoneno").addEventListener("input", function() {
            // Remove any non-digit characters
            var phoneNumber = this.value.replace(/\D/g, '');

            // Limit to 13 digits
            if (phoneNumber.length > 13) {
                phoneNumber = phoneNumber.slice(0, 13);
            }

            // Update the input value
            this.value = phoneNumber;
        });
    </script>
</body>

</html>