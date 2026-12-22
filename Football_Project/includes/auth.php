<?php

if (!isset($_COOKIE["user_id"])) {
    header("Location: Login.php");
    exit;
}

$user_id = (int) $_COOKIE["user_id"];
$username = $_COOKIE["username"];
$role = $_COOKIE["role"];

