<?php
require_once '../config/dp.php';

if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=password_hash($_POST['password'],PASSWORD_DEFAULT) ;
    $phone=$_POST['phone'];
}

$query='INSERT INTO users(name,email,password,phone)VALUES(?,?,?,?)';
$stmt=mysqli_prepare($connection,$query);
mysqli_stmt_bind_param($stmt,'ssss',$name,$email,$password,$phone);
$result=mysqli_stmt_execute($stmt);
if($result){
    header('location:../Login.php');
    exit();
}else{header('location:../register.php');
    exit();
}
    
?>