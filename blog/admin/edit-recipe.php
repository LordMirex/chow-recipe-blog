<?php
include 'header.php';

$error = $msg = "";
$title = $ingredients = $directions = $image = $status = "";
//RETRIVE DATA FROM DATABASE 

if(isset($_GET['id'])) {
	$id = $_GET['id'];
	$sql = "SELECT * FROM post WHERE id = '$id'";
	$retrieve = mysqli_query($con, $sql);

	if(mysqli_num_rows($retrieve) > 0) {
		$data = mysqli_fetch_assoc($retrieve);
        $status = $data['status'];
	} 

}



if($_SERVER['REQUEST_METHOD'] == "POST"){

    $status = $_POST['status'];

    if(empty($_POST['title'])){
        $error = "Enter post title";
    }else{
        $title = text_input($_POST['title']);
    }


        
    if(empty($_POST['ingredients'])){
        $error = "Enter Ingredients";
    }else{
        $ingredients = $_POST['ingredients'];
    }


    if(empty($_POST['directions'])){
        $error = "Enter Directions";
    }else{
        $directions = $_POST['directions'];
    }


    if(isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
        $c_file = $_FILES['cover_image'];
        $c_file_name = $c_file['name'];
        $c_file_tmp = $c_file['tmp_name'];
        $c_file_size = $c_file['size'];
       $c_type = $c_file['type'];
        $c_file_ext = explode('.', $c_file_name);
        $c_file_ext1 = strtolower($c_file_ext[1]);

        $c_extensions = array('jpg', 'png', 'gif');
        if(in_array($c_file_ext1, $c_extensions) === false){
            $error = "Cover Image: invalid file extension";
        }

        if($c_file_size > 5000000){
            $error = "Cover Image should not be more than 5mb";
        }
        $c_img = uniqid().'.'.$c_file_ext1;
    } else {
        $c_img = $data['cover_image'];
    }

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $file = $_FILES['image'];
        $file_name = $file['name'];
        $file_tmp = $file['tmp_name'];
        $file_size = $file['size'];
       $type = $file['type'];
        $file_ext = explode('.', $file_name);
        $file_ext1 = strtolower($file_ext[1]);

        $extensions = array('jpg', 'png', 'gif');
        if(in_array($file_ext1, $extensions) === false){
            $error = "invalid file extension";
        }

        if($file_size > 2000000){
            $error = "file should not be more than 2mb";
        }

        $img = uniqid().'.'.$file_ext1;
    } else {
        $img = $data['image'];
    }

    if(empty($error)){
        $c_location = '../uploads/'.$c_img;
        $location = '../uploads/'.$img;
        $query = mysqli_query($con, "UPDATE post SET title = '$title', image = '$img', cover_image = '$c_img', ingredients =  '$ingredients', directions = '$directions', status = '$status' WHERE id = '$id' ");

        if($query){
        if (!file_exists($location)) {
          move_uploaded_file($file_tmp, $location);    
        } 
        
          if (!file_exists($c_location)) {
          move_uploaded_file($c_file_tmp, $c_location);  
        } 
      
        if(file_exists($location) && file_exists($c_location)){
          $msg = "Post Updated Successfully";
         } else {
        $error = 'Error Uploading Images' ;
        }     
     
    }
    //header("Location:" . $_SERVER['PHP_SELF']);
}
}
?>

<div class="card o-hidden border-0 shadow-lg my-0">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    
                    <div class="col-lg-12">
                        <div class="p-4 mt-0">
                            <div class="text-center h4 text-gray-900 m-3">
     Edit Recipe<a class="btn btn-info" style="margin-left: 50%;" target="_blank" href="../recipe.php?id=<?php echo $data['id'] ; ?> ">Preview Post</a>
                            </div>
                                
<form action="" method="post" enctype="multipart/form-data" autocomplete>
<div style=" width: 100%; text-align: center; font-family: 'Times New Roman', Times, serif; font-size: 100%; text-align: justify;">
   <?php
                            if(!empty($error)){
                              echo "<div class='alert alert-danger'>$error</div>";
                            }

                            if(!empty($msg)){
                              echo "<div class='alert alert-success'>$msg</div>";
                            }
                        ?>
                      

            <label class="h5 text-gray-900 mb-0">Title:</label>
            <input type="text" name="title" value="<?php echo isset($_POST['title']) ? $_POST['title'] : $data['title']; ?>" placeholder="Enter Your First Name" style="border: 2px Solid gray; border-radius: 10px ; text-align: left; padding: 1%; margin: 1px auto; font-size: 100%; width:100%;" required>

            <label class="h5 text-gray-900 mt-1 mb-0">Ingredients:</label>
            <textarea name="ingredients" style="border: 2px Solid gray; border-radius: 10px ; text-align: left; padding: 1%; margin: 1px auto; font-size: 100%; width:100%" required><?php echo isset($_POST['ingredients']) ? $_POST['ingredients'] : $data['ingredients']; ?></textarea>
            
            <label class="h5 text-gray-900 mt-1 mb-0">Direction:</label>
            <textarea name="directions" style="border: 2px Solid gray; border-radius: 10px ; text-align: left; padding: 1%; margin: 1px auto; font-size: 100%; width:100%" required><?php echo isset($_POST['directions']) ? $_POST['directions'] : $data['directions']; ?></textarea>
            
            
            <div class="form-group">
                <label class="h5 text-gray-900">Status</label>
                <select name="status" class="form-control border-2 border-gray" style="border-radius: 10px;">
                    <option value="normal" <?php echo $status == 'normal' ? 'selected' : ''; ?>>normal</option>
                    <option value="popular" <?php echo $status == 'popular' ? 'selected' : ''; ?>>popular</option>
                </select>
            </div>

         
    <div style="display: flex; justify-content: space-around;" class="">
        <div style="width: 60%; margin:0">
            <label class="h5 text-gray-900 mt-1 mb-0">Cover Image:</label> 
            <input type="file" name="cover_image" style="border: 2px Solid gray;  border-radius:10px ; width:100%; background-color: #8cb9beff; color: white; padding: 3px;">
            <img class="my-2" height="300px" width="100%" src="../uploads/<?php echo isset($_FILES['cover_image']) ? $c_img : $data['cover_image']; ?>" alt="<?php echo  $data['title'] ?>"   style="border: 2px Solid gray; border-radius: 10px;">
        </div>
        <div style="width: 35%; margin: 0;">
            <label class="h5 text-gray-900 mt-1 mb-0">Poster Image:</label> 
            <input type="file" name="image" style="border: 2px Solid gray;  border-radius:10px ; width:100%; background-color: #8cb9beff; color: white; padding: 3px;">
            <img class="my-2" height="300px" width="100%" src="../uploads/<?php echo isset($_FILES['image']) ? $img : $data['image']; ?>" alt="<?php echo $data['title'] ?>"   style="border: 2px Solid gray; border-radius: 10px;">
        </div>
    </div>
        
        <center>
  
        <input type="submit" value="UPDATE" class="mt-2 mb-1" style="border: 2px Solid gray; border-radius: 10px; color: white; text-align: center; padding: 1%; margin: 1px auto; font-size: 100%; width:20%; background-color: #0AACC2;">
        </center>


</div>

</form>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>

