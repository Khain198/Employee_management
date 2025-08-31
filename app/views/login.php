<?php
    $baseURL = '/Employee_management/public';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="<?=$baseURL?>/assets/css/base.css">
    <link rel="stylesheet" href="<?=$baseURL?>/assets/css/login.css">
</head>
<body>
    <div class="header">
        Header
    </div>
    <div class="form">
        <form action="<?=$baseURL?>/login" method="post">
        <h1>Đăng nhập</h1>
        <div class="form-input">
            <div class="input-username">
                <input type="text" name="username" placeholder="Tên đăng nhập">
            </div>
            <div class="input-password">
                <input type="password" name="pwd" placeholder="Mật khẩu">
            </div>
            <input class="input-btnlogin" type="submit" name="btnlogin" value="Đăng nhập">
        </div>
    </form>
    </div>
    <div class="footer">
        Footer
    </div>
</body>
</html>