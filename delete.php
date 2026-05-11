<?php
session_start();
require_once 'config/dp.php';

if(isset($_GET['id'])){
    $id=$_GET['id'];
    $query="SELECT image FROM posts WHERE id=$id";
    $result=mysqli_query($connection,$query);
    $oldimg=mysqli_fetch_assoc($result)['image'];

    $deleteQuery="DELETE FROM posts WHERE id=$id";
    $deleteResult=mysqli_query($connection,$deleteQuery);

     if($deleteResult){
            $_SESSION['success']='the post is deleted success';
            unlink('assets/images/postImage/'. $oldimg);
            header('location:index.php');
            exit();

     }



}