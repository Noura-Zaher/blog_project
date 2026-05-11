<?php
session_start();
require_once '../config/dp.php';

if($_SERVER['REQUEST_METHOD']=='POST'){
    $title=$_POST['title'];
    $body=$_POST['body'];
    $image=$_FILES['image'];

    $errors=[];
    if(empty($title)){
        $errors[]='title should be exist';
    }if(empty($body)){
        $errors[]='body should be exist';
    }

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



    if(empty($errors)){
        $user_id=$_SESSION['user_id'];
        $query="INSERT INTO Posts(title,body,image,user_id)VALUES('$title','$body','$img_newName','$user_id')";
        $result=mysqli_query($connection,$query);
        if($result){
            $_SESSION['success']='the post is success';
            move_uploaded_file($temp_Name,'../assets/images/postImage/'.$img_newName);
            header('location:../index.php');
            exit();
        }

    }

$_SESSION['errors']= $errors;
header('location:../addPost.php');
 exit();


}else{
    header('location:../index.php');
    exit();
}


?>