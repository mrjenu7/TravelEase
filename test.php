<?php
session_start();
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   if ($_POST['captcha_input'] == $_SESSION['captcha']) {
       $message = "<span style='color:green;'>CAPTCHA Verified Successfully!</span>";
   } else {
       $message = "<span style='color:red;'>CAPTCHA Verification Failed!</span>";
   }
}
?>
<!DOCTYPE html>
<html>
<head>
   <title>CAPTCHA Verification</title>
</head>
<body>
   <h2>Prove You&#39;re Not a Robot</h2>
   <form method="POST">
       <img src="captcha.php" alt="CAPTCHA Image"><br><br>
       <input type="text" name="captcha_input" placeholder="Enter CAPTCHA" required>
       <button type="submit">Submit</button>
   </form>
   <div><?php echo $message; ?></div>
</body>
</html>