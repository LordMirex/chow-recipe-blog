<?php
include 'header.php';

$author = $content = $email = $error = $msg = "";
$post_id = 0;

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (empty($_POST['author'])) {
        $error = "Enter author name";
    } else {
        $author = text_input($_POST['author']);
    }

    if (empty($_POST['content'])) {
        $error = "Enter comment content";
    } else {
        $content = text_input($_POST['content']);
    }

    if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email";
    } else {
        $email = text_input($_POST['email']);
    }

    if (empty($_POST['post_id'])) {
        $error = "Select a valid post";
    } else {
        $post_id = $_POST['post_id'];
        $check_post = mysqli_query($con, "SELECT id FROM post WHERE id='$post_id'");
        if (mysqli_num_rows($check_post) == 0) {
            $error = "Invalid post selected";
        }
    }

    if (empty($error)) {
        $query = "INSERT INTO comments (author, content, post_id, email) 
                  VALUES ('$author', '$content', '$post_id', '$email')";
        $result = mysqli_query($con, $query);

        if ($result) {
            $msg = "Comment successfully created";
        } else {
            $error = "Failed to save comment: " . mysqli_error($con);
        }
    }
}

$posts = mysqli_query($con, "SELECT id, title FROM post");
?>

<h1 class="h3 mb-4 text-gray-800 text-center">Admin Comment</h1>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Create Comment</h6>
    </div>
    <div class="card-body">
        <?php if (!empty($error)) { ?>
            <div class='alert alert-danger'><?php echo $error; ?></div>
        <?php } ?>
        <?php if (!empty($msg)) { ?>
            <div class='alert alert-success'><?php echo $msg; ?></div>
        <?php } ?>
        <form action="" method="post">
               <input type="hidden" name="author" value="admin" class="form-control border-2 border-gray" style="border-radius: 10px;" placeholder="Enter author name">
            
            <div class="form-group">
                <label class="h5 text-gray-900">Content</label>
                <textarea name="content" class="form-control border-2 border-gray" style="border-radius: 10px;" rows="3" placeholder="Enter comment"><?php echo $content; ?></textarea>
            </div>
            <div class="form-group">
                <label class="h5 text-gray-900">Email</label>
                <input type="email" name="email" value="<?php echo $email; ?>" class="form-control border-2 border-gray" style="border-radius: 10px;" placeholder="Enter email">
            </div>
            <div class="form-group">
                <label class="h5 text-gray-900">Post</label>
                <select name="post_id" class="form-control border-2 border-gray" style="border-radius: 10px;">
                    <option value="">Select a post</option>
                    
                    <?php while ($row = mysqli_fetch_assoc($posts)) { ?>
                        <option value="<?php echo $row['id']; ?>" <?php echo $post_id == $row['id'] ? 'selected' : ''; ?>>
                            <?php echo $row['title']; ?>
                        </option>
                    <?php } ?>

                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="background-color: #0AACC2; border-color: #0AACC2;">Add Comment</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
