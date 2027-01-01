<?php
include 'header.php';
?>


<!-- Titlebar
================================================== -->
<section id="titlebar" class="browse-all">
	<!-- Container -->
	<div class="container">

		<div class="eight columns">
			<h2>Browse Recipes</h2>
		</div>

	</div>
	<!-- Container / End -->
</section>


<!-- Container -->
<div class="advanced-search-container">
	<div class="container">
		<div class="sixteen columns">
			<div id="advanced-search">

				

				

				<div class="clearfix"></div>

				<!-- Search Input -->
				<nav class="search-by-keyword">
				
				<form action="" method="get">
						<button><span>Search for Recipes</span><i class="fa fa-search"></i></button>
						<input class="search-field" name="search" type="text" placeholder="Search by keyword" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>" required/>
					</form>
					
				</nav>
				<div class="clearfix"></div>



			<div class="clearfix"></div>
			</div>

		</div>
	</div>
</div>


<div class="margin-top-35"></div>


<!-- Container -->
<div class="container">

                                

<?php
    if(isset($_GET['search'])) {

                                        $search = $_GET['search'];
                                        $query = mysqli_query($con, "SELECT * FROM post WHERE  audience = 'public' AND title LIKE '%$search%' ORDER BY id DESC LIMIT 8");
										$counter = mysqli_num_rows($query);
            

?>			
	<!-- Headline -->
	<div class="sixteen columns">
 		<h3 class="headline"><?php echo 'Results for ' . $_GET['search'] . ' (' . $counter . ')' ;?></h3>
		<span class="line margin-bottom-35"></span>
		<div class="clearfix"></div>
	</div>
	<div class="clearfix"></div>


		<!-- Isotope -->
		<div class="isotope">
										<?php
                                        if(mysqli_num_rows($query) > 0){
											$count = mysqli_query($con, "SELECT COUNT(*) AS result FROM post WHERE audience = 'public' AND title LIKE '%$search%' ORDER BY id DESC LIMIT 8 ");
											$counter = mysqli_fetch_assoc($count);
                                            while($row = mysqli_fetch_assoc($query)){
                                        ?>

<!-- Recipe #1 -->
			<div class="four isotope-box columns">

				<!-- Thumbnail -->
				<div class="thumbnail-holder">
					<a href="recipe.php?id=<?php echo $row['id']; ?>">
						<img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>"/>
						<div class="hover-cover"></div>
						<div class="hover-icon">View Recipe</div>
					</a>
				</div>

				<!-- Content -->
				<div class="recipe-box-content">
					<h3><a href="recipe.php?id=<?php echo $row['id']; ?>"><?php echo $row['title']; ?></a></h3>

					<div class="recipe-meta"><i class="fa fa-clock-o"></i><?php echo $row['prep_time']; ?></div>

					<div class="clearfix"></div>
				</div>
			</div>

<?php }
                                    } else {
                                        echo '<h1>No data Found</h1>';
                                    }


                                    }  else {
                    
                                        $query = mysqli_query($con, "SELECT * FROM post WHERE audience = 'public' ORDER BY id DESC LIMIT 10");
										$counter = mysqli_num_rows($query);
										
?>			
	<!-- Headline -->
	<div class="sixteen columns">
 		<h3 class="headline"><?php echo 'All Recipes (' . $counter . ')' ;?></h3>
		<span class="line margin-bottom-35"></span>
		<div class="clearfix"></div>
	</div>
	<div class="clearfix"></div>


		<!-- Isotope -->
		<div class="isotope">
										<?php

                                        if(mysqli_num_rows($query) > 0){
                                            while($row = mysqli_fetch_assoc($query)){
                                          
                                    ?>
                                 
<!-- Recipe #1 -->
			<div class="four isotope-box columns">

				<!-- Thumbnail -->
				<div class="thumbnail-holder">
					<a href="recipe.php?id=<?php echo $row['id']; ?>">
						<img src="uploads/<?php echo $row['image']; ?>" alt=""/>
						<div class="hover-cover"></div>
						<div class="hover-icon">View Recipe</div>
					</a>
				</div>

				<!-- Content -->
				<div class="recipe-box-content">
					<h3><a href="recipe.php?id=<?php echo $row['id']; ?>"><?php echo $row['title']; ?></a></h3>

					<div class="recipe-meta"><i class="fa fa-clock-o"></i><?php echo $row['prep_time']; ?></div>

					<div class="clearfix"></div>
				</div>
			</div>
                                    <?php }
                                        }    else {
                                                 echo 'No Recipe Available';

                                        }
                                    }

                                    ?>
                                    



			</div>
			

		</div>

		
		<div class="clearfix"></div>
	
		<div class="clearfix"></div>

<br>
<br>
<br>


</div>


</div>
<!-- Wrapper / End -->

<?php
include 'footer.php';
?>