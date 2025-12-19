<?php
$dsn = "mysql:host=localhost;dbname=gst_contact";
$conn = new PDO($dsn, 'root', '');
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
