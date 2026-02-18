<?php
include("include/config.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $pkgid = $_POST['package_id'];
    $pkgname = $_POST['package_name'];
    $price = $_POST['price'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $travellers = $_POST['travellers'];
    $travel_date = $_POST['travel_date'];
    $special = $_POST['special'];

    $total = $price * $travellers;

    $sql = "INSERT INTO bookings(package_id, package_name, fullname, email, phone, travellers, travel_date, special_request, total_amount)
            VALUES('$pkgid', '$pkgname', '$name', '$email', '$phone', '$travellers', '$travel_date', '$special', '$total')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Booking Successful!');window.location='tours.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
