<?php
session_start();
include_once './user.php';
    $us=new User();
    $user=null;
    if(isset($_POST['id'])){
        $user=$us->deleteUser($_POST['id']);
        $_SESSION['message']='Delete success';
        header('location: ./search/search.php');
    }else{
        echo'user not found';
    }
?>