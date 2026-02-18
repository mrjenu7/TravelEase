<?php
session_start();
include('./include/config.php');

if (strlen($_SESSION['username']) == 0) {
    header('location:index.php');
    exit(); // Stop execution after redirection
}

// Fetch data from the database for each status
$sqlPending = "SELECT b.*, p.*, u.FullName
               FROM flight_booking AS b 
               JOIN flight_package AS p ON b.fid = p.id 
               JOIN users AS u ON b.EmailId = u.EmailId
               WHERE b.Status = 0";
$resultPending = $conn->query($sqlPending);

$sqlConfirmed = "SELECT b.*, p.*, u.FullName
                FROM flight_booking AS b 
                JOIN flight_package AS p ON b.fid = p.id 
                JOIN users AS u ON b.EmailId = u.EmailId
                WHERE b.Status = 1";
$resultConfirmed = $conn->query($sqlConfirmed);

$sqlCancelled = "SELECT b.*, p.*, u.FullName
                FROM flight_booking AS b 
                JOIN flight_package AS p ON b.fid = p.id 
                JOIN users AS u ON b.EmailId = u.EmailId
                 WHERE b.Status = 2";
$resultCancelled = $conn->query($sqlCancelled);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Booking Details</title>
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
                    <h1>Booking Detail</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="dashborad.html">
                                Home
                            </a>
                        </li>
                        <i class='bx bx-chevron-right'></i>
                        Booking Detail
                        <li>
                    </ul>
                </div>
            </div>
            <div class="agile-grids grid-form1">
                <!-- Tables for each status -->
                <div class="agile-tables">
                    <div class="w3l-table-info">
                        <!-- Pending Bookings Table -->
                        <div class="panel-body">
                            <h2>Pending Bookings</h2>
                            <table class="table-1">
                                <!-- Table header -->
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>flight number</th>
                                        <th>Booking number</th>
                                        <th>Airline</th>
                                        <th>Status</th>
                                        <th>From to</th>
                                        <th>to lend</th>
                                        <th>price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Display pending bookings
                                    if ($resultPending->num_rows > 0) {
                                        $count =  1;
                                        while ($row = $resultPending->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $count++ . "</td>";
                                            echo "<td>" . $row["FullName"] . "</td>";
                                            echo "<td>" . $row["flightnumber"] . "</td>";
                                            echo "<td>" . $row["booking_id"] . "</td>";
                                            echo "<td>" . $row["airline"] . "</td>";
                                            echo "<td>";
                                            if ($row["status"] == 0) {
                                                echo "Pending";
                                            } elseif ($row["status"] == 1) {
                                                echo "Confirmed";
                                            } else {
                                                echo "Cancelled";
                                            }
                                            echo "</td>";
                                            echo "<td>" . $row["land"] . "</td>";
                                            echo "<td>" . $row["destination"] . "</td>";
                                            echo "<td>" . $row["price"] . "</td>";
                                            echo "<td><a href='bill.php?flid=" . $row["flightid"] . "'>View</a></td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='10' style='text-align:center;' >No records found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="agile-grids grid-form1">
                <div class="agile-tables">
                    <div class="w3l-table-info">
                        <!-- Confirmed Bookings Table -->
                        <div class="panel-body">
                            <h2>Confirmed Bookings</h2>
                            <table class="table-1">
                                <!-- Table header -->
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>flight number</th>
                                        <th>Booking number</th>
                                        <th>Airline</th>
                                        <th>Status</th>
                                        <th>From to</th>
                                        <th>to lend</th>
                                        <th>price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Display confirmed bookings
                                    if ($resultConfirmed->num_rows > 0) {
                                        $count =  1;
                                        while ($row = $resultConfirmed->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $count++ . "</td>";
                                            echo "<td>" . $row["FullName"] . "</td>";
                                            echo "<td>" . $row["flightnumber"] . "</td>";
                                            echo "<td>" . $row["booking_id"] . "</td>";
                                            echo "<td>" . $row["airline"] . "</td>";
                                            echo "<td>";
                                            if ($row["status"] == 0) {
                                                echo "Pending";
                                            } elseif ($row["status"] == 1) {
                                                echo "Confirmed";
                                            } else {
                                                echo "Cancelled";
                                            }
                                            echo "</td>";
                                            echo "<td>" . $row["land"] . "</td>";
                                            echo "<td>" . $row["destination"] . "</td>";
                                            echo "<td>" . $row["price"] . "</td>";
                                            echo "<td><a href='bill.php?flid=" . $row["flightid"]  . "'>View</a></td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='10' style='text-align:center;' >No records found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="agile-grids grid-form1">
                <div class="agile-tables">
                    <div class="w3l-table-info">

                        <!-- Cancelled Bookings Table -->
                        <div class="panel-body">
                            <h2>Cancelled Bookings</h2>
                            <table class="table-1">
                                <!-- Table header -->
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>flight number</th>
                                        <th>Booking number</th>
                                        <th>Airline</th>
                                        <th>Status</th>
                                        <th>From to</th>
                                        <th>to lend</th>
                                        <th>price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Display cancelled bookings
                                    if ($resultCancelled->num_rows > 0) {
                                        $count =  1;
                                        while ($row = $resultCancelled->fetch_assoc()) {
                                            echo "<tr>";
                                            
                                            echo "<td>" . $row['id'] . "</td>";
                                            echo "<td>" . $row["FullName"] . "</td>";
                                            echo "<td>" . $row["flightnumber"] . "</td>";
                                            echo "<td>" . $row["booking_id"] . "</td>";
                                            echo "<td>" . $row["airline"] . "</td>";
                                            echo "<td>";
                                            if ($row["status"] == 0) {
                                                echo "Pending";
                                            } elseif ($row["status"] == 1) {
                                                echo "Confirmed";
                                            } else {
                                                echo "Cancelled";
                                            }
                                            echo "</td>";
                                            echo "<td>" . $row["land"] . "</td>";
                                            echo "<td>" . $row["destination"] . "</td>";
                                            echo "<td>" . $row["price"] . "</td>";
                                            echo "<td><a href='bill.php?flid=" . $row["flightid"]  . "'>View</a></td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='10' style='text-align:center;' >No records found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
       
    </div>
</body>

</html>