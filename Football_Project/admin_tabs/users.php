<?php
// ============================================================
// Admin tab: USERS - DISPLAY ONLY
// Included by admin.php, so $conn, $tab and $user_id (the admin logged in now) already exist.
// The forms are sent to admin_users_action.php (INSERT / UPDATE / DELETE), which comes back with ?msg=...
// Variable names start with "users" because all tabs run inside the same page.
// ============================================================

// ---------- 1) message coming back from admin_users_action.php ----------
$usersMsg = "";
$usersError = false;
if ($tab == "users" && isset($_GET["msg"])) {
    switch ($_GET["msg"]) {
        case "added":
            $usersMsg = "User added";
            break;
        case "updated":
            $usersMsg = "User updated";
            break;
        case "deleted":
            $usersMsg = "User deleted (with his scores, cards and squads)";
            break;
        case "invalid":
            $usersMsg = "Username 3-20 letters/numbers/_, a valid email, password at least 6 characters, a role and a team";
            $usersError = true;
            break;
        case "duplicate":
            $usersMsg = "This username or email is already used";
            $usersError = true;
            break;
        case "self":
            $usersMsg = "You cannot delete your own account or remove your own Admin role";
            $usersError = true;
            break;
        default:
            $usersMsg = "Something went wrong, please try again";
            $usersError = true;
    }
}

// ---------- 2) the teams for the "Favorite team" drop-down (Favorite_Team_ID is NOT NULL) ----------
$usersTeams = $conn->query("SELECT Team_ID, Team_Name FROM Team ORDER BY Team_Name")->fetchAll(PDO::FETCH_ASSOC);

// ---------- 3) edit mode: fill the form with the chosen user (admin.php?tab=users&edit=ID) ----------
$usersForm = ["User_ID" => "", "Username" => "", "Email" => "", "Role" => "Fan", "Favorite_Team_ID" => ""];
$usersAction = "add";
$usersButton = "Add user";

if ($tab == "users" && isset($_GET["edit"])) {
    // the password is NOT read: it is never shown on the page
    $stmt = $conn->prepare("SELECT User_ID, Username, Email, Role, Favorite_Team_ID FROM Users WHERE User_ID = ?");
    $stmt->execute([(int) $_GET["edit"]]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $usersForm = $row;
        $usersAction = "edit";
        $usersButton = "Save changes";
    }
}

// ---------- 4) all users for the table, with the name of their favorite team (JOIN) ----------
$users = $conn->query("SELECT u.User_ID, u.Username, u.Email, u.Role, u.Registration_Date, t.Team_Name
                       FROM Users u JOIN Team t ON u.Favorite_Team_ID = t.Team_ID
                       ORDER BY u.User_ID")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="admin-tab" id="tab-users">
    <h2>Users</h2>

    <?php if ($usersMsg != "") { ?>
        <p class="admin-msg <?php if ($usersError) { echo "admin-msg-error"; } ?>">
            <?php echo $usersMsg; ?>
        </p>
    <?php } ?>

    <!-- Add / Edit form (INSERT or UPDATE). No ID box: User_ID is AUTO_INCREMENT. -->
    <form class="admin-form" name="usersForm" method="post" action="admin_users_action.php"
        onsubmit="return validateUser()">
        <input type="hidden" name="action" value="<?php echo $usersAction; ?>">
        <input type="hidden" name="id" value="<?php echo $usersForm["User_ID"]; ?>">

        <label>Username
            <input type="text" name="username" value="<?php echo htmlspecialchars($usersForm["Username"]); ?>">
        </label>
        <label>Email
            <input type="text" name="email" value="<?php echo htmlspecialchars($usersForm["Email"]); ?>">
        </label>
        <label>
            <?php if ($usersAction == "edit") { echo "New password (empty = keep)"; } else { echo "Password"; } ?>
            <input type="password" name="password">
        </label>
        <label>Role
            <select name="role">
                <option value="Fan" <?php if ($usersForm["Role"] == "Fan") { echo "selected"; } ?>>Fan</option>
                <option value="Admin" <?php if ($usersForm["Role"] == "Admin") { echo "selected"; } ?>>Admin</option>
            </select>
        </label>
        <label>Favorite team
            <select name="favorite_team">
                <option value="">-- choose --</option>
                <?php foreach ($usersTeams as $t) { ?>
                    <option value="<?php echo $t["Team_ID"]; ?>"
                        <?php if ($t["Team_ID"] == $usersForm["Favorite_Team_ID"]) { echo "selected"; } ?>>
                        <?php echo htmlspecialchars($t["Team_Name"]); ?>
                    </option>
                <?php } ?>
            </select>
        </label>

        <button type="submit" class="btn-save"><?php echo $usersButton; ?></button>
        <?php if ($usersAction == "edit") { ?>
            <a href="admin.php?tab=users" class="btn-cancel">Cancel</a>
        <?php } ?>
    </form>

    <!-- All rows (SELECT) + Edit / Delete. Passwords are not shown. -->
    <table class="admin-table">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Favorite team</th>
            <th>Registered</th>
            <th></th>
        </tr>
        <?php foreach ($users as $u) { ?>
            <tr>
                <td><?php echo $u["User_ID"]; ?></td>
                <td><?php echo htmlspecialchars($u["Username"]); ?></td>
                <td><?php echo htmlspecialchars($u["Email"]); ?></td>
                <td><?php echo $u["Role"]; ?></td>
                <td><?php echo htmlspecialchars($u["Team_Name"]); ?></td>
                <td><?php echo $u["Registration_Date"]; ?></td>
                <td class="admin-actions">
                    <a href="admin.php?tab=users&edit=<?php echo $u["User_ID"]; ?>" class="btn-edit">Edit</a>
                    <?php if ($u["User_ID"] != $user_id) { ?>
                        <form method="post" action="admin_users_action.php" class="inline-form">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $u["User_ID"]; ?>">
                            <input type="hidden" name="role" value="<?php echo $u["Role"]; ?>">
                            <button type="submit" class="btn-delete"
                                onclick="return confirm('Delete this user and all his scores, cards and squads?')">Delete</button>
                        </form>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </table>

    <script src="JS/admin_users.js"></script>
</section>
