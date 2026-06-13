 <?php
 $nameerr="";
  $emailerr="";
  $passworderr="";
 if(isset($_POST["usercreateBtn"])){
    $name=$_POST["name"];
    $email=$_POST["email"];
    $role=$_POST["role"];
    $password=$_POST["password"];

    // echo $name;
    // echo $email;
    // echo $role;
    // echo $password;
    if($name==""){
        $nameerr="the name field is requested";
    }elseif ($email=="") {
        $emailerr="the email field is requested";
    }elseif ($password=="") {
        $passworderr="the password field is requested";
    }else{
        $password=md5( $password);
      $stmt=$conn->prepare("INSERT INTO users(name,email,password,role) VALUES('$name','$email','$password','$role')");
       $stmt->execute();
         echo "<script>sweetAlert('user')</script>";
    };
  

   
 }

 ?>
 
 <div class="container-fluid">

                    <!-- Page Heading -->
                   <div class="d-sm-flex align-items-center justify-content-between mb-4 d-flex justify-content-between">
                        <h1 class="h3 mb-0 text-gray-800">user create form</h1>
                        <a href="index.php?page=user" class="btn btn-primary"> << back  </a>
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
                                    <span class="text-danger"><?=$nameerr?></span>
                                </div>
                                    <div class="mb-2">
                                    <label for="">Email</label>
                                    <input type="text" class="form-control "name="email">
                                    <span class="text-danger"><?=$emailerr?></span>
                                </div>
                                    <div class="mb-2">
                                    <label for="">Role</label>
                                    <select name="role" id=""class="form-control">
                                        <option value="admin">admin</option>
                                        <option value="user">user</option>
                                    </select>
                                  
                                </div>
                                    <div class="mb-2">
                                    <label for="">Password</label>
                                    <input type="password" class="form-control "name="password">
                                    <span class="text-danger"><?=$passworderr?></span>
                                </div>
                                <button class="btn btn-primary" name="usercreateBtn">Submit</button>
                            </form>
                        </div>
                   </div>

                  </div>
                 </div>

                  

                   
  </div>