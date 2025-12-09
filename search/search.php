<?php
    session_start();
    include_once "../user.php";
    $limit=6    ;
    
    $us= new User();
    $page=isset($_GET['page'])?$_GET['page']:1;
    if($page<1){
        $page=1;
    }    
    $offset=($page-1)*$limit;
    $totalpage=ceil(($us->countAll())/$limit);
    var_dump($totalpage);

    $use=$us->getAllUsers($limit,$offset);
    $users=[];
    foreach($use as $user){
        $users[]=$user;
        }
    if(isset($_POST['del'])){
        
        unset($_SESSION['message']);
    }

    if(isset($_POST['search'])){
        $value=trim($_POST['Search-value']);
        if($value!==""){    
            $users=$us->search($value,$limit,$offset);
            $totalpage=ceil(($us->countSearch($value))/$limit);
            var_dump($totalpage);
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway:200,300,400,600">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- thêm bootstrap icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</script>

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
    <div class="search">
        <div class="search_container">
            <?php if(isset($_SESSION['message'])) {?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <?= $_SESSION['message'] ?>
                    <form method="post">
                        <button name="del" value="clicked" type="submit" class="btn-close" aria-label="Close"></button>
                    </form>
                </div>
            <?php } ?>
            <form method="post" class="search_box">
                <input type="text" placeholder="Tìm kiếm theo tên" name='Search-value' id='Search-value' >
                <button type="submit" class="btn btn-primary btn-sm" name="search">Search</button>
                <a  href="search.php?page=<?= ($page-1)? $page-1:10; ?>" class="bi bi-arrow-left"></a>
                <div class="page">Trang <?= $page ?></div>
                <a href="search.php?page=<?= ($page+1)>10? 1:$page+1; ?>" class="bi bi-arrow-right"></a>
            </form>
            <hr>
            <?php if(count($users)>0){ ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $user){ ?>
                        <tr>
                            <th scope="row"> <?= $user['id']  ?></th>
                            <td scope="row"> <?= $user['name']  ?></td>
                            <td scope="row"> <?= $user['email']  ?></td>
                            <td>
                                <a href="../sign_up/information.php?id=<?= $user['id'] ?>" class="btn btn-info">Show</a>
                                <a href="../sign_up/edit.php?id=<?= $user['id'] ?>" class="btn btn-warning">Edit</a>
                                <form action="../delete.php" method="post" id="formDelete-<?= $user['id'] ?>">
                                    <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                    <button type="button" class="btn btn-danger btn-delete" id="<?= $user['id'] ?>">Delete</button  >
                                </form>
                            </td>
                        </tr>
                        <?php }?>
                    </tbody>
                </table>
                <a  href="search.php?page=<?= ($page-1)? $page-1:10; ?>" class="bi bi-arrow-left"></a>
                <?php for($i=1;$i<=$totalpage;$i++){?>
                    <a class="page" href="search.php?page=<?= $i ?>"><?= $i ?></a>
                <?php }?>
                <a href="search.php?page=<?= ($page+1)>10? 1:$page+1; ?>" class="bi bi-arrow-right"></a>
            <?php }else{?>
                <h2>No Data.</h2>
            <?php }?>
        </div>
    </div>
    <script>
        let deleteBtns=document.querySelectorAll('.btn-delete');
        deleteBtns.forEach(function(item){
            item.addEventListener('click',function(event){ 
                    if(confirm('Delete user')){
                        let id=this.getAttribute('id');
                        document.getElementById('formDelete-'+id).submit();
                    }
                    })
        })
    </script>
</body>
</html>