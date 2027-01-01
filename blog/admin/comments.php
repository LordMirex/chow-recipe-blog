<?php
include 'header.php';
?>


<div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Manage Comments</h1>
                        <a href="add-comment.php" class="btn btn-primary btn-icon-split">
                            <span class="icon text-white-50"><i class="fas fa-plus"></i></span>
                            <span class="text">Commment a Recipe</span>
                        </a> 
                    </div>
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Recipe</th>
                                            <th>Post Image</th>
                                            <th>Author</th>
                                            <th>Email</th>
                                            <th>Comment</th>
                                            <th>On</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    <?php



                                        $i = 0;
                                        $query = mysqli_query($con, "SELECT c.id AS cid, c.author, c.content, c.email, c.date, p.title, p.image FROM comments c JOIN post p ON c.post_id = p.id ORDER BY c.date DESC LIMIT 10");
                                       
                                        if(mysqli_num_rows($query) > 0){
                                            while($row = mysqli_fetch_assoc($query)){
                                                $i++;
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $row['title'] ;?></td>
                                            <td><img height="100" width="100" src="../uploads/<?php echo $row['image'] ;?>" alt=""></td>
                                            <td><?php echo $row['author'];?></td>
                                            <td><?php if($row['email'] != '') { echo $row['email']; } else { echo "EMPTY"; }?></td>
                                            <td><?php echo $row['content'];?></td>
                                            <td><?php echo date( 'g:ia | d/n/y'  , strtotime($row['date'])) ; ?></td>

                                            <td><a target="_parent" href="delete.php?comment=<?php echo $row['cid'];?>" class="btn btn-danger">DELETE</a></td>
                                    <?php }
                                        }    else {
                                             echo '<td class="text-center" colspan="8"><h4>No Comment available</h4></td>';
                                        }
                                    
                                
  ?>  
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
<?php
include 'footer.php';
?>                    
                </div>
            </div>


        </div>
                <!-- /.container-fluid -->

