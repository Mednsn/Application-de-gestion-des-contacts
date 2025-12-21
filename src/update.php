<?php 

require 'config.php';
require 'queryGenerator.php';

$iud=$_GET['id'];
header('location: contact.php?iud='.$iud);
?>