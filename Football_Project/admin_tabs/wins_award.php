<?php
// Wins Award tab: display only. Forms send data to admin_wins_award_action.php.
// Variable names start with winsAward because all admin tabs share admin.php.

$winsAwardMsg = "";
$winsAwardError = false;

if ($tab == "wins_award" && isset($_GET["msg"])) {
    switch ($_GET["msg"]) {
        case "added":
            $winsAwardMsg = "Player award win added";
            break;
        case "updated":
            $winsAwardMsg = "Player award win updated";
            break;
        case "deleted":
            $winsAwardMsg = "Player award win deleted";
            break;
        case "invalid":
            $winsAwardMsg = "Please select a player and an award, and enter Times Won as a positive number";
            $winsAwardError = true;
            break;
        case "duplicate":
            $winsAwardMsg = "This player is already recorded for this award";
            $winsAwardError = true;
            break;
        default:
            $winsAwardMsg = "Something went wrong, please try again";
            $winsAwardError = true;
    }
}

$winsAwardForm = array(
    "Player_ID" => "",
    "Award_ID" => "",
    "Times_Won" => "1"
);
$winsAwardAction = "add";
$winsAwardButton = "Add win";
$winsAwardPlayerName = "";
$winsAwardName = "";

// The Wins_Award primary key has two columns, so both IDs identify an edit row.
if ($tab == "wins_award" && isset($_GET["edit_player"]) && isset($_GET["edit_award"])) {
    $winsAwardEditPlayerId = (int) $_GET["edit_player"];
    $winsAwardEditAwardId = (int) $_GET["edit_award"];

    if ($winsAwardEditPlayerId > 0 && $winsAwardEditAwardId > 0) {
        $winsAwardEditStmt = $conn->prepare(
            "SELECT Wins_Award.Player_ID, Wins_Award.Award_ID, Wins_Award.Times_Won,
                    Player.First_Name, Player.Last_Name, Player_Award.Award_Name
             FROM Wins_Award
             INNER JOIN Player ON Wins_Award.Player_ID = Player.Player_ID
             INNER JOIN Player_Award ON Wins_Award.Award_ID = Player_Award.Award_ID
             WHERE Wins_Award.Player_ID = ? AND Wins_Award.Award_ID = ?"
        );
        $winsAwardEditStmt->execute([$winsAwardEditPlayerId, $winsAwardEditAwardId]);
        $winsAwardEditRow = $winsAwardEditStmt->fetch(PDO::FETCH_ASSOC);

        if ($winsAwardEditRow) {
            $winsAwardForm = $winsAwardEditRow;
            $winsAwardAction = "edit";
            $winsAwardButton = "Save changes";
            $winsAwardPlayerName = $winsAwardEditRow["First_Name"] . " " . $winsAwardEditRow["Last_Name"];
            $winsAwardName = $winsAwardEditRow["Award_Name"];
        }
    }
}

$winsAwardPlayers = $conn->query(
    "SELECT Player_ID, First_Name, Last_Name FROM Player ORDER BY Last_Name, First_Name"
)->fetchAll(PDO::FETCH_ASSOC);

$winsAwardAwards = $conn->query(
    "SELECT Award_ID, Award_Name FROM Player_Award ORDER BY Award_Name"
)->fetchAll(PDO::FETCH_ASSOC);

