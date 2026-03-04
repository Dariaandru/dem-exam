<?php

define('DB_PATH', __DIR__ . '/app.db');

function getDB() {
    try {
        $db = new PDO('sqlite:'. DB_PATH);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $db;
    } catch (PDOException $e) {
        die('error' . $e->getMessage());
    }
}

?>