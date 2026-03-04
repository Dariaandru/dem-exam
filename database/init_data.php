<?php

require_once __DIR__ . '/db.php';

try {
    $db = getDB();

    // $sql = "CREATE TABLE IF NOT EXISTS users (
    //     id INTEGER PRIMARY KEY AUTOINCREMENT,
    //     name TEXT NOT NULL,
    //     login TEXT NOT NULL UNIQUE,
    //     password TEXT NOT NULL,
    //     role TEXT DEFAULT 'user'
    // )";

$sql = "
DROP TABLE users;
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name VARCHAR(100) NOT NULL,
    phone CHAR(11)  NOT NULL,
    email VARCHAR(30)  NOT NULL,
    admin_rules BOOLEAN DEFAULT false,
    login VARCHAR(30)  NOT NULL,
    password VARCHAR(30)  NOT NULL
);

CREATE TABLE statements (
    id INTEGER PRIMARY KEY AUTOINCREMENT,

    id_user INTEGER,

    description VARCHAR(500)  NOT NULL,
    auto_number VARCHAR(15)  NOT NULL,
    status VARCHAR(20) DEFAULT 'новое'
);

";

    $db->exec($sql);

    echo "Database initialized succefully\n";
    echo "Table 'users' created\n";

} catch (PDOException $e) {
    die('error' . $e->getMessage());
}