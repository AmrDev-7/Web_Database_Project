<?php
$managedMsg = "";
$managedError = false;
if ($tab == "managed" && isset($_GET["msg"])) {
    switch ($_GET["msg"]) {
        case "added":
            $managedMsg = "Record added";
            break;
        case "updated":
            $managedMsg = "Record updated";
            break;
        case "deleted":
            $managedMsg = "Record deleted";
            break;
        case "invalid":
            $managedMsg = "Please check the fields (wins and dates)";
            $managedError = true;
            break;
        case "duplicate":
            $managedMsg = "This manager, team and start date already exist";
            $managedError = true;
            break;
        default:
            $managedMsg = "Something went wrong, please try again";
            $managedError = true;
    }
}

$managedForm = ["Manager_ID" => "", "Team_ID" => "", "Start_Date" => "", "End_Date" => "",
    "Matches_Managed" => "", "Wins_With_Team" => ""];
$managedAction = "add";
$managedButton = "Add record";

if ($tab == "managed" && isset($_GET["edit"]) && isset($_GET["team"]) && isset($_GET["start"])) {
    $managedStmt = $conn->prepare("SELECT * FROM Managed WHERE Manager_ID = ? AND Team_ID = ? AND Start_Date = ?");
    $managedStmt->execute([(int) $_GET["edit"], (int) $_GET["team"], $_GET["start"]]);
    $managedRow = $managedStmt->fetch(PDO::FETCH_ASSOC);
    if ($managedRow) {
        $managedForm = $managedRow;
        if ($managedForm["End_Date"] == null) {
            $managedForm["End_Date"] = "";
        }
        $managedAction = "edit";
        $managedButton = "Save changes";
    }
}

$managedManagers = $conn->query("SELECT Manager_ID, First_Name, Last_Name FROM Manager ORDER BY First_Name")->fetchAll(PDO::FETCH_ASSOC);
$managedTeams = $conn->query("SELECT Team_ID, Team_Name FROM Team ORDER BY Team_Name")->fetchAll(PDO::FETCH_ASSOC);
$managedRows = $conn->query("SELECT Managed.*, CONCAT(Manager.First_Name, ' ', Manager.Last_Name) AS Manager_Name, Team.Team_Name
    FROM Managed
    JOIN Manager ON Managed.Manager_ID = Manager.Manager_ID
    JOIN Team ON Managed.Team_ID = Team.Team_ID
    ORDER BY Managed.Start_Date DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="admin-tab" id="tab-managed">
    <h2>Managed</h2>

    <?php if ($managedMsg != "") { ?>
        <p class="admin-msg <?php if ($managedError) { echo "admin-msg-error"; } ?>">
            <?php echo $managedMsg; ?>
        </p>
    <?php } ?>

    <form class="admin-form" name="managedForm" method="post" action="admin_managed_action.php"
        onsubmit="return validateManaged()">
        <input type="hidden" name="action" value="<?php echo $managedAction; ?>">
        <input type="hidden" name="old_manager" value="<?php echo $managedForm["Manager_ID"]; ?>">
        <input type="hidden" name="old_team" value="<?php echo $managedForm["Team_ID"]; ?>">
        <input type="hidden" name="old_start" value="<?php echo $managedForm["Start_Date"]; ?>">

        <label>Manager
            <select name="manager">
                <?php foreach ($managedManagers as $managedM) { ?>
                    <option value="<?php echo $managedM["Manager_ID"]; ?>"
                        <?php if ($managedM["Manager_ID"] == $managedForm["Manager_ID"]) { echo "selected"; } ?>>
                        <?php echo htmlspecialchars($managedM["First_Name"] . " " . $managedM["Last_Name"]); ?>
                    </option>
                <?php } ?>
            </select>
        </label>
        <label>Team
            <select name="team">
                <?php foreach ($managedTeams as $managedT) { ?>
                    <option value="<?php echo $managedT["Team_ID"]; ?>"
                        <?php if ($managedT["Team_ID"] == $managedForm["Team_ID"]) { echo "selected"; } ?>>
                        <?php echo htmlspecialchars($managedT["Team_Name"]); ?>
                    </option>
                <?php } ?>
            </select>
        </label>
        <label>Start date
            <input type="date" name="start" value="<?php echo $managedForm["Start_Date"]; ?>">
        </label>
        <label>End date
            <input type="date" name="end" value="<?php echo $managedForm["End_Date"]; ?>">
        </label>
        <label>Matches
            <input type="number" name="matches" value="<?php echo $managedForm["Matches_Managed"]; ?>">
        </label>
        <label>Wins
            <input type="number" name="wins" value="<?php echo $managedForm["Wins_With_Team"]; ?>">
        </label>

        <button type="submit" class="btn-save"><?php echo $managedButton; ?></button>
        <?php if ($managedAction == "edit") { ?>
            <a href="admin.php?tab=managed" class="btn-cancel">Cancel</a>
        <?php } ?>
    </form>

    <table class="admin-table">
        <tr>
            <th>Manager</th>
            <th>Team</th>
            <th>Start</th>
            <th>End</th>
            <th>Matches</th>
            <th>Wins</th>
            <th></th>
        </tr>
        <?php foreach ($managedRows as $managedItem) { ?>
            <tr>
                <td><?php echo htmlspecialchars($managedItem["Manager_Name"]); ?></td>
                <td><?php echo htmlspecialchars($managedItem["Team_Name"]); ?></td>
                <td><?php echo $managedItem["Start_Date"]; ?></td>
                <td><?php echo $managedItem["End_Date"]; ?></td>
                <td><?php echo $managedItem["Matches_Managed"]; ?></td>
                <td><?php echo $managedItem["Wins_With_Team"]; ?></td>
                <td class="admin-actions">
                    <a href="admin.php?tab=managed&edit=<?php echo $managedItem["Manager_ID"]; ?>&team=<?php echo $managedItem["Team_ID"]; ?>&start=<?php echo $managedItem["Start_Date"]; ?>" class="btn-edit">Edit</a>
                    <form method="post" action="admin_managed_action.php" class="inline-form">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="old_manager" value="<?php echo $managedItem["Manager_ID"]; ?>">
                        <input type="hidden" name="old_team" value="<?php echo $managedItem["Team_ID"]; ?>">
                        <input type="hidden" name="old_start" value="<?php echo $managedItem["Start_Date"]; ?>">
                        <button type="submit" class="btn-delete"
                            onclick="return confirm('Delete this record?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

    <script src="JS/admin_managed.js"></script>
</section>