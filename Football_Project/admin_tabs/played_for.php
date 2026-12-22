<?php
// ============================================================
// Admin tab: PLAYED FOR - DISPLAY ONLY  (Kareem)
// Included by admin.php, so $conn and $tab already exist.
// The forms go to admin_played_for_action.php, which comes back with ?msg=...
// PRIMARY KEY = (Player_ID, Team_ID, Start_Date): Edit and Delete send all 3.
// Variable names start with "playedFor" because all tabs run inside the same page.
// ============================================================

// ---------- 1) messages ----------
$playedForMsg = "";
$playedForError = false;
if ($tab == "played_for" && isset($_GET["msg"])) {
    switch ($_GET["msg"]) {
        case "added":
            $playedForMsg = "Record added";
            break;
        case "updated":
            $playedForMsg = "Record updated";
            break;
        case "deleted":
            $playedForMsg = "Record deleted";
            break;
        case "invalid":
            $playedForMsg = "Please choose a player, a team, a start date, and numbers that are 0 or more";
            $playedForError = true;
            break;
        case "dates":
            $playedForMsg = "End date must be after the start date (or empty if he is still at the club)";
            $playedForError = true;
            break;
        case "duplicate":
            $playedForMsg = "This player already has a record for this team with this start date";
            $playedForError = true;
            break;
        default:
            $playedForMsg = "Something went wrong";
            $playedForError = true;
    }
}

// ---------- 2) empty form (add mode) ----------
$playedForForm = [
    "Player_ID" => "", "Team_ID" => "", "Start_Date" => "", "End_Date" => "",
    "Matches_Played_With_Team" => 0, "Goals_With_Team" => 0, "Assists_With_Team" => 0
];
$playedForAction = "add";
$playedForButton = "Add record";

// ---------- 3) edit mode: the 3 key values come in the link ----------
if ($tab == "played_for" && isset($_GET["edit"])) {
    $stmt = $conn->prepare("SELECT * FROM Played_For WHERE Player_ID = ? AND Team_ID = ? AND Start_Date = ?");
    $stmt->execute([(int) $_GET["player_id"], (int) $_GET["team_id"], $_GET["start_date"]]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $playedForForm = $row;
        $playedForAction = "edit";
        $playedForButton = "Save changes";
    }
}

