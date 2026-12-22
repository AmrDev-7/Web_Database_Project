<?php
// Player tab: display only. The forms send data to admin_player_action.php.
// Variable names start with player because admin tabs share the same page.

$playerMsg = "";
$playerError = false;

if ($tab == "player" && isset($_GET["msg"])) {
    switch ($_GET["msg"]) {
        case "added":
            $playerMsg = "Player added";
            break;
        case "updated":
            $playerMsg = "Player updated";
            break;
        case "deleted":
            $playerMsg = "Player deleted";
            break;
        case "invalid":
            $playerMsg = "Please check the player fields and enter valid values";
            $playerError = true;
            break;
        case "duplicate":
            $playerMsg = "This Player ID already exists";
            $playerError = true;
            break;
        case "used":
            $playerMsg = "This player is used in another table and cannot be deleted";
            $playerError = true;
            break;
        default:
            $playerMsg = "Something went wrong, please try again";
            $playerError = true;
    }
}

$playerForm = array(
    "Player_ID" => "",
    "First_Name" => "",
    "Last_Name" => "",
    "Nationality" => "",
    "Position" => "",
    "Birth_Date" => "",
    "Market_Value" => "",
    "Total_Matches_Played" => "0",
    "Total_Career_Goals" => "0",
    "Total_Career_Assists" => "0",
    "Image_URL" => "",
    "Current_Team_ID" => "",
    "Overall_Rating" => "",
    "Detailed_Position" => ""
);

$playerAction = "add";
$playerButton = "Add player";

if ($tab == "player" && isset($_GET["edit"])) {
    $playerEditId = (int) $_GET["edit"];
    $playerEditStmt = $conn->prepare("SELECT * FROM Player WHERE Player_ID = ?");
    $playerEditStmt->execute([$playerEditId]);
    $playerEditRow = $playerEditStmt->fetch(PDO::FETCH_ASSOC);

    if ($playerEditRow) {
        $playerForm = $playerEditRow;
        $playerAction = "edit";
        $playerButton = "Save changes";
    }
}

$playerTeams = $conn->query("SELECT Team_ID, Team_Name FROM Team ORDER BY Team_Name")
    ->fetchAll(PDO::FETCH_ASSOC);

