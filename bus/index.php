<?php
include('./config.php');
error_reporting(0);

$sql = "SELECT * FROM `bus_package`;";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Booking Details</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Bus Details</h1>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Bus name</th>
                    <th>from</th>
                    <th>to</th>
                    <th>Destination</th>
                    <th>Rs</th>
                    <th>Book Now</th>
                </tr>
            </thead>
            <tbody>
            <?php
                if ($result->num_rows > 0) {
                    $count =  1;
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" .  $count++ . "</td>";
                        echo "<td>" .  $row['bus_name'] . "</td>";
                        echo "<td>" . $row["from_location"] . "</td>";
                        echo "<td>" . $row["to_location"] . "</td>";
                        echo "<td>" . $row["distance"] . "</td>";
                        echo "<td>" . $row["money"] . "</td>";
                        echo "<td><a href='bus.php?buid=" . $row["id"] . "'>book now</a></td>";
                        echo "</tr>"; // Added closing tag for <tr>
                    }
                } else {
                    echo "<tr><td colspan='6'> <center> No records found </center> </td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>
<!-- <td>AI101</td>
<td>Air India</td>
<td>New Delhi (DEL)</td>
<td>Mumbai (BOM)</td>
<td>12:30 PM</td>
<td class="book-now"><a href="#">Book Now</a></td> -->