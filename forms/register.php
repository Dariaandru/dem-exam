<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="enter-abs">

        <h1>Регистрация</h1>
        <form action="../scripts/register.php" method="post">
            <p>ФИО:</p>
            <input type="text" name="name" placeholder="Иванов Иван Иванович" value="<?php if (isset($_SESSION['name'])) { echo $_SESSION['name'];} ?>" required><br>
            <?php if (isset($_SESSION['error_name'])) { ?>
                <p class="reg_err"> <?php echo $_SESSION['error_name'];
                unset($_SESSION['error_name']); ?></p>
                <?php } ?>
            <p>Телефон:</p>
            <input type="text" maxlength="11" name="phone" placeholder="8(999)999-99-99" value="<?php if (isset($_SESSION['phone'])) { echo $_SESSION['phone'];} ?>" required><br>
            <?php if (isset($_SESSION['error_phone'])) { ?>
                <p class="reg_err"> <?php echo $_SESSION['error_phone'];
                unset($_SESSION['error_phone']); ?></p>
                <?php } ?>
            <p>E-mail:</p> 
            <input type="text" name="email" placeholder="E-mail" value="<?php if (isset($_SESSION['email'])) { echo $_SESSION['email'];} ?>" required><br>
            <?php if (isset($_SESSION['error_email'])) { ?>
                <p class="reg_err"> <?php echo $_SESSION['error_email'];
                unset($_SESSION['error_email']); ?></p>
                <?php } ?>
            <p>Логин:</p>
            <input type="text" name="login" placeholder="user" value="<?php if (isset($_SESSION['login'])) { echo $_SESSION['login'];} ?>" required><br>
            <?php if (isset($_SESSION['error_login'])) { ?>
                <p class="reg_err"> <?php echo $_SESSION['error_login'];
                unset($_SESSION['error_login']); ?></p>
                <?php } ?>
            <p>Пароль:</p>
            <input type="text" name="password" placeholder="Password" value="<?php if (isset($_SESSION['password'])) { echo $_SESSION['password'];} ?>" required><br><br>
            <?php if (isset($_SESSION['error_reg'])) { ?>
                <p class="reg_error"> <?php echo $_SESSION['error_reg'];
                unset($_SESSION['error_reg']); ?></p>
                <?php } ?>
            <input type="submit" value="Зарегистрироваться">
        </form>
        <p class="p1">Есть аккаунт?</p>
        <a href="autorise.php">Войдите</a>
    </div>
</body>
</html>