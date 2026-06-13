    <?php
    // user sign up
     if(isset($_POST["signupBtn"])){
    $name=$_POST["name"];
    $email=$_POST["email"];
    $password=$_POST["password"];
 
    if($name!=''&&$email!=''&&$password!=''){

        // ⚠️ အရင်ဆုံး ဒီ Email က ဒေတာဘေ့စ်ထဲ ရှိပြီးသားလား ကြိုစစ်မယ် (Duplicate Entry Error ကာကွယ်ရန်)
        $checkEmail = $conn->prepare("SELECT * FROM users WHERE email = '$email'");
        $checkEmail->execute();
        
        if($checkEmail->fetch()) {
            echo "<script>alert('This email is already registered!'); location.href='index.php';</script>";
            exit();
        }

          $password=md5( $password);
      $stmt=$conn->prepare("INSERT INTO users(name,email,password,role) VALUES('$name','$email','$password','user')");
    $result= $stmt->execute();
      if($result){
         // ⚠️ Error မတက်စေရန် စောစောက ဆောက်လိုက်တဲ့ User ဒေတာကို Database ထဲက ပြန်ဆွဲပြီး Session ထဲ ထည့်ပေးရပါမယ်
            $getUser = $conn->prepare("SELECT * FROM users WHERE email = ?");
            $getUser->execute([$email]);
            $newUser = $getUser->fetchObject();

            $_SESSION["user"] = $newUser; // အခုဆိုလျှင် Navbar က ->name ကို ဖတ်လို့ရပါပြီ
         echo "<script>sweetAlert('index.php')</script>";
         
        }
      }
     //   echo "<script>sweetAlert('index.php')</script>";
     echo "<script>location.href='index.php'</script>";
       
    }
   
 


    // user/admin sign in
      if(isset($_POST["signInBtn"])){
       $email=$_POST["email"];
    //    $password=$_POST["password"];
    //    print_r($email);
    $password = md5($_POST["password"]);
      $smt=$conn->prepare("SELECT*FROM users WHERE email='$email' AND password='$password' ");
      $smt->execute();
      $user=$smt->fetchObject();
      
      if($user){
        $_SESSION["user"]=$user;
        if($user->role==="admin"){
          echo "<script>location.href='admin/index.php'</script>";
        }
        echo "<script>location.href='index.php'</script>";
        }else{ echo "<script>alert('sign in failed')</script>"; };
    
    
      };

     ?>
    
    
    <!-- footer -->
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" id="footer-wave"><path fill="#6366f1" fill-opacity="1" d="M0,32L48,37.3C96,43,192,53,288,90.7C384,128,480,192,576,192C672,192,768,128,864,117.3C960,107,1056,149,1152,149.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>
    <footer id="footer" class="d-flex justify-content-center align-items-center">
        <div class="container" >
            <div>&copy; 2023 Hornbill Technology, Inc. All rights reserved.</div>
        </div>
    </footer>

    <!-- sign up  -->
    <div class="offcanvas offcanvas-start" data-bs-backdrop="static" tabindex="-1" id="signUp" aria-labelledby="signUpLabel">
        <div class="offcanvas-header">
          <h5 class="offcanvas-title" id="signUpLabel">Sign Up</h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
          <div class="">
            <form action=""method="post">
                <div class="mb-2">
                    <input type="text" class="form-control" placeholder="name" name="name" required>
                </div>
                <div class="mb-2">
                    <input type="text" class="form-control" placeholder="email" name="email" required>
                </div>
                <div class="mb-2">
                    <input type="text"  class="form-control" placeholder="password" name="password" required>
                </div>
                <button class="btn" name="signupBtn">Sign Up</button>
            </form>
          </div>
        </div>
    </div>

    <!-- sign in  -->
    
    <div class="offcanvas offcanvas-start" data-bs-backdrop="static" tabindex="-1" id="signIn" aria-labelledby="signInLabel">
        <div class="offcanvas-header">
          <h5 class="offcanvas-title" id="signInLabel">Sign In</h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
          <div class="">
            <form action="" method="post">
                <div class="mb-2">
                    <input type="text" class="form-control" placeholder="email" name="email">
                </div>
                <div class="mb-2">
                    <input type="text" class="form-control" placeholder="password" name="password">
                </div>
                <button class="btn" name="signInBtn">Sign In</button>
                <a href="#signUp" data-bs-toggle="offcanvas" aria-controls="staticBackdrop" class="d-block my-3">You have no account yet? click here</a>
            </form>
          </div>
        </div>
    </div>
    
    <!-- bootstrap cdn  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
    <!-- aos  -->
    <script src="assets/aos/aos.js"></script>
    <script>
        AOS.init();
    </script>
   
</body>
</html>