<?php
session_start();
include("./include/config.php");
if (strlen($_SESSION['username']) == 0) {
    header('location:index.php');
    exit;
}
$userid = $_SESSION['username'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize input
    $currentPassword = $_POST["current_password"];
    $newPassword = $_POST["new_password"];
    $confirmPassword = $_POST["confirm_password"];

    // Prepare the SQL statement to retrieve the hashed password from the database
    $stmt = "SELECT password FROM admin WHERE username = '$userid'";
    $query = $conn->query($stmt);

    // Check if the query was successful
    if ($query) {
        // Check if there are any rows returned
        if ($query->num_rows > 0) {
            // Fetch the result row
            $row = $query->fetch_assoc();
            // Get the hashed password from the result
            $hashedPassword = $row['password'];

            // Verify if the current password provided matches the hashed password stored in the database
            if (password_verify($currentPassword, $hashedPassword)) {
                // Check if new password and confirm password match
                if ($newPassword !== $confirmPassword) {
                    $error = "New password and confirm password do not match.";
                } else {
                    // Hash the new password
                    $newHashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                    // Prepare the SQL statement to update the password in the database
                    $stmt = "UPDATE admin SET password = '$newHashedPassword' WHERE username = '$userid'";
                    // Execute the update query
                    if ($conn->query($stmt) === TRUE) {
                        // Redirect the user to a success page
                        header("Location: dashboard.php");
                        exit();
                    } else {
                        $error = "Error updating password: " . $conn->error;
                    }
                }
            } else {
                $error = "Current password is incorrect.";
            }
        } else {
            $error = "No user found with the provided username.";
        }
    } else {
        // Handle the query execution error
        $error = "Error executing query: " . $conn->error;
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="style.css">
    <title>Admin | Manage Page</title>
    <link href="./css/bootstrap.min.css" rel='stylesheet' type='text/css' />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap Core CSS -->
    <link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
    <!-- Custom CSS -->
    <link href="style.css" rel='stylesheet' type='text/css' />
    <link rel="stylesheet" href="css/morris.css" type="text/css" />
    <!-- Graph CSS -->
    <link href="css/font-awesome.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="js/jquery-2.1.4.min.js"></script>
    <!-- //jQuery -->
    <!-- tables -->
    <link rel="stylesheet" type="text/css" href="css/table-style.css" />
    <link rel="stylesheet" type="text/css" href="css/basictable.css" />
    <script type="text/javascript" src="js/jquery.basictable.min.js"></script>
    <!-- //tables -->
    <link href='https://fonts.googleapis.com/css?family=Roboto:700,500,300,100italic,100,400' rel='stylesheet' type='text/css' />
    <link href='https://fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
    <!-- lined-icons -->
    <link rel="stylesheet" href="icon-font.min.css" type='text/css' />
    <!-- //lined-icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css">
    <style>
        .error {
            color: red;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->

    <?php include('include/sidebar.php') ?>
    <!-- End of Sidebar -->

    <!-- Main Content -->
    <div class="content">
        <!-- Navbar -->

        <?php include('include/nav.php') ?>
        <!-- End of Navbar -->
        <main>
            <div class="header">
                <div class="left">
                    <h1>Change password</h1>
                    <ol class="breadcrumb">
                        <li>
                            <a href="dashborad.html">
                                home
                            </a>
                        </li><i class='bx bx-chevron-right'></i>
                        <li>
                            <a href="dashborad.html">
                                Manage Enquiries
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
            <div class="grid-form">
                <div class="grid-form1">
                    <!-- <h3>Update Page Data user</h3> -->
                    <?php if (isset($error)) {
                        echo "<p class='error' >$error</p>";
                    } ?>
                    <div class="tab-content">
                        <div class="tab-pane active" id="horizontal-form">
                            <form class="form-horizontal" name="package" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="focusedinput" class="col-sm-4 control-label">Current password</label>
                                    <div class="col-sm-6">
                                        <input type="password" class="form-control1" name="current_password" id="current_password" placeholder="" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="focusedinput" class="col-sm-4 control-label">New password</label>
                                    <div class="col-sm-6">
                                        <input type="password" class="form-control1" name="new_password" id="new_password" placeholder="" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="focusedinput" class="col-sm-4 control-label">Confirm password</label>
                                    <div class="col-sm-6">
                                        <input type="password" class="form-control1" name="confirm_password" id="confirm_password" placeholder="" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-8 col-sm-offset-2">
                                        <button type="submit" name="submit" value="Update" id="submit" class="btn-primary btn">Save changes</button>
                                    </div>
                                </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>

        </main>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/ jquery.min.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
        <!--js -->
        <script src="js/jquery.nicescroll.js"></script>
        <script src="js/scripts.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="js/bootstrap.min.js"></script>
        <!-- /Bootstrap Core JavaScript -->
        <script src="./js/index.js"></script>
</body>

</html>