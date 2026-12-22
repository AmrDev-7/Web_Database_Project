<?php
// ============================================================
// Admin tab: WINS_TROPHY (which club won which trophy) - DISPLAY ONLY  (Martinous)
// Included by admin.php, so $conn and $tab already exist.
// PRIMARY KEY = (Team_ID, Trophy_ID): Edit and Delete send both.
// The years of each win are in Wins_Trophy_Years (ON DELETE CASCADE).
// ============================================================

// ---------- 1) messages ----------
$winsTrophyMsg = "";
$winsTrophyError = false;
if ($tab == "wins_trophy" && isset($_GET["msg"])) {
    switch ($_GET["msg"]) {
        case "added":
            $winsTrophyMsg = "Trophy win added";
            break;
        case "updated":
            $winsTrophyMsg = "Trophy win updated";
            break;
        case "deleted":
            $winsTrophyMsg = "Trophy win deleted (with its years)";
            break;
        case "invalid":
            $winsTrophyMsg = "Please choose a club and a trophy, and enter titles as 1 or more";
            $winsTrophyError = true;
            break;
        case "duplicate":
            $winsTrophyMsg = "This club already has a record for this trophy (edit it instead)";
            $winsTrophyError = true;
            break;
        default:
            $winsTrophyMsg = "Something went wrong, please try again";
            $winsTrophyError = true;
    }
}

// ---------- 2) empty form (add mode) ----------
$winsTrophyForm = array("Team_ID" => "", "Trophy_ID" => "", "Number_Of_Titles" => 1, "Team_Name" => "", "Trophy_Name" => "");
$winsTrophyAction = "add";
$winsTrophyButton = "Add win";

