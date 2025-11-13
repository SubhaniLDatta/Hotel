<?php

$server = "localhost";
$username = "wondersofchh_user";
$password = "password";
$database = "wondersofchh";

$conn = mysqli_connect($server,$username,$password,$database);

if(!$conn){
    die("<script>alert('connection Failed.')</script>");
}
// else{
//     echo "<script>alert('connection successfully.')</script>";
// }
?>