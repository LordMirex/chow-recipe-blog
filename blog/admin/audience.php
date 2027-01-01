<?php
include '../includes/db.php';
if(isset($_GET['recipe'])) {
        $uid = $_GET['recipe'];

    function setpublic ($uid) {
        global $con;
        $query = mysqli_query($con, "UPDATE post SET audience = 'public' WHERE id = '$uid' ");
        }

    function setprivate($uid) {
        global $con;
        $query = mysqli_query($con, "UPDATE post SET audience = 'private' WHERE id = '$uid' ");
    }

    $audience = mysqli_query($con, "SELECT audience FROM post WHERE id = '$uid' ");
    $aud = mysqli_fetch_assoc($audience);

    if ($aud['audience'] == "private") {
        setpublic($uid);
    } else {
        setprivate($uid);
    }

    header("Location: posts.php");
    exit();

}   elseif  (isset($_GET['product'])) {
        $uid = $_GET['product'];

    function setpublic ($uid) {
        global $con;
        $query = mysqli_query($con, "UPDATE products SET audience = 'public' WHERE id = '$uid' ");
        }

    function setprivate($uid) {
        global $con;
        $query = mysqli_query($con, "UPDATE products SET audience = 'private' WHERE id = '$uid' ");
    }

    $audience = mysqli_query($con, "SELECT audience FROM products WHERE id = '$uid' ");
    $aud = mysqli_fetch_assoc($audience);

    if ($aud['audience'] == "private") {
        setpublic($uid);
    } else {
        setprivate($uid);
    }
    header("Location: products.php");
    exit();
} else {
header("Location: index.php");
exit();
}

?>