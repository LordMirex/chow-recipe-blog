<?php
include 'header.php';

$id = $_GET['id'];
$result = mysqli_query($con, "SELECT * FROM products WHERE id='$id'");
$error = $msg = "";
if (!isset($_GET['id'])  && mysqli_num_rows($result) == 0 ) {
    header("Location: products.php");
    exit;
}

$product = mysqli_fetch_assoc($result);
$name = $product['name'];
$category = $product['category'];
$description = $product['description'];
$info = $product['info'];
$price = $product['price'];
$weight = $product['weight'];
$old_image = $product['image'];

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (empty($_POST['name'])) {
        $error = "Enter product name";
    } else {
        $name = $_POST['name'];
    }

    if (empty($_POST['category'])) {
        $error = "Enter category";
    } else {
        $category = $_POST['category'];
    }

    if (empty($_POST['description'])) {
        $error = "Enter description";
    } else {
        $description = $_POST['description'];
    }

    if (empty($_POST['info'])) {
        $error = "Enter info";
    } else {
        $info = $_POST['info'];
    }

    //i can also use !is_numeric($_POST['price']) || $_POST['price'] <= 0
    if (empty($_POST['price'])) {
        $error = "Enter a valid price";
    } else {
        $price = $_POST['price'];
    }

    if (empty($_POST['weight'])) {
        $error = "Enter a valid weight";
    } else {
        $weight = $_POST['weight'];
    }

    $image = $old_image;
    if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $file = $_FILES['image'];
        $file_name = $file['name'];
        $file_tmp = $file['tmp_name'];
        $file_size = $file['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_extensions = array('jpg', 'png', 'gif');

        if (!in_array($file_ext, $allowed_extensions)) {
            $error = "Image must be JPG, PNG, or GIF";
        } elseif ($file_size > 5000000) {
            $error = "Image must be under 5MB";
        } else {
            $image = 'product_' . uniqid() . '.' . $file_ext;
            $location = '../uploads/' . $image;
        }
    }

    if (empty($error)) {
        $query = "UPDATE products SET name='$name', category='$category', description='$description', info='$info', 
                  price='$price', weight='$weight', image='$image' WHERE id='$id'";
        $result = mysqli_query($con, $query);

        if ($result) {
            if (isset($location)) {
              //  if (file_exists('../uploads/' . $old_image)) unlink('Uploads/' . $old_image);
                move_uploaded_file($file_tmp, $location);
            }
            $msg = "Product successfully updated";
           
        } else {
            $error = "Failed to update product: " . mysqli_error($con);
        }
    }
}
?>

<h1 class="h3 mb-4 text-gray-800">Edit Product</h1>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Update Product</h6>
    </div>
    <div class="card-body">
        <?php if (!empty($error)) { ?>
            <div class='alert alert-danger'><?php echo $error; ?></div>
        <?php } ?>
        <?php if (!empty($msg)) { ?>
            <div class='alert alert-success'><?php echo $msg; ?></div>
        <?php } ?>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label class="h5 text-gray-900">Name</label>
                <input type="text" name="name" value="<?php echo $name; ?>" class="form-control border-2 border-gray" style="border-radius: 10px;" placeholder="Enter product name">
            </div>
            <div class="form-group">
                <label class="h5 text-gray-900">Category</label>
                <input type="text" name="category" value="<?php echo $category; ?>" class="form-control border-2 border-gray" style="border-radius: 10px;" placeholder="Enter category">
            </div>
            <div class="form-group">
                <label class="h5 text-gray-900">Description</label>
                <textarea name="description" class="form-control border-2 border-gray" style="border-radius: 10px;" rows="3" placeholder="Describe the product"><?php echo $description; ?></textarea>
            </div>
            <div class="form-group">
                <label class="h5 text-gray-900">Info</label>
                <textarea name="info" class="form-control border-2 border-gray" style="border-radius: 10px;" rows="3" placeholder="Additional info"><?php echo $info; ?></textarea>
            </div>
            <div class="form-group">
                <label class="h5 text-gray-900">Price</label>
                <input type="number" name="price" value="<?php echo $price; ?>" class="form-control border-2 border-gray" style="border-radius: 10px;" placeholder="e.g., 9.99" step="0.01">
            </div>
            <div class="form-group">
                <label class="h5 text-gray-900">Weight</label>
                <input type="number" name="weight" value="<?php echo $weight; ?>" class="form-control border-2 border-gray" style="border-radius: 10px;" placeholder="e.g., 0.5" step="0.01">
            </div>
         
    <div style="display: flex; justify-content: space-around;">
        <div style="width: 60%; margin:0">
            <label class="h5 text-gray-900">Image:</label> 
            <input type="file" name="image" style="border: 2px Solid gray;  border-radius:10px ; width:100%; background-color: #8cb9beff; color: white; padding: 3px;">
            <img class="my-2" height="300px" width="100%" src="../uploads/<?php echo isset($_FILES['image']) ? $image : $old_image ; ?>" alt="<?php echo  $data['title'] ?>"   style="border: 2px Solid gray; border-radius: 10px;">
        </div>
    </div>

            
            <button type="submit" class="btn btn-primary" style="background-color: #0AACC2; border-color: #0AACC2;">Update Product</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
