<?php
include("./config.php");
error_reporting();

$sql = "SELECT * FROM flight_package;";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Details</title>
    <link rel="stylesheet" href="index.css">

</head>

<body>
    <div class="container">
        <h1>Flight Details</h1>
        <table>
            <thead>
                <tr>
                    <th>Flight Number</th>
                    <th>Airline</th>
                    <th>take off place</th>
                    <th>lend place</th>
                    <th>destination</th>
                    <th>take off time</th>
                    <th>Price</th>
                    <th>Book Now</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    $count = 1;
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";

                        echo "<td>" . $row['flightnumber'] . "</td>";
                        echo '<td>' . $row['airline'] . '</td>';
                        echo "<td>" . $row['take_off'] . "</td>";
                        echo '<td>' . $row['land'] . '</td>';
                        echo '<td>' . $row['destination'] . '</td>';
                        echo '<td>' . $row['take_offtime'] . '</td>';
                        echo '<td>' . $row['price'] . '</td>';
                        echo "<td><a href='book.php?fid=" . $row["id"] . "'>book now</a></td>";
                        echo "</tr>";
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
<!-- <tr>
                    <td>AI101</td>
                    <td>Air India</td>
                    <td>New Delhi (DEL)</td>
                    <td>Mumbai (BOM)</td>
                    <td>12:30 PM</td>
                    <td class="book-now"><a href="#">Book Now</a></td>
                </tr> -->