<?php

global $pdo;

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_php";


try {
    $options = array(pdo::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ);
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password, $options);
    return $pdo;


} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit;
}