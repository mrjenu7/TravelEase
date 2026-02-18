<?php
    $severname = "localhost";
    $username = "root";
    $password = "";
    $dbname = "tours";

    $conn = new mysqli("localhost", "root", "", "tours");

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
?>