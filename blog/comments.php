<?php

include 'header.php';
$author = $email = $content = $msg = '';
						if($_SERVER['REQUEST_METHOD'] == 'POST') {
                        
                        $id= $_GET['id'];
						$author = $_POST['author'];
						$email = $_POST['email'];
						$content = $_POST['content'];
				
				
						$review = mysqli_query($con, "INSERT INTO comments(post_id, author, email, content)  VALUES('$id', '$author', '$email', '$content') ");
						if($review) {
							$msg = 'Thanks for your review';
							header("Location: recipe.php?id=$id");
						} else {
							$msg = 'Error Submitting Review';
						}
					}
?>