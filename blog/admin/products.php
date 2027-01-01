<?php
include 'header.php';
?>


<div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Manage Products</h1>
                        <a href="add-product.php" class="btn btn-primary btn-icon-split">
                            <span class="icon text-white-50"><i class="fas fa-plus"></i></span>
                            <span class="text">Add Products</span>
                        </a>
                    </div>
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Category</th>
                                            <th>Image</th>
                                            <th>Price</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    <?php

                                    if(isset($_GET['search'])) {
                                        $search = $_GET['search'];
                                        $i = 0;
                                        $query = mysqli_query($con, "SELECT * FROM products WHERE title LIKE '%$search%' ORDER BY id DESC LIMIT 10");
                                            
                                        if(mysqli_num_rows($query) > 0){
                                            while($row = mysqli_fetch_assoc($query)){
                                                $i++;
                                        ?>
                                        <tr>
                                            <td><?php echo $i ?></td>
                                            <td><?php echo $row['name'] ;?></td>
                                            <td><?php echo $row['category'] ;?></td>
                                            <td><img height="100" width="100" src="../uploads/<?php echo $row['image'] ;?>" alt=""></td>
                                            <td>$<?php echo $row['price'] ;?></td>
                                            <td>
                                            <a target="_parent" href="audience.php?product=<?php echo $row['id'] ; ?>" class="btn <?php if($row['audience'] == "private") { echo "btn-warning"; } else { echo "btn-success"; } ?>"><?php if($row['audience'] == "private") { echo "Private";} else { echo "Public"; } ?></a>

                                                <a target="_blank" href="edit-product.php?id=<?php echo $row['id'];?>"  class="btn btn-info">EDIT</a>
                                                <a target="_blank" href="../product.php?id=<?php echo $row['id'] ; ?>"  class="btn btn-success">PREVIEW</a>
                                                <a target="_parent" href="delete.php?product=<?php echo $row['id'];?>"  class="btn btn-danger">DELETE</a>
                                            </td>
                                            
                                        </tr>


                                    <?php }
                                    } else {
                                        echo '<td class="text-center" colspan="7"><h4>No data Found</h4></td>';
                                    }


                                    }  else {
                                    $i = 0;
                                        $query = mysqli_query($con, "SELECT * FROM products ORDER BY id DESC LIMIT 10");

                                        if(mysqli_num_rows($query) > 0){
                                            while($row = mysqli_fetch_assoc($query)){
                                                $i++;
                                    ?>
                                        <tr>
                                        
                                            <td><?php echo $i ?></td>
                                            <td><?php echo $row['name'] ;?></td>
                                            <td><?php echo $row['category'] ;?></td>
                                            <td><img height="100" width="100" src="../uploads/<?php echo $row['image'] ;?>" alt=""></td>
                                            <td>$<?php echo $row['price'] ;?></td>
                                            <td>
                                            <a target="_parent" href="audience.php?product=<?php echo $row['id'] ; ?>" class="btn <?php if($row['audience'] == "private") { echo "btn-warning"; } else { echo "btn-success"; } ?>"><?php if($row['audience'] == "private") { echo "Private";} else { echo "Public"; } ?></a>

                                                <a target="_blank" href="edit-product.php?id=<?php echo $row['id'];?>"  class="btn btn-info">EDIT</a>
                                                <a target="_blank" href="../product.php?id=<?php echo $row['id'] ; ?>"  class="btn btn-success">PREVIEW</a>
                                                <a target="_parent" href="delete.php?product=<?php echo $row['id'];?>"  class="btn btn-danger">DELETE</a>
                                            </td>
                                            </tr>
                                    <?php }
                                        }    else {
                                             echo '<td class="text-center" colspan="7"><h4>No product available</h4></td>';
                                        }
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

