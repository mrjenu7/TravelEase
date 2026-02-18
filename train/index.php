<?php
include('./config.php');
error_reporting(0);

$sql = "SELECT * FROM `train_package`;";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Booking Details</title>
    <link rel="stylesheet" href="train.css">
    <link rel="shortcut icon" href="favicon.svg" type="image/x-icon">
</head>

<body>
    
    <div class="container">
        <h1>Train Details</h1>
        <table>
            <thead>
                <tr>
                    <th rowspan="2">#</th>
                    <th rowspan="2">Train Name</th>
                    <th rowspan="2">Starting place</th>
                    <th rowspan="2">Destination Place</th>
                    <th rowspan="2">Fare</th>
                    <th colspan="2">
                        <center>Time</center>
                    </th>
                    <th rowspan="2">Book now</th>
                </tr>
                <tr> 
                    <th>Departure</th>
                    <th>Arrival</th>
                   
                </tr>
            </thead>
            <tbody>
                <?php
                    if ($result->num_rows > 0) {
                        $count =  1;
                        while ($row = $result->fetch_assoc()) {
                            $tid = $row['id'];
                            echo "<tr>";
                            echo "<td>" .  $count++ . "</td>";
                            echo "<td>" . $row["train_name"] . "</td>";
                            echo "<td>" . $row["starting_place"] . "</td>";
                            echo "<td>" . $row["destination_place"] . "</td>";
                            echo "<td>" . $row["fare"] . "</td>";
                            echo "<td>" . $row["departure_time"] . "</td>";
                            echo "<td>" . $row["arrival_time"] . "</td>";
                            echo "<td><a href='train.php?tid=" . $tid . "'>Book now</a></td>";
                            echo "</tr>"; // Added closing tag for <tr>
                        }
                    } else {
                        echo "<tr><td colspan='8'> <center> No records found </center> </td></tr>";
                    }
                    ?>
            </tbody>
        </table>
    </div>
</body>

</html>
<?php
// if ($result->num_rows > 0) {
//     $count =  1;
//     while ($row = $result->fetch_assoc()) {
//         echo "<tr>";
//         echo "<td>" .  $count++ . "</td>";
//         echo "<td>" . $row["from_location"] . "</td>";
//         echo "<td>" . $row["to_location"] . "</td>";
//         echo "<td>" . $row["distance"] . "</td>";
//         echo "<td>" . $row["money"] . "</td>";
//         echo "<td><a href='bus.php?id=" . $row["id"] . "'>book now</a></td>";
//         echo "</tr>"; // Added closing tag for <tr>
//     }
// } else {
//     echo "<tr><td colspan='6'> <center> No records found </center> </td></tr>";
// }
?>
<!-- <tr>
                    <td>1</td>
                    <td>kamayani exp</td>
                    <td>Dadar_varanasi</td>
                    <td>1500 km.</td>
                    <td>5000 Rs.</td>
                    <td>12:00pm<br />28-08-2010</td>
                    <td>2:00pm<br />30-08-2010</td>
                    <td><a href="train.php">Book now</a></td>
                </tr> -->