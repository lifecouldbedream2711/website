<?php
session_start();
include_once '../helper.php';
include_once '../user.php';
    $errors=[];

    $id=null;
    $user=null;
    if($_GET['id']){
        $id=$_GET['id'];
        $us=new User();
        $user=$us->getUsers($id);
    }
    if(isset($_POST['edit'])){
        $errors= validate($_POST,['name','email','password']);
        if(count($errors)<=0){
            $data=[
                'id'=> $user['id'],
                'name'=> $_POST['name'],
                'email'=> $_POST['email'],
                'password'=> md5($_POST['password'])
            ];
            $us= new User();
            $us->updateUser($data);
            $_SESSION['message']='Update success'; 
            $errors=[];
            header('location: ../search/search.php');
        }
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
            <h2>Cập nhật thông tin</h2>
            <form method="post">
                <div class="form_group">
                    <label for="email">Nhập Emal:</label>
                    <div>
                        <input type="text" value="<?=  $user['email'] ?>" name="email" id="email">
                        <div class="form_message">
                             <?= isset($errors['email'])&& $errors['email']?$errors['email']:"" ?>
                        </div>
                    </div>
                </div>
                <div class="form_group">
                    <label for="name">Nhập tên người dùng:</label>
                    <div>
                        <input type="text" value="<?=  $user['name'] ?>" name="name"id="name">
                        <div class="form_message">
                            <?= isset($errors['name'])&& $errors['name']?$errors['name']:"" ?>
                        </div>
                    </div>
                </div>
                <div class="form_group">
                    <label for="password">Nhập mật khẩu:</label>
                    <div>
                        <input type="text" name="password" value="" id="password">
                        <div class="form_message">
                             <?= isset($errors['password'])&& $errors['password']?$errors['password']:"" ?>
                        </div>
                    </div>
                </div>
                <button type="submit" name="edit">Cập nhật</button>
            </form>
        </div>
    </div>
</body>
</html>