<?php
session_start();
include 'db.php';
include 'functions.php';

$error = "";

$email = $password = "";

if($_SERVER['REQUEST_METHOD'] == "POST"){
    if(empty($_POST['email'])){
        $error = "email is required";
    }else{
        $email = text_input($_POST['email']);
    }

    if(empty($_POST['password'])){
        $error = "password is required";
    }else{
        $password = text_input($_POST['password']);
    }

    if(empty($error)){
        $query = mysqli_query($con, "SELECT * FROM users WHERE email = '$email' ");
        if(mysqli_num_rows($query) > 0){
            $row = mysqli_fetch_assoc($query);
            $db_email = $row['email'];
            $db_password = $row['password'];
            $db_id = $row['id'];

            if($password != $db_password){
                $error = "Incorrect password";
            }else{
                $_SESSION['USER_LOGIN'] = $db_email;
                header("location: users/dashboard.php");
            }
        }else{
            $error = "Invalid login email";
        }
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Form</title>
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php
    if(!empty($error)){
?>
    <div class="alert alert-danger"><?php echo $error ?></div>
<?php } ?>
<div class="container mt-5">
  <h2 class="text-center mb-4">Login</h2>
  <form method="post" action="login.php">
    <div class="mb-3">
      <label for="emailAddress" class="form-label">Email address</label>
      <input type="email" class="form-control" name="email" placeholder="Enter your email">
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" class="form-control" name="password" placeholder="Enter your password">
    </div>
    <div class="mb-3 form-check">
      <input type="checkbox" class="form-check-input" id="rememberMe">
      <label class="form-check-label" for="rememberMe">Remember me</label>
    </div>
    <button type="submit" class="btn btn-primary w-100">Login</button>
  </form>
</div>

<!-- Bootstrap JS (optional for interactivity) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
