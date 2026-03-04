<?php
session_start();
require_once '../database/db.php';

$db = getDB(); // должно возвращать PDO-объект

$login = $_POST['login'] ?? '';
$password = $_POST['password'] ?? '';

try {
    $query = "SELECT * FROM users WHERE login = ? AND password = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$login, $password]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $id = $user['id'];

        // Специальный случай для администратора
        if ($login == 'copp' && $password == 'admin123') {
            $updateQuery = "UPDATE users SET admin_rules = 1 WHERE id = ?";
            $updateStmt = $db->prepare($updateQuery);
            $updateStmt->execute([$id]);
        }

        if ($user['admin_rules'] == 1) {
            echo "Ты имеешь права администратора";
            $_SESSION['admin'] = "Панель администратора";
            header("Location: ../admin_page.php");
            exit;
        } else {
            echo "Здравствуйте, " . htmlspecialchars($user['full_name']);
            $_SESSION['id'] = $user['id'];
            $_SESSION['greeting'] = "Здравствуйте, " . htmlspecialchars($user['full_name']);
            header("Location: ../create_statement.php");
            exit;
        }
    } else {
        echo "НЕПРАВИЛЬНЫЙ логин или пароль";
        $_SESSION['logged'] = "НЕПРАВИЛЬНЫЙ логин или пароль";
        header("Location: ../forms/login.php");
        exit;
    }
} catch (PDOException $e) {
    echo "Ошибка базы данных: " . $e->getMessage();
}
?>
