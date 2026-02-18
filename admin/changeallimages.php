<?php
session_start();
error_reporting(0);
include('./include/config.php');

if (strlen($_SESSION['username']) == 0) {
    header('location:index.php');
    exit;
}

if (isset($_GET['id']) && isset($_GET['img']) && $_GET['imgno']) {
    $get_id = $_GET['id'];
    // $_SESSION["get_id"] = $get_id;
    $image_name = $_GET['img'];
    $_SESSION["image_name"] = $image_name;
    $imageno = $_GET['imgno'];
    // $_SESSION["imageno"]=$imageno;
}
?>

<?php

if (isset($_POST['update'])) {
    $update_img = basename($_FILES["img1"]["name"]);  // Get the image name
    echo $update_img;
    $sql = "UPDATE `packages` SET `$imageno` = '$update_img' WHERE `packages`.`id` = $get_id;";
    if (mysqli_query($conn, $sql)) {
        header('Location:edit-package.php?msg=success&id=' . $get_id . '');
    } else {
        echo "Error updating record: " . mysqli_error($conn);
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
                    <h1>Change Image</h1>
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

                <div class="tab-content">
                    <div class="tab-pane active" id="horizontal-form">
                        <form class="form-horizontal" name="package" method="post" enctype="multipart/form-data">

                            <h3 class="text-center">Package Image</h3>
                            <div class="form-group">
                                <div class="col-sm-4">
                                    <label for="focusedinput" class="col-sm-8 control-label">Image 1<span style="color:red">*</span>
                                    </label>
                                    <img src="images/packageimages/<?php echo $_SESSION["image_name"]; ?>" width="300" height="200" style="border:solid 1px #000; margin-right:-23rem; border-radius:5px;">
                                </div>

                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Upload New Image
                                    <span style="color:red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="file" name="img1">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-8 col-sm-offset-2">
                                    <button type="submit" name="update" class="btn-primary btn">update</button>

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