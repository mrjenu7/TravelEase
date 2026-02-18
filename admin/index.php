<?php
session_start();

include("./include/config.php");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST["username"];
  $password = $_POST["password"];

  // Prepare SQL statement with placeholders
  $stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $hashed_password = $row['password'];

    // Verify password
    if (password_verify($password, $hashed_password)) {
      $_SESSION['username'] = $_POST['username'];
      header("Location: dashboard.php");
      exit(); // Make sure to exit after redirection
    } else {
      $error_message1 = "Invalid username or password";
    }
  } else {
    $error_message1 = "Invalid username or password";
  }
}


?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

  <title>Admin Dashboard</title>

  <style>
    .form {
      margin-left: 600px;
      margin-top: 180px;
      background-color: #fff;
      display: block;
      padding: 2rem;
      max-width: 400px;
      border-radius: 0.5rem;
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1),
        0 4px 6px -2px rgba(0, 0, 0, 0.5);
    }

    .form-title {
      font-size: 2.25rem;
      line-height: 1.75rem;
      font-weight: 600;
      text-align: center;
      color: #000;
    }

    .input-container {
      position: relative;
    }

    .input-container input,
    .form button {
      outline: none;
      border: 1px solid #e5e7eb;
      margin: 8px 0;
    }

    .input-container input {
      margin-top: 20px;
      background-color: #fff;
      padding: 1.5rem;
      padding-right: 3rem;
      font-size: 1.5rem;
      line-height: 1.25rem;
      width: 350px;
      border-radius: 0.5rem;
      box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }

    .submit {
      display: block;
      padding-top: 1rem;
      padding-bottom: 1rem;
      padding-left: 1.5rem;
      padding-right: 1.5rem;
      background-color: #4f46e5;
      color: #ffffff;
      font-size: 1.5rem;
      line-height: 1.25rem;
      font-weight: 500;
      width: 100%;
      border-radius: 0.5rem;
      text-transform: uppercase;
    }

    .signup-link {
      color: #6b7280;
      font-size: rem;
      line-height: 1.25rem;
      text-align: center;
    }

    .signup-link a {
      text-decoration: underline;
    }

    /* Error Message */
    .error-message1 {
      color: red;
      font-size: 2rem;
      margin-top: 5px;
      text-align: center;
      border: 1px solid red;
      padding: 10px;
      border-radius: 5px;
      background-color: #ffe6e6;
      /* Light red background */
    }

    /* Error Message */
    .error-message {
      color: red;
      font-size: 1rem;
      margin-top: 5px;
      text-align: center;
    }

    /* Success Message */
    .success-message {
      color: green;
      font-size: 1rem;
      margin-top: 5px;
      text-align: center;
    }

    .php {
      max-width: 350px;
      margin-left: 66rem;
      margin-top: -6rem;
      position: absolute;
    }

    .error_message1 {
      color: red;
      font-size: 2rem;
      margin-top: 5px;
      text-align: center;
      border: 1px solid red;
      padding: 10px;
      border-radius: 5px;
      background-color: #ffe6e6;
      /* Light red background */
    }

    .success_message1 {
      color: green;
      font-size: 2rem;
      margin-top: 5px;
      text-align: center;
      border: 1px solid green;
      padding: 10px;
      border-radius: 5px;
      background-color: #e6ffe6;
      /* Light red background */
    }
  </style>
</head>

<body>

  <?php if (isset($error_message1)) {
    '<div class="error_message1" id="error_message1">' . $error_message1 . '</div>';
  } ?>
  </div>

  <!-- Success Message -->

  <?php if (isset($success_message)) {
    '<div class="success_message1" id="success_message1">' . $success_message . '</div>';
  } ?>
  <div class="php">
    <?php
    $sql = "SELECT * from admin WHERE username='$username' AND password='$password' ";
    $result = $conn->query($sql);
    if ($result->num_rows == 1) {
      $_SESSION["username"] = $username;

      header("Location: dashborad.php");
    } else {
      $error_message1 = '<div class="success_message1">Invalid username or password</div>';
    }
    ?>
  </div>
  <form class="form" method="post">
    <p class="form-title">login</p>

    <!-- Username Field -->
    <div class="input-container">
      <input type="text" name="username" id="username" placeholder="Username" required>
    </div>

    <!-- Password Field -->
    <div class="input-container">
      <input type="password" name="password" id="password" placeholder="Password" required>
    </div>

    <button type="submit" class="submit">Sign in</button>

    <p class="signup-link">
      No account?
      <a href="sign-up.php">Sign up</a>
    </p>
  </form>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/ jquery.min.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
  <script src="js/jquery.nicescroll.js"></script>
  <script src="js/scripts.js"></script>
  <!-- Bootstrap Core JavaScript -->
  <script src="js/bootstrap.min.js"></script>
  <!-- /Bootstrap Core JavaScript -->
  <script src="./js/index.js"></script>
  <!-- Loader JavaScript -->
</body>

</html>