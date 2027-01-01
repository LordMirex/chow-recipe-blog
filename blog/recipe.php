<?php
include 'header.php';
if(isset($_GET['id'])) {
	$id = $_GET['id'];
	$postsql = "SELECT * FROM post WHERE id = '$id' AND audience = 'public' ";
	$posts = mysqli_query($con, $postsql);

	if(mysqli_num_rows($posts) > 0) {
		$post = mysqli_fetch_assoc($posts);
	
	$sql = "SELECT * FROM comments WHERE post_id = '$id' ORDER BY id DESC LIMIT 5";
	$comment = mysqli_query($con, $sql);

	$count = mysqli_query($con, "SELECT COUNT(*) AS comment FROM comments WHERE post_id = '$id'" );
	$counter = mysqli_fetch_assoc($count);

	} else {
	header('Location: index.php');
	} 

} else {
	header('Location: index.php');
}

?>

<!-- Recipe Background -->
<div class="recipeBackground">
	<img src="images/recipeBackground-02.jpg" alt="" />
</div>


<!-- Content
================================================== -->
<div class="container" itemscope itemtype="http://schema.org/Recipe">

	<!-- Recipe -->
	<div class="twelve columns">
	<div class="alignment">

		<!-- Header -->
		<section class="recipe-header">
			<div class="title-alignment">
				<h2><?php echo $post['title']; ?></h2>
			</div>
		</section>
		

		<!-- Slider -->
		<div class="recipeSlider rsDefault">
		  		    <img itemprop="image" class="rsImg" src="uploads/<?php echo $post['cover_image']; ?>" alt="<?php echo $post['title']; ?>" />

		</div>


		<!-- Details -->
		<section class="recipe-details" itemprop="nutrition">
			<ul>
				<li>Serves: <strong itemprop="recipeYield"><?php echo $post['serves']; ?> people</strong></li>
				<li>Prep Time: <strong itemprop="prepTime"><?php echo $post['prep_time']; ?></strong></li>
				<li>Calories: <strong itemprop="calories"><?php echo $post['kcals']; ?> kcal</strong></li>
			</ul>
			
			<div class="clearfix"></div>
		</section>


		<!-- Text -->		
		 <p itemprop="description"><?php echo $post['desc']; ?></p>



		<div class="recipe-container">  

		
<!-- Accordion
	================================================== -->

	<div class="eight columns">
		
			<!-- Accordion -->
			<div class="accordion">

				<!-- Section 1 -->
				<h3><span class="ui-accordion-header-icon ui-icon ui-accordion-icon"></span>Ingredients</h3>
				<div>
					<label itemprop="ingredients" for="check-1">
				<p><?php echo $post['ingredients']; ?></p>
					<label>
				</div>

				<!-- Section 2 -->
				<h3><span class="ui-accordion-header-icon ui-icon ui-accordion-icon"></span>Directions</h3>
				<div>
					<ol class="directions" itemprop="recipeInstructions">
					<p><?php echo $post['directions']; ?></p>
					</ol>
				</div>

				

			</div>
			<!-- Accordion / End -->
	</div>
		
		<div class="clearfix"></div>

<hr>
			<div class="margin-bottom-40"></div>


		<!-- Headline -->
 		<h3 class="headline">You may also like</h3>
		<span class="line margin-bottom-35"></span>
		<div class="clearfix"></div>

		</div>

		</div>
		<div class="clearfix"></div>

				<div class="related-posts">


		
		   <?php   $query = mysqli_query($con, "SELECT * FROM post WHERE id != '$id' AND audience = 'public' ORDER BY id DESC LIMIT 3");
                if(mysqli_num_rows($query) > 0){
		
                    while($row = mysqli_fetch_assoc($query)){
            ?>


		<!-- Recipe -->
			
					<div class="four recipe-box columns">

				<!-- Thumbnail -->
				<div class="thumbnail-holder">
					<a href="recipe.php?id=<?php echo $row['id']; ?> ">
						<img src="uploads/<?php echo $row['image']; ?>" alt=""/>
						<div class="hover-cover"></div>
						 	 	<div class="hover-icon">View Recipe</div>
					</a>
				</div>

				<!-- Content -->
				<div class="recipe-box-content">
					<h3><a href="recipe.php"><?php echo $row['title']; ?></a></h3>
					<div class="recipe-meta"><i class="fa fa-clock-o"></i><?php echo date(' g:ia  d F, Y' , strtotime($row['date'])); ?></div>

		
				</div>
			</div>

<?php }       } 
            ?>
			
		</div>


		<div class="clearfix"></div>


		<div class="margin-top-15"></div>


