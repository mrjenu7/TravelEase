<?php
session_start();
error_reporting(0);
include('./include/config.php');

if (strlen($_SESSION['username']) == 0) {
    header('location:index.php');
    exit(); // Add this to stop execution after redirection
}



$package_name  = $package_location = $days = $package_price = $package_features = $package_details = "";
$package_nameErr  = $package_locationErr = $daysErr = $package_priceErr = $package_featuresErr = $package_detailsErr = "";
$id = ''; // Initialize variable for package ID
$img1Err = $img2Err = $img3Err = $img4Err = $img5Err = $img6Err = "";

// Fetch package ID from URL parameter
if (isset($_GET['id'])) {
    global $get_id;
    $id = $_GET['id'];
    $get_id = $id;
    // $_SESSION['get_Id'] = $id;
    // Fetch existing package data based on the ID
    $sql_fetch = "SELECT * FROM packages WHERE id = $id";
    $result_fetch = $conn->query($sql_fetch);
    if ($result_fetch->num_rows > 0) {
        $row = $result_fetch->fetch_assoc();
        $package_name = $row['package_name'];
        $package_location = $row['package_location'];
        $package_price = $row['package_price'];
        $package_features = $row['package_features'];
        $package_details = $row['package_details'];
        $days = $row['days'];
        // Fetch URLs of package images
        $img1 = $row['img1'];
        $img2 = $row['img2'];
        $img3 = $row['img3'];
        $img4 = $row['img4'];
        $img5 = $row['img5'];
        $img6 = $row['img6'];
    }
}

