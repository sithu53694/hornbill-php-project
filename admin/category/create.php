 <?php


//    INSERT into category
      $nameerr="";
   if(isset($_POST["createBtn"])) {
    $name=$_POST['name'];

    if($name==''){
        $nameerr="name field is required";
    }else{
        $stmt=$conn->prepare("INSERT INTO categories(name) VALUES('$name')");
       $stmt->execute();
    //    header("location:index.php?page=categories-create");
  

        echo "<script>sweetAlert('categories')</script>";
    
    
    };  
   } 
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
                                    <input type="text" class="form-control "name="name">
                                    <span class="text-danger"><?php echo  $nameerr ?></span>
                                </div>
                                <button class="btn btn-primary" name="createBtn"><a href="" class="text-white" >Submit</a></button>
                            </form>
                        </div>
                   </div>

                  </div>
                 </div>

                  

                   
  </div>