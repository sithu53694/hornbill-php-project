 <?php
    // get categoty list
    $smt=$conn->prepare("SELECT*FROM categories");
    $smt->execute();
    $categories=$smt->fetchAll(PDO::FETCH_OBJ);

      //  get blogs you may know
     $smt=$conn->prepare("SELECT blogs.id,blogs.title,blogs.content,blogs.image,users.name FROM blogs 
     LEFT JOIN users ON blogs.user_id=users.id ORDER BY blogs.id DESC LIMIT 3");
     $smt->execute();
     $blogs=$smt->fetchAll(PDO::FETCH_OBJ);
    
  ?>
 
 <div class="col-md-4">
                    <h5 data-aos="fade-left" data-aos-duration="2000">Blogs Categories</h5>
                    <div class="heading-line" data-aos="fade-right" data-aos-duration="2000"></div>
                    <ul class="mb-5" data-aos="zoom-in" data-aos-duration="2000">
                        <?php
                            foreach($categories as $category):
                         ?>
                        <li><a href="index.php?category-id=<?php echo $category->id?>"><?= $category->name?></a></li>
                        <?php endforeach ?>
                    
                    </ul>
                    <h5 data-aos="fade-left" data-aos-duration="2000">Blogs You May Like</h5>
                    <div class="heading-line" data-aos="fade-right" data-aos-duration="2000"></div>

                     <?php
                            foreach($blogs as $blog):
                     ?>

                    <a href="blog-detail.php?blog-id=<?php echo $blog->id?>">
                        <div class="recent-blog border rounded p-2 my-1 d-flex justify-content-between align-items-center" data-aos="fade-left" data-aos-duration="2000">
                            <img src="assets/blog-img/<?php echo $blog->image?>" alt="">
                            <div class="ms-2">
                                <?php echo substr($blog->content,0,50) ?>
                            </div>
                        </div>
                    </a>
                    <?php endforeach ?>
                
                </div>