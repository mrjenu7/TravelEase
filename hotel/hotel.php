<?php
session_start();
if (isset($_GET['h_id'])) {
    $_SESSION['h_id'] = $_GET['h_id'];
    // echo $_SESSION['h_id'];

    // global $h__id;
    // $h__id = $_GET['h_id'];
    // echo $h__id;
}
// Include database configuration
include("./config.php");

if (!isset($_SESSION['EmailId'])) {
    header("Location: login.php");
    exit();
}

$errors = array();

if (isset($_GET['h_id'])) {
    $h_id = mysqli_real_escape_string($conn, $_GET['h_id']);
    $sql = "SELECT * FROM hotel_package WHERE id = $h_id  LIMIT 1";
    $result = $conn->query($sql);
    // Execute the query
    if ($result) {

        // Check if any rows were returned
        if ($result->num_rows > 0) {
            // Fetch the row
            $row = $result->fetch_assoc();
        } else {
            // No package found with the provided ID
            $errors = "No package found with ID: $h_id";
            exit; // stop execution if no package found
        }
    } else {
        // Error occurred while executing the query
        $errors = "Error:" . $conn->error;
        exit; // stop execution if error occurs
    }

    // Close database conn

} else {
    // Redirect back to the previous page or handle error accordingly
    $errors = "Error:" . $conn->error;
}

// $h_id = $_GET['h_id'];
// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bookingno = rand(100000000, 999999999);
    $emailId = $_SESSION['EmailId'];
    $h__id = $_SESSION['h_id'];

    $errors = array();

    // Validate name
    $name = $_POST['name'];
    if (empty($name)) {
        $errors[] = "Name is required";
    }

    // Validate email
    $email = $_POST['email'];
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }

    // Validate contact number
    $contact = $_POST['contact'];
    if (empty($contact) || !preg_match('/^\+?\d{10,}$/', $contact)) {
        $errors[] = "Valid contact number is required";
    }

    // Validate rooms
    $rooms = $_POST['rooms'];
    // if (!is_numeric($rooms) || $rooms < 1) {
    //     $errors[] = "Number of rooms must be a positive integer";
    // }

    // Validate guests
    $guests = $_POST['guests'];
    // if (!is_numeric($guests) || $guests < 1) {
    //     $errors[] = "Number of guests must be a positive integer";
    // }

    // Validate check-in and check-out dates
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    if (empty($check_in) || empty($check_out)) {
        $errors[] = "Check-in and check-out dates are required";
    } elseif (strtotime($check_in) >= strtotime($check_out)) {
        $errors[] = "Check-out date must be after check-in date";
    }

    if (empty($errors)) {
        // Data is valid, proceed with insertion
        $insert_sql = "INSERT INTO hotel_booking (`booking_id`, `name`, `email`, `contact`, `guests`, `roomno`, `check_in`, `check_out`, `Emailid`, `hid`)
    VALUES ('$bookingno', '$name', '$email', '$contact',  '$guests','$rooms', '$check_in', '$check_out', '$emailId', '$h__id')";

        if ($conn->query($insert_sql) === TRUE) {
            // Data inserted successfully
            header("Location: paymentbill.php?booking_id=$bookingno");
            exit;
        } else {
            // Error occurred while inserting data
            $errors = "Error" . mysqli_error($conn);
        }
    } else {
        // There are errors, print them as HTML

    }
}
// ama j ni tati  aama toh karu hamna jo database ma h ook Done hah
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Tours and Travels | hotel Booking</title>
    <!-- Google font -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,900" rel="stylesheet">
    <!-- Bootstrap -->
    <link type="text/css" rel="stylesheet" href="../css/bootstrap.min.css" />
    <!-- Custom stlylesheet -->
    <link type="text/css" rel="stylesheet" href="hotel.css" />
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
            margin-left: 20rem;
            margin-top: -10rem;
            margin-right: auto;
            position: absolute;
        }
    </style>
</head>

<body>
    <div id="error" class="section">
        <div id="booking" class="section">
            <div class="section-center">
            <?php
            
            if (!empty($errors)) {
                echo "<div class='error-message'> ";
                foreach ($errors as $key => $error) {
                    echo ($key > 0 ? ' | ' : '') . $error; // Separate errors with a pipe character
                }
                echo "</div>";
            }
            ?>
                <div class="container">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="booking-cta">
                                <h1>Make your reservation</h1>
                                <p>
                                    Welcome to our hotel booking homepage, where luxury meets convenience. Discover an array of exquisite accommodations tailored to elevate your travel experience.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-md-offset-1">
                            <div class="booking-form">
                                <form action="hotel.php?h_id=<?php echo htmlspecialchars($_SESSION['h_id'] = $_GET['h_id']); ?>" method="post">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input class="form-control" type="text" name="name" id="name">
                                                <span class="form-label">Name</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input class="form-control" type="email" name="email" id="email">
                                                <span class="form-label">Email</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input class="form-control" type="tel" name="contact" id="contact">
                                                <span class="form-label">contact</span>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <div class="form-group">
                                                <span class="form-label">Room No.</span>
                                                <select class="form-control" name="rooms" id="rooms">
                                                    <option value=""></option>
                                                    <option value="101">101</option>
                                                    <option value="102">102</option>
                                                    <option value="103">103</option>
                                                    <option value="201">201</option>
                                                    <option value="202">202</option>
                                                    <option value="203">203</option>
                                                    <option value="301">301</option>
                                                    <option value="302">302</option>
                                                    <option value="303">303</option>
                                                </select>
                                                <span class="select-arrow"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <div class="form-group">
                                                <span class="form-label">Guests</span>
                                                <select class="form-control" name="guests" id="guests">
                                                    <option value=""></option>
                                                    <option value="1 Person">1</option>
                                                    <option value="2 Person">2</option>
                                                    <option value="3 Person">3</option>
                                                </select>
                                                <span class="select-arrow"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input class="form-control" type="date" name="check_in" name="check_in">
                                                <span class="form-label">Check In</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input class="form-control" type="date" name="check_out" id="check_out">
                                                <span class="form-label">Check Out</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-btn">
                                        <input class="submit-btn" type="submit" name="book" value="book Now">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <script src="./js/jquery-2.1.4.min.js"></script>
        <script>
            $('.form-control').each(function() {
                floatedLabel($(this));
            });

            $('.form-control').on('input', function() {
                floatedLabel($(this));
            });

            function floatedLabel(input) {
                var $field = input.closest('.form-group');
                if (input.val()) {
                    $field.addClass('input-not-empty');
                } else {
                    $field.removeClass('input-not-empty');
                }
            }
        </script>
    </div>

</body><!-- This templates was made by Colorlib (https://colorlib.com) -->

</html>