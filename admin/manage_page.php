<?php
session_start();
error_reporting(0);
include('./include/config.php');
if (strlen($_SESSION['username']) == 0) {
    header('location:index.php');
    exit;
}

if (isset($_POST['submitab'])) {
    // Assuming $conn is your database connection

    // Retrieve form data
    $title = $_POST['title'];
    $content = $_POST['pgedetails'];

    // Update query
    $sql = "UPDATE about_us SET title='$title', content='$content' WHERE id=1";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Contact Info Updated Successfully');</script>";
        echo "<script>window.location.href ='dashboard.php'</script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
if (isset($_POST['submittc'])) {
    // Assuming $conn is your database connection

    // Retrieve form data
    $title = $_POST['title'];
    $content = $_POST['pgedetails'];

    // Update query
    $sql = "UPDATE termofco SET title='$title', content='$content' WHERE id=1";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Contact Info Updated Successfully');</script>";
        echo "<script>window.location.href ='dashboard.php'</script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
if (isset($_POST['submittu'])) {
    // Assuming $conn is your database connection

    // Retrieve form data
    $title = $_POST['title'];
    $content = $_POST['pgedetails'];

    // Update query
    $sql = "UPDATE termofuse SET title='$title', content='$content' WHERE id=1";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Contact Info Updated Successfully');</script>";
        echo "<script>window.location.href ='dashboard.php'</script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
if (isset($_POST['submitpp'])) {
    // Assuming $conn is your database connection

    // Retrieve form data
    $title = $_POST['title'];
    $content = $_POST['pgedetails'];

    // Update query
    $sql = "UPDATE privacy_policy SET title='$title', content='$content' WHERE id=1";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Contact Info Updated Successfully');</script>";
        echo "<script>window.location.href ='dashboard.php'</script>";
    } else {
        echo "Error updating record: " . $conn->error;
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
                    <h3 class="text-center">about us</h3>
                    <div class="tab-content">
                        <div class="tab-pane active" id="horizontal-form">
                            <form class="form-horizontal" name="package" method="post" enctype="multipart/form-data">
                                <?php
                                $sql = "SELECT * FROM about_us where id=1 ";
                                $result = $conn->query($sql);
                                if ($result->num_rows > 0) {
                                    $count = 1;
                                    while ($row = $result->fetch_assoc()) {
                                ?>
                                        <div class="form-group">
                                            <label for="focusedinput" class="col-sm-2 control-label">Selected Page</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="title" id="title" value="<?php echo htmlentities($row['title']) ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="focusedinput" class="col-sm-2 control-label">Package Details</label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" rows="5" cols="50" name="pgedetails" id="pgedetails" placeholder="Package Details" required>
                                                <?php echo htmlentities($row['content']) ?>
											</textarea>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-8 col-sm-offset-2">
                                                <button type="submit" name="submitab" value="Update" id="submit" class="btn-primary btn">Update</button>
                                            </div>
                                        </div>
                                <?php }
                                } ?>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="grid-form">
                <div class="grid-form1">
                    <h3 class="text-center">terms and condition</h3>
                    <div class="tab-content">
                        <div class="tab-pane active" id="horizontal-form">
                            <form class="form-horizontal" name="package" method="post" enctype="multipart/form-data">
                                <?php
                                $sql = "SELECT * FROM termofco where id=1";
                                $result = $conn->query($sql);
                                if ($result->num_rows > 0) {
                                    $count = 1;
                                    while ($row = $result->fetch_assoc()) {
                                ?>
                                        <div class="form-group">
                                            <label for="focusedinput" class="col-sm-2 control-label">Selected Page</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="title" id="title" value="<?php echo htmlentities($row['title']) ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="focusedinput" class="col-sm-2 control-label">Package Details</label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" rows="5" cols="50" name="pgedetails" id="pgedetails" placeholder="Package Details" required>
                                                <?php echo htmlentities($row['content']) ?>
											</textarea>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-8 col-sm-offset-2">
                                                <button type="submit" name="submittc" value="Update" id="submit" class="btn-primary btn">Update</button>
                                            </div>
                                        </div>
                                <?php }
                                } ?>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="grid-form">
                <div class="grid-form1">
                    <h3 class="text-center">terms and condition</h3>
                    <div class="tab-content">
                        <div class="tab-pane active" id="horizontal-form">
                            <form class="form-horizontal" name="package" method="post" enctype="multipart/form-data">
                                <?php
                                $sql = "SELECT * FROM termofuse where id=1";
                                $result = $conn->query($sql);
                                if ($result->num_rows > 0) {
                                    $count = 1;
                                    while ($row = $result->fetch_assoc()) {
                                ?>
                                        <div class="form-group">
                                            <label for="focusedinput" class="col-sm-2 control-label">Selected Page</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="title" id="title" value="<?php echo htmlentities($row['title']) ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="focusedinput" class="col-sm-2 control-label">Package Details</label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" rows="5" cols="50" name="pgedetails" id="pgedetails" placeholder="Package Details" required>
                                                <?php echo htmlentities($row['content']) ?>
											</textarea>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-8 col-sm-offset-2">
                                                <button type="submit" name="submittu" value="Update" id="submit" class="btn-primary btn">Update</button>
                                            </div>
                                        </div>
                                <?php }
                                } ?>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="grid-form">
                <div class="grid-form1">
                    <h3 class="text-center">terms and condition</h3>
                    <div class="tab-content">
                        <div class="tab-pane active" id="horizontal-form">
                            <form class="form-horizontal" name="package" method="post" enctype="multipart/form-data">
                                <?php
                                $sql = "SELECT * FROM privacy_policy where id=1";
                                $result = $conn->query($sql);
                                if ($result->num_rows > 0) {
                                    $count = 1;
                                    while ($row = $result->fetch_assoc()) {
                                ?>
                                        <div class="form-group">
                                            <label for="focusedinput" class="col-sm-2 control-label">Selected Page</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="title" id="title" value="<?php echo htmlentities($row['title']) ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="focusedinput" class="col-sm-2 control-label">Package Details</label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" rows="5" cols="50" name="pgedetails" id="pgedetails" placeholder="Package Details" required>
                                                <?php echo htmlentities($row['content']) ?>
											</textarea>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-8 col-sm-offset-2">
                                                <button type="submit" name="submitpp" value="Update" id="submit" class="btn-primary btn">Update</button>
                                            </div>
                                        </div>
                                <?php }
                                } ?>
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