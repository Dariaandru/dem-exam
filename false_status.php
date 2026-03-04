<?php
session_start();
require_once './database/db.php';

$db = getDB(); // должно возвращать PDO-объект

$id = $_GET['id'];

$query = "UPDATE statements SET status = 'отклонено' WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$id]);

header("Location: admin_page.php");

?>