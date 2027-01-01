<?php
include 'header.php';
?>


<div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Manage Newsletter</h1>
                        
                    </div>
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Email</th>
                                            <th>On</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    <?php



                                        $i = 0;
                                        $query = mysqli_query($con, "SELECT * FROM news ORDER BY time DESC");
                                       
                                        if(mysqli_num_rows($query) > 0){
                                            while($row = mysqli_fetch_assoc($query)){
                                                $i++;
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $row['email'];?></td>
                                            <td><?php echo date( 'g:ia | d/n/y'  , strtotime($row['time'])) ; ?></td>

                                            <td><a target="_parent" href="delete.php?news=<?php echo $row['id'];?>" class="btn btn-danger">DELETE</a></td>
                                    <?php }
                                        }    else {
                                             echo '<td class="text-center" colspan="7"><h4>NewsLetter Empty</h4></td>';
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

