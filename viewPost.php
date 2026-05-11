<?php require_once 'inc/header.php' ;
if(!isset($_GET['id'])){
  header('location:index.php');
  exit();
}
$id=$_GET['id'];

$query='SELECT * FROM Posts WHERE id =?';
$stmt= mysqli_prepare($connection,$query);
mysqli_stmt_bind_param($stmt,'i',$id);
mysqli_stmt_execute($stmt);
$result=mysqli_stmt_get_result($stmt);
$post=mysqli_fetch_assoc($result);

?>

    <!-- Page Content -->
    <div class="page-heading products-heading header-text">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="text-content">
              <h4><?= $language['ViewPost'] ?></h4>
            </div>
          </div>
        </div>
      </div>
    </div>

    
    <div class="best-features about-features">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="section-heading">
              <h2>Our Background</h2>
            </div>
          </div>
          <?php if(mysqli_num_rows($result)==0){?>
          <div class="col-md-12"></div>
          <img src="assets/images/images.png" alt="" >
          <?php }else{
            ?>
          <div class="col-md-6">
            <div class="right-image">
              <img src="assets/images/postImage/<?php echo $post['image']?>">
            </div>
          </div>
          <div class="col-md-6">
            <div class="left-content">
              <h4><?php echo $post['title']?></h4>
              <p><?php echo $post['body']?></p>
              
              <div class="d-flex justify-content-center">
                  <a href="editPost.php?id=<?= $post['id'] ?>" class="btn btn-success mr-3 "> edit post</a>
              
                  <a href="delete.php?id=<?= $post['id'] ?>" class="btn btn-danger "> delete post</a>
              </div>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
</div>

    <?php require_once 'inc/footer.php' ?>
