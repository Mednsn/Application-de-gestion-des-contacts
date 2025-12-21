<?php 
session_start();
session_unset();
session_destroy();
require 'config.php';
echo $_SESSION['email'];

