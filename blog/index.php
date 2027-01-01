<?php
include 'header.php';
?>


<!-- Slider
================================================== -->

<div id="homeSlider" class="royalSlider rsDefaultInv">

	<!-- Slide #1 -->
	<div class="rsContent">
		<a class="rsImg" href="images/sliderA_01.jpg"></a>
		<i class="rsTmb">Mexican Grilled <br> Corn Recipe</i>

		<!-- Slide Caption -->
		<div class="SlideTitleContainer rsABlock">
		<div class="CaptionAlignment">
			<div class="rsSlideTitle tags">
				<ul>
					<li>Baking</li>
				</ul>
				<div class="clearfix"></div>
			</div>

			<h2 class="rsSlideTitle title"><a href="recipe-page-1.html">Mexican Grilled Corn Recipe</a></h2>

			<div class="rsSlideTitle details">
				<ul>
					<li><i class="fa fa-cutlery"></i> 4 Servings</li>
					<li><i class="fa fa-clock-o"></i> 30 Min</li>
					<li><i class="fa fa-user"></i> by <a href="#">Sandra Fortin</a></li>
				</ul>
			</div>

			<a href="recipe-page-1.html" class="rsSlideTitle button">View Recipe</a>
		</div>
		</div>

	</div>

	<!-- Slide #2 -->
	<div class="rsContent">
		<a class="rsImg" href="images/sliderA_02.jpg"></a>
		<i class="rsTmb">Roast Chicken <br>With Lemon Gravy</i>

		<!-- Slide Caption -->
		<div class="SlideTitleContainer rsABlock">
		<div class="CaptionAlignment">
			<div class="rsSlideTitle tags">
				<ul>
					<li>Curry</li>
				</ul>
				<div class="clearfix"></div>
			</div>

			<h2 class="rsSlideTitle title"><a href="recipe-page-1.html">Roast Chicken <br>With Lemon Gravy</a></h2>

			<div class="rsSlideTitle details">
				<ul>
					<li><i class="fa fa-cutlery"></i> 4 Servings</li>
					<li><i class="fa fa-clock-o"></i> 1 Hr 20 Min</li>
					<li><i class="fa fa-user"></i> by <a href="#">Sandra Fortin</a></li>
				</ul>
			</div>

			<a href="recipe-page-1.html" class="rsSlideTitle button">View Recipe</a>
		</div>
		</div>

	</div>
	
	<!-- Slide #3 -->
	<div class="rsContent">
		<a class="rsImg" href="images/sliderA_03.jpg"></a>
		<i class="rsTmb">Avocado Melon Salad <br> With Lime Vinaigrette </i>

		<!-- Slide Caption -->
		<div class="SlideTitleContainer rsABlock">
		<div class="CaptionAlignment">
			<div class="rsSlideTitle tags">
				<ul>
					<li>Salads</li>
				</ul>
				<div class="clearfix"></div>
			</div>

			<h2 class="rsSlideTitle title"><a href="recipe-page-2.html">Avocado Melon Salad With Lime Vinaigrette</a></h2>

			<div class="rsSlideTitle details">
				<ul>
					<li><i class="fa fa-cutlery"></i> 1 Servings</li>
					<li><i class="fa fa-clock-o"></i> 15 Min</li>
					<li><i class="fa fa-user"></i> by <a href="#">Sandra Fortin</a></li>
				</ul>
			</div>

			<a href="recipe-page-2.html" class="rsSlideTitle button">View Recipe</a>
		</div>
		</div>

	</div>
	
	<!-- Slide #4 -->   
	<div class="rsContent">
		<a class="rsImg" href="images/sliderA_04.jpg"></a>
		<i class="rsTmb">Chunky Beef Stew</i>

		<!-- Slide Caption -->
		<div class="SlideTitleContainer rsABlock">
		<div class="CaptionAlignment">
			<div class="rsSlideTitle tags">
				<ul>
					<li>Beef</li>
				</ul>
				<div class="clearfix"></div>
			</div>

			<h2 class="rsSlideTitle title"><a href="recipe-page-1.html">Chunky Beef Stew</a></h2>

			<div class="rsSlideTitle details">
				<ul>
					<li><i class="fa fa-cutlery"></i> 4 Servings</li>
					<li><i class="fa fa-clock-o"></i> 2 Hr 30 Min</li>
					<li><i class="fa fa-user"></i> by <a href="#">Sandra Fortin</a></li>
				</ul>
			</div>

			<a href="recipe-page-1.html" class="rsSlideTitle button">View Recipe</a>
		</div>
		</div>

	</div>          
	
	<!-- Slide #5 -->
	<div class="rsContent">
		<a class="rsImg" href="images/sliderA_05.jpg"></a>
		<i class="rsTmb">Farmhouse Vegetable <br> And Barley Soup</i>

		<!-- Slide Caption -->
		<div class="SlideTitleContainer rsABlock">
		<div class="CaptionAlignment">
			<div class="rsSlideTitle tags">
				<ul>
					<li>Soups</li>
				</ul>
				<div class="clearfix"></div>
			</div>

			<h2 class="rsSlideTitle title"><a href="recipe-page-1.html">Farmhouse Vegetable And Barley Soup</a></h2>

			<div class="rsSlideTitle details">
				<ul>
					<li><i class="fa fa-cutlery"></i> 4 Servings</li>
					<li><i class="fa fa-clock-o"></i> 1 Hr 30 Min</li>
					<li><i class="fa fa-user"></i> by <a href="#">Sandra Fortin</a></li>
				</ul>
			</div>

			<a href="recipe-page-1.html" class="rsSlideTitle button">View Recipe</a>
		</div>
		</div>

	</div>