<div id="backtotop"><a href="#"></a></div>





</body>

<!-- Mirrored from www.vasterad.com/themes/chow_html/recipe-page-2.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 10 Jul 2025 11:57:38 GMT -->
</html>

		<!-- Comments
		================================================== -->


		<h3 class="headline">Reviews <span class="comments-amount"><?php echo $counter['comment'] //$comment_counts; ?></span></h3><span class="line"></span><div class="clearfix"></div>
		
			<!-- Reviews -->
			<section class="comments" id="reviews">

				<ul>
					
					<?php     if($comment && (mysqli_num_rows($comment) >	0) ) {
							while($comments = mysqli_fetch_assoc($comment) )  {
						?>
					<li>
						
						<div class="comment-content"><div class="arrow-comment"></div>
							<div class="comment-by"><strong><?php echo $comments['author']; ?></strong>
							<span class="date"><?php echo  date( 'g:ia | dS M, Y'  , strtotime($comments['date'])) ; ?></span></div>
							<p><?php echo $comments['content'];  ?></p> 
						</div>
					</li>
							</ul>
<?php 
						}
					} else {
						echo '	<div class="comment-by"><strong>   Theres no Review to display</strong></div> ';
					}

					//for the comments values
					$author = $email = $content = $msg = '';
		?>
				 </ul>

			</section>
			<div class="clearfix"></div>
			<br>


		<!-- Add Comment
		================================================== -->

		<h3 class="headline">Add Review</h3><span class="line margin-bottom-35"></span><div class="clearfix"></div>
		
		<!-- Add Comment Form -->
		<form id="add-review" action='comments.php?id=<?php echo $post['id']; ?>'  method="POST" class="add-comment">
			<fieldset>

				<div>
					<label>Name:</label>
					<input type="text" name="author" placeholder="Enter name" value="<?php echo $author ;?>" required/>
					
				</div>
					
				<div>
					<label>Email: <span>Optional</span></label>
					<input type="text" name="email"  placeholder="Enter your email Address" value="<?php echo $email ;?>" />
				</div>
			


				<div class="clearfix"></div>

				<div>
					<label>Comment: <span>*</span></label>
					<textarea name="content" cols="20" rows="2"><?php echo $content ;?></textarea>
				</div>
		<span style="color: green;"><?php echo $msg; ?></span>

			</fieldset>
			<button type="submit"  class="review-bbl">Submit Review</button>
			<div class="clearfix"></div>
			<br>

		</form>

	</div>
				
<style>
	
/* Review Button
------------------------------------- */
.review-bbl  {
	font-size: 13px;
	text-transform: uppercase;
	font-weight: 700;
	color: #fff;
	cursor: pointer;
	float: left;
	padding: 12px;
	line-height: 18px;
	margin: 0;
	height: 44px;
	-webkit-transition: all 0.2s ease-in-out;
	-moz-transition: all 0.2s ease-in-out;
	-o-transition: all 0.2s ease-in-out;
	-ms-transition: all 0.2s ease-in-out;
	transition: all 0.2s ease-in-out;
	background-color: #8DC63F;
	border: none;
	color: #fff;
	box-shadow: none;
}

.review-bbl:hover { background-color: #a0a0a0; }

</style>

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

<!--  Author Box 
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


</div>
<!-- Wrapper / End -->

<!-- Footer / End -->
<?php
include 'footer.php';
?> 	