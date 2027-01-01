<!-- Footer
================================================== -->
<div id="footer">

	<!-- Container -->
	<div class="container">

		<div class="five columns">
			<!-- Headline -->
			<h3 class="headline footer">About</h3>
			<span class="line"></span>
			<div class="clearfix"></div>
			<p>Cras at ultrices erat, sed vulputate eros. Nunc at augue gravida est fermentum vulputate. Pellentesque et ipsum in dui malesuada tempus.</p>
		</div>

		

		<div class="three columns">

			<!-- Headline -->
			<h3 class="headline footer">Recipes</h3>
			<span class="line"></span>
			<div class="clearfix"></div>

			<ul class="footer-links">
				<li><a href="recipes.php">Browse Recipes</a></li>
				<li><a href="shop.php">Shop</a></li>
				<li><a href="submit-recipe.php">Submit Recipe</a></li>
			</ul>

		</div>

		<div class="seven columns">

			<!-- Headline -->
			<h3 class="headline footer">Newsletter</h3>
			<span class="line"></span>
			<div class="clearfix"></div>
			
<?php 
			$success = NULL;
			if(isset($_POST['newsletter']) && ($_SERVER['REQUEST_METHOD'] == "POST" ))  {
					
					if(empty($_POST['news'])) {
						echo '<p style="color: red">Enter your email Address</p>';	
					} elseif (!filter_var($_POST['news'], FILTER_VALIDATE_EMAIL)) {
						echo '<p style="color: red">Please Enter a Valid Email Address</p>';	
					} else {
						$news = htmlspecialchars(stripslashes(trim($_POST['news'])));
						
					$inews = mysqli_query($con, "INSERT INTO news(email) VALUES('$news')") ;
					if($inews) {
						echo '<p style="color: green;">Thanks for joining our NewsLetter, you would be sending occasional announcement to ' . $news . '</p>';
						}
					}
				} 
?>
<p>Sign up to receive email updates on new product announcements, gift ideas, sales and more.</p>

<form action="" method="post">
	<input class="newsletter" name="news" type="text" placeholder="mail@example.com" value="" required/>
	<button class="newsletter-btn" name="newsletter" type="submit">Subscribe</button>

</form>		
</div>

	</div>
	<!-- Container / End -->

</div>
<!-- Footer / End -->

<!-- Footer Bottom / Start -->
<div id="footer-bottom">

	<!-- Container -->
	<div class="container">

		<div class="eight columns">© Copyright 2025 by MirexTech</a>. All Rights Reserved.</div>

	</div>
	<!-- Container / End -->

</div>
<!-- Footer Bottom / End -->

<!-- Back To Top Button -->
<div id="backtotop"><a href="#"></a></div>



<!-- Java Script
================================================== -->
<script src="scripts/jquery-1.11.0.min.js"></script>
<script src="scripts/jquery-migrate-1.2.1.min.js"></script>
<script src="scripts/jquery.superfish.js"></script>
<script src="scripts/jquery.royalslider.min.js"></script>
<script src="scripts/responsive-nav.js"></script>
<script src="scripts/hoverIntent.js"></script>
<script src="scripts/isotope.pkgd.min.js"></script>
<script src="scripts/chosen.jquery.min.js"></script>
<script src="scripts/jquery.tooltips.min.js"></script>
<script src="scripts/jquery.magnific-popup.min.js"></script>
<script src="scripts/jquery.pricefilter.js"></script>
<script src="scripts/custom.js"></script>



</body>

<!-- Mirrored from www.vasterad.com/themes/chow_html/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 10 Jul 2025 11:56:16 GMT -->
</html>