<?php
session_start();
error_reporting(0);
include('./include/config.php');

if (strlen($_SESSION['username']) == 0) {
    header('location:index.php');
    exit;
}
//cancel booking
if (isset($_REQUEST['toid'])) {
    $toid = intval($_GET['toid']);
    $status = "2";
    $payment = "2";
    $sql = "UPDATE bookings SET Status=$status,payment=$payment WHERE bookid=$toid";
    // $can = "UPDATE payment SET money=$less";
    $result = $conn->query($sql);
    echo "<script>alert('Booking Successfully Cancelled');</script>";
    echo "<script type='text/javascript'> document.location = 'dashboard.php'; </script>";
}

if (isset($_REQUEST['cfid'])) {
    $cfid = intval($_GET['cfid']);
    $status = "2";
    $payment = "2";
    $number = $fless; // Your positive integer
    $negativeNumber = $number * -1; // Convert to negative
    $sql = "UPDATE flight_booking SET Status=$status ,payment=$payment WHERE flightid=$cfid";
    $sql2 = "UPDATE payment SET money=$negativeNumber WHERE booking_id=(SELECT booking_id FROM flight_booking WHERE flightid=$cfid)";
    $result = $conn->query($sql);
    echo "<script>alert('Booking Successfully Cancelled');</script>";
    echo "<script type='text/javascript'> document.location = 'dashboard.php'; </script>";
}

if (isset($_REQUEST['cbus'])) {
    $cbus = intval($_GET['cbus']);
    $status = "2";
    $payment = "2";
    $sql = "UPDATE bus_booking SET Status=$status,payment=$payment WHERE busid=$cbus";
    $result = $conn->query($sql);
    echo "<script>alert('Booking Successfully Cancelled');</script>";
    echo "<script type='text/javascript'> document.location = 'dashboard.php'; </script>";
}

if (isset($_REQUEST['ctid'])) {
    $ctid = intval($_GET['ctid']);
    $status = "2";
    $payment = "2";
    $sql = "UPDATE train_booking SET Status=$status,payment=$payment WHERE traid=$ctid";
    $result = $conn->query($sql);
    echo "<script>alert('Booking Successfully Cancelled');</script>";
    echo "<script type='text/javascript'> document.location = 'dashboard.php'; </script>";
}

if (isset($_REQUEST['chid'])) {
    $chid = intval($_GET['chid']);
    $status = "2";
    $payment = "2";
    $sql = "UPDATE hotel_booking SET Status=$status,payment=$payment WHERE hotid=$chid";
    $result = $conn->query($sql);
    echo "<script>alert('Booking Successfully Cancelled');</script>";
    echo "<script type='text/javascript'> document.location = 'dashboard.php'; </script>";
}





//confirm booking 


if (isset($_REQUEST['baeid'])) {
    $baeid = intval($_GET['baeid']);
    $status = "1";
    $sql = "UPDATE bus_booking SET Status=$status WHERE busid=$baeid";
    $result = $conn->query($sql);
    echo "<script>alert('Booking Successfully Confirmed');</script>";

    echo "<script type='text/javascript'> document.location = 'bill.php?busid=" . $baeid . "&bcid=" . $baeid . "'; </script>";
    // echo "<script type='text/javascript'> document.location = 'dashboard.php; </script>";
}


if (isset($_REQUEST['taeid'])) {
    $taeid = intval($_GET['taeid']);
    $status = "1";
    $sql = "UPDATE bookings SET status=$status WHERE bookid=$taeid";
    $result = $conn->query($sql);
    echo "<script>alert('Booking Successfully Confirmed');</script>";
    echo "<script type='text/javascript'> document.location = 'bill.php?bid=" . $taeid . "&tcid=" . $taeid . "'; </script>";
    // echo "<script type='text/javascript'> document.location = 'dashboard.php; </script>";
    //
}


if (isset($_REQUEST['traeid'])) {
    $traeid = intval($_GET['traeid']);
    $status = "1";
    $sql = "UPDATE train_booking SET Status=$status WHERE traid=$traeid";
    $result = $conn->query($sql);
    echo "<script>alert('Booking Successfully Confirmed');</script>";
    // echo "<script type='text/javascript'> document.location = 'dashboard.php; </script>";
    echo "<script type='text/javascript'> document.location = 'bill.php?trid=" . $traeid . "&trcid=" . $traeid . "'; </script>";
}


