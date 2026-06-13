    <?php 
    $blogId=$_GET['blog-id'];

    $smt=$conn->prepare("SELECT comments.id,comments.text,comments.create_at,users.name FROM comments 
    LEFT JOIN users on comments.user_id=users.id WHERE blog_id=$blogId");
    $smt->execute();
     $comments=$smt->fetchAll(PDO::FETCH_OBJ);
   


    ?>
    
    
    <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4 d-flex justify-content-between">
                        <h1 class="h3 mb-0 text-gray-800">comment list</h1>
                        <a href="index.php?page=blog" class="btn btn-primary"> << back </a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                       <div class="col-md-12">
                           <div class="card shadow mb-4">
                      
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>User</th>
                                            <th>Comments</th>
                                            <th>Create_at</th>

                                        
                                        </tr>
                                    </thead>

                                   <?php if(count($comments)>=1):?>
                                    <tbody>
                                        <?php
                                           foreach($comments as $comment):  
                                         ?> 
                                        <tr>
                                                <td><?php echo $comment->id ?></td>
                    
                                                <td><?php echo $comment->name ?></td>
                                                 <td><?php echo $comment->text ?></td>
                                                 <td><?php echo $comment->create_at ?></td>
                                 
                                         </tr> 
                                         <?php      
                                           endforeach;
                                         ?> 
                                              
                                    </tbody>
                                    <?php else: ?>
                                </table>
                                    <p>no comments</p> 
                                    <?php endif; ?>
                            </div>
                        </div>
                           </div>
                       </div>               
                      </div>
                   
                </div>
     