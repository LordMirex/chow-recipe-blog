<?php
include 'header.php';

$title = $desc = $ingredients = $directions = $prep_time = $kcals = $error = $msg = "";
$serves = 0;

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (empty($_POST['title'])) {
        $error = "Enter post title";
    } else {
        $title = text_input($_POST['title']);
    }

    if (empty($_POST['desc'])) {
        $error = "Enter description";
    } else {
        $desc = text_input($_POST['desc']);
    }

    if (empty($_POST['ingredients'])) {
        $error = "Enter ingredients";
    } else {
        $ingredients = ($_POST['ingredients']);
    }

    if (empty($_POST['directions'])) {
        $error = "Enter directions";
    } else {
        $directions = ($_POST['directions']);
    }

    if (empty($_POST['serves']) || !is_numeric($_POST['serves']) || $_POST['serves'] <= 0) {
        $error = "Enter a valid number for serves";
    } else {
        $serves = text_input($_POST['serves']);
    }

    if (empty($_POST['prep_time'])) {
        $error = "Enter preparation time";
    } else {
        $prep_time = text_input($_POST['prep_time']);
    }

    if (empty($_POST['kcals']) || !is_numeric($_POST['kcals']) || $_POST['kcals'] <= 0) {
        $error = "Enter valid calories";
    } else {
        $kcals = text_input($_POST['kcals']);
    }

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
        } elseif ($c_file_size > 5000000) {
            $error = "Cover image must be under 5MB";
        } else {
            $cover_image = 'cover_' . uniqid() . '.' . $c_file_ext;
            $c_location = '../uploads/' . $cover_image;
        }
    } else {
        $error = "Cover image is required";
    }

    $image = "";
    if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $file = $_FILES['image'];
        $file_name = $file['name'];
        $file_tmp = $file['tmp_name'];
        $file_size = $file['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_extensions)) {
            $error = "Poster image must be JPG, PNG, or GIF";
        } elseif ($file_size > 5000000) {
            $error = "Poster image must be under 5MB";
        } else {
            $image = 'poster_' . uniqid() . '.' . $file_ext;
            $location = '../uploads/' . $image;
        }
    } else {
        $error = "Poster image is required";
    }

    if (empty($error)) {
        $author = "admin";
        $audience = $_POST['audience'];
        $status = $_POST['status'];
        $query = "INSERT INTO post (title, `desc`, ingredients, directions, serves, prep_time, kcals, image, cover_image, author, audience, status) 
                  VALUES ('$title', '$desc', '$ingredients', '$directions', '$serves', '$prep_time', '$kcals', '$image', '$cover_image', '$author', '$audience', '$status')";
        $result = mysqli_query($con, $query);

        if ($result) {
            move_uploaded_file($c_file_tmp, $c_location);
            move_uploaded_file($file_tmp, $location);
            $msg = "Post successfully created";
        } else {
            $error = "Failed to save post: " . mysqli_error($con);
        }
    }
}
?>

<h1 class="h3 mb-4 text-gray-800 text-center">Add New Recipe</h1>
<div class="card shadow mb-4">
    <div class="card-body">
        <?php if (!empty($error)) { ?>
            <div class='alert alert-danger'><?php echo $error; ?></div>
        <?php } ?>
        <?php if (!empty($msg)) { ?>
            <div class='alert alert-success'><?php echo $msg; ?></div>
        <?php } ?>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label class="h5 text-gray-900">Title</label>
                <input type="text" name="title" value="<?php echo $title; ?>" class="form-control border-2 border-gray" style="border-radius: 10px;" placeholder="Enter post title" required>
            </div>
            <div class="form-group">
                <label class="h5 text-gray-900">Description</label>
                <textarea name="desc" class="form-control border-2 border-gray" style="border-radius: 10px;" rows="3" placeholder="Describe your post" required><?php echo $desc; ?></textarea>
            </div>
            <div class="form-group">
                <label class="h5 text-gray-900">Ingredients</label>
                <textarea name="ingredients" class="form-control border-2 border-gray" style="border-radius: 10px;" rows="3" placeholder="List ingredients with line <br>" required><?php echo $ingredients; ?></textarea>
            </div>
            <div class="form-group">
                <label class="h5 text-gray-900">Directions</label>
                <textarea name="directions" class="form-control border-2 border-gray" style="border-radius: 10px;" rows="3" placeholder="<br>List preparation steps</ii>" required><?php echo $directions; ?></textarea>
            </div>
            <div class="form-group">
                <label class="h5 text-gray-900">Serves</label>
                <input type="number" name="serves" value="<?php echo $serves; ?>" class="form-control border-2 border-gray" style="border-radius: 10px;" placeholder="e.g., 4" required>
            </div>
            <div class="form-group">
                <label class="h5 text-gray-900">Preparation Time</label>
                <input type="text" name="prep_time" value="<?php echo $prep_time; ?>" class="form-control border-2 border-gray" style="border-radius: 10px;" placeholder="e.g., 35min" required>
            </div>
            <div class="form-group">
                <label class="h5 text-gray-900">Calories (kcal)</label>
                <input type="number" name="kcals" value="<?php echo $kcals; ?>" class="form-control border-2 border-gray" style="border-radius: 10px;" placeholder="e.g., 112" step="0.1 required">
            </div>
            <div class="form-group flex flex-col md:flex-row md:space-x-4">
                <div class="flex-1">
                    <label class="h5 text-gray-900">Cover Image</label>
                    <input type="file" name="cover_image" class="form-control-file border-2 border-gray" style="background-color: #8cb9beff; color: white; padding: 3px; border-radius: 10px;" required>
                </div>
                <div class="flex-1">
                    <label class="h5 text-gray-900">Poster Image</label>
                    <input type="file" name="image" class="form-control-file border-2 border-gray" style="background-color: #8cb9beff; color: white; padding: 3px; border-radius: 10px;" required>
                </div>
            </div>
            <div class="form-group">
                <label class="h5 text-gray-900">Audience</label>
                <select name="audience" class="form-control border-2 border-gray" style="border-radius: 10px;">
                    <option value="public">Public</option>
                    <option value="private" selected>Private</option>
                </select>
            </div>
            <div class="form-group">
                <label class="h5 text-gray-900">Status</label>
                <select name="status" class="form-control border-2 border-gray" style="border-radius: 10px;">
                    <option value="normal" selected>Normal</option>
                    <option value="popular">Popular</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="background-color: #0AACC2; border-color: #0AACC2;">Add Post</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
