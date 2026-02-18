<?php

session_start();
error_reporting(0);
include("./include/config.php");

if (strlen($_SESSION['username']) == 0) {
    header('location:index.php');
    exit(); // Add this to stop execution after redirection
}
// Check if the ID parameter is provided and is numeric
if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    // Include your database conn file
    

    // Sanitize the ID to prevent SQL injection
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // SQL query to delete the package
    $sql = "DELETE FROM Users WHERE id = $id";

    // Execute the query
    if(mysqli_query($conn, $sql)) {
        // Package deleted successfully
        header('Location:manage-user.php?msg=success&id='.$get_id.'  $success_message1 = Deleted successfully!;');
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
<style>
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
