 <?php

//  SELECT one id from all
  $categoryId=$_GET["category-id"];
//   echo  $categoryId;
// get category
     $smt=$conn->prepare("SELECT*FROM categories WHERE id=$categoryId");
      $smt->execute();
      $result=$smt->fetchObject();     
    //   print_r ($result->name);


    // update btn
    $nameer="";
    if(isset($_POST["updateBtn"])){
        $name=$_POST["name"];

      if( $name===""){
        $nameer="the name field is required";
      }else{
         // echo  $categoryId;
        
         $smt=$conn->prepare("UPDATE categories SET name='$name' WHERE id=$categoryId");
        $smt->execute();
          echo "<script>sweetAlert('categories')</script>";
      }
    
    };

 ?>
 
 <div class="container-fluid">

                    <!-- Page Heading -->
                   <div class="d-sm-flex align-items-center justify-content-between mb-4 d-flex justify-content-between">
                        <h1 class="h3 mb-0 text-gray-800">category create form</h1>
                        <a href="index.php?page=categories" class="btn btn-primary"> << back  </a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                         <div class="col-md-12">
                           <div class="card shadow mb-4">
                        
                        <div class="card-body">
                            <form method="post">
                                <div class="mb-2">
                                    <label for="">Name</label>
                                    <input type="text" class="form-control "name="name" value="<?=  $result->name ?>">
                                    <span class="text-danger"><?=  $nameer?></span>
                                </div>
                                <button class="btn btn-primary" name="updateBtn">update</button>
                            </form>
                        </div>
                   </div>

                  </div>
                 </div>

                  

                   
  </div>