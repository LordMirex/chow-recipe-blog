<?php
include 'header.php';
?>
<!-- Titlebar
================================================== -->
<section id="titlebar">
	<!-- Container -->
	<div class="container">

		<div class="eight columns">
			<h2>Shop</h2>
		</div>

		<div class="eight columns">
			<nav id="breadcrumbs">
				<ul>
					<li>You are here:</li>
					<li><a href="index.php">Home</a></li>
					<li>Shop</li>
				</ul>
			</nav>
		</div>

	</div>
	<!-- Container / End -->
</section>



<!-- Content
================================================== -->
<div class="container">

	<!-- Products -->
	<div class="twelve columns left-sidebar-class">

<?php
    if(isset($_GET['search'])) {
                                        $search = $_GET['search'];
                                        $query = mysqli_query($con, "SELECT * FROM products WHERE audience = 'public' AND name LIKE '%$search%' ORDER BY id DESC LIMIT 9");
			
                                        if(mysqli_num_rows($query) > 0){
                                            while($row = mysqli_fetch_assoc($query)){
                                        ?>
	
	
	<!-- Product #1 -->
		<div class="four shop columns">
			<figure class="product">

				<div class="mediaholder">
					<a href="product.php?id=<?php echo $row['id']; ?>">
						<img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>"/>
					</a>
					<a href="#" class="product-button"><i class="fa fa-shopping-cart"></i></a>
				</div>

				<a href="product-page.html">
					<section>
						<span class="product-category"><?php echo $row['category']; ?></span>
						<h5><?php echo $row['name']; ?></h5>
						<span class="product-price">$<?php echo $row['price']; ?></span>
					</section>
				</a>
			</figure>
		</div>

	
<?php }
                                    } else {
                        echo '<h1>This Product is currently out of Stock</h1>';
                                    }


                                    }  else {
                    
                                        $query = mysqli_query($con, "SELECT * FROM products WHERE audience = 'public' ORDER BY id DESC LIMIT 9");
                                        if(mysqli_num_rows($query) > 0){
                                            while($row = mysqli_fetch_assoc($query)){
                                    ?>
            									


	
	
	<!-- Product #1 -->
		<div class="four shop columns">
			<figure class="product">

				<div class="mediaholder">
					<a href="product.php?id=<?php echo $row['id']; ?>">
						<img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>"/>
					</a>
					<a href="#" class="product-button"><i class="fa fa-shopping-cart"></i></a>
				</div>

				<a href="product.php?id=<?php echo $row['id']; ?>">
					<section>
						<span class="product-category"><?php echo $row['category']; ?></span>
						<h5><?php echo $row['name']; ?></h5>
						<span class="product-price">$<?php echo $row['price']; ?></span>
					</section>
				</a>
			</figure>
		</div>

                                    <?php }
                                        }    else {
                                                                                   echo '<h1>Sorry! We are Currently out of Stock</h1>';

                                        }
                                    }

                                    ?>
                                    




	</div>












	<!-- Sidebar
	================================================== -->
	<div class="four columns">

		<!-- Search Form -->
		<div class="widget search-form">
			<nav class="search">
				<form action="" method="get">
					<button><i class="fa fa-search"></i></button>
					<input class="search-field" name="search" type="text" placeholder="Search for products"  value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>"/>
				</form>
			</nav>
			<div class="clearfix"></div>
		</div>












	 	

	</div>

</div>
<!-- Container / End -->


<div class="margin-top-5"></div>

</div>
<!-- Wrapper / End -->


<?php
include 'footer.php';
?>