    <?php 
    require_once("layoute/header.php");
    // nav
    require_once("layoute/nav.php")
    ?>
    <?php
    // get blog
    $blogId=$_GET['blog-id'];
    $smt=$conn->prepare("SELECT blogs.title,blogs.image,blogs.content,users.name FROM blogs
     LEFT JOIN users on blogs.user_id=users.id where blogs.id=$blogId ");
    $smt->execute();
    $blog=$smt->fetchObject();

    // create cmt
    if(isset($_POST["cmtBtn"])){
       $text=$_POST["text"];
       $userId=$_SESSION["user"]->id;
       $date=date('Y.m.d');
        $smt=$conn->prepare("INSERT INTO comments( text, blog_id, user_id, create_at)
         VALUES ('$text',$blogId,$userId,'$date')");
       $smt->execute();

        
    }

    // get cmt depending blog
     $cmTsmt=$conn->prepare("SELECT*FROM comments WHERE blog_id=$blogId");
            $cmTsmt->execute();
         $cmts=$cmTsmt->fetchAll(PDO::FETCH_OBJ);
    
    ?>
    <!-- header -->
    <div id="blog-detail">
        <div class="container">
            <div class="row mt-5">
                <div class="col-md-8">
                    <h3 data-aos="fade-right" data-aos-duration="2000">Blog Detail</h3>
                    <div class="heading-line" data-aos="fade-left" data-aos-duration="2000"></div>
               
                    <div class="card my-3" data-aos="zoom-in" data-aos-duration="2000">
                        <div class="card-body p-0">
                            <div class="img-wrapper">
                                <img src="assets/blog-img/<?php echo $blog->image?>" class="img-fluid" alt="">
                            </div>
                            <div class="content p-3">
                                <h5><?php echo $blog->title?></h5>
                                <div class="mb-3">2023-02-19 | by <?php echo $blog->name?></div>
                                <p>
                                    <?php echo $blog->content ?>
                                </p>
                            </div>
                        </div>
                    </div>
                 
                      <!-- comment section -->
                    <div class="comment">
                        <?php if(isset($_SESSION["user"])): ?>
                        <h5 data-aos="fade-right" data-aos-duration="2000">Leave a Comment</h5>
                        <form action="" method="post" data-aos="fade-left" data-aos-duration="2000">
                            <div class="mb-3">
                                <textarea name="text" rows="5" class="form-control" required></textarea>
                            </div>
                            <button class="btn" name="cmtBtn">Submit</button>
                        </form>
                           <?php  else :?>
                            <a href="#signIn" data-bs-toggle="offcanvas" aria-controls="staticBackdrop" class="btn btn-primary mt-5"> Sign In to comment</a>
                          <?php endif; ?>
                        
                          <h6 class="fw-bold mt-3">user's commets</h6>

                          <?php foreach($cmts as $cmt):?>

                        <div class="card card-body my-3" data-aos="fade-right" data-aos-duration="2000">
                            <h6><?php echo $_SESSION["user"]->name?></h6>
                                <?=  $cmt->text?>
                            <div class="mt-3">
                                <span class="float-end"><?= $cmt->create_at?></span>
                            </div>
                        </div>

                        <?php endforeach;?>
                       
                    </div>
                </div>
                <?php require_once("layoute/right-side.php")?>
            </div>
        </div>
    </div>
   <?php
   require_once("layoute/footer.php");
   ?>