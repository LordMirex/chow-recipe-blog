<?php

   $server_name = getenv('DB_HOST') ?: 'localhost';
   $db_name = getenv('DB_NAME') ?: 'blog';
   $db_username = getenv('DB_USER') ?: 'root';
   $db_password = getenv('DB_PASSWORD') ?: '';

   $con = mysqli_connect($server_name, $db_username, $db_password, $db_name);

   if(!$con){
         die("error connecting to database");
   }else{
    //   echo "database connected successfully";
   }


?>
