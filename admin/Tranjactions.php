<?php

session_start();
error_reporting(0);
include('./include/config.php');

if (strlen($_SESSION['username']) == 0) {
    header('location:index.php');
    exit(); // Add this to stop execution after redirection
}
// Fetch data from the database
$sql = "SELECT * FROM payment";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Manage Packages</title>
    <link href="./css/bootstrap.min.css" rel='stylesheet' type='text/css' />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap Core CSS -->
    <link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
    <!-- Custom CSS -->
    <link href="style.css" rel='stylesheet' type='text/css' />
    <!-- <link href="style-1.css" rel='stylesheet' type='text/css' /> -->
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
    <link href='//fonts.googleapis.com/css?family=Roboto:700,500,300,100italic,100,400' rel='stylesheet' type='text/css' />
    <link href='//fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
    <!-- lined-icons -->
    <link rel="stylesheet" href="icon-font.min.css" type='text/css' />
    <!-- //lined-icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css">


</head>

<body>

    <!-- Sidebar -->
    <?php include('include/sidebar.php') ?>
    <!-- End of Sidebar -->

    <!-- Main Content -->
    <div class="content">
        <!-- Navbar -->
        <?php include('include/nav.php') ?>
        <!-- end of Navbar -->
        <main>
            <div class="header">
                <div class="left">
                    <h1>Transaction</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="dashborad.html">
                                Home<i class='bx bx-chevron-right'></i>Transaction
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <ul class="insights">

                <li>
                    <i class='bx bx-user'></i>
                    <span class="info">
                        <?php
                        $sqluser = "SELECT COUNT(payment_id) AS totalusers FROM payment";
                        // Prepare and execute the query
                        $query = $conn->query($sqluser);
                        // Check if there are any rows returned
                        if ($query->num_rows > 0) {
                            // Fetch the total count of listings
                            $row = $query->fetch_assoc();
                            $totalListings = $row['totalusers'];
                        ?>
                            <h3>
                                <?php echo $totalListings; ?>
                            </h3>
                        <?php  } else { ?>
                            <h3>
                                <?php echo "0"; ?>
                            </h3>
                        <?php  } ?>
                        <p></p>
                    </span>
                </li>
                <li>
                    <i class='bx bx-money'></i>
                    <span class="info">
                        <?php
                        $sqlmoney = "SELECT SUM(money) AS totalmoney FROM payment";
                        // Prepare and execute the query
                        $query = $conn->query($sqlmoney);
                        // Check if there are any rows returned
                        if ($query->num_rows > 0) {
                            // Fetch the total sum of money
                            $row = $query->fetch_assoc();
                            $totalmoney = $row['totalmoney'];
                        ?>
                            <h3>
                                Rs <?php echo $totalmoney; ?>
                            </h3>
                        <?php
                        } else {
                            echo "0 results";
                        }
                        ?>
                        <p>Transactions</p>
                    </span>
                </li>
            </ul>
            <div class="agile-grids grid-form1">
                <!-- tables -->

                <div class="agile-tables">
                    <div class="w3l-table-info">
                        <h2 class="text-center">Transaction</h2>
                        <div class="panel-body">
                            <table id="table" class="table-1">
                                <thead>
                                    <tr>
                                        <th>id</th>
                                        <th>Booking id</th>
                                        <th>Email</th>
                                        <th>money</th>
                                        <th>Card holder name</th>
                                        <th>Card number</th>
                                        <th>expiry date</th>
                                        <th>payment time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        $count = 1;
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row["payment_id"] . "</td>";
                                            echo "<td>" . $row["booking_id"] . "</td>";
                                            echo "<td>" . $row["Email"] . "</td>";
                                            echo "<td>" . $row["money"] . "</td>";
                                            echo "<td>" . $row["cardholder_name"] . "</td>";
                                            echo "<td>" . $row["card_number"] . "</td>";
                                            echo "<td>" . $row["expiry_date"] . "</td>";
                                            echo "<td>" . $row["time"] . "</td>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='8'>No records found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
        </main>
        <!--js -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
        <script src="js/jquery.nicescroll.js"></script>
        <script src="js/scripts.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="js/bootstrap.min