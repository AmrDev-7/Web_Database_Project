<?php
// ============================================================
// Admin tab: TEAM - DISPLAY ONLY
// Included by admin.php, so $conn and $tab already exist.
// The forms are sent to admin_team_action.php (INSERT / UPDATE / DELETE), which comes back with ?msg=...
// Variable names start with "team" because all tabs run inside the same page.
// ============================================================

// ---------- 1) message coming back from admin_team_action.php ----------
$teamMsg = "";
$teamError = false;
if ($tab == "team" && isset($_GET["msg"])) {
    switch ($_GET["msg"]) {
        case "added":
            $teamMsg = "Team added";
            break;
        case "updated":
            $teamMsg = "Team updated";
            break;
        case "deleted":
            $teamMsg = "Team deleted";
            break;
        case "invalid":
            $teamMsg = "Please fill ID, name, city, a founded year between 1850 and 2026 and a stadium";
            $teamError = true;
            break;
        case "duplicate":
            $teamMsg = "This ID, team name or stadium is already used by another team";
            $teamError = true;
            break;
        case "used":
            $teamMsg = "You cannot delete this team: players, users, managers or trophies are linked to it";
            $teamError = true;
            break;
        default:
            $teamMsg = "Something went wrong, please try again";
            $teamError = true;
    }
}

// ---------- 2) the lists for the 2 drop-downs (Team is linked to Stadium and Manager) ----------
$teamStadiums = $conn->query("SELECT Stadium_ID, Stadium_Name FROM Stadium ORDER BY Stadium_Name")->fetchAll(PDO::FETCH_ASSOC);
$teamManagers = $conn->query("SELECT Manager_ID, CONCAT(First_Name, ' ', Last_Name) AS Manager_Name
                              FROM Manager ORDER BY Last_Name")->fetchAll(PDO::FETCH_ASSOC);

// ---------- 3) edit mode: fill the form with the chosen team (admin.php?tab=team&edit=ID) ----------
$teamForm = ["Team_ID" => "", "Team_Name" => "", "City" => "", "Founded_Year" => "",
             "Club_Logo_URL" => "", "Stadium_ID" => "", "Current_Manager_ID" => ""];
$teamAction = "add";
$teamButton = "Add team";

if ($tab == "team" && isset($_GET["edit"])) {
    $stmt = $conn->prepare("SELECT * FROM Team WHERE Team_ID = ?");
    $stmt->execute([(int) $_GET["edit"]]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $teamForm = $row;
        $teamAction = "edit";
        $teamButton = "Save changes";
    }
}

// ---------- 4) all teams for the table, with the stadium name and the manager name (JOIN) ----------
// LEFT JOIN Manager: a team may have no current manager (NULL) and must still be shown
$teams = $conn->query("SELECT t.Team_ID, t.Team_Name, t.City, t.Founded_Year,
                              s.Stadium_Name,
                              CONCAT(m.First_Name, ' ', m.Last_Name) AS Manager_Name
                       FROM Team t
                       JOIN Stadium s ON t.Stadium_ID = s.Stadium_ID
                       LEFT JOIN Manager m ON t.Current_Manager_ID = m.Manager_ID
                       ORDER BY t.Team_ID")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="admin-tab" id="tab-team">
    <h2>Teams</h2>

    <?php if ($teamMsg != "") { ?>
        <p class="admin-msg <?php if ($teamError) { echo "admin-msg-error"; } ?>">
            <?php echo $teamMsg; ?>
        </p>
    <?php } ?>

    <!-- Add / Edit form (INSERT or UPDATE) -->
    <form class="admin-form" name="teamForm" method="post" action="admin_team_action.php"
        onsubmit="return validateTeam()">
        <input type="hidden" name="action" value="<?php echo $teamAction; ?>">

        <label>ID
            <input type="number" name="id" value="<?php echo $teamForm["Team_ID"]; ?>"
                <?php if ($teamAction == "edit") { echo "readonly"; } ?>>
        </label>
        <label>Name
            <input type="text" name="name" value="<?php echo htmlspecialchars($teamForm["Team_Name"]); ?>">
        </label>
        <label>City
            <input type="text" name="city" value="<?php echo htmlspecialchars($teamForm["City"]); ?>">
        </label>
        <label>Founded
            <input type="number" name="founded" value="<?php echo $teamForm["Founded_Year"]; ?>">
        </label>
        <label>Logo URL (optional)
            <input type="text" name="logo" value="<?php echo htmlspecialchars((string) $teamForm["Club_Logo_URL"]); ?>">
        </label>
        <label>Stadium
            <select name="stadium">
                <option value="">-- choose --</option>
                <?php foreach ($teamStadiums as $s) { ?>
                    <option value="<?php echo $s["Stadium_ID"]; ?>"
                        <?php if ($s["Stadium_ID"] == $teamForm["Stadium_ID"]) { echo "selected"; } ?>>
                        <?php echo htmlspecialchars($s["Stadium_Name"]); ?>
                    </option>
                <?php } ?>
            </select>
        </label>
        <label>Current manager
            <select name="manager">
                <option value="">-- no manager --</option>
                <?php foreach ($teamManagers as $m) { ?>
                    <option value="<?php echo $m["Manager_ID"]; ?>"
                        <?php if ($m["Manager_ID"] == $teamForm["Current_Manager_ID"]) { echo "selected"; } ?>>
                        <?php echo htmlspecialchars($m["Manager_Name"]); ?>
                    </option>
                <?php } ?>
            </select>
        </label>

        <button type="submit" class="btn-save"><?php echo $teamButton; ?></button>
        <?php if ($teamAction == "edit") { ?>
            <a href="admin.php?tab=team" class="btn-cancel">Cancel</a>
        <?php } ?>
    </form>

    <!-- All rows (SELECT) + Edit / Delete -->
    <table class="admin-table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>City</th>
            <th>Founded</th>
            <th>Stadium</th>
            <th>Current manager</th>
            <th></th>
        </tr>
        <?php foreach ($teams as $t) { ?>
            <tr>
                <td><?php echo $t["Team_ID"]; ?></td>
                <td><?php echo htmlspecialchars($t["Team_Name"]); ?></td>
                <td><?php echo htmlspecialchars($t["City"]); ?></td>
                <td><?php echo $t["Founded_Year"]; ?></td>
                <td><?php echo htmlspecialchars($t["Stadium_Name"]); ?></td>
                <td>
                    <?php
                    // no current manager -> CONCAT gives NULL -> show "-"
                    if ($t["Manager_Name"] == null) {
                        echo "-";
                    } else {
                        echo htmlspecialchars($t["Manager_Name"]);
                    }
                    ?>
                </td>
                <td class="admin-actions">
                    <a href="admin.php?tab=team&edit=<?php echo $t["Team_ID"]; ?>" class="btn-edit">Edit</a>
                    <form method="post" action="admin_team_action.php" class="inline-form">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $t["Team_ID"]; ?>">
                        <button type="submit" class="btn-delete"
                            onclick="return confirm('Delete team <?php echo $t["Team_ID"]; ?>?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

    <script src="JS/admin_team.js"></script>
</section>
