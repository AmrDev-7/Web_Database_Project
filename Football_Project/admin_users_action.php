<?php
// ============================================================
// Admin action: USERS
// Receives the forms of admin_tabs/users.php (action="admin_users_action.php", method="post"),
// does INSERT / UPDATE / DELETE on the Users table, then goes back to the Admin page with a message code:
//     admin.php?tab=users&msg=added | updated | deleted | invalid | duplicate | self | error
// Same pattern as admin_stadium_action.php. Same rules as register_action.php.
// ============================================================
require 'includes/admin_check.php';   // only admins; also gives $user_id = the admin who is logged in now
require 'config/db.php';

$back = "admin.php?tab=users&msg=";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin.php?tab=users");
    exit;
}

$action = $_POST["action"];
$id = (int) $_POST["id"];

// The admin must not delete his own account or remove his own Admin role,
// otherwise he locks himself out of the Admin page.
if ($id == $user_id && ($action == "delete" || $_POST["role"] != "Admin")) {
    header("Location: " . $back . "self");
    exit;
}

try {
    // ---------- DELETE ----------
    // his scores, cards and squads are deleted with him (ON DELETE CASCADE in the web tables)
    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM Users WHERE User_ID = ?");
        $stmt->execute([$id]);
        header("Location: " . $back . "deleted");
        exit;
    }

    // ---------- read and check the form (add / edit) ----------
    $username = test_input($_POST["username"]);
    $email = test_input($_POST["email"]);
    $password = $_POST["password"];
    $role = $_POST["role"];
    $teamId = (int) $_POST["favorite_team"];

    // the same rules as the Register page
    $ok = true;
    if (!preg_match("/^[A-Za-z0-9_]{3,20}$/", $username)) {
        $ok = false;
    }
    if (!preg_match("/^[^\s@]+@[^\s@]+\.[^\s@]+$/", $email)) {
        $ok = false;
    }
    if ($role != "Admin" && $role != "Fan") {
        $ok = false;
    }
    if ($teamId <= 0) {
        $ok = false;
    }
    // a new user needs a password; when editing, an empty password means "keep the old one"
    if ($action == "add" && strlen($password) < 6) {
        $ok = false;
    }
    if ($action == "edit" && $password != "" && strlen($password) < 6) {
        $ok = false;
    }
    if ($ok == false) {
        header("Location: " . $back . "invalid");
        exit;
    }

    // ---------- INSERT ----------
    // User_ID is AUTO_INCREMENT and Registration_Date has a DEFAULT, so we do not send them
    if ($action == "add") {
        $stmt = $conn->prepare("INSERT INTO Users (Username, Email, Password, Role, Favorite_Team_ID) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password, $role, $teamId]);
        header("Location: " . $back . "added");
        exit;
    }

    // ---------- UPDATE ----------
    if ($password == "") {
        // password box left empty -> change everything except the password
        $stmt = $conn->prepare("UPDATE Users SET Username = ?, Email = ?, Role = ?, Favorite_Team_ID = ? WHERE User_ID = ?");
        $stmt->execute([$username, $email, $role, $teamId, $id]);
    } else {
        $stmt = $conn->prepare("UPDATE Users SET Username = ?, Email = ?, Password = ?, Role = ?, Favorite_Team_ID = ? WHERE User_ID = ?");
        $stmt->execute([$username, $email, $password, $role, $teamId, $id]);
    }
    header("Location: " . $back . "updated");
    exit;
} catch (PDOException $e) {
    // 1062 = the username or the email is already used by another user (both UNIQUE)
    if (strpos($e->getMessage(), "1062") !== false) {
        header("Location: " . $back . "duplicate");
    } else {
        header("Location: " . $back . "error");
    }
    exit;
}
