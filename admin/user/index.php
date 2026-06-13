    <?php 

    // SELECT FROM USER
       $smt=$conn->prepare("SELECT*FROM users");
       $smt->execute();
       $users=$smt->fetchAll(PDO::FETCH_OBJ);
    //    print_r($users[0]->name);

    // DELECT ONE
    if(isset($_POST["users_del"])){
        $userId=$_POST['dele'];
         $smt=$conn->prepare("DELETE FROM users WHERE id=$userId");
       $smt->execute();
            echo "<script>sweetAlert('user')</script>";
            
       
      
    }


    ?>
    
    
    <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4 d-flex justify-content-between">
                        <h1 class="h3 mb-0 text-gray-800">user list</h1>
                        <a href="index.php?page=user-create" class="btn btn-primary">+new create</a>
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
                                            <th>NAME</th>
                                             <th>GMAIL</th>
                                               <th>ROLE</th>
                                            <th>ACTION</th>
                                        
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                        <?php
                                           foreach($users as $user):  
                                         ?> 
                                        <tr>
                                                <td><?php echo $user->id ?></td>
                                                <td><?php echo $user->name ?></td>
                                                <td><?php echo $user->email ?></td>
                                                <td><?php echo $user->role ?></td>
                                                <td>
                                                   
                                                    <form action=""method="post">
                                                        <input type="hidden"value="<?php echo $user->id?> " name="dele">
                                                         <a href="index.php?page=user-edit&user-id=<?php echo $user->id ?>"class="btn btn-success btn-sm">edit</a>
                                                        <button class="btn btn-danger btn-sm" name="users_del"
                                                        onclick="return confirm('are you sure')">delete</button>
                                                    </form>
                                          
                                                </td>
                                         </tr> 
                                         <?php      
                                           endforeach;
                                         ?> 
                                              
                                 </tbody>
                                </table>
                            </div>
                        </div>
                           </div>
                       </div>
                    </div>

                  

                   
                </div>