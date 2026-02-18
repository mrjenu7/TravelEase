<?php
session_start();
include("./config.php");
error_reporting();

$sql = "SELECT * FROM hotel_package;";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Details</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>
    <div class="container">
        <h1>Hotel Room Details</h1>
        <table>
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>hotel name</th>
                    <th>Room type</th>
                    <th>Room No</th>
                    <th>Rs</th>
                    <th>Book Now</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    $count = 1;
                    while ($row = $result->fetch_assoc()) {
                        $h_id = $row['id'];

                        echo "<tr>";
                        echo "<td>" . $count++ . "</td>";
                        echo "<td>" . $row['hotelname'] . "</td>";
                        echo "<td>" . $row['address'] . "</td>";
                        echo '<td>' . $row['roomtype'] . '</td>';
                        //echo "<td>" . $row['roomno'] . "</td>";
                        echo '<td>' . $row['money'] . '</td>';

                        echo "<td><a href='hotel.php?h_id=" . $h_id . "'>book now</a></td>";

                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'> <center> No records found </center> </td></tr>";
                }
                ?>

            <tbody>
        </table>
    </div>
</body>

</html>