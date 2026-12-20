<?php
// Connection to the MySQL database epl_db (phpMyAdmin on WAMP) using PDO - lecture 12.
// Every page that needs the database writes: require 'config/db.php';  and then uses $conn.

$servername = "localhost";
$port = "3306";      // if the connection fails, check the MySQL port in phpMyAdmin (3306 or 3308) and change it here (do not push that change)
$username = "root";
$password = "";
$dbname = "epl_db";

try {
    $conn = new PDO("mysql:host=$servername;port=$port;dbname=$dbname;charset=utf8", $username, $password);
    // show SQL errors as exceptions so we can catch them with try/catch
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}

// Shared form helper (lecture 10). It is defined ONLY here - do not write it again in your page,
// PHP stops with "Cannot redeclare test_input()" if it is defined twice.
// We clean the text BEFORE saving it (trim + stripslashes) and we use htmlspecialchars()
// when we ECHO it to the page. If htmlspecialchars() ran before saving, a name like
// St James' Park would be saved in the database as St James&#039; Park.
function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

// No closing PHP tag on purpose: an empty line after it would be sent to the browser
// and then setcookie() / header() fail with "headers already sent".
