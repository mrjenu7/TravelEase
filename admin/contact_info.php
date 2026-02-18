<?php
session_start();
error_reporting(0);
include('./include/config.php');
if (strlen($_SESSION['username']) == 0) {
    header('location:index.php');
} else {
    // Code for change password	
    if (isset($_POST['submit'])) {
        $id = $_POST['id']; // Changed from $_GET['id']
        $address = $_POST['Address'];
        $email = $_POST['email'];
        $contact = $_POST['contactnumber'];

        // Perform update query using the above variables
        // Example:
        $update_query = "UPDATE `contactinfo` SET Address='$address', email='$email', contact='$contact' WHERE id='$id'";
        // Execute the query
        $result = $conn->query($update_query);
        if ($result) {
            echo "<script>alert('Contact Info Updated Successfully');</script>";
            echo "<script>window.location.href ='dashboard.php'</script>";
        } else {
            echo "<script>alert('Something went wrong. Please try again');</script>";
            // echo "<script>window.location.href ='manage-contact.php'</script>";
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
        <!-- Body content here -->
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
                        <div class="tab-content">
                            <h3>contact info</h3>
                            <div class="tab-pane active" id="horizontal-form">
                                <?php
                                $sql = "SELECT * FROM `contactinfo`;";
                                $result = $conn->query($sql);
                                if ($result->num_rows > 0) {
                                    $count = 1;
                                    while ($row = $result->fetch_assoc()) {
                                ?>
                                        <form class="form-horizontal" name="package" method="post" enctype="multipart/form-data">
                                            <div class="form-group">
                                                <label for="Address" class="col-sm-2 control-label">Address <span style="color:red">*</span></label>
                                                <div class="col-sm-4">
                                                    <textarea class="form-control" rows="5" cols="50" name="Address" id="Address" placeholder="Address"><?php echo htmlentities($row['Address']); ?></textarea>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="email" class="col-sm-2 control-label">Email id</label>
                                                <div class="col-sm-4">
                                                    <input type="email" class="form-control" name="email" id="email" placeholder="Email" value="<?php echo htmlentities($row['email']); ?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="contactnumber" class="col-sm-2 control-label">Contact number</label>
                                                <div class="col-sm-4">
                                                    <input type="tel" class="form-control" name="contactnumber" id="contactnumber" placeholder="Contact Number" value="<?php echo htmlentities($row['contact']); ?>">
                                                </div>
                                            </div>
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>"> <!-- Add hidden input for ID -->
                                            <div class="row">
                                                <div class="col-sm-8 col-sm-offset-2 text-center">
                                                    <button type="submit" name="submit" class="btn btn-primary">Update</button>
                                                    <button type="reset" class="btn btn-inverse">Reset</button>
                                                </div>
                                            </div>
                                        </form>
                                <?php
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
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
<?php
}
?>