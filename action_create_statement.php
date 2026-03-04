<?php
session_start();
require_once './database/db.php';

$db = getDB(); // должно возвращать PDO-объект

$id = $_SESSION['id'];
echo $id;

$auto_number = $_POST['auto_number'];
$_SESSION['auto_number'] = $auto_number;

$description = $_POST['description'];
$_SESSION['description'] = $description;

$pattern = '/^[АВЕКМНОРСТУХ]{1}[0-9]{3}[АВЕКМНОРСТУХ]{2}[0-9]{2,3}$/u';

if (!preg_match($pattern, $auto_number))
{
    echo "НЕВЕРНЫЙ НОМЕР АВТОМОБИЛЯ";
    $_SESSION['error_auto_number'] = "НЕВЕРНЫЙ НОМЕР АВТОМОБИЛЯ";
    header("Location: create_statement.php");
} else {

    $query = "INSERT INTO statements (id_user, description, auto_number) VALUES (?, ?, ?)";
    $stmt = $db->prepare($query);
    $stmt->execute([$id, $description, $auto_number]);

        echo "добавлено";
        $_SESSION['add'] = "добавлено";
        header("Location: create_statement.php");
}

if (isset($_SESSION['add']))
{
    unset($_SESSION['auto_number']);
    unset($_SESSION['description']);
}



?>