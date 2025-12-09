<?php
session_start();
unset($_SESSION['user']);
$_SESSION['message']='Log out success';
header('location:./search/search.php');
?>