<?php
include 'header.php';

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = text_input($_POST['name']);
    $category = text_input($_POST['category']);
    $description = text_input($_POST['description']);
    $info = text_input($_POST['info']);
    $price = text_input($_POST['price']);
    $weight = text_input($_POST['weight']);
    $audience = text_input($_POST['audience']);

    if (empty($name)) {
        $error = "Name is required";
    } elseif (empty($price) || !is_numeric($price) || $price <= 0) {
        $error = "Enter a valid price";
    } elseif (empty($weight) || !is_numeric($weight) || $weight <= 0) {
        $error = "Enter a valid weight";
    } elseif (empty($_FILES['image']['name'])) {
        $error = "Image is required";
    } else {
        $allowed_ext = array("jpg", "jpeg", "png", "gif");
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
      
        if (!in_array($file_ext, $allowed_ext)) {
            $error = "Only JPG, JPEG, PNG, and GIF files are allowed";
        } elseif ($_FILES['image']['size'] > 5000000) {
            $error = "Image size should be less than 5MB";
        } else {
            $image_name = "product_" . uniqid() . "." . $file_ext;
            $upload_path = "../uploads/" . $image_name;
         
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $query = "INSERT INTO products (name, category, description, info, price, weight, image, audience) 
                          VALUES ('$name', '$category', '$description', '$info', '$price', '$weight', '$image_name', '$audience')";
                
                $result = mysqli_query($con, $query);
                if ($result) {
                        $msg = 'Product Created Successfully';
                } else {
                    $error = "Failed to add product: " . mysqli_error($con);
                }
            } else {
                $error = "Failed to upload image";
            }
        }
    }
}
?>

                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">Add New Product</h1>
                    <?php if (!empty($error)) { ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php } ?>
                    <?php if (!empty($msg)) { ?>
            <div class='alert alert-success'><?php echo $msg; ?></div>
        <?php } ?>
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" id="name" class="form-control border-2 border-gray" required>
                                </div>
                                <div class="form-group">
                                    <label for="category">Category</label>
                                    <input type="text" name="category" id="category" class="form-control border-2 border-gray" required>
                                </div>
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="description" class="form-control border-2 border-gray" rows="5"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="info">Info</label>
                                    <textarea name="info" id="info" class="form-control border-2 border-gray" rows="5"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="price">Price</label>
                                    <input type="number" name="price" id="price" class="form-control border-2 border-gray" step="0.01" required>
                                </div>
                                <div class="form-group">
                                    <label for="weight">Weight</label>
                                    <input type="number" name="weight" id="weight" class="form-control border-2 border-gray" step="0.01" required>
                                </div>
                                <div class="form-group">
                                    <label for="image">Image</label>
                                    <input type="file" name="image" id="image" class="form-control-file" style="background-color: #8cb9beff; color: white; padding: 3px; border-radius: 10px;" required>
                                </div>
                                <div class="form-group">
                                    <label for="audience">Audience</label>
                                    <select name="audience" id="audience" class="form-control border-2 border-gray">
                                        <option value="public">Public</option>
                                        <option value="private" selected>Private</option>
                                    </select>
                                </div>
                                <button type="submit" style="background-color: #0AACC2; border-color: #0AACC2;" class="btn btn-primary">Add Product</button>
                            </form>
                        </div>
                    </div>
                </div>
          
<?php
include 'footer.php';
?>