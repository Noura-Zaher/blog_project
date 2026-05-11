<?php
session_start();
require_once '../config/dp.php';

if($_SERVER['REQUEST_METHOD']=='POST'){
    
    $email=$_POST['email'];
    $password=$_POST['password'];


if(!empty($email) && !empty($password)){
    $query='SELECT id,name,email,password FROM users WHERE email=?';
    $stmt=mysqli_prepare($connection,$query);
    mysqli_stmt_bind_param($stmt,'s',$email);
    mysqli_stmt_execute($stmt);
    $result=mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result)==0){
        $_SESSION['error']='email not exist';
    }else{
        $users=mysqli_fetch_assoc($result);
        $verify=password_verify($password,$users['password']);
        if($verify){
            $_SESSION['user_id']=$users['id'];
            $_SESSION['user_name']=$users['name'];
            header('location:../index.php');
            exit();

        }else{
            $_SESSION['error']='password is wrong';
        }
    }
}else{
    $_SESSION['error']='email and password is required';
}
if(isset($_SESSION['error'])){
    header('location:../Login.php');
    exit();   
 }
}else{
    header('location:../Login.php');
    exit(); 
} 
?>