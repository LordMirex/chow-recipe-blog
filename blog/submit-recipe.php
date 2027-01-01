<?php
include 'header.php';
include 'includes\functions.php';
// Initialize variables for form data and messages
$title = $desc = $ingredients = $directions = $prep_time = $kcals = $error = $msg = "";
$serves = 0;


// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == "POST") {
 
    if (empty($_POST['title'])) {
        $error = "Enter recipe title";
    } else {
        $title = text_input($_POST['title']);
    }

    if (empty($_POST['desc'])) {
        $error = "Enter description";
    } else {
        $desc =  text_input($_POST['desc']);
    }

    if (empty($_POST['ingredients'])) {
        $error = "Enter ingredients";
    } else {
        $ingredients =  ($_POST['ingredients']);
    }

    if (empty($_POST['directions'])) {
        $error = "Enter directions";
    } else {
        $directions =  ($_POST['directions']);
    }

    // Validate serves
    if (empty($_POST['serves']) || $_POST['serves'] <= 0) {
        $error = "Enter a valid number for serves";
    } else {
        $serves = text_input($_POST['serves']);
    }

    // Validate prep time
    if (empty($_POST['prep_time'])) {
        $error = "Enter preparation time";
    } else {
        $prep_time = text_input($_POST['prep_time']);
    }

    // Validate calories
    if (empty($_POST['kcals']) || $_POST['kcals'] <= 0) {
        $error = "Enter valid calories";
    } else {
        $kcals = text_input($_POST['kcals']);
    }

    // Handle cover image upload
    $cover_image = "";
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['name'] != "") {
        $c_file = $_FILES['cover_image'];
        $c_file_name = $c_file['name'];
        $c_file_tmp = $c_file['tmp_name'];
        $c_file_size = $c_file['size'];
        $c_file_ext = strtolower(pathinfo($c_file_name, PATHINFO_EXTENSION));
        $allowed_extensions = array('jpg', 'png', 'gif');

        if (!in_array($c_file_ext, $allowed_extensions)) {
            $error = "Cover image must be JPG, PNG, or GIF";
        } elseif ($c_file_size > 5000000) { // 5MB limit
            $error = "Cover image must be under 5MB";
        } else {
            $cover_image = uniqid('cover_') . '.' . $c_file_ext;
            $c_location = 'Uploads/' . $cover_image;
        }
    } else {
        $error = "Cover image is required";
    }

    // Handle poster image upload
    $image = "";
    if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $file = $_FILES['image'];
        $file_name = $file['name'];
        $file_tmp = $file['tmp_name'];
        $file_size = $file['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_extensions)) {
            $error = "Poster image must be JPG, PNG, or GIF";
        } elseif ($file_size > 5000000) { // 5MB limit
            $error = "Poster image must be under 5MB";
        } else {
            $image = uniqid('poster_') . '.' . $file_ext;
            $location = 'Uploads/' . $image;
        }
    } else {
        $error = "Poster image is required";
    }

    // If no errors, save to database and upload files
    if (empty($error)) {
        $author = "users";
        $audience = "public";
        $status = "normal";
        $query = "INSERT INTO post (title, `desc`, ingredients, directions, serves, prep_time, kcals, image, cover_image, author, audience, status) 
                  VALUES ('$title', '$desc', '$ingredients', '$directions', '$serves', '$prep_time', '$kcals', '$image', '$cover_image', '$author', '$audience', '$status')";
        $result = mysqli_query($con, $query);

        if ($result) {
            // Move uploaded files
            move_uploaded_file($c_file_tmp, $c_location);
            move_uploaded_file($file_tmp, $location);
            $new_id = mysqli_insert_id($con); // Get the new post ID
            $msg = "Recipe successfully created";
            header("Location: recipe.php?id=$new_id"); // Redirect to recipe.php
            exit;
        } else {
            $error = "Failed to save recipe";
        }
    }
}
?>
<style>
input[type="number"] {
    margin: 1px 0;
	padding: 6px 20px 6px 6px;
	width: 100%;
	height: auto;
	outline: 0;
	border: 1px solid #ddd;
	background-color: #fff;
	display: block;
	position: relative;
	z-index: 9;
	background-color: #fafafa;
}


.my-btn input[type="file"] {
	position: fixed;
	top: -1000px;
}

/* Example custom styling */
.my-btn {
    width: 100% ;
	cursor: pointer;
	padding: 7px 14px;
	display: inline-block;
	text-transform: uppercase;
	font-weight: 700;
	font-size: 13px;
	outline: none;
	overflow: hidden;
	position: relative;
	z-index: 10;
	color: #fff;
	background-color: #808080;
	border: none;
	-webkit-transition: all 0.2s ease-in-out;
	-moz-transition: all 0.2s ease-in-out;
	-ms-transition: all 0.2s ease-in-out;
	-o-transition: all 0.2s ease-in-out;
	transition: all 0.2s ease-in-out;
}

