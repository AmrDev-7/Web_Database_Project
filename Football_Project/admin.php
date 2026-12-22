<?php
require 'includes/admin_check.php';
require 'config/db.php';

// name of each tab file => text on its button
$adminTabs = array(
    "stadium" => "Stadiums",
    "team" => "Teams",
    "users" => "Users",
    "player" => "Players",
    "player_award" => "Player Awards",
    "played_for" => "Played For",
    "wins_award" => "Award Winners",
    "manager" => "Managers",
    "managed" => "Managed Teams",
    "trophy" => "Trophies",
    "wins_trophy" => "Trophy Winners"
);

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
    <title>Admin Panel | Football Zone</title>
    <script src="JS/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/admin.css">
</head>

<body>
    <?php include 'includes/navbar.php'; ?>

    <main class="admin-page">
        <h1>Admin Panel</h1>

        <div class="admin-tabs">
            <?php foreach ($adminTabs as $adminName => $adminTitle) { ?>
                <button type="button" class="tab-btn" id="btn-<?php echo $adminName; ?>">
                    <?php echo $adminTitle; ?>
                </button>
            <?php } ?>
        </div>

        <?php foreach ($adminTabs as $adminName => $adminTitle) { ?>
            <div class="admin-panel" id="panel-<?php echo $adminName; ?>">
                <?php include 'admin_tabs/' . $adminName . '.php'; ?>
            </div>
        <?php } ?>
    </main>

    <script>const currentTab = <?php echo json_encode($tab); ?>;</script>
    <script src="JS/admin.js"></script>
</body>

</html>