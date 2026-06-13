   
     <?php 
     $userId=$_SESSION["user"]->id;

    $smt=$conn->prepare("SELECT*FROM users WHERE id= $userId");
    $smt->execute();
    $user=$smt->fetchObject();
    // print_r($user);


    ?>
    
    
    <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4 d-flex justify-content-between">
                        <h1 class="h3 mb-0 text-gray-800">User Profile</h1>
                  
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                       <div class="col-md-12">
                           <div class="card shadow mb-4">
                      
                        <div class="card-body">
                            <h5> <strong>name:</strong> <?= $user->name?></h5>
                            <h5> <strong>email:</strong> <?= $user->email?></h5>
                        </div>
                           </div>
                       </div>
                    </div>

                  

                   
                </div>
    
    
             