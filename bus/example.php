<?php
session_start();
include("./config.php");

if (isset($_GET['buid']) && is_numeric($_GET['buid'])) {
    // Include your database conn file


    // Sanitize the ID to prevent SQL injection
    $id = mysqli_real_escape_string($conn, $_GET['buid']);
    //$from_location = mysqli_real_escape_string($conn, $_GET['from_location']);
    //$to_location = mysqli_real_escape_string($conn, $_GET['to_location']);
    $from_location = isset($row['from_location']) ? $row['from_location'] : '';
    $to_location = isset($row['to_location']) ? $row['to_location'] : '';
 

    // Delete the package from the database

    $sql = "SELECT * FROM bus_package WHERE id = $id  LIMIT 1";
    
    $result = $conn->query($sql);

    // Execute the query
    if (mysqli_query($conn, $sql)) {
        // Package deleted successfully
        // header('Location:manage-user.php?msg=success&id='.$get_id.'  $success_message1 = Deleted successfully!;');
    } else {
        // Error occurred while deleting the package
        echo "Error deleting package: " . mysqli_error($conn);
    }

    // Close database conn
    mysqli_close($conn);
} else {
    // Redirect back to the previous page or handle error accordingly
    echo "Invalid ID provided.";
}
?>


<?php

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $input_data = array(
        'name' => $_POST['name'],
        'phoneno' => $_POST['phoneno'],
        'from_location' => $_POST['from_location'],
        'to_location' => $_POST['to_location'],
        'no_of_seats' => $_POST['no_of_seats'],
        'date' => $_POST['date'],
        'time' => $_POST['time']
    );

    // Store data in session
    $_SESSION['input_data'] = $input_data;

    // Redirect to page2.php
    header("Location: bill.php");
    exit; // Make sure that the script stops here
}

?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bus.css">
    <title>Bus Booking Form</title>
</head>

<body>
    <?php if (!empty($errors)) : ?>
        <div class="error-message1">
            <?php foreach ($errors as $error) : ?>
                <p><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="bus-booking-form">
        <h2>Bus Booking Form</h2>
        <?php
       
      
            // Check if there are any rows returned
            if ($result->num_rows > 0) {
                // Output data of each row
                while ($row = $result->fetch_assoc()) {
                    // Output or process the data here
                    // For example:
        ?>
                    <form id="bus-booking-form" method="post">
                        <div class="form-group">
                            <label for="name">name:</label>
                            <input type="text" id="name" name="name">
                        </div>
                        <div class="form-group">
                            <label for="phoneno">phoneno:</label>
                            <input type="text" id="phoneno" name="phoneno">
                        </div>
                        <div class="form-group">
                            <label for="from">From:</label>
                            <input type="text" name="from_location" value="<?php echo $row["from_location"]; ?>">
                        </div>
                        <div class="form-group">
                            <label for="to">To:</label>
                            <input type="text" id="to" name="to_location" value="<?php echo $row['to_location'] ?>">
                        </div>
                        <div class="form-group">
                            <label for="seats">No of seats:</label>
                            <input type="text" id="seats" name="no_of_seats">
                        </div>
                        <div class="form-group">
                            <label for="date">Date:</label>
                            <input type="date" id="date" name="date">
                        </div>
                        <div class="form-group">
                            <label for="time">Time:</label>
                            <input type="time" id="time" name="time">
                        </div>
                        <button type="submit" name="book">Book Bus</button>

                    </form>
        <?php }
            } else {
                echo "no data";
            }
         
        ?>
    </div>
</body>

</html>