<?php
session_start();
require 'config.php' ;
$_SESSION['email']=$_POST['email'];
// var_dump($_SESSION['email']);
// exit;
if (isset($_POST['submit'])) {
    exit;
}
if(empty($_POST["username"])){
  echo "aucune valeur";
  exit;
}

if(empty($_POST["email"])){
  echo "aucune valeur";
  exit;
}

if(empty($_POST["password"])){
  echo "aucune valeur";
   exit;
}

$names=$_POST["username"];
$email=$_POST["email"];
$psswrd=$_POST["password"];

$sql = "INSERT INTO `users`(`name_user`,`passwords`,`email`,`date_connection`) VALUES ('$names','$psswrd','$email',NOW())";
$conn->query($sql);


header('location: profile.php');

?>