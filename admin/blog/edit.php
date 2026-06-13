 
 <?php
 // GET FROM category
       $smt=$conn->prepare("SELECT*FROM categories");
       $smt->execute();
       $categories=$smt->fetchAll(PDO::FETCH_OBJ);

     $categoryerr="";
     $titleerr="";
     $contenterr="";
     $imageerr="";
     
     $blogId=$_GET["blog-id"];
    //  get from blog 
      $bloGsmt=$conn->prepare("SELECT  *FROM blogs WHERE id= $blogId");
       $bloGsmt->execute();
       $blog= $bloGsmt->fetchObject();
    //    print_r($blog->title);
     
    //update blog
   if(isset($_POST["blogeditBtn"])){
    $title=$_POST["title"];
    $categoryId=$_POST["category_id"];
    $content=$_POST["content"];
    $userId=$_SESSION["user"]->id;


    $imageName=$_FILES["image"]["name"];
     $imagetmpName=$_FILES["image"]["tmp_name"];
     $imageType=$_FILES["image"]["type"];
    //  echo $title;
    //  echo $content;
    //  echo $imageName;
  
     if($title==""){
        $titleerr="the name field is requested";
    }elseif ($categoryId=="") {
        $categoryerr="the email field is requested";}
    elseif ($content=="") {
        $contenterr="the email field is requested";
    }
    else{
        if( $imageName==""){
               $stmt=$conn->prepare("UPDATE blogs SET title='$title',category_id= $categoryId,content='$content' WHERE id=$blogId");
               $result = $stmt->execute();   
                 if($result){
                echo "<script>location.href='index.php?page=blog'</script>";
             };
        }else{
                unlink("../assets/blog-img/$blog->image");
                 $imageName=uniqid().$imageName;
      
                if(in_array($imageType,['image/png','image/jpeg','image/jpg'])){
              move_uploaded_file($imagetmpName,"../assets/blog-img/$imageName");
             }else{
                 echo "error";
             }
     
              $stmt=$conn->prepare("UPDATE blogs SET title='$title',category_id= $categoryId,content='$content',image='$imageName' WHERE id=$blogId");
             $result=$stmt->execute();
             if($result){
                 echo "<script>sweetAlert('blog')</script>";
             };
        }

   
    };

   };
  ?>
 
 <div class="container-fluid">

                    <!-- Page Heading -->
                   <div class="d-sm-flex align-items-center justify-content-between mb-4 d-flex justify-content-between">
                        <h1 class="h3 mb-0 text-gray-800">blog create form</h1>
                        <a href="index.php?page=blog" class="btn btn-primary"> << back  </a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                         <div class="col-md-12">
                           <div class="card shadow mb-4">
                        
                        <div class="card-body">
                            <form method="post" enctype="multipart/form-data">
                                <div class="mb-2">
                                    <label for="">Title</label>
                                    <input type="text" class="form-control "name="title" value="<?= $blog->title?>">
                                    <span class="text-danger"><?=$titleerr?></span>
                                </div>
                                  <div class="mb-2">
                                    <label for="">category</label>
                                     <select name="category_id" class="form-control">
                                        <option value="">Select</option>
                                        <?php foreach(  $categories as $category):?>
                                        <option value="<?=$category->id?>"
                                        <?php 
                                             if($category->id==$blog->category_id){ echo "selected";}
                                        ?>
                                        ><?= $category->name?> </option>
                                        <?php endforeach ?>
                                     </select>
                                    <span class="text-danger"><?=$categoryerr=""?></span>
                                </div>
                               <div class="mb-2">
                                    <label for="">Content</label>
                                    <textarea name="content" id="" rows="10" class="form-control"><?= $blog->content?></textarea>
                                    
                                    <span class="text-danger"><?= $contenterr?></span>
                                </div>
                                   
                               <div class="mb-2">
                                    <label for="">image</label>
                                    <input type="file" class="form-control" name="image">
                                    <img src="../assets/blog-img/<?php echo $blog->image?>" alt="" style="width:120px"class="mt-2">
                                    <!-- <span class="text-danger"><?=  $imageerr?></span> -->
                                </div>
                                <button class="btn btn-primary" name="blogeditBtn">update</button>
                            </form>
                        </div>
                   </div>

                  </div>
                 </div>             
  </div>