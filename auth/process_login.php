<?php

session_start();
include("../config/db.php");

$email=$_POST['email'];
$password=md5($_POST['password']);

$sql="SELECT * FROM users WHERE email='$email' AND password='$password' AND status='Active'";

$result=$conn->query($sql);

if($result->num_rows>0){

$row=$result->fetch_assoc();

$_SESSION['user_id']=$row['id'];
$_SESSION['name']=$row['name'];
$_SESSION['role']=$row['role'];

header("Location: ../dashboard/dashboard.php");

}else{

echo "Invalid Login";

}

?>
