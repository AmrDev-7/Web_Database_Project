<?php
// Logout = delete the 3 login cookies.
// A cookie is deleted by setting it again with an expiry date in the past (lecture 11).
setcookie("user_id", "", time() - 3600, "/");
setcookie("username", "", time() - 3600, "/");
setcookie("role", "", time() - 3600, "/");

header("Location: Login.php");
exit;
