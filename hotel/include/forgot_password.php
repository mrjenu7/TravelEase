<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password Form</title>
    <link rel="stylesheet" href="../assets/css/signin.css">
    
</head>

<body>
    <div class="form-container">
        <h2>Forgot Password</h2>
        <form method="POST" action="./forgot_password_action.php">
            <input type="email" id="email" name="email" placeholder="Email" required>
            <br><br>
            <input type="submit" value="Reset Password" name="reset_password">
        </form>
        <p>Remember your password? <a href="./login.php">Login here</a></p>
    </div>
</body>

</html>