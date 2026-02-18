<?php
session_start();
include("./config.php");

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["EmailId"]) && isset($_POST["new_password"])) {
        $EmailId = $_POST["EmailId"];
        $new_password = $_POST["new_password"];

        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update the password field in the database
        $sql = "UPDATE users SET password='{$hashed_password}' WHERE EmailId='{$EmailId}'";
        $result = $conn->query($sql);

        if ($result) {
            $success_message = "Password updated successfully!";
        } else {
            $error_message = "Error updating password: " . $conn->error;
        }
    } else {
        $error_message = "Please fill in all the fields";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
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
        .success_message1 {
            color: green;
            font-size: 16px;
            margin-top: 5px;
            margin-bottom: 600px;
            text-align: center;
            border: 1px solid green;
            padding: 10px;
            border-radius: 5px;
            background-color: #e6ffe6;
            /* Light red background */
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
    <?php if (!empty($success_message)) : ?>
        <div class="success_message1"><?php echo $success_message; ?></div>
    <?php endif; ?>
    <div class="form-container">
        <h2>Change Password</h2>
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <input type="EmailId" id="EmailId" name="EmailId" placeholder="Email" required>
            <input type="password" id="new_password" name="new_password" placeholder="New Password" required><br><br>
            <input type="submit" value="Change Password" name="change_password">
            <p>Go to  <a href="./login.php">Login here</a></p>
        </form>
    </div>
</body>

</html>