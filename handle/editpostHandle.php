<?php
session_start();
require_once '../config/dp.php';

if($_SERVER['REQUEST_METHOD']=='POST' && isset($_GET['id'])){
    $title=$_POST['title'];
    $body=$_POST['body'];
    $image=$_FILES['image'];
    $id=$_GET['id'];

    $errors=[];
    if(empty($title)){
        $errors[]='title should be exist';
    }if(empty($body)){
        $errors[]='body should be exist';
    }

    $query="SELECT image FROM posts WHERE id=$id";
    $result=mysqli_query($connection,$query);
    $oldimg=mysqli_fetch_assoc($result)['image'];

    if(isset($_FILES['image']) && $_FILES['image']['name']){
    $img_Name=$image['name'];
    $temp_Name=$image['tmp_name'];
    $img_error=$image['error'];
    $size=$image['size']/(1024*1024);
    $ext=pathinfo($img_Name,PATHINFO_EXTENSION);
    $img_newName=uniqid().'.'.$ext;


    if(empty($image)){
        $errors[]='image is required';
    }elseif($img_error>0){
        $errors[]='your image is broken';
    }elseif(!in_array($ext,['png','jpg','jfif'])){
        $errors[]='your image should be [png,jpg,jfif]';
    }elseif($size>5){
        $errors[]='should your image size < 5';
    }
   
    }else{
        $img_newName=$oldimg;

    }
    


    if(empty($errors)){
        $query="UPDATE posts SET title='$title',body='$body',image='$img_newName' WHERE id='$id'";
        $result=mysqli_query($connection,$query);
        if($result){
            $_SESSION['success']='the post is update success';
            if(isset($img_Name)){
                move_uploaded_file($temp_Name,'../assets/images/postImage/'. $img_newName);
                unlink('../assets/images/postImage/'. $oldimg);
            }
            
            header('location:../index.php');
            exit();
        }

    }

$_SESSION['errors']= $errors;
header('location:../editPost.php');
 exit();


}else{
    header('location:../index.php');
    exit();
}

?>