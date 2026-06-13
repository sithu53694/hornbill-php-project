    <?php 

    // select from categories
      $smt=$conn->prepare("SELECT*FROM categories");
      $smt->execute();
      $categries=$smt->fetchAll(PDO::FETCH_OBJ);
    //   print_r ($categries[0]->name);


    // delect from category
    if(isset($_POST["category_del"])){
        $categoryid=$_POST["dele"];
       $smt=$conn->prepare("DELETE FROM categories WHERE id=$categoryid");
       $smt->execute();
          echo "<script>sweetAlert('categories')</script>";
    };

    ?>
    
    
    <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4 d-flex justify-content-between">
                        <h1 class="h3 mb-0 text-gray-800">category list</h1>
                        <a href="index.php?page=categories-create" class="btn btn-primary">+new create</a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                       <div class="col-md-12">
                           <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>NAME</th>
                                            <th>ACTION</th>
                                        
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                        <?php
                                           foreach($categries as $categry):  
                                         ?> 
                                        <tr>
                                                <td><?php echo $categry->id ?></td>
                                                <td><?php echo $categry->name ?></td>
                                                <td>
                                                   
                                                    <form action=""method="post">
                                                        <input type="hidden"value="<?php echo $categry->id?> " name="dele">
                                                         <a href="index.php?page=categories-edit&category-id=<?php echo $categry->id ?>"class="btn btn-success btn-sm">edit</a>
                                                        <button class="btn btn-danger btn-sm" name="category_del"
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