</style>


  <!-- Titlebar -->
<section id="titlebar">
    <div class="container">
        <div class="eight columns">
            <h2 class="text-2xl font-bold text-gray-800">Submit Recipe</h2>
        </div>
        <div class="eight columns">
            <nav id="breadcrumbs">
                <ul class="flex space-x-2 text-sm text-gray-600">
                    <li>You are here:</li>
                    <li><a href="index.php" class="hover:text-blue-600 text-gray-600">Home</a></li>
                    <li class="text-gray-600">Submit Recipe</li>
                </ul>
            </nav>
        </div>
    </div>
</section>


<!-- Content
================================================== -->
<div class="container">
	<div class="sixteen columns">
		<div class="submit-recipe-form">

            <form action="" method="post" enctype="multipart/form-data" class="space-y-4">
                <!-- Display error or success message -->
                <?php
                if (!empty($error)) {
                    echo "<div class='bg-red-100 text-red-700 p-3 rounded'>$error</div>";
                }
                if (!empty($msg)) {
                    echo "<div class='bg-green-100 text-green-700 p-3 rounded'>$msg</div>";
                }
                ?>

                <!-- Hidden fields -->
                <input type="hidden" name="author" value="users">
                <input type="hidden" name="audience" value="public">

                <!-- Recipe Title -->
                
                    <h4>Recipe Title</h4>
                    
			<nav class="title">
                    <input type="text" name="title" value="<?php echo $title; ?>" placeholder="Enter recipe title" class="title"  required>
            </nav>

            <div class="clearfix"></div>


			<div class="margin-top-25"></div>

			<div class="margin-top-25"></div>


                <!-- Description -->

                    <h4>Description</h4>
                    <textarea  class="WYSIWYG" placeholder="Describe your recipe" name="desc" cols="40" rows="3" id="summary" spellcheck="true" required><?php echo $desc; ?></textarea>
             
                
			<div class="margin-top-25"></div>

                <!-- Ingredients -->
            
                      <h4>Ingredients</h4>
                    <textarea  class="WYSIWYG" placeholder="List ingredients with line <br>" name="ingredients" cols="40" rows="3" id="summary" spellcheck="true" required><?php echo $desc; ?></textarea>
            
<div class="margin-top-25"></div>
                <!-- Directions -->
                 <h4>Direction</h4>
                    <textarea  class="WYSIWYG" name="directions" placeholder="<ii>List preparation steps</ii>" cols="40" rows="3" id="summary" spellcheck="true" required><?php echo $desc; ?></textarea>

           
			<div class="margin-top-25 clearfix"></div>

                   <!-- Additional Informations -->
			<h4>Additional Informations</h4>
	<fieldset class="additional-info">
				<table>
                  <tr class="ingredients-cont">
					<td class="label"><label for="4">Serves</label></td>
					<td><input id="4" type="number" name="serves" value="<?php echo $serves; ?>" placeholder="e.g., 4" min="1" required /></td>
				</tr> 

                 <tr class="ingredients-cont">
					<td class="label"><label for="4">Preparation Time</label></td>
					<td><input id="4"  type="text" name="prep_time" value="<?php echo $prep_time; ?>" placeholder="e.g., 35min"  required /></td>
				</tr>

                 <tr class="ingredients-cont">
					<td class="label"><label for="4">Calories (kcal)</label></td>
					<td><input type="number" name="kcals" value="<?php echo $kcals; ?>" placeholder="e.g., 112" min="0" required /></td>
				</tr> 
                
				</table>
		</fieldset> 
            
        

             

			<div class="margin-top-25"></div>


			<!-- Upload Photos -->
			<h4>Upload your photos</h4>
           
                 
                <label class="upload-btn">
			    <input type="file" name="image" class="my-btn" required/>
			    <i class="fa fa-upload"></i> Upload Poster Image
			</label>
                          

			<div class="clearfxix"></div>
			<div class="margin-top-15"></div>
    
                <label class="upload-btn">
			    <input type="file" name="cover_image" class="my-btn" required/>
			    <i class="fa fa-upload"></i> Upload Cover Image
			</label>
                       


			<div class="margin-top-25"></div>

                    </div>
                </div>

                <!-- Submit Button -->
                    <button type="submit" class="my-btn" style="height: 30px">Submit Recipe</button>
                    

<div class="margin-top-50"></div>

            </form>
        </div>
    </div>
    </div>
    </div>

</html>
<?php 
include 'footer.php';
?>
