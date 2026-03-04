<?php
session_start();
require_once './database/db.php';

$db = getDB(); // должно возвращать PDO-объект

$query = "SELECT * FROM users JOIN statements ON users.id = statements.id_user ORDER BY statements.id DESC";
$stmt = $db->prepare($query);
$stmt->execute([]);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель администратора</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php if (isset($_SESSION['admin'])) { ?>
        <h1 class="p1"> <?php echo $_SESSION['admin']; ?> </h1>
        <?php } ?>
    <div class="head p1">
        <h1>Все заявления</h1>
        <a href='autorise.php'>На страницу входа</a>
    </div>
    <?php
    {     while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
        { ?>
            <div class="statement">
                <p><b>ФИО:</b> <?php echo $row['full_name']; ?> </p>
                <p><b>Телефон:</b> <?php echo $row['phone'] ; ?> </p>
                <p><b>E-mail:</b> <?php echo $row['email']; ?> </p>
                <div class="desc">
                    <p><b>Номер автомобиля:</b> <?php echo $row['auto_number']; ?> </p>
                    <p><b>Проблема:</b> <?php echo $row['description']; ?> </p>
                </div>
                <div class="status">
                    <p class="desc"><b>Cтатус:</b> <?php echo $row['status']; ?> </p>
                    <a href="true_status.php?id= <?php echo $row['id']; ?>">ПОДТВЕРДИТЬ</a> <br>
                    <a href=" false_status.php?id= <?php echo $row['id']; ?>">ОТКЛОНИТЬ</a>
                </div>
            </div>
        <?php }
    
    } ?>
</body>
</html>