<?php
session_start();

require_once '../database/db.php';

$db = getDB(); // должно возвращать PDO-объект

$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$login = $_POST['login'] ?? '';
$password = $_POST['password'] ?? '';

$_SESSION['name'] = $name;
$_SESSION['phone'] = $phone;
$_SESSION['email'] = $email;
$_SESSION['login'] = $login;
$_SESSION['password'] = $password;

if ($_SESSION['registered']) {
    unset($_SESSION['name']);
    unset($_SESSION['phone']);
    unset($_SESSION['email']);
    unset($_SESSION['login']);
    unset($_SESSION['password']);
}

$is_reg = false;
$reg_err = false;
$password_err = false;
$name_err = false;
$phone_err = false;
$email_err = false;
$login_err = false;

try {
    // Проверка на существование логина
    $checkLoginQuery = "SELECT COUNT(*) as count FROM users WHERE login = ?";
    $stmt = $db->prepare($checkLoginQuery);
    $stmt->execute([$login]);
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    if ($count > 0) {
        $is_reg = true;
        $login_err = true;
        $reg_err = true;
    }

    // Валидация пароля
    if (strlen($password) < 6) {
        $is_reg = true;
        $password_err = true;
    }

    // Валидация имени
    $pattern = '/^[а-яА-Я\s]+$/u';
    if (!preg_match($pattern, $name)) {
        $is_reg = true;
        $name_err = true;
    }

    // Валидация телефона
    $pattern1 = '/^89\d{9}$/u';
    if (!preg_match($pattern1, $phone) || strlen($phone) != 11) {
        $is_reg = true;
        $phone_err = true;
    }

    // Валидация email
    $pattern2 = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/u';
    if (!preg_match($pattern2, $email)) {
        $is_reg = true;
        $email_err = true;
    }

    if ($is_reg) {
        if ($password_err) {
            $_SESSION['error_reg'] = "Пароль должен быть больше 6 символов";
        }
        if ($name_err) {
            $_SESSION['error_name'] = "Имя должно содержать только буквы русского алфавита";
        }
        if ($phone_err) {
            $_SESSION['error_phone'] = "Телефон должен начинаться с 89 и содержать 11 цифр";
        }
        if ($email_err) {
            $_SESSION['error_email'] = "Неверный формат E-mail";
        }
        if ($login_err) {
            $_SESSION['error_login'] = "Такой логин уже существует";
        }
        if ($reg_err) {
            $_SESSION['error_reg'] = "Ты уже зарегистрирован";
        }
        header("Location: ../forms/register.php");
        exit;
    } else {
        // Вставка нового пользователя
        $insertQuery = "INSERT INTO users (full_name, phone, email, login, password) VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($insertQuery);
        $result = $stmt->execute([$name, $phone, $email, $login, $password]);

        if ($result) {
            echo "добавлено";
            $_SESSION['registered'] = "Ты добавлен, войди в систему";
            header("Location: ../forms/login.php");
            exit;
        } else {
            echo "error";
        }
    }
} catch (PDOException $e) {
    echo "Ошибка базы данных: " . $e->getMessage();
}
?>
