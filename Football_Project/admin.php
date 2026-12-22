<?php
// Admin page: only users with Role = 'Admin' can open it.
// Every member adds his tab file from admin_tabs/ below (one include per tab).
// A tab file only SHOWS data; its forms go to admin_<table>_action.php in this folder.
require 'includes/admin_check.php';
require 'config/db.php';

// which tab to show (stays the same after a form is sent)
$tab = "stadium";
if (isset($_GET["tab"])) {
    $tab = $_GET["tab"];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <script src="JS/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/admin.css">
</head>

<body>
    <?php include 'includes/navbar.php'; ?>

    <main class="admin-page">
        <h1>Admin Panel</h1>

        <!-- Tab buttons (Omar will turn these into jQuery tabs; add a button for your tab) -->
        <div class="admin-tabs">
            <a href="admin.php?tab=stadium" class="tab-btn">Stadiums</a>
            <a href="admin.php?tab=team" class="tab-btn">Teams</a>
            <a href="admin.php?tab=users" class="tab-btn">Users</a>
            <a href="admin.php?tab=player" class="tab-btn">Players</a>
            <a href="admin.php?tab=player_award" class="tab-btn">Player Awards</a>
            <a href="admin.php?tab=played_for" class="tab-btn">Played For</a>
            <a href="admin.php?tab=wins_award" class="tab-btn">Award Winners</a>
        </div>

        <?php
        // show only the tab that was chosen (the buttons above send ?tab=...)
        if ($tab == "wins_award") {
            include 'admin_tabs/wins_award.php';
        } elseif ($tab == "played_for") {
            include 'admin_tabs/played_for.php';
        } elseif ($tab == "users") {
            include 'admin_tabs/users.php';
        } elseif ($tab == "team") {
            include 'admin_tabs/team.php';
        } elseif ($tab == "player") {
            include 'admin_tabs/player.php';
        } elseif ($tab == "player_award") {
            include 'admin_tabs/player_award.php';
        } else {
            include 'admin_tabs/stadium.php';
        }
        ?>
    </main>

    <script src="JS/admin.js"></script>
</body>

</html>