// ---------- 3) edit mode: both key values come in the link ----------
if ($tab == "wins_trophy" && isset($_GET["edit_team"]) && isset($_GET["edit_trophy"])) {
    $winsTrophyStmt = $conn->prepare("SELECT w.*, t.Team_Name, tr.Trophy_Name
                                      FROM Wins_Trophy w
                                      JOIN Team t ON w.Team_ID = t.Team_ID
                                      JOIN Trophy tr ON w.Trophy_ID = tr.Trophy_ID
                                      WHERE w.Team_ID = ? AND w.Trophy_ID = ?");
    $winsTrophyStmt->execute([(int) $_GET["edit_team"], (int) $_GET["edit_trophy"]]);
    $winsTrophyRow = $winsTrophyStmt->fetch(PDO::FETCH_ASSOC);
    if ($winsTrophyRow) {
        $winsTrophyForm = $winsTrophyRow;
        $winsTrophyAction = "edit";
        $winsTrophyButton = "Save changes";
    }
}

// ---------- 4) names for the drop-downs ----------
$winsTrophyTeams = $conn->query("SELECT Team_ID, Team_Name FROM Team ORDER BY Team_Name")->fetchAll(PDO::FETCH_ASSOC);
$winsTrophyTrophies = $conn->query("SELECT Trophy_ID, Trophy_Name FROM Trophy ORDER BY Trophy_Name")->fetchAll(PDO::FETCH_ASSOC);

// ---------- 5) all wins with names (JOIN) + how many years are recorded (subquery) ----------
$winsTrophyRows = $conn->query("SELECT w.Team_ID, w.Trophy_ID, w.Number_Of_Titles, t.Team_Name, tr.Trophy_Name,
                                       (SELECT COUNT(*) FROM Wins_Trophy_Years y
                                        WHERE y.Team_ID = w.Team_ID AND y.Trophy_ID = w.Trophy_ID) AS Years_Recorded
                                FROM Wins_Trophy w
                                JOIN Team t ON w.Team_ID = t.Team_ID
                                JOIN Trophy tr ON w.Trophy_ID = tr.Trophy_ID
                                ORDER BY t.Team_Name, tr.Trophy_Name")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="admin-tab" id="tab-wins-trophy">
    <h2>Trophy Winners</h2>

    <?php if ($winsTrophyMsg != "") { ?>
        <p class="admin-msg <?php if ($winsTrophyError) { echo "admin-msg-error"; } ?>"><?php echo $winsTrophyMsg; ?></p>
    <?php } ?>

    <form class="admin-form" name="winsTrophyForm" method="post" action="admin_wins_trophy_action.php"
        onsubmit="return validateWinsTrophy()">
        <input type="hidden" name="action" value="<?php echo $winsTrophyAction; ?>">

        <?php if ($winsTrophyAction == "edit") { ?>
            <!-- edit: club and trophy are the PRIMARY KEY, so they are sent hidden and only shown -->
            <input type="hidden" name="team_id" value="<?php echo $winsTrophyForm["Team_ID"]; ?>">
            <input type="hidden" name="trophy_id" value="<?php echo $winsTrophyForm["Trophy_ID"]; ?>">
            <label>Club
                <input type="text" value="<?php echo htmlspecialchars($winsTrophyForm["Team_Name"]); ?>" readonly>
            </label>
            <label>Trophy
                <input type="text" value="<?php echo htmlspecialchars($winsTrophyForm["Trophy_Name"]); ?>" readonly>
            </label>
        <?php } else { ?>
            <label>Club
                <select name="team_id">
                    <option value="">-- choose --</option>
                    <?php foreach ($winsTrophyTeams as $winsTrophyTeam) { ?>
                        <option value="<?php echo $winsTrophyTeam["Team_ID"]; ?>"><?php echo htmlspecialchars($winsTrophyTeam["Team_Name"]); ?></option>
                    <?php } ?>
                </select>
            </label>
            <label>Trophy
                <select name="trophy_id">
                    <option value="">-- choose --</option>
                    <?php foreach ($winsTrophyTrophies as $winsTrophyTrophy) { ?>
                        <option value="<?php echo $winsTrophyTrophy["Trophy_ID"]; ?>"><?php echo htmlspecialchars($winsTrophyTrophy["Trophy_Name"]); ?></option>
                    <?php } ?>
                </select>
            </label>
        <?php } ?>

        <label>Number of titles
            <input type="number" name="titles" min="1" value="<?php echo $winsTrophyForm["Number_Of_Titles"]; ?>">
        </label>

        <button type="submit" class="btn-save"><?php echo $winsTrophyButton; ?></button>
        <?php if ($winsTrophyAction == "edit") { ?>
            <a href="admin.php?tab=wins_trophy" class="btn-cancel">Cancel</a>
        <?php } ?>
    </form>

    <table class="admin-table">
        <tr>
            <th>Club</th>
            <th>Trophy</th>
            <th>Titles</th>
            <th>Years recorded</th>
            <th></th>
        </tr>
        <?php foreach ($winsTrophyRows as $winsTrophyItem) { ?>
            <tr>
                <td><?php echo htmlspecialchars($winsTrophyItem["Team_Name"]); ?></td>
                <td><?php echo htmlspecialchars($winsTrophyItem["Trophy_Name"]); ?></td>
                <td><?php echo $winsTrophyItem["Number_Of_Titles"]; ?></td>
                <td><?php echo $winsTrophyItem["Years_Recorded"]; ?></td>
                <td class="admin-actions">
                    <a class="btn-edit"
                        href="admin.php?tab=wins_trophy&edit_team=<?php echo $winsTrophyItem["Team_ID"]; ?>&edit_trophy=<?php echo $winsTrophyItem["Trophy_ID"]; ?>">Edit</a>
                    <form method="post" action="admin_wins_trophy_action.php" class="inline-form">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="team_id" value="<?php echo $winsTrophyItem["Team_ID"]; ?>">
                        <input type="hidden" name="trophy_id" value="<?php echo $winsTrophyItem["Trophy_ID"]; ?>">
                        <button type="submit" class="btn-delete"
                            onclick="return confirm('Delete this win and all its years?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

    <script src="JS/admin_wins_trophy.js"></script>
</section>
