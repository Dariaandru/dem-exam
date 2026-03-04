<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Написать заявление</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p class="greeteng">
        <?php echo $_SESSION['greeting']; ?>
    </p>
    <div class="statement">

        <h1>Написать заявление</h1>
        <form action="action_create_statement.php" method="post">
            <p>Номер автомобиля</p>
            <input type="text" maxlength="29" name="auto_number" value="<?php if (isset($_SESSION['auto_number'])) { echo $_SESSION['auto_number'];} ?>" required>
            <?php if (isset($_SESSION['error_auto_number'])) { ?>
                <p class="reg_err"> <?php echo $_SESSION['error_auto_number'];
                unset($_SESSION['error_auto_number']); ?></p>
                <?php } ?>
            <p>Описание</p>
            <textarea maxlength="499"  name="description" value="<?php if (isset($_SESSION['description'])) { echo $_SESSION['description'];} ?>"  required><?php if (isset($_SESSION['description'])) { echo $_SESSION['description'];} ?></textarea>
            <br>
            <input type="submit" value="Написать">
        </form>
        <?php if (isset($_SESSION['add']))
{
    echo $_SESSION['add'];
    unset($_SESSION['add']);
} ?>
    </div>
    <div class="buttons">
        <a href='show_statements.php'>Посмотреть заявления</a>
        <a href="autorise.php">На страницу входа</a>
    </div>

</body>
</html>