// Data validation and processing
if (isset($_POST['submit'])) {
    //Validate package name
    if (empty($_POST["package_name"])) {
        $package_nameErr = 'Package name is required.';
    } else {
        $package_name = $_POST["package_name"];
    }

    //Validate package location
    if (empty($_POST["package_location"])) {
        $package_locationErr = 'Location is required.';
    } else {
        $package_location = $_POST["package_location"];
    }
    //Validate package location
    if (empty($_POST["days"])) {
        $daysErr = 'Location is required.';
    } else {
        $days = $_POST["days"];
    }

    //Validate package price
    if (empty($_POST["package_price"])) {
        $package_priceErr = 'Package price is required.';
    } else {
        $package_price = $_POST["package_price"];
    }

    // Validate package features
    if (empty($_POST["package_features"])) {
        $package_featuresErr = 'Package features are required.';
    } else {
        $package_features = $_POST["package_features"];
    }

    //Validate package details
    if (empty($_POST["package_details"])) {
        $package_detailsErr = 'Package details are required.';
    } else {
        $package_details = $_POST["package_details"];
    }

    //Validate img1
    if (empty($_FILES["img1"]["name"])) {
        $img1Err = 'Image 1 is required.';
    } else {
        $img1 = $_FILES["img1"]["name"];
    }

    //Validate img2
    if (empty($_FILES["img2"]["name"])) {
        $img2Err = 'Image 2 is required.';
    } else {
        $img2 = $_FILES["img2"]["name"];
    }

    //Validate img3
    if (empty($_FILES["img3"]["name"])) {
        $img3Err = 'Image 3 is required.';
    } else {
        $img3 = $_FILES["img3"]["name"];
    }

    //Validate img4
    if (empty($_FILES["img4"]["name"])) {
        $img4Err = 'Image 4 is required.';
    } else {
        $img4 = $_FILES["img4"]["name"];
    }

    //Validate img5
    if (empty($_FILES["img5"]["name"])) {
        $img5Err = 'Image 5 is required.';
    } else {
        $img5 = $_FILES["img5"]["name"];
    }

    //Validate img6
    if (empty($_FILES["img6"]["name"])) {
        $img6Err =  'Image 6 is required.';
    } else {
        $img6 = $_FILES["img6"]["name"];
    }

    // If all validations pass, update the database
    if (empty($package_nameErr) && empty($package_locationErr) && empty($package_priceErr) && empty($package_featuresErr) && empty($package_detailsErr) && empty($img1Err) && empty($img2Err) && empty($img3Err) && empty($img4Err) && empty($img5Err) && empty($img6Err) && empty($daysErr)) {
        // Construct the UPDATE query
        $sql = "UPDATE packages SET package_name='$package_name', package_location='$package_location', package_price='$package_price', package_features='$package_features', package_details='$package_details', img1='$img1', img2='$img2', img3='$img3', img4='$img4', img5='$img5', img6='$img6',days='$days' WHERE id=$id";

        if ($conn->query($sql) === true) {
            $success_message1 = 'Data updated successfully!';
        } else {
            $error_message1 = 'Error' . $conn->error;
        }
    }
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
                    <h1>Edit Package</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="dashborad.html">
                                Home <i class='bx bx-chevron-right'> </i>Update Package
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
            <!-- form -->
            <div class="grid-form1">
                <h3>Create Package</h3>
                <div class="tab-content">
                    <div class="tab-pane active" id="horizontal-form">
                        <form class="form-horizontal" name="package" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="focusedinput" class="col-sm-2 control-label">Package Name <span style="color:red">*</span> </label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control1" name="package_name" id="package_name" value="<?php echo $package_name ?>" placeholder="Enter Package name">
                                </div>
                                <label for="focusedinput" class="col-sm-2 control-label">Package Location</label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control1" name="package_location" id="package_location" value="<?php echo $package_location ?>" placeholder=" Package Location">
                                </div>
                            </div>

                            <div class="hr-dashed"></div>

                            <div class="form-group">
                                <label for="focusedinput" class="col-sm-2 control-label">Package Price in IND</label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control1" name="package_price" id="package_price" value="<?php echo $package_price ?>" placeholder=" Package Price is IND">
                                </div>
                                <label for="focusedinput" class="col-sm-2 control-label">Package Features</label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control1" name="package_features" id="package_features" value="<?php echo $package_features ?>" placeholder="Package Features Eg-free Pickup-drop facility">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="focusedinput" class="col-sm-2 control-label">Package Day</label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control1" name="days" id="days" value="<?php echo $days ?>" placeholder="Enter the days">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="focusedinput" class="col-sm-2 control-label">Package Details</label>
                                <div class="col-sm-10">
                                    <textarea class="form-control" rows="5" cols="50" name="package_details" id="package_details" placeholder="Package Details"><?php echo $package_details ?></textarea>
                                </div>
                            </div>
                            <h3>Package Image</h3>
                            <div class="form-group">
                                <div class="col-sm-4">
                                    <label for="focusedinput" class="col-sm-4 control-label">Image 1<span style="color:red">*</span>
                                        <?php if (!empty($img1)) { ?>
                                            <img src="images/packageimages/<?php echo htmlentities($img1); ?>" width="300" height="200" style="border:solid 1px #000">
                                            <a href="changeallimages.php?id=<?php echo $get_id . "&img=" . $img1 . "&imgno=img1"; ?>">Change Image 1</a>
                                        <?php } ?>
                                    </label>
                                </div>
                                <div class="col-sm-4">
                                    <label for="focusedinput" class="col-sm-4 control-label">Image 2<span style="color:red">*</span>
                                        <?php if (!empty($img2)) { ?>
                                            <img src="images/packageimages/<?php echo htmlentities($img2); ?>" width="300" height="200" style="border:solid 1px #000; border-radius:5px;">
                                            <a href="changeallimages.php?id=<?php echo $get_id . "&img=" . $img2 . "&imgno=img2"; ?>">Change Image 2</a>
                                        <?php } ?>
                                    </label>
                                </div>
                                <div class="col-sm-4">
                                    <label for="focusedinput" class="col-sm-4 control-label">Image 3<span style="color:red">*</span>
                                        <?php if (!empty($img3)) { ?>
                                            <img src="images/packageimages/<?php echo htmlentities($img3); ?>" width="300" height="200" style="border:solid 1px #000; border-radius:5px;">
                                            <a href="changeallimages.php?id=<?php echo $get_id . "&img=" . $img3 . "&imgno=img3"; ?>">Change Image 3</a>
                                        <?php } ?>

                                    </label>
                                </div>
                                <div class="col-sm-4">
                                    <label for="focusedinput" class="col-sm-4 control-label">Image 4<span style="color:red">*</span>
                                        <?php if (!empty($img4)) { ?>
                                            <img src="images/packageimages/<?php echo htmlentities($img4); ?>" width="300" height="200" style="border:solid 1px #000; border-radius:5px;">
                                            <a href="changeallimages.php?id=<?php echo $get_id . "&img=" . $img4 . "&imgno=img4"; ?>">Change Image 4</a>
                                        <?php } ?>

                                    </label>
                                </div>
                                <div class="col-sm-4">
                                    <label for="focusedinput" class="col-sm-4 control-label">Image 5<span style="color:red">*</span>
                                        <?php if (!empty($img5)) { ?>
                                            <img src="images/packageimages/<?php echo htmlentities($img5); ?>" width="300" height="200" style="border:solid 1px #000; border-radius:5px;">
                                            <a href="changeallimages.php?id=<?php echo $get_id . "&img=" . $img5 . "&imgno=img5"; ?>">Change Image 5</a>
                                        <?php } ?>
                                    </label>
                                </div>
                                <div class="col-sm-4">
                                    <label for="focusedinput" class="col-sm-4 control-label">Image 6<span style="color:red">*</span>
                                        <?php if (!empty($img6)) { ?>
                                            <img src="images/packageimages/<?php echo htmlentities($img6); ?>" width="300" height="200" style="border:solid 1px #000; border-radius:5px;">
                                            <a href="changeallimages.php?id=<?php echo $get_id . "&img=" . $img6 . "&imgno=img6"; ?>">Change Image 6</a>
                                        <?php } ?>

                                    </label>
                                </div>





                            </div>

                            <div class="row">
                                <div class="col-sm-8 col-sm-offset-2 text-center ">
                                    <button type="submit" name="submit" class="btn-primary btn">update</button>
                                    <button type="reset" class="btn-inverse btn">Reset</button>
                                </div>
                            </div>
                    </div>
                    </form>
        </main>
        <!--js -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/ jquery.min.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
        <script src="js/jquery.nicescroll.js"></script>
        <script src="js/scripts.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="js/bootstrap.min.js"></script>
        <!-- /Bootstrap Core JavaScript -->
        <script src="./js/index.js"></script>


</body>

</html>