<?php
include 'header.php';

if(isset($_GET['id'])) {
	$id = $_GET['id'];
	$postsql = "SELECT * FROM products WHERE id = '$id' AND audience = 'public'";
	$products = mysqli_query($con, $postsql);

	if(mysqli_num_rows($products) > 0) {
		$product = mysqli_fetch_assoc($products);
	} else {
	header('Location: index.php');
	} 

} else {
	header('Location: index.php');
}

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
					<li><a href="shop.php">Shop</a></li>
					<li><?php echo $product['name']; ?></li>
				</ul>
			</nav>
		</div>

	</div>
	<!-- Container / End -->
</section>



<!-- Content
================================================== -->


<div class="container">

<!-- Slider
================================================== -->
	<div class="eight columns" >
		<!-- Slider -->
		<div class="productSlider rsDefault">
		    <img class="rsImg" src="uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" />
		</div>
		<div class="clearfix"></div>
	</div>


<!-- Content
================================================== -->
	<div class="eight columns">
		<div class="product-page">
			
			<!-- Headline -->
			<section class="title">
				<h2><?php echo $product['name']; ?></h2>
				<span class="product-price">$<?php echo $product['price']; ?></span>
			</section>

			<!-- Text Parapgraph -->
			<section>
				<p class="margin-reset"><?php echo $product['info']; ?></p>
								
			</section>


			<section class="linking">

					<form action='#'>
						<div class="qtyminus"></div>
						<input type='text' name="quantity" value='1' class="qty" />
						<div class="qtyplus"></div>
					</form>

					<a href="#" class="button adc color">Add to Cart</a>
					<div class="clearfix"></div>

			</section>

		</div>
	</div>

</div>


<div class="clearfix"></div>
<div class="margin-top-30"></div>


<div class="container">
	<div class="sixteen columns">
			<!-- Tabs Navigation -->
			<ul class="tabs-nav">
				<li class="active"><a href="#tab1">Item Description</a></li>
				<li><a href="#tab2">Additional Information</a></li>
			
			</ul>

			<!-- Tabs Content -->
			<div class="tabs-container">

				<div class="tab-content" id="tab1">
					<p><?php echo $product['description']; ?></p>
				</div>

				<div class="tab-content" id="tab2">

					<table class="basic-table">
						<tr>
							<th>Weight</th>
							<td><?php echo $product['weight']; ?> lbs</td>
						</tr>
					</table>

				</div>

			</div>
	</div>
</div>



<!-- Related Products -->
<div class="container margin-top-5">

	<!-- Headline -->
	<div class="sixteen columns">
		<h3 class="headline">Related Products</h3>
		<span class="line margin-bottom-0"></span>
	</div>
		<!-- Products -->
	<div class="products">

<?php   
				$query = mysqli_query($con, "SELECT * FROM products WHERE id != '$id' AND audience = 'public' ORDER BY id DESC LIMIT 3");
                if(mysqli_num_rows($query) > 0){
                    while($row = mysqli_fetch_assoc($query)){
?>


		<!-- Product  -->
		<div class="four columns">
			<figure class="product">

				<div class="mediaholder">
					<a href="product.php?id=<?php echo $row['id']; ?>">
						<img alt="" src="uploads/<?php echo $row['image']; ?>"/>
					</a>
					<a href="#" class="product-button"><i class="fa fa-shopping-cart"></i></a>
				</div>

				<a href="product-page.html">
					<section>
						<span class="product-category"><?php echo $row['category']; ?></span>
						<h5><?php echo $row['name']; ?></h5>
						<span class="product-price"><?php echo $row['price']; ?></span>
					</section>
				</a>
			</figure>
		</div>


		
			<?php }
                }  
            ?>
 
	</div>
</div>

<div class="margin-top-50"></div>


</div>
<!-- Wrapper / End -->

<?php
include 'footer.php';
?>