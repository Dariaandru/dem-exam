<?php
session_start();
require_once './database/db.php';

$db = getDB(); // должно возвращать PDO-объект

$id = $_SESSION['id'];

$query = "SELECT * FROM statements WHERE id_user = ? ORDER BY id DESC";
$stmt = $db->prepare($query);
$stmt->execute([$id]);



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1 class="p1">ВАШИ ЗАЯВЛЕНИЯ</h1>
    <div class="head p1">
    <a href='create_statement.php'>Написать еще заявление</a>
    <a href='autorise.php'>На страницу входа</a>
    </div>
    <?php 
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>

    <div class="statement">
        <p> Номер автомобиля: <?php echo $row['auto_number'] ?> </p>
        <div class="desc">
            <p>Проблема: <?php echo $row['description'] ?> </p>
        </div>
        <h4 class="p2"> Статус: <?php echo $row['status'] ?> </h4>
        <!-- <br> <hr> <br> -->
    </div>
        <?php     }
 ?>
    
</body>
</html>