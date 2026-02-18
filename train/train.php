<?php
session_start();
include("./config.php");
// Check kari jo chal Fast 
if (isset($_GET['tid'])) {
    $_SESSION['tid'] = $_GET['tid'];
}

if (!isset($_SESSION['EmailId'])) {
    // Redirect the user to the login page if not logged in
    header("Location: login.php");
    exit(); // Make sure to exit after redirection
}
// Check if tid is provided and numeric
if (isset($_GET['tid']) && is_numeric($_GET['tid'])) {
    // Sanitize the ID to prevent SQL injection
    $tid = mysqli_real_escape_string($conn, $_GET['tid']);
    $sql = "SELECT * FROM train_package WHERE id = $tid";
    $result = $conn->query($sql);
    // Execute the query
    if (!$result) {
        // Error occurred while querying the database
        echo "Error: " . $conn->error;
    }
} else {
    // Redirect back to the previous page or handle error accordingly
    echo "Invalid ID provided.";
}



// Process form submission
// Process form submission

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate form data
    $errors = array(); // Array to store validation errors

    // Check if name field is empty
    if (empty($_POST['name'])) {
        $errors[] = "Name is required";
    } else {
        $name = $_POST['name'];
    }

    // Check if phoneno field is empty
    if (empty($_POST['phoneno'])) {
        $errors[] = "Phone number is required";
    } else {
        $phoneno = $_POST['phoneno'];
    }

    // Check if depart_on field is empty
    if (empty($_POST['depart_on'])) {
        $errors[] = "Departure date is required";
    } else {
        $depart_on = $_POST['depart_on'];
    }

    // Check if adult field is empty
    if (empty($_POST['adult'])) {
        $errors[] = "Number of adult passengers is required";
    } else {
        $adult = $_POST['adult'];
    }

    // Check if class_of_travel field is empty
    if (empty($_POST['class_of_travel'])) {
        $errors[] = "Class of travel is required";
    } else {
        $class_of_travel = $_POST['class_of_travel'];
    }

    // If there are no validation errors, proceed with database insertion
    if (empty($errors)) {
        // Retrieve form data
        $status = 0;
        $payment = 0;
        $bookingno = rand(100000000, 999999999);
        $people = isset($_POST['people']) ? $_POST['people'] : 0;
        $children = isset($_POST['children']) ? $_POST['children'] : 0;
        $tid = isset($_SESSION['tid']) ? $_SESSION['tid'] : '';
        $emailId = isset($_SESSION['EmailId']) ? $_SESSION['EmailId'] : '';

        $insert_sql = "INSERT INTO train_booking (`booking_id`,`name`, `phoneno`, `depart_on`, `adult`, `people`, `children`, `class_of_travel`, `userEmail`, `tid`,`status`,`payment`) 
                   VALUES ('$bookingno','$name', '$phoneno', '$depart_on', '$adult', '$people', '$children', '$class_of_travel', '$emailId', '$tid','$status','$payment')";

        // Execute the INSERT query
        if ($conn->query($insert_sql) === TRUE) {
            // Data inserted successfully
            header("Location: billpay.php?booking_id=$bookingno");
            exit;
        } else {
            // Error occurred while inserting data
            echo "Error: " . $insert_sql . "<br>" . mysqli_error($conn);
        }
    } else {
        // Display validation errors
      
    }
}


?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Tours and Travels | Train Booking Form</title>
    <link rel="shortcut icon" href="./favicon.svg" type="image/x-icon">
    <!-- <link rel="shortcut icon" href="./favicon" type="image/x-icon"> -->
    <link rel="stylesheet" href="index.css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,900" rel="stylesheet">
    <style>
        .error-message {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 10px 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            width: 50%;
            text-align: center;
            margin-left: 20rem;
            margin-top: -5.2rem;
            margin-right: auto;
            position: absolute;
        }
    </style>
</head>

<body>
    <?php

    if (!empty($errors)) {
        echo "<div class='error-message'> ";
        foreach ($errors as $key => $error) {
            echo ($key > 0 ? ' | ' : '') . $error; // Separate errors with a pipe character
        }
        echo "</div>";
    }
    ?>
    <form action="train.php?tid=<?php echo htmlspecialchars($_SESSION['tid'] = $_GET['tid']); ?>" method="post" class="trip-form">


        <fieldset>
            <div class="group-field">
                <label for="from" class="bold-type">Name:</label>
                <input class="from-place" type="text" name="name" id="name" maxlength="100" placeholder="Enter your name">
            </div>
            <div class="group-field">
                <label for="to" class="bold-type">Moblie no: </label>
                <input class="to-place" type="number" name="phoneno" id="phoneno" maxlength="100" placeholder="Enter your Mobile No">
            </div>
        </fieldset>
        <fieldset>
            <div class="group-field">
                <label for="depart" class="bold-type">Depart on</label>
                <input placeholder="depart_on" type="date" id="depart_on" name="depart_on" maxlength="100" name="departure_date" />
            </div>
            <!-- <div class="group-field">
                <label for="return" class="bold-type">Return on</label>
                <input placeholder="Pick a date" type="date" maxlength="100" name="return" />
            </div> -->
        </fieldset>

        <fieldset>
            <div class="group-select-field">
                <label for="adults" class="bold-type">Adults</label>
                <select name="adult" id="adult" class="ticket-count">
                    <option value="0">0</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                </select>
            </div>
            <div class="group-select-field">
                <label for="people" class="bold-type">people</label>
                <select name="people" id="people" class="ticket-count">
                    <option value="0">0</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                </select>
            </div>
            <div class="group-select-field">
                <label for="children">Children</label>
                <select name="children" id="children" class="ticket-count">
                    <option value="0">0</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                </select>
                <label class="label-hint"> 2&hyphen;11 years</label>
            </div>

            <div class="group-field">
                <label for="class-of-travel">Class of travel</label>
                <select name="class_of_travel" id="class_of_travel" class="travel-class-select">
                    <option value="------">-------</option>
                    <option value="economy">A/c</option>
                    <option value="business">Non - A/c</option>
                    <option value="firstClass">First class</option>
                    <option value="secondClass">Second class</option>
                    <option value="thirdClass">Third class</option>
                </select>
            </div>
            <input class="search-btn" type="submit" name="book" value="Book Now" style="cursor: pointer;">
        </fieldset>
    </form>
</body>

</html>