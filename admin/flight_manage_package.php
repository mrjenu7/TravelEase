<?php

session_start();
error_reporting(0);
include('./include/config.php');

if (strlen($_SESSION['username']) == 0) {
    header('location:index.php');
    exit(); // Add this to stop execution after redirection
}
// Fetch data from the database
$sql = "SELECT * FROM flight_package";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Admin | Manage Page</title>
    <link href="./css/bootstrap.min.css" rel='stylesheet' type='text/css' />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap Core CSS -->
    <link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="C:\xampp\htdocs\main\tour and travels\css-admin-client\index.css">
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
                    <h1>Dashboard</h1>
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
                    <h3>Update Page Data user</h3>
                    <div class="tab-content">
                        <div class="tab-pane active" id="horizontal-form">
                            <table id="table" class="table-1">
                                <thead>
                                    <tr>
                                        <th>Flight Number</th>
                                        <th>Airline</th>
                                        <th>Departure</th>
                                        <th>Destination</th>
                                        <th>Departure Time</th>
                                        <th>price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {

                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row['flightnumber'] . "</td>";
                                            echo '<td>' . $row['airline'] . '</td>';
                                            echo "<td>" . $row['land'] . "</td>";
                                            echo '<td>' . $row['destination'] . '</td>';
                                            echo '<td>' . $row['take_offtime'] . '</td>';
                                            echo '<td>' . $row['price'] . '</td>';
                                            echo "<td>
                                                    
                                                    <a href='delete_package.php?id=" . $row["id"] . "' onclick=\"return confirm('Do you want to delete');\">
                                                        <i class='bx bx-window-close'></i>
                                                    </a>
                                                </td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='7' style='text-align:center;' >No records found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

        </main>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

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