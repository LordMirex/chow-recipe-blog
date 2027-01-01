<?php
session_start();
include '../includes/db.php';
include '../includes/functions.php';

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
        $query = mysqli_query($con, "SELECT * FROM admin WHERE email = '$email' ");
        if(mysqli_num_rows($query) > 0){
            $row = mysqli_fetch_assoc($query);
            $db_email = $row['email'];
            $db_password = $row['password'];
            $db_id = $row['id'];

            if($password != $db_password){
                $error = "Incorrect password";
            }else{
                $_SESSION['ADMIN_LOGIN'] = $db_email;
                header("location: index.php");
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

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Chow Admin  - Login</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            
                        
                                <div class="p-5" style="width: 100%">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-5">Login as Admin </h1>
                                    </div>
                                   
                                    <?php
                                        if(!empty($error)){
                                    ?>
                                        <div class="alert alert-danger"><?php echo $error ?></div>
                                    <?php } ?>
                                    <form class="user" method="post" action="">
                                        <div class="form-group">
                                            <input type="email" name="email" class="form-control form-control-user"
                                              aria-describedby="emailHelp"
                                                placeholder="Enter Email Address...">
                                        </div>
                                        <div class="form-group">
                                            <input type="password" name="password" class="form-control form-control-user"
                                              >
                                        </div>
                                        
                                        <button type="submit" name="submit" style="border-radius: 10px ;" class="btn btn-primary btn-user btn-block">
                                            Login
                                        </button>
                                    </form>
                                    <hr>
                                        <a href="../"><button style="border-radius: 10px; text-decoration: none; font-weight: 700 ;" class="btn btn-outline-primary btn-user btn-block">View Public Page</button></a>
                                       

                    
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>