$playerRows = $conn->query(
    "SELECT Player.*, Team.Team_Name
     FROM Player
     LEFT JOIN Team ON Player.Current_Team_ID = Team.Team_ID
     ORDER BY Player.Player_ID"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="admin-tab" id="tab-player">
    <h2>Players</h2>

    <?php if ($playerMsg != "") { ?>
        <p class="admin-msg <?php if ($playerError) { echo "admin-msg-error"; } ?>">
            <?php echo htmlspecialchars($playerMsg); ?>
        </p>
    <?php } ?>

    <form class="admin-form" name="playerForm" method="post" action="admin_player_action.php"
        onsubmit="return validatePlayer()">
        <input type="hidden" name="action" value="<?php echo $playerAction; ?>">

        <label>Player ID
            <input type="number" name="id" min="1"
                value="<?php echo htmlspecialchars($playerForm["Player_ID"]); ?>"
                <?php if ($playerAction == "edit") { echo "readonly"; } ?> required>
        </label>

        <label>First Name
            <input type="text" name="first_name" maxlength="50"
                value="<?php echo htmlspecialchars($playerForm["First_Name"]); ?>" required>
        </label>

        <label>Last Name
            <input type="text" name="last_name" maxlength="50"
                value="<?php echo htmlspecialchars($playerForm["Last_Name"]); ?>" required>
        </label>

        <label>Nationality
            <input type="text" name="nationality" maxlength="50"
                value="<?php echo htmlspecialchars($playerForm["Nationality"]); ?>" required>
        </label>

        <label>Position
            <select name="position" required>
                <option value="">Select position</option>
                <option value="Goalkeeper" <?php if ($playerForm["Position"] == "Goalkeeper") { echo "selected"; } ?>>Goalkeeper</option>
                <option value="Defender" <?php if ($playerForm["Position"] == "Defender") { echo "selected"; } ?>>Defender</option>
                <option value="Midfielder" <?php if ($playerForm["Position"] == "Midfielder") { echo "selected"; } ?>>Midfielder</option>
                <option value="Forward" <?php if ($playerForm["Position"] == "Forward") { echo "selected"; } ?>>Forward</option>
            </select>
        </label>

        <label>Detailed Position
            <select name="detailed_position" required>
                <option value="">Select detailed position</option>
                <?php
                $playerPositions = array("GK", "LB", "CB", "RB", "CM", "CAM", "LW", "ST", "RW");
                foreach ($playerPositions as $playerPosition) {
                ?>
                    <option value="<?php echo $playerPosition; ?>"
                        <?php if ($playerForm["Detailed_Position"] == $playerPosition) { echo "selected"; } ?>>
                        <?php echo $playerPosition; ?>
                    </option>
                <?php } ?>
            </select>
        </label>

        <label>Birth Date
            <input type="date" name="birth_date"
                value="<?php echo htmlspecialchars($playerForm["Birth_Date"]); ?>" required>
        </label>

        <label>Market Value (million EUR, optional)
            <input type="number" name="market_value" min="0" max="9999.99" step="0.01"
                value="<?php if (isset($playerForm["Market_Value"])) { echo htmlspecialchars($playerForm["Market_Value"]); } ?>">
        </label>

        <label>Total Matches Played
            <input type="number" name="matches" min="0" step="1"
                value="<?php echo htmlspecialchars($playerForm["Total_Matches_Played"]); ?>" required>
        </label>

        <label>Total Career Goals
            <input type="number" name="goals" min="0" step="1"
                value="<?php echo htmlspecialchars($playerForm["Total_Career_Goals"]); ?>" required>
        </label>

        <label>Total Career Assists
            <input type="number" name="assists" min="0" step="1"
                value="<?php echo htmlspecialchars($playerForm["Total_Career_Assists"]); ?>" required>
        </label>

        <label>Overall Rating (1-99)
            <input type="number" name="overall_rating" min="1" max="99" step="1"
                value="<?php if (isset($playerForm["Overall_Rating"])) { echo htmlspecialchars($playerForm["Overall_Rating"]); } ?>" required>
        </label>

        <label>Current Team (optional)
            <select name="team_id">
                <option value="">No current team / retired</option>
                <?php foreach ($playerTeams as $playerTeam) { ?>
                    <option value="<?php echo $playerTeam["Team_ID"]; ?>"
                        <?php if ($playerForm["Current_Team_ID"] == $playerTeam["Team_ID"]) { echo "selected"; } ?>>
                        <?php echo htmlspecialchars($playerTeam["Team_Name"]); ?>
                    </option>
                <?php } ?>
            </select>
        </label>

        <label>Image URL (optional)
            <input type="text" name="image_url" maxlength="300"
                value="<?php if (isset($playerForm["Image_URL"])) { echo htmlspecialchars($playerForm["Image_URL"]); } ?>">
        </label>

        <button type="submit" class="btn-save"><?php echo $playerButton; ?></button>
        <?php if ($playerAction == "edit") { ?>
            <a href="admin.php?tab=player" class="btn-cancel">Cancel</a>
        <?php } ?>
    </form>

    <h3>All Players</h3>
    <table class="admin-table">
        <tr>
            <th>ID</th>
            <th>Player</th>
            <th>Nationality</th>
            <th>Position</th>
            <th>Detailed</th>
            <th>Birth Date</th>
            <th>Rating</th>
            <th>Current Team</th>
            <th>Market Value</th>
            <th>Matches</th>
            <th>Goals</th>
            <th>Assists</th>
            <th>Image URL</th>
            <th></th>
        </tr>
        <?php foreach ($playerRows as $playerRow) { ?>
            <tr>
                <td><?php echo $playerRow["Player_ID"]; ?></td>
                <td><?php echo htmlspecialchars($playerRow["First_Name"] . " " . $playerRow["Last_Name"]); ?></td>
                <td><?php echo htmlspecialchars($playerRow["Nationality"]); ?></td>
                <td><?php echo htmlspecialchars($playerRow["Position"]); ?></td>
                <td><?php if (isset($playerRow["Detailed_Position"])) { echo htmlspecialchars($playerRow["Detailed_Position"]); } ?></td>
                <td><?php echo htmlspecialchars($playerRow["Birth_Date"]); ?></td>
                <td><?php if (isset($playerRow["Overall_Rating"])) { echo htmlspecialchars($playerRow["Overall_Rating"]); } ?></td>
                <td><?php if (isset($playerRow["Team_Name"])) { echo htmlspecialchars($playerRow["Team_Name"]); } ?></td>
                <td><?php if ($playerRow["Market_Value"] !== null) { echo htmlspecialchars($playerRow["Market_Value"]); } ?></td>
                <td><?php echo $playerRow["Total_Matches_Played"]; ?></td>
                <td><?php echo $playerRow["Total_Career_Goals"]; ?></td>
                <td><?php echo $playerRow["Total_Career_Assists"]; ?></td>
                <td><?php if (isset($playerRow["Image_URL"])) { echo htmlspecialchars($playerRow["Image_URL"]); } ?></td>
                <td class="admin-actions">
                    <a href="admin.php?tab=player&edit=<?php echo $playerRow["Player_ID"]; ?>" class="btn-edit">Edit</a>
                    <form method="post" action="admin_player_action.php" class="inline-form">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $playerRow["Player_ID"]; ?>">
                        <button type="submit" class="btn-delete"
                            onclick="return confirm('Delete player <?php echo $playerRow["Player_ID"]; ?>?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

    <script src="JS/admin_player.js"></script>
</section>
