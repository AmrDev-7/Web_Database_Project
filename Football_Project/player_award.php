<?php
// Player Award tab: display only. The forms send data to admin_player_award_action.php.
// Variable names start with playerAward because admin tabs share the same page.

$playerAwardMsg = "";
$playerAwardError = false;

if ($tab == "player_award" && isset($_GET["msg"])) {
    switch ($_GET["msg"]) {
        case "added":
            $playerAwardMsg = "Player award added";
            break;
        case "updated":
            $playerAwardMsg = "Player award updated";
            break;
        case "deleted":
            $playerAwardMsg = "Player award deleted";
            break;
        case "invalid":
            $playerAwardMsg = "Please enter a valid Award ID, name and type";
            $playerAwardError = true;
            break;
        case "duplicate":
            $playerAwardMsg = "This Award ID or award name already exists";
            $playerAwardError = true;
            break;
        case "used":
            $playerAwardMsg = "This award is used in Wins_Award and cannot be deleted";
            $playerAwardError = true;
            break;
        default:
            $playerAwardMsg = "Something went wrong, please try again";
            $playerAwardError = true;
    }
}

$playerAwardForm = array(
    "Award_ID" => "",
    "Award_Name" => "",
    "Award_Type" => ""
);
$playerAwardAction = "add";
$playerAwardButton = "Add award";

if ($tab == "player_award" && isset($_GET["edit"])) {
    $playerAwardEditId = (int) $_GET["edit"];
    $playerAwardEditStmt = $conn->prepare("SELECT * FROM Player_Award WHERE Award_ID = ?");
    $playerAwardEditStmt->execute([$playerAwardEditId]);
    $playerAwardEditRow = $playerAwardEditStmt->fetch(PDO::FETCH_ASSOC);

    if ($playerAwardEditRow) {
        $playerAwardForm = $playerAwardEditRow;
        $playerAwardAction = "edit";
        $playerAwardButton = "Save changes";
    }
}

$playerAwardRows = $conn->query("SELECT * FROM Player_Award ORDER BY Award_ID")
    ->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="admin-tab" id="tab-player-award">
    <h2>Player Awards</h2>

    <?php if ($playerAwardMsg != "") { ?>
        <p class="admin-msg <?php if ($playerAwardError) { echo "admin-msg-error"; } ?>">
            <?php echo htmlspecialchars($playerAwardMsg); ?>
        </p>
    <?php } ?>

    <form class="admin-form" name="playerAwardForm" method="post"
        action="admin_player_award_action.php" onsubmit="return validatePlayerAward()">
        <input type="hidden" name="action" value="<?php echo $playerAwardAction; ?>">

        <label>Award ID
            <input type="number" name="id" min="1"
                value="<?php echo htmlspecialchars($playerAwardForm["Award_ID"]); ?>"
                <?php if ($playerAwardAction == "edit") { echo "readonly"; } ?> required>
        </label>

        <label>Award Name
            <input type="text" name="name" maxlength="100"
                value="<?php echo htmlspecialchars($playerAwardForm["Award_Name"]); ?>" required>
        </label>

        <label>Award Type
            <select name="type" required>
                <option value="">Select award type</option>
                <option value="Scoring" <?php if ($playerAwardForm["Award_Type"] == "Scoring") { echo "selected"; } ?>>Scoring</option>
                <option value="Overall" <?php if ($playerAwardForm["Award_Type"] == "Overall") { echo "selected"; } ?>>Overall</option>
                <option value="Playmaking" <?php if ($playerAwardForm["Award_Type"] == "Playmaking") { echo "selected"; } ?>>Playmaking</option>
                <option value="Goalkeeping" <?php if ($playerAwardForm["Award_Type"] == "Goalkeeping") { echo "selected"; } ?>>Goalkeeping</option>
                <option value="Young Player" <?php if ($playerAwardForm["Award_Type"] == "Young Player") { echo "selected"; } ?>>Young Player</option>
            </select>
        </label>

        <button type="submit" class="btn-save"><?php echo $playerAwardButton; ?></button>
        <?php if ($playerAwardAction == "edit") { ?>
            <a href="admin.php?tab=player_award" class="btn-cancel">Cancel</a>
        <?php } ?>
    </form>

    <h3>All Player Awards</h3>
    <table class="admin-table">
        <tr>
            <th>Award ID</th>
            <th>Award Name</th>
            <th>Award Type</th>
            <th></th>
        </tr>
        <?php foreach ($playerAwardRows as $playerAwardRow) { ?>
            <tr>
                <td><?php echo $playerAwardRow["Award_ID"]; ?></td>
                <td><?php echo htmlspecialchars($playerAwardRow["Award_Name"]); ?></td>
                <td><?php echo htmlspecialchars($playerAwardRow["Award_Type"]); ?></td>
                <td class="admin-actions">
                    <a href="admin.php?tab=player_award&edit=<?php echo $playerAwardRow["Award_ID"]; ?>" class="btn-edit">Edit</a>
                    <form method="post" action="admin_player_award_action.php" class="inline-form">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $playerAwardRow["Award_ID"]; ?>">
                        <button type="submit" class="btn-delete"
                            onclick="return confirm('Delete award <?php echo $playerAwardRow["Award_ID"]; ?>?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

    <script src="JS/admin_player_award.js"></script>
</section>
