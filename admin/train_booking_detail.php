<?php
session_start();
error_reporting(0);
include('./include/config.php');

if (strlen($_SESSION['username']) == 0) {
    header('location:index.php');
    exit(); // Add this to stop execution after redirection
}
if (isset($_REQUEST['eid'])) {
    $eid = intval($_GET['eid']);
    $status = "2";
    $sql = "UPDATE bookings SET Status=$status WHERE id=$eid";
    $result = $conn->query($sql);
    echo "<script>alert('Booking Successfully Cancelled');</script>";
    echo "<script type='text/javascript'> document.location = 'cancel-package.php'; </script>";
}
if (isset($_REQUEST['aeid'])) {
    $aeid = intval($_GET['aeid']);
    $status = "1";
    $sql = "UPDATE bookings SET Status=$status WHERE id=$aeid";
    $result = $conn->query($sql);
    echo "<script>alert('Booking Successfully Confirmed');</script>";
    echo "<script type='text/javascript'> document.location = 'confirmed-package.php'; </script>";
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
                                        
                                        if (isset($_GET['trid']) && !empty($_GET['trid'])) {
                                            $trid = intval($_GET['trid']);
                                            echo $trid;
                                            $sql = "SELECT b.*, p.*, u.*
                                                    FROM train_booking AS b 
                                                    JOIN train_package AS p ON b.tid = p.id 
                                                    JOIN users AS u ON b.userEmail = u.EmailId
                                            WHERE b.id = $trid";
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
                                                            <th>Booking date</th>
                                                            <td><?php echo htmlentities($row['price']); ?></td>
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
                                                            <?php $grandtotal = $row['price'] * $row['passengers']; ?>


                                                        </tr>
                                                        <tr>
                                                            <th colspan="3" style="text-align:center">Grand Total</th>
                                                            <td><?php echo htmlentities($grandtotal); ?></td>
                                                        </tr>
                                                        <?php if ($row['status'] == 0) { ?>
                                                            <tr>
                                                                <td style="text-align:center" colspan="4">
                                                                    <a href="bookig-details.php?aeid=<?php echo htmlentities($row['id']); ?>" onclick="return confirm('Do you really want to Confirm this booking')" class="btn btn-primary"> Confirm Booking</a>

                                                                    <a href="bookig-details.php?eid=<?php echo htmlentities($row['id']); ?>" onclick="return confirm('Do you really want to Cancel this Booking')" class="btn btn-danger"> Cancel Booking</a>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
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
                                        } ?>
                                    </tbody>
                                </table>
                            </div>
                            <form method="post">
                                <input name="Submit2" type="submit" class="btn btn-primary" value="Print" onClick="return f3();" style="cursor: pointer;" />
                            </form>
                            <!-- <button id="printButton" onClick="return f3();">Print</button> -->
                            <!-- <script>
                                document.getElementById("printButton").addEventListener("click", function() {
                                    window.print();
                                });
                            </script> -->
                            <script language="javascript" type="text/javascript">
                                function f3() {
                                    window.print();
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
        <script language="javascript" type="text/javascript">
            function f3() {
                window.print();
            }
        </script>
</body>

</html>