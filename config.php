<?php

$host = "127.0.0.1";
$port = "3307";
$dbname = "floradesk";
$user = "root";
$password = "root";


$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

$pdo = new PDO($dsn, $user, $password);