// ---------- 4) names for the drop-downs ----------
$playedForPlayers = $conn->query("SELECT Player_ID, CONCAT(First_Name, ' ', Last_Name) AS Player_Name
                                  FROM Player ORDER BY Last_Name")->fetchAll(PDO::FETCH_ASSOC);
$playedForTeams = $conn->query("SELECT Team_ID, Team_Name FROM Team ORDER BY Team_Name")->fetchAll(PDO::FETCH_ASSOC);

// ---------- 5) all records with the player and team names (JOIN) ----------
$playedForRows = $conn->query("SELECT pf.*, CONCAT(p.First_Name, ' ', p.Last_Name) AS Player_Name, t.Team_Name
                               FROM Played_For pf
                               JOIN Player p ON pf.Player_ID = p.Player_ID
                               JOIN Team t ON pf.Team_ID = t.Team_ID
                               ORDER BY p.Last_Name, pf.Start_Date")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="admin-tab" id="tab-played-for">
    <h2>Played For (player career)</h2>

    <?php if ($playedForMsg != "") { ?>
        <p class="admin-msg <?php if ($playedForError) { echo "admin-msg-error"; } ?>">
            <?php echo $playedForMsg; ?>
        </p>
    <?php } ?>

    <!-- Add / Edit form -->
    <form class="admin-form" name="playedForForm" method="post" action="admin_played_for_action.php"
        onsubmit="return validatePlayedFor()">
        <input type="hidden" name="action" value="<?php echo $playedForAction; ?>">

        <?php if ($playedForAction == "edit") { ?>
            <!-- edit: the 3 key columns cannot change (they find the row), so they are sent hidden and only shown -->
            <input type="hidden" name="player_id" value="<?php echo $playedForForm["Player_ID"]; ?>">
            <input type="hidden" name="team_id" value="<?php echo $playedForForm["Team_ID"]; ?>">
            <input type="hidden" name="start_date" value="<?php echo $playedForForm["Start_Date"]; ?>">
            <p class="admin-key">
                Editing: player <?php echo $playedForForm["Player_ID"]; ?>,
                team <?php echo $playedForForm["Team_ID"]; ?>,
                from <?php echo $playedForForm["Start_Date"]; ?>
            </p>
        <?php } else { ?>
            <label>Player
                <select name="player_id">
                    <option value="">-- choose --</option>
                    <?php foreach ($playedForPlayers as $p) { ?>
                        <option value="<?php echo $p["Player_ID"]; ?>"><?php echo htmlspecialchars($p["Player_Name"]); ?></option>
                    <?php } ?>
                </select>
            </label>
            <label>Team
                <select name="team_id">
                    <option value="">-- choose --</option>
                    <?php foreach ($playedForTeams as $t) { ?>
                        <option value="<?php echo $t["Team_ID"]; ?>"><?php echo htmlspecialchars($t["Team_Name"]); ?></option>
                    <?php } ?>
                </select>
            </label>
            <label>Start Date
                <input type="date" name="start_date">
            </label>
        <?php } ?>

        <label>End Date (empty = still there)
            <input type="date" name="end_date" value="<?php echo $playedForForm["End_Date"]; ?>">
        </label>
        <label>Matches
            <input type="number" name="matches_played_with_team" min="0"
                value="<?php echo $playedForForm["Matches_Played_With_Team"]; ?>">
        </label>
        <label>Goals
            <input type="number" name="goals_with_team" min="0" value="<?php echo $playedForForm["Goals_With_Team"]; ?>">
        </label>
        <label>Assists
            <input type="number" name="assists_with_team" min="0" value="<?php echo $playedForForm["Assists_With_Team"]; ?>">
        </label>

        <button type="submit" class="btn-save"><?php echo $playedForButton; ?></button>
        <?php if ($playedForAction == "edit") { ?>
            <a href="admin.php?tab=played_for" class="btn-cancel">Cancel</a>
        <?php } ?>
    </form>

    <!-- All records -->
    <table class="admin-table">
        <tr>
            <th>Player</th>
            <th>Team</th>
            <th>Start</th>
            <th>End</th>
            <th>Matches</th>
            <th>Goals</th>
            <th>Assists</th>
            <th></th>
        </tr>
        <?php foreach ($playedForRows as $r) { ?>
            <tr>
                <td><?php echo htmlspecialchars($r["Player_Name"]); ?></td>
                <td><?php echo htmlspecialchars($r["Team_Name"]); ?></td>
                <td><?php echo $r["Start_Date"]; ?></td>
                <td><?php echo $r["End_Date"]; ?></td>
                <td><?php echo $r["Matches_Played_With_Team"]; ?></td>
                <td><?php echo $r["Goals_With_Team"]; ?></td>
                <td><?php echo $r["Assists_With_Team"]; ?></td>
                <td class="admin-actions">
                    <a class="btn-edit"
                        href="admin.php?tab=played_for&edit=1&player_id=<?php echo $r["Player_ID"]; ?>&team_id=<?php echo $r["Team_ID"]; ?>&start_date=<?php echo $r["Start_Date"]; ?>">Edit</a>
                    <form method="post" action="admin_played_for_action.php" class="inline-form">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="player_id" value="<?php echo $r["Player_ID"]; ?>">
                        <input type="hidden" name="team_id" value="<?php echo $r["Team_ID"]; ?>">
                        <input type="hidden" name="start_date" value="<?php echo $r["Start_Date"]; ?>">
                        <button type="submit" class="btn-delete" onclick="return confirm('Delete this record?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

    <script src="JS/admin_played_for.js"></script>
</section>
