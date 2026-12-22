<?php

require 'includes/auth.php';

if ($role != "Admin") {
    header("Location: home.php");
    exit;
}

