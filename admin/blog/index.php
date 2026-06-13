    <?php 

    // GET FROM blog
       $smt=$conn->prepare("SELECT blogs.id,blogs.image,blogs.title,blogs.content,blogs.create_at,categories.name as category_name,users.name as user_name FROM blogs
       LEFT JOIN categories  ON blogs.category_id=categories.id
       LEFT JOIN users  ON blogs.category_id=users.id");
       $smt->execute();
       $blogs=$smt->fetchAll(PDO::FETCH_OBJ);
    //    print_r($blogs[0]->title);

    //  DELECT FROM BLOG
    if(isset($_POST["blog_del"])){
        $blogId=$_POST["dele"];
        // slect img to delete
       $smt=$conn->prepare("SELECT image FROM blogs WHERE id= $blogId");
       $smt->execute();
       $blog= $smt->fetchObject();
        // delect blog
        $smt=$conn->prepare("DELETE FROM blogs WHERE id= $blogId");
       $result= $smt->execute();

       if($result){
        unlink("../assets/blog-img/$blog->image");
           echo "<script>sweetAlert('blog')</script>";
       };

    };

    // DELECT ONE
    // if(isset($_POST["users_del"])){
    //     $userId=$_POST['dele'];
    //      $smt=$conn->prepare("DELETE FROM users WHERE id=$userId");
    //    $smt->execute();
    //       echo "<script>location.href='index.php?page=user'</script>";
       
      
    // }


    ?>
    
    
    <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4 d-flex justify-content-between">
                        <h1 class="h3 mb-0 text-gray-800">blog list</h1>
                        <a href="index.php?page=blog-create" class="btn btn-primary">+new create</a>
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
                                            <th>IMAGE</th>
                                            <th>TITLE</th>
                                            <th>CATEGORY_ID</th>
                                            <th>CONTENT</th>
                                            <th>AUTHOR</th>
                                            <th>CREATE AT</th>
                                            <th>ACTION</th>
                                        
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                        <?php
                                           foreach($blogs as $blog):  
                                         ?> 
                                        <tr>
                                                <td><?php echo $blog->id ?></td>
                                                <td><img src="../assets/blog-img/<?php echo $blog->image?>" alt="" style="width:100px"></td>
                                                <td><?php echo $blog->title ?></td>
                                                   <td><?php echo $blog->category_name ?></td>
                                                <td>
                                                    <div style="max-with:300px;max-height:200px;overflow:auto"><?php echo $blog->content?></div>
                                                </td>
                                                <td><?php echo $blog->user_name?></td>
                                                <td><?php echo $blog->create_at ?></td>
                                                <td>
                                                   
                                                    <form action=""method="post">
                                                        <input type="hidden"value="<?php echo $blog->id?>" name="dele">
                                                         <a href="index.php?page=blog-edit&blog-id=<?php echo $blog->id ?>"class="btn btn-success btn-sm">edit</a>
                                                        <button class="my-2 btn btn-danger btn-sm" name="blog_del"
                                                        onclick="return confirm('are you sure')">delete</button>
                                                        <a href="index.php?page=blog-comment&blog-id=<?php echo $blog->id ?>"class="btn btn-primary">comments</a>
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
            
     