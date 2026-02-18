<?php
session_start();
error_reporting(0);
include("./include/config.php");

if (strlen($_SESSION['username']) == 0) {
    header('location:index.php');
    exit;
}

$package_name = $package_location = $days = $package_price = $package_features = $package_details = $img1 = $img2 = $img3 = $img4 = $img5 = $img6 = "";
$package_nameErr = $package_locationErr = $daysErr = $package_priceErr = $package_featuresErr = $package_detailsErr = $img1Err = $img2Err = $img3Err = $img4Err = $img5Err = $img6Err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    //Validate package name

    if (empty($_POST["package_name"])) {
        $package_nameErr = 'Package name is required.';
    } else {
        $package_name = $_POST["package_name"];
    }

    //Validate location

    if (empty($_POST["package_location"])) {
        $package_locationErr = 'location is required.';
    } else {
        $package_location = $_POST["package_location"];
    }

    if (empty($_POST["days"])) {
        $daysErr = 'Location is required.';
    } else {
        $days = $_POST["days"];
    }
    //Validate price

    if (empty($_POST["package_price"])) {
        $package_priceErr = 'Package price is required.';
    } else {
        $package_price = $_POST["package_price"];
    }

    // Validate package_features

    if (empty($_POST["package_features"])) {
        $package_featuresErr = ' Package  features  is required.';
    } else {
        $package_features = $_POST["package_features"];
    }

    //Validate details
    if (empty($_POST["package_details"])) {
        $package_detailsErr = ' Package  details  is required.';
    } else {
        $package_details = $_POST["package_details"];
    }


    //Validate img1

    if (empty($_FILES["img1"]["name"])) {
        $img1Err = 'image 1  is required.';
    } else {
        $img1 = $_FILES["img1"]["name"];
    }

    //Validate img2

    if (empty($_FILES["img2"]["name"])) {
        $img2Err = ' image 2  is required.';
    } else {
        $img2 = $_FILES["img2"]["name"];
    }

    //Validate img3

    if (empty($_FILES["img3"]["name"])) {
        $img3Err = ' image 3  is required. ';
    } else {
        $img3 = $_FILES["img3"]["name"];
    }

    //Validate img4

    if (empty($_FILES["img4"]["name"])) {
        $img4Err = ' image 4  is required.';
    } else {
        $img4 = $_FILES["img4"]["name"];
    }
    //Validate img5

    if (empty($_FILES["img5"]["name"])) {
        $img5Err = ' image 5  is required. ';
    } else {
        $img5 = $_FILES["img5"]["name"];
    }

    //Validate img6

    if (empty($_FILES["img6"]["name"])) {
        $img6Err =  "image 6  is required.";
    } else {
        $img6 = $_FILES["img6"]["name"];
    }

    if (empty($package_nameErr) && empty($package_locationErr) && empty($package_priceErr) && empty($package_featuresErr) && empty($package_detailsErr) && empty($img1Err) && empty($img2Err) && empty($img3Err) && empty($img4Err) && empty($img5Err) && empty($img6Err) && empty($daysErr)) {
        $sql = "INSERT INTO packages (package_name, package_location, package_price, package_features, package_details, img1, img2, img3, img4, img5, img6,days)
        VALUES ('$package_name', '$package_location', '$package_price', '$package_features', '$package_details', '$img1', '$img2', '$img3', '$img4', '$img5', '$img6','$days')";
        if ($conn->query($sql) === true) {
            echo "<script>alert('data inserted successfully.');</script>";
            echo "<script>window.location.href ='dashboard.php'</script>";
        } else {
            echo "<script>alert( 'Error' . $conn->error);</script>";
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
                                Home <i class='bx bx-chevron-right'> </i>Update Package
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
            <!-- form -->
            <div class="grid-form1">
                <h3 class="text-center">Create Package</h3>


                <?php if (!empty($error_message1)) :
                    '<div class="error_message1" id="error_message1">' . $error_message1 . '</div>';
                endif; ?>
                <?php if (!empty($success_message1)) :
                    '<div class="success_message1" id="success_message1">' . $success_message1 . '</div>';
                endif; ?>

                <?php
                $errors = array();
                if (!empty($package_nameErr)) {
                    $errors[] = $package_nameErr;
                }
                if (!empty($package_locationErr)) {
                    $errors[] = $package_locationErr;
                }
                if (!empty($package_priceErr)) {
                    $errors[] = $package_priceErr;
                }
                if (!empty($package_featuresErr)) {
                    $errors[] = $package_featuresErr;
                }
                if (!empty($package_detailsErr)) {
                    $errors[] = $package_detailsErr;
                }
                if (!empty($img1Err)) {
                    $errors[] = $img1Err;
                }
                if (!empty($img2Err)) {
                    $errors[] = $img2Err;
                }
                if (!empty($img3Err)) {
                    $errors[] = $img3Err;
                }
                if (!empty($img4Err)) {
                    $errors[] = $img4Err;
                }
                if (!empty($img5Err)) {
                    $errors[] = $img5Err;
                }
                if (!empty($img6Err)) {
                    $errors[] = $img6Err;
                }
                if (!empty($errors)) {
                    echo '<div class="error_message1" id="error_message1">' . implode(", ", $errors) . '</div>';
                }
                ?>





                <!-- Success Message -->

                <div class="tab-content">
                    <div class="tab-pane active" id="horizontal-form">

                        <form class="form-horizontal" name="package" method="post" enctype="multipart/form-data" action="add-package.php">
                            <div class="form-group">
                                <label for="focusedinput" class="col-sm-2 control-label">Package Name <span style="color:red">*</span> </label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control1" name="package_name" id="package_name" placeholder="Enter Package name">
                                </div>
                                <label for="focusedinput" class="col-sm-2 control-label">Package Location</label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control1" name="package_location" id="package_location" placeholder=" Package Location">
                                </div>
                            </div>

                            <div class="hr-dashed"></div>

                            <div class="form-group">
                                <label for="focusedinput" class="col-sm-2 control-label">Package Price in IND</label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control1" name="package_price" id="package_price" placeholder=" Package Price is IND">
                                </div>
                                <label for="focusedinput" class="col-sm-2 control-label">Package Features</label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control1" name="package_features" id="package_features" placeholder="Package Features Eg-free Pickup-drop facility">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="focusedinput" class="col-sm-2 control-label">Package days</label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control1" name="days" id="days" placeholder="Enter the days">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="focusedinput" class="col-sm-2 control-label">Package Details</label>
                                <div class="col-sm-10">
                                    <textarea class="form-control" rows="5" cols="50" name="package_details" id="package_details" placeholder="Package Details"></textarea>
                                </div>
                            </div>

                            <h3 class="text-center">Upload Image</h3>
                            <div class="form-group">
                                <div class="col-sm-4">
                                    <label for="focusedinput" class="col-sm-4 control-label">Image 1<span style="color:red">*</span>
                                        <input type="file" name="img1" id="img1">
                                    </label>
                                </div>

                                <div class="col-sm-4">
                                    <label for="focusedinput" class="col-sm-4 control-label">Image 2<span style="color:red">*</span>
                                        <input type="file" name="img2" id="img2">
                                    </label>
                                </div>

                                <div class="col-sm-4">
                                    <label for="focusedinput" class="col-sm-4 control-label">Image 3<span style="color:red">*</span>
                                        <input type="file" name="img3" id="img3">
                                    </label>
                                </div>

                                <div class="col-sm-4">
                                    <label for="focusedinput" class="col-sm-4 control-label">Image 4<span style="color:red">*</span>
                                        <input type="file" name="img4" id="img4">
                                    </label>
                                </div>

                                <div class="col-sm-4">
                                    <label for="focusedinput" class="col-sm-4 control-label">Image 5<span style="color:red">*</span>
                                        <input type="file" name="img5" id="img5">
                                    </label>
                                </div>

                                <div class="col-sm-4">
                                    <label for="focusedinput" class="col-sm-4 control-label">Image 6<span style="color:red">*</span>
                                        <input type="file" name="img6" id="img6">
                                    </label>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-sm-8 col-sm-offset-2 text-center">
                                    <button type="submit" name="submit" class="btn-primary btn">Create</button>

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