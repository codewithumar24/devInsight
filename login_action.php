<?php

// print_r($_POST['email']);

$email = $_POST['email'];
$password = $_POST['password'];


$host="localhost";
$username="root";
$pwd="";
$db="dev_insight";

$connection= mysqli_connect($host,$username,$pwd,$db);


$query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";

$result = mysqli_query($connection,$query);

if(mysqli_fetch_assoc($result)>0){
   
    header("Location:admin_dashboard.php");
}else{
  
     header("Location:signup.php");
}




?>