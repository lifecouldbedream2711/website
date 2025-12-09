<?php
session_start();
    include_once '../helper.php';
    include_once '../user.php';
    $us=new User();
    $errors=[];
    if(isset($_POST['login'])){
        $errors= validate($_POST,['email','password']);
        if(count($errors)<=0){
            $_POST['password']=md5($_POST['password']);
            $data=[
                'email'=>$_POST['email'],
                'password'=>$_POST['password']
            ];
            $user=$us->login($data);
            if(count($user)>0){
            $_SESSION['user']['id']=$user['id'];
            $_SESSION['user']['email']=$user['email'];
            $_SESSION['user']['password']=$user['password'];
            header('location: ../search/search.php');
            }else{
                $errors['password']='email hoặc mật khẩu không chính xác';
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
    <!-- chỉ 1 lần bootstrap CSS -->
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
    </div>
    <div class="login ">
        <div class="login_container">
            <h2>Đăng nhập</h2>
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
                    <label for="password">Nhập mật khẩu:</label>
                    <div>
                        <input type="text" name="password" id="password">
                        <div class="form_message">
                             <?= isset($errors['password'])&& $errors['password']?$errors['password']:"" ?>
                        </div>
                    </div>
                </div>
                <button type="submit" name="login">Đăng Nhập</button>
            </form>
            <a href="../sign_up/register.php">Đăng ký tài khoản</a>
        </div>
    </div>
</div>
</body>
</html>