</div>


<!-- Content
================================================== -->
<div class="container">

	<!-- Masonry -->
	<div class="twelve columns">

		<!-- Headline -->
 		<h3 class="headline">Latest Recipes</h3>
		<span class="line rb margin-bottom-35"></span>
		<div class="clearfix"></div>

		<!-- Isotope -->
		<div class="isotope">

        <?php                      
				
                $query = mysqli_query($con, "SELECT * FROM post WHERE audience = 'public' ORDER BY id DESC LIMIT 12");
                if(mysqli_num_rows($query) > 0){
                    while($row = mysqli_fetch_assoc($query)){
            ?>
			<!-- Recipe row -->
			<div class="four recipe-box columns">

				<!-- Thumbnail -->
				<div class="thumbnail-holder">
					<a href="recipe.php?id=<?php echo $row['id']; ?> ">
						<img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>"/>
						<div class="hover-cover"></div>
						<div class="hover-icon">View Recipe</div>
					</a>
				</div>

				<!-- Content -->
				<div class="recipe-box-content">
					<h3><a href="recipe.php"><?php echo $row['title']; ?></a></h3>
					<div class="recipe-meta"><i class="fa fa-clock-o"></i><?php echo $row['prep_time']; ?></div>

					<div class="clearfix"></div>
				</div>
			</div>

			<?php }
                } else {
					echo 'No Recipe Available';
				}
            ?>

			

		</div>
		<div class="clearfix"></div>

	</div>


<!-- Sidebar
================================================== -->
<div class="four columns">

	<!-- Search Form -->
	<div class="widget search-form">
		<nav class="search">
			<form action="recipes.php" method="get">
				<button><i class="fa fa-search"></i></button>
				<input class="search-field" name="search" type="text" placeholder="Search for recipes" value=""/>
			</form>
		</nav>
		<div class="clearfix"></div>
	</div>


	<!-- Author Box
	<div class="widget">
		<div class="author-box">
			<span class="title">Author</span>
			<span class="name">Sandra <br> Fortin</span>
			<span class="contact"><a href="mailto:sandra@chow.com">sandra@chow.com</a></span>
			<img src="images/author-photo.png" alt="">
			<p>I'm Sandra and this is where I share my stuff. I am madly in love with food. You will find a balance of healthy recipes, comfort food and indulgent desserts.</p>
		</div>
	</div> -->


	<!-- Popular Recipes -->
	<div class="widget">
		<h4 class="headline">Popular Recipes</h4>
		<span class="line margin-bottom-30"></span>
		<div class="clearfix"></div>
		
					
<?php 
	
//where post_id = "$id"
$pop = mysqli_query($con, "SELECT * FROM post WHERE status = 'popular' AND audience = 'public' ORDER BY id DESC LIMIT 5");

	
	if($pop && (mysqli_num_rows($pop) >	0) ) {
							while($popular = mysqli_fetch_assoc($pop) )  {
?>
	
	<!-- Recipe #1 -->
		<a href="recipe.php?id=<?php echo $popular['id']; ?>" class="featured-recipe">
			<img src="uploads/<?php echo $popular['cover_image']; ?>" alt="<?php echo $popular['title']; ?>">

			<div class="featured-recipe-content">
				<h4><?php echo $popular['title']; ?></h4>
			
			</div>
			<div class="post-icon"></div>
		</a>


	
	
<?php
	}  
} else {
			echo 'No Popular Recipe Available';

}

?>

	
		
		<div class="clearfix"></div>
	</div>


	
</div>


</div>
<!-- Container / End -->

<?php
include 'footer.php';
?>