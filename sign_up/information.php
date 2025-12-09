<?php
session_start();
include_once "../user.php";
$id=null;
$user=null;
if($_GET['id']){
    $id=$_GET['id'];
    echo $id;
    $us=new User();
    $user=$us->getUsers($id);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/app.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway:200,300,400,600">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- thêm bootstrap icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body >
    <div class="task_bar">
        <a id="logo">LOGO</a>

        <div class="right_bar">
            <a href="../search/search.php"><i class="bi bi-search"></i> SEARCH</a>
            <?php if(isset($_SESSION['user'])){?>  
            <a href="../sign_up/information.php?id=<?= $_SESSION['user']['id']?>"><i class="bi bi-info-circle"></i> MY INFOR</a>
            <a href="../sign_up/edit.php?id=<?= $_SESSION['user']['id'] ?>"><i class="bi bi-pencil-square"></i> EDIT</a>
            <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> LOG OUT</a>
            <?php } else{?>   
            <a href="../login/index.php"><i class="bi bi-box-arrow-in-right"></i> LOGIN</a>
            <a href="../sign_up/register.php"><i class="bi bi-pencil-square"></i> SIGN UP</a>
            <?php }?>
        </div>  
    </div>  
    <div class="login ">
        <div class="login_container">
            <h2>Thông tin người dùng</h2>
            <div class="form_group">
                <label for="name"> Emal: <?= $user['email'] ?></label>
                <div>
            </div>
                        <div class="form_group">
                <label for="name">Tên người dùng: <?= $user['name'] ?></label>
            </div>
        </div>
    </div>
</body>
</html>