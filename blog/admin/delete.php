<?php
include '../includes/db.php';

// DELETING POST
if(isset($_GET['post'])) {
    $del = $_GET['post'];
    $delete = mysqli_query($con, "DELETE FROM post WHERE id = '$del' ");
    header("Location: posts.php");
    exit();
} elseif (isset($_GET['product'])) {  //PRODUCT DELETION

    $del = $_GET['product'];
    $delete = mysqli_query($con, "DELETE FROM products WHERE id = '$del' ");
    header("Location: products.php");
    exit();
} elseif(isset($_GET['comment'])) {  //COMMENT DELETION

    $del = $_GET['comment'];
    $delete = mysqli_query($con, "DELETE FROM comments WHERE id = '$del' ");
    header("Location: comments.php");
    exit();
} elseif(isset($_GET['news'])) {  //NEWS DELETION

    $del = $_GET['news'];
    $delete = mysqli_query($con, "DELETE FROM news WHERE id = '$del' ");
    header("Location: news.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>