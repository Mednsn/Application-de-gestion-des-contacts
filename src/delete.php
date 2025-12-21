<?php
require 'config.php';
require 'queryGenerator.php';
$id=$_GET['id'];
deleteById($id);
header('location: contact.php');
?>