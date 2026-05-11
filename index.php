
<?php
require_once 'inc/header.php';
require_once 'config/dp.php'; // تأكد من مسار ملف الاتصال بقاعدة البيانات

if(!isset($_SESSION['lang'])){
  $_SESSION['lang']='en';
}

$numpostQuery="SELECT COUNT(id) AS total FROM posts";
$resQuery=mysqli_query($connection,$numpostQuery);
$totaalposts=mysqli_fetch_assoc($resQuery)['total'];

if(isset($_GET['page'])){
  $page=$_GET['page'];
}else{
  $page = 1;
  
} 


$limit=2;
$offset=($page-1)* $limit;
$numofPages=ceil($totaalposts/$limit);
if($page<1){
  header("location:index.php?page=1");
  exit();
}elseif($page>$numofPages){
  header("location:index.php?page=$numofPages");
  exit();
}

// جلب كل البوستات وترتيبها من الأحدث للأقدم

$query = "SELECT * FROM posts LIMIT $limit OFFSET $offset";
$result = mysqli_query($connection, $query);
$posts = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
    <!-- Page Content -->
    <!-- Banner Starts Here -->
    <div class="banner header-text">
      <div class="owl-banner owl-carousel">
        <div class="banner-item-01">
          <div class="text-content">
            <!-- <h4>Best Offer</h4> -->
            <!-- <h2>New Arrivals On Sale</h2> -->
          </div>
        </div>
        <div class="banner-item-02">
          <div class="text-content">
            <!-- <h4>Flash Deals</h4> -->
            <!-- <h2>Get your best products</h2> -->
          </div> 
        </div>
        <div class="banner-item-03">
          <div class="text-content">
            <!-- <h4>Last Minute</h4> -->
            <!-- <h2>Grab last minute deals</h2> -->
          </div>
        </div>
      </div>
    </div>
    <!-- Banner Ends Here -->
<?php
if(isset($_SESSION['success'])) {
        // استخدمنا echo هنا عشان نضمن الطباعة
        echo '<div class="alert alert-danger"><p style="color: black; margin: 0;">' . $_SESSION['success'] . '</p></div>';
    unset($_SESSION['success']);
}


?> 

    <div class="latest-products">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="section-heading">
              <h2>Latest Posts</h2>
              <!-- <a href="products.html">view all products <i class="fa fa-angle-right"></i></a> -->
            </div>
          </div>
      
      <?php foreach($posts as $post): ?>
      <div class="col-md-4">
        <div class="product-item">
          <!-- عرض الصورة من المسار اللي اترفعت فيه -->
          <a href="#">
            <img style="height:350px" src="assets/images/postImage/<?php echo $post['image']; ?>" alt="Post Image">
          </a>
          
          <div class="down-content">
            <a href="#">
              <h4><?php echo htmlspecialchars($post['title']); ?></h4>
            </a>
            
            <!-- عرض تاريخ النشر -->
            <h6><?php echo $post['created_at']; ?></h6>
            
            <!-- عرض محتوى البوست -->
            <p><?php echo htmlspecialchars($post['body']); ?></p>
            
            <div class="d-flex justify-content-end">
                <a href="viewPost.php?id=<?php echo $post['id']; ?>" class="btn btn-info">View</a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <div class="container mt-5">
  <nav aria-label="Page navigation example"style="margin: auto;">
    <ul class="pagination justify-content-center custom-pagination">
      
      <li class="page-item <?php if($page==1) echo 'disabled'?>">
        <a class="page-link"  href="index.php?page=<?= $page-1 ?>">Previous</a>
      </li>
      <?php for($i=1;$i<$numofPages;$i++):?>
      <li class="page-item <?php if($page==$i) echo 'active'?>">
        <a class="page-link" href="index.php?page=<?= $i ?>"><?= $i ?></a>
    </li> 
    <?php endfor; ?>

      <li class="page-item <?php if($page==$numofPages) echo 'disabled'?>">
        <a class="page-link"  href="index.php?page=<?= $page +1 ?>">Next</a>
      </li>
      
    </ul>
  </nav>
</div>

    </div>
  </div>
</div>

 
    
<?php require_once 'inc/footer.php' ?>
