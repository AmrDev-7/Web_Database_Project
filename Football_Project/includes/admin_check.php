<?php
// First line of the Admin page:  require 'includes/admin_check.php';
// Same as auth.php, but only users with Role = 'Admin' may stay.

require 'includes/auth.php';

if ($role != "Admin") {
    header("Location: home.php");
    exit;
}

// No closing PHP tag on purpose (see config/db.php).
