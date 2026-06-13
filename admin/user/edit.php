 <?php


$userId=$_GET["user-id"];

    // get user
     $smt=$conn->prepare("SELECT*FROM users WHERE id=$userId");
      $smt->execute();
     $user = $smt->fetchObject();
    //   print_r ($user);

// if(isset($_POST["userupdateBtn"])){



// };


 $nameerr="";
  $emailerr="";
  $passworderr="";
 if(isset($_POST["userupdateBtn"])){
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
    
    }else{
        
        if($password==""){
            $stmt=$conn->prepare("UPDATE users SET name='$name',email='$email',role='$role' WHERE id=$userId");
        }else{ $password=md5( $password);
              $stmt=$conn->prepare("UPDATE users SET name='$name',email='$email',password='$password',role='$role' WHERE id=$userId");}
    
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
                                    <input type="text" class="form-control " name="name" value="<?php echo  $user->name ?>" >
                                    <span class="text-danger"><?=$nameerr?></span>
                                </div>
                                    <div class="mb-2">
                                    <label for="">Email</label>
                                    <input type="text" class="form-control "name="email" value="<?php echo  $user->email ?>" >
                                    <span class="text-danger"><?=$emailerr?></span>
                                </div>
                                    <div class="mb-2">
                                    <label for="">Role</label>
                                    <select name="role" id=""class="form-control">
                                        <option value="admin"
                                        <?php if($user->role=='admin'): ?>selected
                                            <?php endif ?>
                                        >admin</option>
                                        <option value="user
                                        "<?php if($user->role=='user'): ?>selected
                                            <?php endif ?>
                                            >user</option>
                                    </select>
                                  
                                </div>
                                    <div class="mb-2">
                                    <label for="">Password</label>
                                    <input type="checkbox" name="" id="checkbox" onclick="showeBtn()">
                                    <input type="password" placeholder="new password" id="pw" style="display:none"class="form-control "name="password">
                                    <span class="text-danger"><?=$passworderr?></span>
                                </div>
                                <button class="btn btn-primary" name="userupdateBtn">Update</button>
                            </form>
                        </div>
                   </div>

                  </div>
                 </div>               
  </div>
  <script>
    function  showeBtn(){
       let pw=document.getElementById("pw")
       let checkbox=document.getElementById("checkbox")
       if(checkbox.checked){
           pw.style.display='block'
       }else{ pw.style.display='none'}
      
    }
  </script>