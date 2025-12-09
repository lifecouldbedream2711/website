<?php
    session_start();
    include_once '../helper.php';
    include_once '../user.php';
    $errors=[];
    $us= new User();
    $pattern = "/(?:[a-z0-9!#$%&'*+\/=?^_`{|}~-]+(?:\.[a-z0-9!#$%&'*+\/=?^_`{|}~-]+)*|\"(?:[\x01-\x08\x0b\x0c\x0e-\x1f\x21\x23-\x5b\x5d-\x7f]|\\[\x01-\x09\x0b\x0c\x0e-\x7f])*\")@(?:(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]*[a-z0-9])?|\[(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\])/";

    //xử lý create
    if(isset($_POST['create'])){
        $errors= validate($_POST,['name','email','password']);
        $email = $_POST['email'];
        if (!preg_match($pattern, $email)) {
            $errors['email']='vui lòng nhập email hợp lệ';
        }
        if(count($errors)<=0){
            if($us->find($_POST['email'])){
                $errors['email']='Email này đã được đăng ký bởi người dùng khác';
            }else{
                $dataCreate=[
                    'name'=>$_POST['name'],
                    'email'=>$_POST['email'],
                    'password'=>md5($_POST['password'])
                ];

                $user= $us->create($dataCreate);
                var_dump($user);
                $_SESSION['message']='create success'; 
                header('location:../search/search.php');
            }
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
            <a href="../login/index.php"><i class="bi bi-box-arrow-in-right"></i> LOGIN</a>
            <a href="../sign_up/register.php"><i class="bi bi-pencil-square"></i> SIGN UP</a>
        </div>   
        <div id="menu_icon" ><button id="toggle-btn" style="border: none;"  onclick="hien()"><i class="fa fa-bars"></i></button></div>
    </div>

    <div class="login ">
        <div class="login_container">
            <h2>Đăng ký</h2>
            <form method="post">
                <div class="form_group">
                    <label for="email">Nhập Email:</label>
                    <div>
                        <input type="text" name="email" id="email">
                        <div class="form_message">
                             <?= isset($errors['email'])&& $errors['email']?$errors['email']:"" ?>
                        </div>
                    </div>
                </div>
                <div class="form_group">
                    <label for="name">Nhập tên người dùng:</label>
                    <div>
                        <input type="text" name="name"id="name">
                        <div class="form_message">
                            <?= isset($errors['name'])&& $errors['name']?$errors['name']:"" ?>
                        </div>
                    </div>
                </div>
                <div class="form_group">
                    <label for="password">Nhập mật khẩu:</label>
                    <div>
                        <input type="text" name="password" id="password">
                        <div class="form_message">
                             <?= isset($errors['password'])&& $errors['password']?$errors['password']:"" ?>
                        </div>
                    </div>
                </div>
                <button type="submit" name="create">Đăng Ký</button>
            </form>
        </div>
    </div>
</body>
</html>