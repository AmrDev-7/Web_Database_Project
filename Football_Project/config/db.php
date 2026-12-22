<?php

$servername = "localhost";
$port = "3306";
$username = "root";
$password = "";
$dbname = "epl_db";

try {
    $conn = new PDO("mysql:host=$servername;port=$port;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}

function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

