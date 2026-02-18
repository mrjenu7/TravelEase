<?php
include("include/config.php"); // your DB connection file

// Get package id from URL
if (!isset($_GET['EmailId'])) {
    die("Invalid Package ID!");
}
$pkgid = intval($_GET['EmailId']);

// Fetch package details
$sql = "SELECT * FROM tours WHERE id='$pkgid'";
$res = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($res);

if (!$data) {
    die("Package not found!");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Package - TravelEase</title>
    <link rel="stylesheet" type="text/css" href="bill.css"> <!-- your existing CSS -->
    <style>
        body { background: #f4f4f4; font-family: Arial; }
        .container { width: 50%; margin: 30px auto; background:#fff; padding:20px; border-radius:10px; }
        input, select, textarea {
            width:100%; padding:10px; margin-top:10px; border:1px solid #ccc; border-radius:5px;
        }
        button{
            background:#007bff; padding:10px 20px; color:white; border:none; 
            border-radius:5px; cursor:pointer; margin-top:15px;
        }
        button:hover{ background:#0056b3; }
    </style>
</head>
<body>

<div class="container">
    <h2>Book Travel Package</h2>
    <h3><?php echo $data['tour_name']; ?></h3>
    <p><b>Price:</b> ₹<?php echo $data['price']; ?></p>

    <form action="insert-booking.php" method="POST">
        <input type="hidden" name="package_id" value="<?php echo $data['id']; ?>">
        <input type="hidden" name="package_name" value="<?php echo $data['tour_name']; ?>">
        <input type="hidden" name="price" value="<?php echo $data['price']; ?>">

        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Phone</label>
        <input type="text" name="phone" required>

        <label>Number of Travelers</label>
        <input type="number" name="travellers" min="1" required>

        <label>Travel Date</label>
        <input type="date" name="travel_date" required>

        <label>Special Requests (optional)</label>
        <textarea name="special"></textarea>

        <button type="submit">Confirm Booking</button>
    </form>
</div>

</body>
</html>
