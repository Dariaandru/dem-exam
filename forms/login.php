<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="enter-rel">

        <div class="enter-abs">
            <p class="registered">
                <?php if (isset($_SESSION['registered'])) {
                echo $_SESSION['registered'];
                unset($_SESSION['registered']); } ?>
            </p>
            <h1>Вход</h1>
            <form action="../scripts/auth.php" method="post">
                <p>Логин:</p>
                <input type="text" name='login' placeholder="user" required>
                <p>Пароль:</p>
                <input type="text" name="password" placeholder="Password" required><br><br>
                <p class="password_error">
                    <?php if (isset($_SESSION['logged'])) {
                    echo $_SESSION['logged'];
                    unset($_SESSION['logged']); } ?>
                </p>
                <input type="submit" value="Войти">
            </form>
            <p class="p1">Нет аккаунта?</p>
            <a href="register.php">Зарегистририруйтесь</a>
        </div>


</body>
</html>