if (isset($_REQUEST['haeid'])) {
    $haeid = intval($_GET['haeid']);
    $status = "1";
    $sql = "UPDATE hotel_booking SET Status=$status WHERE hotid=$haeid";
    $result = $conn->query($sql);
    echo "<script>alert('Booking Successfully Confirmed');</script>";
    // echo "<script type='text/javascript'> document.location = 'dashboard.php; </script>";
    echo "<script type='text/javascript'> document.location = 'bill.php?hoid=" . $haeid . "&hcid=" . $haeid . "'; </script>";
}


if (isset($_REQUEST['faeid'])) {
    $faeid = intval($_GET['faeid']);
    $status = "1";
    $sql = "UPDATE flight_booking SET Status=$status WHERE flightid=$faeid";
    $result = $conn->query($sql);
    echo "<script>alert('Booking Successfully Confirmed');</script>";
    // echo "<script type='text/javascript'> document.location = 'dashboard.php; </script>";
    echo "<script type='text/javascript'> document.location = 'bill.php?flid=" . $faeid . "&fcid=" . $faeid . "'; </script>";
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Create Package</title>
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
                        </li><i class='bx bx-chevron-right'></i>
                        Booking Detail
                        <li>
                    </ul>
                </div>
            </div>

            <div class="agile-grids grid-form1">
                <!-- tables -->
                <div class="agile-tables">
                    <div class="w3l-table-info">
                        <div class="panel-body">
                            <div id="print">
                                <table border="1" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                                    <tbody>
                                        <?php

                                        if (isset($_GET['flid']) && !empty($_GET['flid'])) {
                                            $flid = intval($_GET['flid']);
                                            $sql = "SELECT b.*, p.*, u.* , t.* 
                                                    FROM flight_booking AS b 
                                                    JOIN payment as t on b.booking_id=t.booking_id
                                                    JOIN flight_package AS p ON b.fid = p.id 
                                                    JOIN users AS u ON b.EmailId = u.EmailId
                                            WHERE b.flightid = $flid";
                                            $resultCancelled = $conn->query($sql);
                                            if ($resultCancelled) {
                                                if ($resultCancelled->num_rows > 0) {
                                                    while ($row = $resultCancelled->fetch_assoc()) { ?>
                                                        <?php $fless = $row['money']   ?>
                                                        <h3 style="text-align:center; color:red">#<?php echo htmlentities($row['booking_id']); ?> Booking Details</h3>
                                                        <tr>
                                                            <th colspan="4" style="text-align:center;color:white">User Details</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Booking No.</th>
                                                            <td><?php echo htmlentities($row['booking_id']); ?></td>
                                                            <th>Name</th>
                                                            <td><?php echo htmlentities($row['FullName']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Email Id</th>
                                                            <td><?php echo htmlentities($row['EmailId']); ?></td>
                                                            <th>Contact No</th>
                                                            <td><?php echo htmlentities($row['phoneno']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Address</th>
                                                            <td><?php echo htmlentities($row['Address']); ?></td>
                                                            <th>City</th>
                                                            <td><?php echo htmlentities($row['City']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Country</th>
                                                            <td><?php echo htmlentities($row['Country']); ?></td>

                                                        </tr>

                                                        <tr>
                                                            <th colspan="4" style="text-align:center;color:white">Booking Details</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Airline</th>
                                                            <td><?php echo htmlentities($row['airline']); ?></td>
                                                            <th>flight number</th>
                                                            <td><?php echo htmlentities($row['flightnumber']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>From date</th>
                                                            <td><?php echo htmlentities($row['land']); ?></td>
                                                            <?php $todate = date('Y-m-d', strtotime($row['form_date'] . ' + ' . $row['days'] . ' days')); ?>
                                                            <th>TO Date</th>
                                                            <td><?php echo htmlentities($row['destination']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>take off time</th>
                                                            <td><?php echo htmlentities($row['take_offtime']); ?></td>
                                                            <!-- <th>Booking date</th>
                                                            <td><?php // echo htmlentities($row['money']); 
                                                                ?></td> -->
                                                            <!-- $todate = date('Y-m-d', strtotime($row['form_date'] . ' * ' . $row['days'] . ' days')); ?> -->
                                                        </tr>


                                                        <tr>
                                                            <th>Booking Status</th>
                                                            <td><?php if ($row['status'] == 0) {
                                                                    echo htmlentities('Not Confirmed yet');
                                                                } else if ($row['status'] == 1) {
                                                                    echo htmlentities('Confirmed');
                                                                } else {
                                                                    echo htmlentities('Cancelled');
                                                                } ?></td>
                                                            <th>Last Update Date</th>
                                                            <td><?php echo htmlentities($row['passengers']); ?></td>
                                                            <!-- <?php // $grandtotal = $row['money'] * $row['passengers']; 
                                                                    ?> -->


                                                        </tr>
                                                        <tr>
                                                            <th colspan="3" style="text-align:center">Grand Total</th>
                                                            <td><?php
                                                                // echo htmlentities($row['money']);
                                                                if ($row['payment'] == 1) {
                                                                    echo   htmlentities($row['money']);
                                                                } else {
                                                                    $less = $row['money'];
                                                                    $subtotal = $less * -1;
                                                                    echo '<div style="color: red;" >' . htmlentities($subtotal) . '</div>';
                                                                }
                                                                ?></td>

                                                        </tr>
                                                        <tr>
                                                            <td style="text-align:center" colspan="4">
                                                                <?php if ($row['status'] == 0) {
                                                                    if (!isset($_GET['fcid'])) {
                                                                ?>
                                                                        <a href="bill.php?faeid=<?php echo htmlentities($row['flightid']); ?>" onclick="return confirm('Do you really want to Confirm this booking')" class="btn btn-primary"> Confirm Booking</a>

                                                                    <?php
                                                                    }
                                                                } elseif ($row['status'] == 1) {
                                                                    if (!isset($_GET['cfid'])) {
                                                                    ?>
                                                                        <a href="bill.php?cfid=<?php echo htmlentities($row['flightid']); ?>" onclick="return confirm('Do you really want to Cancel this Booking')" class="btn btn-danger"> Cancel Booking</a>
                                                                <?php }
                                                                } ?>
                                                            </td>
                                                        </tr>

                                                    <?php
                                                    }
                                                } else {
                                                    echo "No rows found.";
                                                }
                                            } else {
                                                // Handle query execution error
                                                echo "Error executing query: " . $conn->error;
                                            }
                                        } elseif (isset($_GET['bid']) && !empty($_GET['bid'])) {
                                            $bid = intval($_GET['bid']);
                                            $sql = "SELECT u.*, p.*, b.*
                                                    FROM bookings AS b
                                                    JOIN packages AS p ON p.id = b.booking_id
                                                    JOIN users AS u ON u.EmailId = b.EmailId
                                                    WHERE b.bookid = $bid";

                                            $resultCancelled = $conn->query($sql);
                                            if ($resultCancelled) {
                                                if ($resultCancelled->num_rows > 0) {
                                                    while ($row = $resultCancelled->fetch_assoc()) { ?>
                                                        <h3 style="text-align:center; color:red">#<?php echo htmlentities($row['booking_number']); ?> Booking Details</h3>
                                                        <tr>
                                                            <th colspan="4" style="text-align:center;color:white">User Details</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Booking No.</th>
                                                            <td><?php echo htmlentities($row['booking_number']); ?></td>
                                                            <th>Name</th>
                                                            <td><?php echo htmlentities($row['FullName']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Email Id</th>
                                                            <td><?php echo htmlentities($row['EmailId']); ?></td>
                                                            <th>Contact No</th>
                                                            <td><?php echo htmlentities($row['MoblieNo']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Address</th>
                                                            <td><?php echo htmlentities($row['Address']); ?></td>
                                                            <th>City</th>
                                                            <td><?php echo htmlentities($row['City']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Country</th>
                                                            <td><?php echo htmlentities($row['Country']); ?></td>

                                                        </tr>

                                                        <tr>
                                                            <th colspan="4" style="text-align:center;color:white">Booking Details</th>
                                                        </tr>
                                                        <tr>
                                                            <th>package Name</th>
                                                            <td><?php echo htmlentities($row['package_name']); ?></td>
                                                            <th>package id</th>
                                                            <td><?php echo htmlentities($row['booking_id']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>From date</th>
                                                            <td><?php echo htmlentities($row['from_date']); ?></td>
                                                            <?php $todate = date('Y-m-d', strtotime($row['form_date'] . ' + ' . $row['days'] . ' days')); ?>
                                                            <th>TO Date</th>
                                                            <td><?php echo htmlentities($todate); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>days</th>
                                                            <td><?php echo htmlentities($row['days']); ?></td>
                                                            <th>Booking date</th>
                                                            <td><?php echo htmlentities($row['booking_time']); ?></td>
                                                        </tr>


                                                        <tr>
                                                            <th>Booking Status</th>
                                                            <td><?php if ($row['status'] == 0) {
                                                                    echo htmlentities('Not Confirmed yet');
                                                                } else if ($row['status'] == 1) {
                                                                    echo htmlentities('Confirmed');
                                                                } else {
                                                                    echo htmlentities('Cancelled');
                                                                } ?></td>
                                                            <th>payment</th>
                                                            <td><?php if ($row['payment'] == 0) {
                                                                    echo htmlentities('unpay');
                                                                } else {
                                                                    echo htmlentities('payed');
                                                                } ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="3" style="text-align:center">Grand Total</th>
                                                            <td><?php

                                                                // echo htmlentities($row['money']);
                                                                if ($row['payment'] == 1) {
                                                                    echo   htmlentities($row['package_price']);
                                                                } else {
                                                                    $less = $row['package_price'];
                                                                    $subtotal = $less * -1;
                                                                    echo '<div style="color: red;" >' . htmlentities($subtotal) . '</div>';
                                                                }
                                                                ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td style="text-align:center" colspan="4">
                                                                <?php
                                                                if ($row['status'] == 0) {
                                                                    if (!isset($_GET['bid'])) {
                                                                ?>
                                                                        <a href="bill.php?taeid=<?php echo htmlentities($row['bookid']); ?>" onclick="return confirm('Do you really want to Confirm this booking')" class="btn btn-primary"> Confirm Booking</a>
                                                                    <?php  }
                                                                } elseif ($row['status'] == 1) {
                                                                    if (!isset($_GET['toid'])) {
                                                                    ?>
                                                                        <a href="bill.php?toid=<?php echo htmlentities($row['bookid']); ?>" onclick="return confirm('Do you really want to Cancel this Booking')" class="btn btn-danger"> Cancel Booking</a>
                                                                <?php }
                                                                } ?>
                                                            </td>
                                                        </tr>

                                                    <?php

                                                    }
                                                } else {
                                                    echo "No rows found.";
                                                }
                                            } else {
                                                // Handle query execution error
                                                echo "Error executing query: " . $conn->error;
                                            }
                                        } elseif (isset($_GET['busid']) && !empty($_GET['busid'])) {
                                            $busid = intval($_GET['busid']);
                                            $sql = "SELECT u.*, p.*, b.*
                                                    FROM bus_booking AS b
                                                    JOIN bus_package AS p ON p.id = b.buid
                                                    JOIN users AS u ON u.EmailId = b.userEmail
                                                    WHERE b.busid = $busid";

                                            $resultCancelled = $conn->query($sql);
                                            if ($resultCancelled) {
                                                if ($resultCancelled->num_rows > 0) {
                                                    while ($row = $resultCancelled->fetch_assoc()) { ?>
                                                        <h3 style="text-align:center; color:red">#<?php echo htmlentities($row['booking_id']); ?> Booking Details</h3>
                                                        <tr>
                                                            <th colspan="4" style="text-align:center;color:white">User Details</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Booking No.</th>
                                                            <td><?php echo htmlentities($row['booking_id']); ?></td>
                                                            <th>Name</th>
                                                            <td><?php echo htmlentities($row['name']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Email Id</th>
                                                            <td><?php echo htmlentities($row['EmailId']); ?></td>
                                                            <th>Contact No</th>
                                                            <td><?php echo htmlentities($row['phoneno']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Address</th>
                                                            <td><?php echo htmlentities($row['Address']); ?></td>
                                                            <th>City</th>
                                                            <td><?php echo htmlentities($row['City']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Country</th>
                                                            <td><?php echo htmlentities($row['Country']); ?></td>

                                                        </tr>

                                                        <tr>
                                                            <th colspan="4" style="text-align:center;color:white">Booking Details</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Bus Name</th>
                                                            <td><?php echo htmlentities($row['bus_name']); ?></td>
                                                            <th>package id</th>
                                                            <td><?php echo htmlentities($row['buid']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>From date</th>
                                                            <td><?php echo htmlentities($row['from_location']); ?></td>
                                                            <?php // $todate = date('Y-m-d', strtotime($row['form_date'] . ' + ' . $row['days'] . ' days')); 
                                                            ?>
                                                            <th>TO Date</th>
                                                            <td><?php echo htmlentities($row['to_location']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>seat no</th>
                                                            <td><?php echo htmlentities($row['no_of_seats']); ?></td>
                                                            <th>Booking date</th>
                                                            <td><?php echo htmlentities($row['date']); ?></td>
                                                        </tr>


                                                        <tr>
                                                            <th>Booking Status</th>
                                                            <td><?php if ($row['status'] == 0) {
                                                                    echo htmlentities('Not Confirmed yet');
                                                                } else if ($row['status'] == 1) {
                                                                    echo htmlentities('Confirmed');
                                                                } else {
                                                                    echo htmlentities('Cancelled');
                                                                } ?></td>
                                                            <th>Last Update Date</th>
                                                            <td>#Last Update Date</td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="3" style="text-align:center">Grand Total</th>
                                                            <td><?php if ($row['payment'] == 1) {
                                                                    echo   htmlentities($row['money']);
                                                                } else {
                                                                    $less = $row['money'];
                                                                    $subtotal = $less * -1;
                                                                    echo '<div style="color: red;" >' . htmlentities($subtotal) . '</div>';
                                                                }  ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td style="text-align:center" colspan="4">
                                                                <?php
                                                                if ($row['status'] == 0) {
                                                                    if (!isset($_GET['bcid'])) {
                                                                ?>
                                                                        <a href="bill.php?baeid=<?php echo htmlentities($row['busid']); ?>" onclick="return confirm('Do you really want to Confirm this booking')" class="btn btn-primary"> Confirm Booking</a>
                                                                    <?php
                                                                    }
                                                                } elseif ($row['status'] == 1) {
                                                                    if (!isset($_GET['cbus'])) {
                                                                    ?>
                                                                        <a href="bill.php?cbus=<?php echo htmlentities($row['busid']); ?>" onclick="return confirm('Do you really want to Cancel this Booking')" class="btn btn-danger"> Cancel Booking</a>
                                                                <?php }
                                                                } ?>
                                                            </td>
                                                        </tr>
                                                    <?php
                                                    }
                                                } else {
                                                    echo "No rows found.";
                                                }
                                            } else {
                                                // Handle query execution error
                                                echo "Error executing query: " . $conn->error;
                                            }
                                        } elseif (isset($_GET['trid']) && !empty($_GET['trid'])) {
                                            $trid = intval($_GET['trid']);

                                            $sql = "SELECT b.*, p.*, u.*
                                                    FROM train_booking AS b 
                                                    JOIN train_package AS p ON b.tid = p.id 
                                                    JOIN users AS u ON b.userEmail = u.EmailId
                                            WHERE b.traid = $trid";
                                            $resultCancelled = $conn->query($sql);
                                            if ($resultCancelled) {
                                                if ($resultCancelled->num_rows > 0) {
                                                    while ($row = $resultCancelled->fetch_assoc()) { ?>
                                                        <h3 style="text-align:center; color:red">#<?php echo htmlentities($row['booking_id']); ?> Booking Details</h3>
                                                        <tr>
                                                            <th colspan="4" style="text-align:center;color:white">User Details</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Booking No.</th>
                                                            <td><?php echo htmlentities($row['booking_id']); ?></td>
                                                            <th>Name</th>
                                                            <td><?php echo htmlentities($row['FullName']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Email Id</th>
                                                            <td><?php echo htmlentities($row['EmailId']); ?></td>
                                                            <th>Contact No</th>
                                                            <td><?php echo htmlentities($row['phoneno']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Address</th>
                                                            <td><?php echo htmlentities($row['Address']); ?></td>
                                                            <th>City/Country</th>
                                                            <td><?php echo htmlentities($row['City'] . "/" . $row['Country']); ?></td>
                                                        </tr>


                                                        <tr>
                                                            <th colspan="4" style="text-align:center;color:white">Booking Details</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Train name</th>
                                                            <td><?php echo htmlentities($row['train_name']); ?></td>
                                                            <th>train id</th>
                                                            <td><?php echo htmlentities($row['tid']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>departure/arrival time</th>
                                                            <td><?php echo htmlentities($row['departure_time'] . "/" . $row['arrival_time']);  ?></td>
                                                            <?php //$todate = date('Y-m-d', strtotime($row['form_date'] . ' + ' . $row['days'] . ' days')); 
                                                            ?>
                                                            <th>Start to end station</th>
                                                            <td><?php echo htmlentities($row['starting_place'] . "  to  " . $row['destination_place']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>adults</th>
                                                            <td><?php echo htmlentities($row['adult']); ?></td>
                                                            <th>children</th>
                                                            <td><?php echo htmlentities($row['children']); ?></td>
                                                            <!-- $todate = date('Y-m-d', strtotime($row['form_date'] . ' * ' . $row['days'] . ' days')); ?> -->
                                                        </tr>


                                                        <tr>
                                                            <th>Booking Status</th>
                                                            <td><?php if ($row['status'] == 0) {
                                                                    echo htmlentities('Not Confirmed yet');
                                                                } else if ($row['status'] == 1) {
                                                                    echo htmlentities('Confirmed');
                                                                } else {
                                                                    echo htmlentities('Cancelled');
                                                                } ?></td>
                                                            <th>price</th>
                                                            <td><?php echo htmlentities($row['fare']); ?></td>
                                                            <?php $adult = $row['adult'];
                                                            $children = $row['children'];
                                                            $fullprice = $row['fare'];
                                                            $harfprice = $fullprice / 2;
                                                            $grandtotal = ($adult * $fullprice) + ($children * $harfprice);
                                                            ?>


                                                        </tr>
                                                        <tr>
                                                            <th colspan="3" style="text-align:center">Grand Total</th>
                                                            <td><?php if ($row['payment'] == 1) {
                                                                    echo   htmlentities($grandtotal);
                                                                } else {
                                                                    $less = $grandtotal;
                                                                    $subtotal = $less * -1;
                                                                    echo '<div style="color: red;" >' . htmlentities($subtotal) . '</div>';
                                                                }
                                                                ?></td>
                                                        </tr>

                                                        <tr>
                                                            <td style="text-align:center" colspan="4">
                                                                <?php
                                                                if ($row['status'] == 0) {
                                                                    if (!isset($_GET['trcid'])) {
                                                                ?>
                                                                        <a href="bill.php?traeid=<?php echo htmlentities($row['traid']); ?>" onclick="return confirm('Do you really want to Confirm this booking')" class="btn btn-primary"> Confirm Booking</a>
                                                                    <?php }
                                                                }
                                                                if ($row['status'] == 1) {
                                                                    if (!isset($_GET['chid'])) { ?>
                                                                        <a href="bill.php?ctid=<?php echo htmlentities($row['traid']); ?>" onclick="return confirm('Do you really want to Cancel this Booking')" class="btn btn-danger"> Cancel Booking</a>

                                                                <?php }
                                                                } ?>

                                                            </td>
                                                        </tr>

                                                    <?php
                                                    }
                                                } else {
                                                    echo "No rows found.";
                                                }
                                            } else {
                                                // Handle query execution error
                                                echo "Error executing query: " . $conn->error;
                                            }
                                        } else if (isset($_GET['hoid']) && !empty($_GET['hoid'])) {
                                            $hoid = intval($_GET['hoid']);
                                            $sql = "SELECT b.*, p.*, u.*
                                                    FROM hotel_booking AS b 
                                                    JOIN hotel_package AS p ON b.hid = p.id 
                                                    JOIN users AS u ON b.EmailId = u.EmailId
                                                    WHERE b.hotid = $hoid";
                                            $resultCancelled = $conn->query($sql);
                                            if ($resultCancelled) {
                                                if ($resultCancelled->num_rows > 0) {
                                                    while ($row = $resultCancelled->fetch_assoc()) { ?>
                                                        <h3 style="text-align:center; color:red">#<?php echo htmlentities($row['booking_id']); ?> Booking Details</h3>
                                                        <tr>
                                                            <th colspan="4" style="text-align:center;color:white">User Details</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Booking No.</th>
                                                            <td><?php echo htmlentities($row['booking_id']); ?></td>
                                                            <th>Name</th>
                                                            <td><?php echo htmlentities($row['name']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Email Id</th>
                                                            <td><?php echo htmlentities($row['EmailId']); ?></td>
                                                            <th>Contact No</th>
                                                            <td><?php echo htmlentities($row['contact']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Address</th>
                                                            <td><?php echo htmlentities($row['Address']); ?></td>
                                                            <th>City</th>
                                                            <td><?php echo htmlentities($row['City']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Country</th>
                                                            <td><?php echo htmlentities($row['Country']); ?></td>

                                                        </tr>

                                                        <tr>
                                                            <th colspan="4" style="text-align:center;color:white">Booking Details</th>
                                                        </tr>
                                                        <tr>
                                                            <th>hotel name</th>
                                                            <td><?php echo htmlentities($row['hotelname']); ?></td>
                                                            <th>hotel number</th>
                                                            <td><?php echo htmlentities($row['id']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>check in date</th>
                                                            <td><?php echo htmlentities($row['check_in']); ?></td>
                                                            <?php $todate = date('Y-m-d', strtotime($row['form_date'] . ' + ' . $row['days'] . ' days')); ?>
                                                            <th>check out Date</th>
                                                            <td><?php echo htmlentities($row['check_out']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>class</th>
                                                            <td><?php echo htmlentities($row['roomtype']); ?></td>
                                                            <th>Booking price</th>
                                                            <td><?php echo htmlentities($row['money']); ?></td>
                                                            <!-- $todate = date('Y-m-d', strtotime($row['form_date'] . ' * ' . $row['days'] . ' days')); ?> -->
                                                        </tr>


                                                        <tr>
                                                            <th>Booking Status</th>
                                                            <td><?php if ($row['status'] == 0) {
                                                                    echo htmlentities('Not Confirmed yet');
                                                                } else if ($row['status'] == 1) {
                                                                    echo htmlentities('Confirmed');
                                                                } else {
                                                                    echo htmlentities('Cancelled');
                                                                } ?></td>
                                                            <th>guests</th>
                                                            <td><?php echo htmlentities($row['guests']); ?></td>
                                                            <?php $grandtotal = $row['money'] * $row['guests']; ?>


                                                        </tr>
                                                        <tr>
                                                            <th colspan="3" style="text-align:center">Grand Total</th>
                                                            <td><?php if ($row['payment'] == 1) {
                                                                    echo   htmlentities($grandtotal);
                                                                } else {
                                                                    $less = $grandtotal;
                                                                    $subtotal = $less * -1;
                                                                    echo '<div style="color: red;" >' . htmlentities($subtotal) . '</div>';
                                                                } ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td style="text-align:center" colspan="4">
                                                                <?php if ($row['status'] == 0) {
                                                                    if (!isset($_GET['hcid'])) {
                                                                ?>
                                                                        <a href="bill.php?haeid=<?php echo htmlentities($row['hotid']); ?>" onclick="return confirm('Do you really want to Confirm this booking')" class="btn btn-primary"> Confirm Booking</a>
                                                                    <?php }
                                                                }
                                                                if ($row['status'] == 1) {
                                                                    if (!isset($_GET['chid'])) { ?>
                                                                        <a href="bill.php?chid=<?php echo htmlentities($row['hotid']); ?>" onclick="return confirm('Do you really want to Cancel this Booking')" class="btn btn-danger"> Cancel Booking</a>
                                                                <?php }
                                                                } ?>
                                                            </td>
                                                        </tr>

                                        <?php
                                                    }
                                                } else {
                                                    echo "No rows found.";
                                                }
                                            } else {
                                                // Handle query execution error
                                                echo "Error executing query: " . $conn->error;
                                            }
                                        } else {
                                            echo "Invalid booking ID.";
                                        }  ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- <form method="post"> -->
                            <!-- <input name="Submit2" type="submit" class="btn btn-primary" value="Print" onClick="printDiv();" style="cursor: pointer;" /> -->
                            <!-- <style>
                                /* Define a CSS class to hide elements */
                                .hide {
                                    display: none;
                                }
                            </style> -->
                            <button class="btn btn-primary" onclick="printDiv()">Print Div</button>
                            <!-- </form> -->

                            <script>
                                function printDiv() {
                                    // Step 1: Identify the div you want to print
                                    var divToPrint = document.getElementById('print');

                                    // Step 2: Hide all other elements on the page
                                    var elementsToHide = document.body.querySelectorAll(':not(#print)');
                                    elementsToHide.forEach(function(element) {
                                        element.classList.add('hide');
                                    });

                                    // Step 3: Call the print() method
                                    window.print();

                                    // Step 4: After printing, restore the page to its original state
                                    elementsToHide.forEach(function(element) {
                                        element.classList.remove('hide');
                                    });
                                }
                            </script>
                        </div>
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
        <script src="js/bootstrap.min.js"></script>
        <!-- /Bootstrap Core JavaScript -->
        <script src="./js/index.js"></script>
</body>

</html>