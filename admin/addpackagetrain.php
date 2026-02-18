<?php
session_start();
error_reporting(0);
include("./include/config.php");

if (strlen($_SESSION['username']) == 0) {
    header('location:index.php');
    exit;
}




if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $train_name = $_POST['train_name'];
    $startingplace = $_POST['startingplace'];
    $DestinationPlace = $_POST['destinationplace'];
    $fare = $_POST['fare'];
    $departure = $_POST['departure'];
    $arrival = $_POST['arrival'];

    $sql = "INSERT INTO train_package (`train_name`, `starting_place`, `destination_place`, `fare`,`departure_time`,`arrival_time`)
            VALUES ('$train_name', '$startingplace', '$DestinationPlace', '$fare', '$departure', '$arrival')";

    if ($conn->query($sql) === true) {
        echo "<script>alert('Data inserted successfully!');</script>";
        echo "<script>window.location.href ='dashboard.php'</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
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
                            <form class="form-horizontal" name="package" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="flight_number" class="col-sm-2 control-label">train name <span style="color:red">*</span> </label>
                                    <div class="col-sm-4">
                                        <input type="text" class="form-control1" name="train_name" id="train_name" placeholder="Enter train_name">
                                    </div>
                                    <label for="focusedinput" class="col-sm-2 control-label">Starting place</label>
                                    <div class="col-sm-4">
                                        <input type="text" class="form-control1" name="startingplace" id="startingplace" placeholder="Enter startingplace">
                                    </div>
                                </div>

                                <div class="hr-dashed"></div>

                                <div class="form-group">
                                    <label for="focusedinput" class="col-sm-2 control-label">destination place</label>
                                    <div class="col-sm-4">
                                        <input type="text" class="form-control1" name="destinationplace" id="destinationplace" placeholder="Enter Destination place">
                                    </div>
                                    
                                    <label for="focusedinput" class="col-sm-2 control-label">Fare</label>
                                    <div class="col-sm-4">
                                        <input type="number" class="form-control1" name="fare" id="fare" placeholder="Enter Fare">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="focusedinput" class="col-sm-2 control-label">Departure</label>
                                    <div class="col-sm-4">
                                        <input type="time" class="form-control1" name="departure" id="departure" placeholder="Enter Departure">
                                    </div>
                                    <label for="focusedinput" class="col-sm-2 control-label">Arrival</label>
                                    <div class="col-sm-4">
                                        <input type="time" class="form-control1" name="arrival" id="arrival" placeholder=" Enter Arrival">
                                    </div>
                                </div>





                                <div class="row">
                                    <div class="col-sm-8 col-sm-offset-2 text-center">
                                        <input type="submit" name="submit" class="btn-primary btn" value="Create" >

                                        <button type="reset" class="btn-inverse btn">Reset</button>
                                    </div>
                                </div>

                            </form>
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