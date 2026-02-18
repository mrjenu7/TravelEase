<?php

include("./config.php");

$errors = array();

if (isset($_POST['signup'])) {
    // Validate Full Name
    if (empty($_POST['FullName'])) {
        $errors[] = "Full Name is required";
    } else {
        $fname = $_POST['FullName'];
    }

    // Validate Email
    $email = $_POST['EmailId'];


    // Validate Password
    $password = isset($_POST['Password']) ? $_POST['Password'] : '';
    if (empty($password)) {
        $errors[] = "Password is required";
    } else {
        // Validate email format
        $password_hash = password_hash($_POST['Password'], PASSWORD_BCRYPT);
    }

    // Validate Mobile Number
    $mobile = isset($_POST['MobileNo']) ? $_POST['MobileNo'] : '';
    if (empty($mobile)) {
        $errors[] = "Mobile Number is required";
    }

    // Validate Confirm Password
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    if (empty($confirm_password)) {
        $errors[] = "Confirm Password is required";
    } else {
        if (password_verify($confirm_password, $password_hash)) {
            // Passwords match
            // Proceed with your logic
        } else {
            // Passwords don't match
            $errors[] = "Passwords do not match";
        }
    }


    // If no errors, proceed with database insertion
    if (empty($errors)) {
        $hashed_password = password_hash($password_hash, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (FullName, EmailId, Password, MobileNo)
        VALUES ('$fname', '$email', '$hashed_password', '$mobile')";

        if ($conn->query($sql) === true) {

           
            header("Location:login.php");
        } else {
            $error_message = 'Error' . $conn->error;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="../assets/css/signin.css">
    <style>
        .error_message1 {
            color: red;
            font-size: 1rem;
            margin-top: 5px;
            margin-bottom: 600px;
            /* Add space below the text */
            text-align: center;
            border: 1px solid red;
            padding: 10px;
            border-radius: 5px;
            background-color: #ffe6e6;
            justify-content: space-between;
            position: absolute;
        }

        .success_message1 {
            color: green;
            font-size: 16px;
            margin-top: 5px;
            margin-bottom: 600px;
            text-align: center;
            border: 1px solid green;
            padding: 10px;
            border-radius: 5px;
            background-color: #e6ffe6;
            /* Light red background */
            position: absolute;
        }
    </style>
</head>

<body>
    <?php if (!empty($error_message)) : ?>
        <div class="error_message1"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <?php if (!empty($success_message)) : ?>
        <div class="success_message1"><?php echo $success_message; ?></div>
    <?php endif; ?>
    <?php
    // Initialize variables with empty values
    if (!empty($errors)) {
        echo '<div class="error_message1" id="error_message1">' . implode(", ", $errors) . '</div>';
    }

    ?>

    <div class="form-container">
        <h2>Register</h2>
        <form action="regi.php" method="post">
            <input type="text" id="FullName" name="FullName" placeholder="FULL NAME">
            <input type="text" id="EmailId" name="EmailId" placeholder="E-MAIL">
            <input type="password" id="Password" name="Password" placeholder="PASSWORD">
            <input type="text" id="MobileNo" name="MobileNo" placeholder="MOBILE NUMBER">
            <input type="password" id="confirm_password" name="confirm_password" placeholder="CONFIRM PASSWORD">
            <br> <input type="submit" name="signup" value="Register">
        </form>
        <p>By clicking you agree to our <a href="#" onclick="openPopup()">Terms & Conditions </a> and <a href="#" onclick="openPopup1()"> Privacy Policy</a></p>
        <p>Alreaday a account?<a href="./login.php">Login here </a></p>
    </div>
</body>

</html>
<style>
    /* Style for the popup */
    .popup {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        border: 1px solid #ccc;
        background-color: #fff;
        padding: 20px;
        z-index: 1000;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.5);
        /* Adding a shadow effect */
        max-width: 80%;
        /* Limiting the width of the popup */
        max-height: 80%;
        /* Limiting the height of the popup */
        overflow: auto;
        /* Adding scrollbar if content exceeds the popup's dimensions */
    }

    .popup1 {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        border: 1px solid #ccc;
        background-color: #fff;
        padding: 20px;
        z-index: 1000;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.5);
        /* Adding a shadow effect */
        max-width: 80%;
        /* Limiting the width of the popup */
        max-height: 80%;
        /* Limiting the height of the popup */
        overflow: auto;
        /* Adding scrollbar if content exceeds the popup's dimensions */
    }
</style>

<div id="popup" class="popup">
    <?php $sql = "SELECT * FROM termofco";
    $result = $conn->query($sql);

    // Check if there are rows in the result
    if ($result->num_rows > 0) {
        // Output data of each row
        while ($row = $result->fetch_assoc()) {
            echo "<h2>" . $row["title"] . "</h2>";

            // Split content into paragraphs
            $paragraphs = explode("\n", $row["content"]);
            foreach ($paragraphs as $paragraph) {
                echo "<p>" . $paragraph . "</p>";
            }

            //  echo "<p>Created at: " . $row["created_at"] . "</p>";
        }
    } else {
        echo "No about us information found.";
    } ?>

    <button onclick="closePopup()" class="submit">Close</button>
</div>

<script>
    function openPopup() {
        var popup = document.getElementById('popup');
        popup.style.display = 'block';
    }

    function closePopup() {
        var popup = document.getElementById('popup');
        popup.style.display = 'none';
    }
</script>
<div id="popup1" class="popup1">
    <?php $sql = "SELECT * FROM privacy_policy";
    $result = $conn->query($sql);
    if ($result === false) {
        die("Error executing the query: " . $conn->error);
    }
    // Check if there are rows in the result
    if ($result->num_rows > 0) {
        // Output data of each row
        while ($row = $result->fetch_assoc()) {
            echo "<h2>" . $row["title"] . "</h2>";

            // Split content into paragraphs
            $paragraphs = explode("\n", $row["content"]);
            foreach ($paragraphs as $paragraph) {
                echo "<p>" . $paragraph . "</p>";
            }

            // echo "<p>Created at: " . $row["created_at"] . "</p>";
        }
    } else {
        die("Error executing the query: " . $conn->error);
    } ?>
    <button onclick="closePopup1()" class="submit">Close</button>
</div>

<script>
    function openPopup1() {
        var popup = document.getElementById('popup1');
        popup.style.display = 'block';
    }

    function closePopup1() {
        var popup = document.getElementById('popup1');
        popup.style.display = 'none';
    }
</script>

<!--footer section ends-->