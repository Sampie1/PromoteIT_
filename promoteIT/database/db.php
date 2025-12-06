<?php

$database_file = 'promoteit.sqlite';

try {
    $db = new PDO("sqlite:" . __DIR__ . '/' . $database_file);

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo 'Connection Failed: ' . $e->getMessage();
    exit;
}


