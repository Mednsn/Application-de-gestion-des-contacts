<?php 
session_start();
require 'config.php';
require 'queryGenerator.php';

if (isset($_POST['submit'])) {
    exit;
}
if(empty($_POST["contactname"])){
  echo "aucune valeur1";
  exit;
}

if(empty($_POST["email"])){
  echo "aucune valeur2";
  exit;
}

if(empty($_POST["telephone"])){
  echo "aucune valeur3";
   exit;
}
if(empty($_POST["adress"])){
  echo "aucune valeur4";
  exit;
}



$name=$_POST['contactname'];

$email=$_POST['email'];

$phone=$_POST['telephone'];

$adress=$_POST['adress'];

$test=checkdatabase($email,$conn);
$id=$_SESSION['id'];
if(count($test)==0){
    insert($conn,$name,$email,$phone,$adress,$id);
    header('location: contact.php');
    exit;
}else{
    header('location: contact.php');
    die("Erreur : contact est deja ajoute");
}