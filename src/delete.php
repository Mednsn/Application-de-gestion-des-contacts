<?php
require 'config.php';
require 'queryGenerator.php';
$id=$_GET['id'];
deleteById($conn,$id);
header('location: contact.php');
?>