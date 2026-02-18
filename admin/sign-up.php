<?php

include("./include/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $username = $_POST['username'];
  $password = $_POST['password'];

  // Hash the password (for security)
  $hashed_password = password_hash($password, PASSWORD_DEFAULT);

  // SQL to insert data into table
  $sql = "INSERT INTO admin (username, password) VALUES ('$username', '$hashed_password')";

  
if ($conn->query($sql) === TRUE) {
  echo '<div class="row justify-content-center"><div class="alert alert-success text-center" role="alert">New record created successfully</div></div></div>';
} else {
  echo '<div class="row justify-content-center"><div class="alert alert-danger text-center" role="alert">Error: ' . $sql . '<br>' . $conn->error . '</div></div></div>';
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
      margin-top: 150px;
      background-color: #fff;
      display: block;
      padding: 2rem;
      max-width: 400px;
      border-radius: 0.5rem;
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1),
        0 4px 6px -2px rgba(0, 0, 0, 0.05);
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
      background-color: #fff;
      padding: 1.5rem;  
      padding-right: 3rem;
      font-size: 1.5rem;
      line-height: 2.25rem;
      width: 350px;
      border-radius: 0.5rem;
      box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }

    .submit {
      display: grid;
      padding-top: 1.75rem;
      padding-bottom: 1.75rem;
      padding-left: 2.25rem;
      padding-right: 2.25rem;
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
      font-size: 0.875rem;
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
      border: 1px solid greenyellow;
      color: green;
      font-size: 1rem;
      margin-top: 5px;
      text-align: center;  
      background-color: #f6f6f9;
    }
  </style>
</head>

<body>
 <!-- Error Message -->
 
      <?php if (isset($error_message)) {
        '<div class="error-message" id="error-message">'.$error_message. '</div>';
      } ?>
    

    <!-- Success Message -->
    
      <?php if (isset($success_message)) {
        '<div class="success-message" id="success-message">'.$success_message.'</div>';
      } ?>
    
  <form class="form" method="post" action="sign-up.php">
    <p class="form-title">Sign up</p>

    <!-- Username Field -->
    <div class="input-container">
      <input type="text" name="username" placeholder="Username" required>
    </div>

    <!-- Password Field -->
    <div class="input-container">
      <input type="password" name="password" placeholder="Password" required>
    </div>

   

    <!-- Submit Button -->
    <button type="submit" class="submit" aria-current="">Sign up</button>
    <a href="index.php" style="
    margin-left: 14rem;">login here</a>
  </form>


  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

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