<?php
session_start();
error_reporting(0);
include("./include/config.php");

if (strlen($_SESSION['username']) == 0) {
    header('location:index.php');
    exit(); // Add this to stop execution after redirection
}




if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $status = 0;
    $payment = 0;
    $hotelname = $_POST["hotelname"];
    $address = $_POST["address"];
    $roomtype = $_POST["roomtype"];
  //  $roomno = $_POST["roomno"];
    $rs = $_POST["rs"];

    $sql = "INSERT INTO hotel_package (`hotelname`,`address`, `roomtype`, `money`)
            VALUES ('$hotelname','$address', '$roomtype',  '$rs')";

    if ($conn->query($sql) === true) {
        echo "<script>alert('Data inserted successfully!');</script>";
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
    <title>Admin | bus create package</title>
    <link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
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
    <link href='https://fonts.googleapis.com/css?family=Roboto:700,500,300,100italic,100,400' rel='stylesheet' type='text/css' />
    <link href='https://fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
    <!-- lined-icons -->
    <link rel="stylesheet" href="icon-font.min.css" type='text/css' />
    <!-- //lined-icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css">
    <style>
        .error_message1 {
            color: red;
            font-size: 2rem;
            margin-top: 5px;
            margin-bottom: 10px;
            /* Add space below the text */
            text-align: center;
            border: 1px solid red;
            padding: 10px;
            border-radius: 5px;
            background-color: #ffe6e6;
            justify-content: space-between;
        }


        .success_message1 {
            color: green;
            font-size: 16px;
            margin-top: 5px;
            text-align: center;
            border: 1px solid green;
            padding: 10px;
            border-radius: 5px;
            background-color: #e6ffe6;
            /* Light red background */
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
        <!-- end of Navbar -->
        <main>
            <div class="header">
                <div class="left">
                    <h1>Dashboard</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="dashborad.html">
                                Home <i class='bx bx-chevron-right'> </i>Update
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
            <!-- form -->
            <div class="grid-form1">
                <h3 class="text-center">hotel Create</h3>

                <!-- Success Message -->

                <div class="tab-content">
                    <div class="tab-pane active" id="horizontal-form">

                        <form class="form-horizontal" name="package" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="focusedinput" class="col-sm-2 control-label">hotel name<span style="color:red">*</span> </label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control1" name="hotelname" id="hotelname" placeholder="Enter hotelname" required>
                                </div>
                                <label for="focusedinput" class="col-sm-2 control-label">hotel address<span style="color:red">*</span> </label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control1" name="address" id="address" placeholder="Enter address" required>
                                </div>
                            </div>

                            <div class="hr-dashed"></div>

                            <div class="form-group">
                                <label for="focusedinput" class="col-sm-2 control-label">Room type:</label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control1" name="roomtype" id="roomtype" placeholder=" roomtype" required>
                                </div>
                                <label for="focusedinput" class="col-sm-2 control-label">Rs</label>
                                <div class="col-sm-4">
                                    <input type="number" class="form-control1" name="rs" id="rs" placeholder="rs" required>
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-sm-8 col-sm-offset-2 text-center">
                                    <input type="submit" name="submit" class="btn-primary btn" value="Create">

                                    <button type="reset" class="btn-inverse btn">Reset</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div><!-- panel-body -->
            </section>
    </div>
    </div>
    </div>
    <!-- /.modal-content --></div>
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