$winsAwardRows = $conn->query(
    "SELECT Wins_Award.Player_ID, Wins_Award.Award_ID, Wins_Award.Times_Won,
            Player.First_Name, Player.Last_Name,
            Player_Award.Award_Name, Player_Award.Award_Type
     FROM Wins_Award
     INNER JOIN Player ON Wins_Award.Player_ID = Player.Player_ID
     INNER JOIN Player_Award ON Wins_Award.Award_ID = Player_Award.Award_ID
     ORDER BY Player.Last_Name, Player.First_Name, Player_Award.Award_Name"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="admin-tab" id="tab-wins-award">
    <h2>Wins Award</h2>

    <?php if ($winsAwardMsg != "") { ?>
        <p class="admin-msg <?php if ($winsAwardError) { echo "admin-msg-error"; } ?>">
            <?php echo htmlspecialchars($winsAwardMsg); ?>
        </p>
    <?php } ?>

    <form class="admin-form" name="winsAwardForm" method="post"
        action="admin_wins_award_action.php" onsubmit="return validateWinsAward()">
        <input type="hidden" name="action" value="<?php echo $winsAwardAction; ?>">

        <?php if ($winsAwardAction == "edit") { ?>
            <input type="hidden" name="player_id" value="<?php echo $winsAwardForm["Player_ID"]; ?>">
            <input type="hidden" name="award_id" value="<?php echo $winsAwardForm["Award_ID"]; ?>">

            <label>Player
                <input type="text" value="<?php echo htmlspecialchars($winsAwardPlayerName); ?>" readonly>
            </label>

            <label>Award
                <input type="text" value="<?php echo htmlspecialchars($winsAwardName); ?>" readonly>
            </label>
        <?php } else { ?>
            <label>Player
                <select name="player_id" required>
                    <option value="">Select player</option>
                    <?php foreach ($winsAwardPlayers as $winsAwardPlayer) { ?>
                        <option value="<?php echo $winsAwardPlayer["Player_ID"]; ?>">
                            <?php echo htmlspecialchars($winsAwardPlayer["First_Name"] . " " . $winsAwardPlayer["Last_Name"]); ?>
                        </option>
                    <?php } ?>
                </select>
            </label>

            <label>Award
                <select name="award_id" required>
                    <option value="">Select award</option>
                    <?php foreach ($winsAwardAwards as $winsAwardAward) { ?>
                        <option value="<?php echo $winsAwardAward["Award_ID"]; ?>">
                            <?php echo htmlspecialchars($winsAwardAward["Award_Name"]); ?>
                        </option>
                    <?php } ?>
                </select>
            </label>
        <?php } ?>

        <label>Times Won
            <input type="number" name="times_won" min="1" step="1"
                value="<?php echo htmlspecialchars($winsAwardForm["Times_Won"]); ?>" required>
        </label>

        <button type="submit" class="btn-save"><?php echo $winsAwardButton; ?></button>
        <?php if ($winsAwardAction == "edit") { ?>
            <a href="admin.php?tab=wins_award" class="btn-cancel">Cancel</a>
        <?php } ?>
    </form>

    <h3>Recorded Player Award Wins</h3>
    <table class="admin-table">
        <tr>
            <th>Player ID</th>
            <th>Player</th>
            <th>Award</th>
            <th>Award Type</th>
            <th>Times Won</th>
            <th></th>
        </tr>
        <?php if (count($winsAwardRows) == 0) { ?>
            <tr>
                <td colspan="6">No player award wins recorded yet</td>
            </tr>
        <?php } ?>
        <?php foreach ($winsAwardRows as $winsAwardRow) { ?>
            <tr>
                <td><?php echo $winsAwardRow["Player_ID"]; ?></td>
                <td><?php echo htmlspecialchars($winsAwardRow["First_Name"] . " " . $winsAwardRow["Last_Name"]); ?></td>
                <td><?php echo htmlspecialchars($winsAwardRow["Award_Name"]); ?></td>
                <td><?php echo htmlspecialchars($winsAwardRow["Award_Type"]); ?></td>
                <td><?php echo $winsAwardRow["Times_Won"]; ?></td>
                <td class="admin-actions">
                    <a href="admin.php?tab=wins_award&edit_player=<?php echo $winsAwardRow["Player_ID"]; ?>&edit_award=<?php echo $winsAwardRow["Award_ID"]; ?>" class="btn-edit">Edit</a>
                    <form method="post" action="admin_wins_award_action.php" class="inline-form">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="player_id" value="<?php echo $winsAwardRow["Player_ID"]; ?>">
                        <input type="hidden" name="award_id" value="<?php echo $winsAwardRow["Award_ID"]; ?>">
                        <button type="submit" class="btn-delete"
                            onclick="return confirm('Delete this player award win?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

    <script src="JS/admin_wins_award.js"></script>
</section>
