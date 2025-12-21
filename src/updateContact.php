<?php 

require 'config.php';
require 'queryGenerator.php';
$id=$_GET['id'];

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

$telephon=$_POST['telephone'];

$adress=$_POST['adress'];


update($conn, $name, $telephon, $email, $adress,$id);
header('location: contact.php');
?>