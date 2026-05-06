<?php


session_start();

$name=$_POST["first_name"];
$lastname=$_POST["last_name"];
$email=$_POST["email"];
$password=$_POST["password"];


$host="localhost";
$username="root";
$pwd="";
$db="dev_insight";

$connection=mysqli_connect($host,$username,$pwd,$db);


$query="SELECT * FROM users WHERE email='$email'" ;

$result=mysqli_query($connection,$query);

if(mysqli_fetch_assoc($result)>0){
    // echo "your email is already exist";
    $_SESSION['success']="your email is already exist";
}

$q="INSERT INTO users (first_name,last_name,email,password) VALUES ('$name','$lastname','$email','$password')";

if(mysqli_query($connection,$q)){
    header("location:login.php");
}





?>