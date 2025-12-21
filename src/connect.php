<?php
session_start();
$_SESSION['email'] = $_POST['email'];
require 'config.php';

$email = $_POST['email'];

$password = $_POST['password'];

if (!isset($_POST['email'])) {
    header('location: login.php');
    exit;
}

$sql = "SELECT * FROM users WHERE email=? AND passwords=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$email, $password]);
$user = $stmt->fetchALL(PDO::FETCH_ASSOC);
if (count($user) == 0) {
    header('location: login.php?iid=20');
    exit;
}
header('location: profile.php');
