<?php
include 'includes/db.php';
?>
<!DOCTYPE html>
<!--[if IE 8 ]><html class="ie ie8" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html lang="en"> <!--<![endif]-->

<!-- Mirrored from www.vasterad.com/themes/chow_html/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 10 Jul 2025 11:55:17 GMT -->
<head>

<!-- Basic Page Needs
================================================== -->
<meta charset="utf-8">
<title>Chow</title>

<!-- Mobile Specific Metas
================================================== -->
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

<!-- CSS
================================================== -->
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/colors/green.css" id="colors">

<!--[if lt IE 9]>
	<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
<![endif]-->

</head>

<body>

<!-- Wrapper -->
<div id="wrapper">


<!-- Header
================================================== -->
<header id="header">

<!-- Container -->
<div class="container">

	<!-- Logo / Mobile Menu -->
	<div class="three columns">
		<div id="logo">
			<h1><a href="index.html"><img src="images/logo.png" alt="Chow" /></a></h1>
		</div>
	</div>


<!-- Navigation
================================================== -->
<div class="thirteen columns navigation">

	<nav id="navigation" class="menu nav-collapse">
		<ul>
	<li><a href="index.php" <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? ' id="current" ' : ''; ?>">Home</a></li>
	<li><a href="recipes.php" <?php echo basename($_SERVER['PHP_SELF']) == 'recipes.php' ? ' id="current"' : ''; ?> ">Recipes</a></li>
	<li><a href="shop.php" <?php echo basename($_SERVER['PHP_SELF']) == 'shop.php' ? ' id="current" ' : ''; ?> ">Shop</a></li>
	<li><a href="submit-recipe.php" <?php echo basename($_SERVER['PHP_SELF']) == 'submit-recipe.php' ? ' id="current" ' : ''; ?> ">Submit Recipe</a></li>
	
		</ul>
	</nav>

</div>

</div>
<!-- Container / End -->
</header>