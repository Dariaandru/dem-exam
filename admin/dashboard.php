<?php 
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../forms/login.php');
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>
    <p>Welcome to the dashboard</p>
    <p>
        <span><?php echo $_SESSION['user_id'] ?></span>
        <span><?php echo $_SESSION['user_name'] ?></span>
        <span><?php echo $_SESSION['role'] ?></span>

    </p>
    <a href="../scripts/logout.php">Logout</a>
</body>
</html>