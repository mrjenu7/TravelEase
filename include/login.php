<?php
session_start();
include("config.php");

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["EmailId"]) && isset($_POST["password"])) {
        $EmailId = $_POST["EmailId"];
        $password = $_POST["password"];

        // Sanitize email input
        $EmailId = filter_var($EmailId, FILTER_SANITIZE_EMAIL);

        // Validate email input
        if (!filter_var($EmailId, FILTER_VALIDATE_EMAIL)) {
            $error_message = "Invalid email format";
        } else {
            // Check if EmailId and password match in the database
            $sql = "SELECT * FROM users WHERE EmailId='{$EmailId}' AND password='{$password}'";
            $result = $conn->query($sql);

            if ($result && $result->num_rows == 0) {
                $user = $result->fetch_assoc();
                // Set session variables
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_EmailId"] = $user["EmailId"];
                $_SESSION['EmailId'] = $EmailId;
                $_SESSION['alogin'] = $_POST['EmailId'];
                // Redirect to the dashboard
                header("Location:../index.php");
                exit();
            } else {
                $error_message = "Invalid EmailId or password";
            }
        }
    } else {
        $error_message = "Please fill in all the fields";
    }
}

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
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/signin.css">
    <style>
        .error_message {
            color: red;
            font-size: 1rem;
            margin-top: 5px;
            margin-bottom: 32rem;
            text-align: center;
            border: 1px solid red;
            padding: 10px;
            border-radius: 5px;
            background-color: #ffe6e6;
            position: absolute;
        }

        .new {
            position: absolute;
            margin-bottom: -32rem;
            background: rgba(0, 0, 0, .75);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 20px 20px 0 rgba(0, 0, 0, 1);
            width: 300px;
            text-align: center;
        }
    </style>
</head>

<body>
    <?php if (!empty($error_message)) : ?>
        <div class="error_message"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <div class="form-container">
        <h2>Login</h2>
        <h3><a href="admin/index.php"></a></h3>
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <input type="email" id="EmailId" name="EmailId" placeholder="EmailId" required>
            <input type="password" id="password" name="password" placeholder="Password" required><br><br>

            <h2>Prove You&#39;re Not a Robot</h2>
   <form method="POST">
       <img src="captcha.php" alt="CAPTCHA Image"><br><br>
       <input type="text" name="captcha_input" placeholder="Enter CAPTCHA" required>
       <button type="submit">Submit</button>
   </form>
   <div><?php echo $message; ?></div>

            <input type="submit" value="Login" name="login">
        </form>
        <p>Forgot your password? <a href="./forgot_password.php">Reset Password</a></p> <!-- Added Forgot Password Link -->
    </div>

    <p class="new">Don't have an account? <a href="./regi.php">Register here</a></p>
</body>

</html>