<?php
session_start();
include("./include/config.php");
if (strlen($_SESSION['username']) == 0) {
    header('location:index.php');
    exit;
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Admin Dashboard</title>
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

</head>

<body>


    <!-- Sidebar -->

    <?php // include('include/sidebar.php') ?>
    <!-- End of Sidebar -->

    <!-- Main Content -->
    <div class="content">
        <!-- Navbar -->
        <!-- Sidebar -->

        <?php include('include/sidebar.php') ?>
        <!-- End of Sidebar -->

        <?php include('include/nav.php') ?>
        <!-- End of Navbar -->

        <main>
            <div class="header">
                <div class="left">
                    <h1>Dashboard</h1>
                    <ol class="breadcrumb">
                        <li>
                            <a href="dashborad.php">
                                home
                            </a>
                        </li><i class='bx bx-chevron-right'></i>

                    </ol>
                </div>
            </div>

            <!-- Insights -->
            <ul class="insights">

                <li>
                    <i class='bx bx-user'></i>
                    <span class="info">
                        <?php
                        $sqluser = "SELECT COUNT(id) AS totalusers FROM users";
                        // Prepare and execute the query
                        $query = $conn->query($sqluser);
                        // Check if there are any rows returned
                        if ($query->num_rows > 0) {
                            // Fetch the total count of listings
                            $row = $query->fetch_assoc();
                            $totalListings = $row['totalusers'];
                        ?>
                            <h3>
                                <a href="./manage-user.php" style="color:black;" ><?php echo $totalListings; ?></a>
                            </h3>
                        <?php  } else {
                            echo "0 results";
                        } ?>
                        <p>Users</p>
                    </span>
                </li>
                <li><i class='bx bx-money'></i>
                    <span class="info">
                        <?php $sqlmoney = "SELECT COUNT(money) AS totalmoney FROM payment";
                        // Prepare and execute the query
                        $query = $conn->query($sqlmoney);
                        // Check if there are any rows returned
                        if ($query->num_rows > 0) {
                            // Fetch the total count of listings
                            $row = $query->fetch_assoc();
                            $totalmoney = $row['totalmoney'];
                        ?>
                            <h3>
                                <?php echo $totalmoney; ?>
                            </h3>
                        <?php  } else {
                            echo "0 results";
                        } ?>
                        <p>Transactions</p>
                    </span>
                </li>
                <li><i class='bx bx-book'></i>
                    <span class="info">
                        <?php $sqlbook = "SELECT
                                    (SELECT COUNT(busid) FROM bus_booking) AS totalbusbooking,
                                    (SELECT COUNT(bookid) FROM bookings) AS totaltourbooking,
                                    (SELECT COUNT(traid) FROM train_booking) AS totaltrainbooking,
                                    (SELECT COUNT(flightid) FROM flight_booking) AS totalflightbooking,
                                    (SELECT COUNT(hotid) FROM hotel_booking) AS totalhotelbooking;
                                    ";
                        // Prepare and execute the query
                        $query = $conn->query($sqlbook);
                        // Check if there are any rows returned
                        if ($query->num_rows > 0) {
                            // Fetch the total count of listings
                            $row = $query->fetch_assoc();
                            $totalbusbooking = $row['totalbusbooking'];
                            $totaltourbooking = $row['totaltourbooking'];
                            $totaltrainbooking = $row['totaltrainbooking'];
                            $totalflightbooking = $row['totalflightbooking'];
                            $totalhotelbooking = $row['totalhotelbooking'];
                            $totalbooking = $totalbusbooking + $totaltourbooking + $totaltrainbooking + $totalflightbooking + $totalhotelbooking;

                        ?>
                            <h3>
                                <?php echo $totalbooking; ?>
                            </h3>
                        <?php  } else {
                            echo "0 results";
                        } ?>
                        <p>Booking</p>
                    </span>
                </li>
                <li><i class='bx bx-briefcase'></i>
                    <span class="info">
                    <?php $sqlpackage = "SELECT
                                    (SELECT COUNT(id) FROM bus_package) AS totalbuspackage,
                                    (SELECT COUNT(id) FROM packages) AS totaltourpackage,
                                    (SELECT COUNT(id) FROM train_package) AS totaltrainpackage,
                                    (SELECT COUNT(id) FROM flight_package) AS totalflightpackage,
                                    (SELECT COUNT(id) FROM hotel_package) AS totalhotelpackage;
                                    ";
                        // Prepare and execute the query
                        $query = $conn->query($sqlpackage);
                        // Check if there are any rows returned
                        if ($query->num_rows > 0) {
                            // Fetch the total count of listings
                            $row = $query->fetch_assoc();
                            $totalbuspackage = $row['totalbuspackage'];
                            $totaltourpackage = $row['totaltourpackage'];
                            $totaltrainpackage = $row['totaltrainpackage'];
                            $totalflightpackage = $row['totalflightpackage'];
                            $totalhotelpackage = $row['totalhotelpackage'];
                            $totalpackage = $totalbuspackage + $totaltourpackage + $totaltrainpackage + $totalflightpackage + $totalhotelpackage;

                        ?>
                            <h3>
                                <?php echo $totalpackage; ?>
                            </h3>
                        <?php  } else {
                            echo "0 results";
                        } ?>
                        <p>Total Package</p>
                    </span>
                </li>
                <li><i class='bx bx-folder'></i>
                    <span class="info">
                    <?php $sqlissue = "SELECT COUNT(id) AS totalissue FROM inquiries";
                        // Prepare and execute the query
                        $query = $conn->query($sqlissue);
                        // Check if there are any rows returned
                        if ($query->num_rows > 0) {
                            // Fetch the total count of listings
                            $row = $query->fetch_assoc();
                            $totalissue = $row['totalissue'];
                        ?>
                            <h3>
                                <?php echo $totalissue; ?>
                            </h3>
                        <?php  } else {
                            echo "0 results";
                        } ?>
                        <p>Issues Raized</p>
                    </span>
                </li>
            </ul>
            

            

               

            </div>

        </main>

    </div>
    <div class="loader-container">
        <div class="loader"></div>
    </div>
    <!--js -->
    <!-- jquery cdn link -->


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/ jquery.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
    <script src="js/jquery.nicescroll.js"></script>
    <script src="js/scripts.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="js/bootstrap.min.js"></script>
    <!-- /Bootstrap Core JavaScript -->
    <script src="./js/index.js"></script>
    <!-- Loader JavaScript -->

</body>

</html>