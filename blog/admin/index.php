<?php
include 'header.php';

// Fetch analytics
$total_posts = mysqli_num_rows(mysqli_query($con, "SELECT id FROM post"));
$admin_posts = mysqli_num_rows(mysqli_query($con, "SELECT id FROM post WHERE author='admin'"));
$user_posts = mysqli_num_rows(mysqli_query($con, "SELECT id FROM post WHERE author='users'"));
$private_posts = mysqli_num_rows(mysqli_query($con, "SELECT id FROM post WHERE audience='private'"));
$public_posts = mysqli_num_rows(mysqli_query($con, "SELECT id FROM post WHERE audience='public'"));
$total_comments = mysqli_num_rows(mysqli_query($con, "SELECT id FROM comments"));
$total_news = mysqli_num_rows(mysqli_query($con, "SELECT id FROM news"));
$total_products = mysqli_num_rows(mysqli_query($con, "SELECT id FROM products"));
$public_products = mysqli_num_rows(mysqli_query($con, "SELECT id FROM products WHERE audience='public'"));
$private_products = mysqli_num_rows(mysqli_query($con, "SELECT id FROM products WHERE audience='private'"));
?>

                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">Analytics Dashboard</h1>
<div class="row">
    <!-- Posts Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Posts</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_posts; ?> Total</div>
                        <div class="text-xs text-gray-600">Admin: <?php echo $admin_posts; ?></div>
                        <div class="text-xs text-gray-600">Users: <?php echo $user_posts; ?></div>
                        <div class="text-xs text-gray-600">Public: <?php echo $public_posts; ?></div>
                        <div class="text-xs text-gray-600">Private: <?php echo $private_posts; ?></div>
                         <a href="posts.php"  class="btn btn-info mt-2">RECIPES</a>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-utensils fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Products Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Products</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_products; ?> Total</div>
                        <div class="text-xs text-gray-600">Public: <?php echo $public_products; ?></div>
                        <div class="text-xs text-gray-600">Private: <?php echo $private_products; ?></div>
                        
                                    <a href="products.php"  class="btn btn-info mt-2">PRODUCTS</a>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Comments Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Comments</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_comments; ?> Comments</div>
                          <a href="comments.php"  class="btn btn-info mt-2">COMMENTS</a>

                    </div>
                    <div class="col-auto">
                        <i class="fas fa-comments fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Newsletter Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Newsletter</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_news; ?> Subscribers</div>
                         <a href="news.php"  class="btn btn-info mt-2">NEWSLETTER</a>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-envelope fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
