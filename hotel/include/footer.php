<!--footer section starts-->

<section class="footer" style="background-image: url('./assets/images/footer-bg.png')" id="contact">

    <div class="box-container">

        <div class="box">
            <h3>quick links</h3>
            <a href="../index.php"> <i class="fas fa-angle-right" target="_blank"></i> home</a>
            <a href="../aboutus.php"><i class="fas fa-angle-right" target="_blank"></i> about</a>
            <a href="../tours.php"><i class="fas fa-angle-right" target="_blank"></i> tours</a>
            <a href="./admin/index.php"><i class="fas fa-angle-right" target="_blank"></i> admin</a>
        </div>

        <div class="box">
            <h3>extra links</h3>
            <a href=".../contactus.php"> <i class="fas fa-angle-right" target="_blank"></i> ask questions</a>
            <a href=".../aboutus.php"> <i class="fas fa-angle-right" target="_blank"></i> about us</a>
            <a href="#" onclick="openPopup1()"> <i class="fas fa-angle-right"></i> Privacy Policy</a>
            <a href="#" onclick="openPopup()"> <i class="fas fa-angle-right"></i> Terms of Use</a>

        </div>

        <div class="box">
            <h3>content info</h3>
            <a href="+919913900557"> <i class="fas fa-phone" target="_blank"></i> +91 9913900557 </a>
            <a href="+919727168583"> <i class="fas fa-phone" target="_blank"></i> +91 9727168583 </a>
            <a href="../contactus.php"> <i class="fas fa-envelope" target="_blank"></i> travelst032@gmail.com</a>
            <a href="#"> <i class="fas fa-map" target="_blank"></i> gujarat,india - 395004 </a>
        </div>

        <div class="box">
            <h3>follow us</h3>
            <a href="https://www.facebook.com/profile.php?id=61557787482750&mibextid=qi2Omg&rdid=mZ6J6u0wb0MSeN6V" target="_blank"> <i class="fab fa-facebook-f"></i> facebook </a>
            <a href="https://twitter.com/Tourstrave78912" target="_blank"> <i class="fab fa-twitter"></i> twitter </a>
            <a href="https://www.instagram.com/tourandtravel2145/?igsh=MXB5MWljeWR1dTFiZA%3D%3D&utm_source=qr"> <i class="fab fa-instagram" target="_blank"></i> instagram </a>
            <a href="#"> <i class="fab fa-linkedin" target="_blank"></i> linkedin </a>
        </div>
    </div>

    <div class="credit"> <span> </span> </div>

</section>
<style>
    /* Style for the popup */
    .popup {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        border: 1px solid #ccc;
        background-color: #fff;
        padding: 20px;
        z-index: 1000;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.5);
        /* Adding a shadow effect */
        max-width: 80%;
        /* Limiting the width of the popup */
        max-height: 80%;
        /* Limiting the height of the popup */
        overflow: auto;
        /* Adding scrollbar if content exceeds the popup's dimensions */
    }.popup1 {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        border: 1px solid #ccc;
        background-color: #fff;
        padding: 20px;
        z-index: 1000;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.5);
        /* Adding a shadow effect */
        max-width: 80%;
        /* Limiting the width of the popup */
        max-height: 80%;
        /* Limiting the height of the popup */
        overflow: auto;
        /* Adding scrollbar if content exceeds the popup's dimensions */
    }
</style>
<?php include ("./include/config.php") ?>
<div id="popup" class="popup">
    <?php $sql = "SELECT * FROM termofuse";
    $result = $conn->query($sql);

    // Check if there are rows in the result
    if ($result->num_rows > 0) {
        // Output data of each row
        while ($row = $result->fetch_assoc()) {
            echo "<h2>" . $row["title"] . "</h2>";

            // Split content into paragraphs
            $paragraphs = explode("\n", $row["content"]);
            foreach ($paragraphs as $paragraph) {
                echo "<p>" . $paragraph . "</p>";
            }
        }
    } else {
        echo "No information found.";
    } ?>

    <button onclick="closePopup()" class="btn btn-primary">Close</button>
</div>

<script>
    function openPopup() {
        var popup = document.getElementById('popup');
        popup.style.display = 'block';
    }

    function closePopup() {
        var popup = document.getElementById('popup');
        popup.style.display = 'none';
    }
</script>
<div id="popup1" class="popup1">
<?php $sql = "SELECT * FROM privacy_policy";
    $result = $conn->query($sql);

    // Check if there are rows in the result
    if ($result->num_rows > 0) {
        // Output data of each row
        while ($row = $result->fetch_assoc()) {
            echo "<h2>" . $row["title"] . "</h2>";

            // Split content into paragraphs
            $paragraphs = explode("\n", $row["content"]);
            foreach ($paragraphs as $paragraph) {
                echo "<p>" . $paragraph . "</p>";
            }

            echo "<p>Created at: " . $row["created_at"] . "</p>";
        }
    } else {
        echo "No privacy policy information found.";
    } ?>
  <button onclick="closePopup1()" class="btn btn-primary" >Close</button>
</div>

<script>
  function openPopup1() {
    var popup = document.getElementById('popup1');
    popup.style.display = 'block';
  }

  function closePopup1() {
    var popup = document.getElementById('popup1');
    popup.style.display = 'none';
  }
</script>

<!--footer section ends-->