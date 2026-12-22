<?php
// ============================================================
// Admin tab: TROPHY - DISPLAY ONLY  (Martinous)
// Included by admin.php, so $conn and $tab already exist.
// The forms go to admin_trophy_action.php, which comes back with ?tab=trophy&msg=...
// Variable names start with "trophy" because all tabs run inside the same page.
// ============================================================

// ---------- 1) messages ----------
$trophyMsg = "";
$trophyError = false;
if ($tab == "trophy" && isset($_GET["msg"])) {
    switch ($_GET["msg"]) {
        case "added":
            $trophyMsg = "Trophy added";
            break;
        case "updated":
            $trophyMsg = "Trophy updated";
            break;
        case "deleted":
            $trophyMsg = "Trophy deleted";
            break;
        case "invalid":
            $trophyMsg = "Please enter an ID (number), a name and choose a category";
            $trophyError = true;
            break;
        case "duplicate":
            $trophyMsg = "This ID or trophy name already exists";
            $trophyError = true;
            break;
        case "used":
            $trophyMsg = "You cannot delete this trophy: clubs have won it (delete it from Trophy Winners first)";
            $trophyError = true;
            break;
        default:
            $trophyMsg = "Something went wrong, please try again";
            $trophyError = true;
    }
}

// the 4 categories allowed by the CHECK in the database
$trophyCategories = array("League", "Domestic Cup", "Super Cup", "European");

// ---------- 2) empty form (add mode) ----------
$trophyForm = array("Trophy_ID" => "", "Trophy_Name" => "", "Category" => "");
$trophyAction = "add";
$trophyButton = "Add trophy";

// ---------- 3) edit mode ----------
if ($tab == "trophy" && isset($_GET["edit"])) {
    $trophyStmt = $conn->prepare("SELECT * FROM Trophy WHERE Trophy_ID = ?");
    $trophyStmt->execute([(int) $_GET["edit"]]);
    $trophyRow = $trophyStmt->fetch(PDO::FETCH_ASSOC);
    if ($trophyRow) {
        $trophyForm = $trophyRow;
        $trophyAction = "edit";
        $trophyButton = "Save changes";
    }
}

// ---------- 4) all trophies + how many clubs won each one (LEFT JOIN: a trophy with no winners shows 0) ----------
$trophyRows = $conn->query("SELECT t.Trophy_ID, t.Trophy_Name, t.Category, COUNT(w.Team_ID) AS Clubs
                            FROM Trophy t
                            LEFT JOIN Wins_Trophy w ON t.Trophy_ID = w.Trophy_ID
                            GROUP BY t.Trophy_ID, t.Trophy_Name, t.Category
                            ORDER BY t.Trophy_ID")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="admin-tab" id="tab-trophy">
    <h2>Trophies</h2>

    <?php if ($trophyMsg != "") { ?>
        <p class="admin-msg <?php if ($trophyError) { echo "admin-msg-error"; } ?>"><?php echo $trophyMsg; ?></p>
    <?php } ?>

    <form class="admin-form" name="trophyForm" method="post" action="admin_trophy_action.php"
        onsubmit="return validateTrophy()">
        <input type="hidden" name="action" value="<?php echo $trophyAction; ?>">

        <label>ID
            <!-- edit: the ID is the PRIMARY KEY, so it is shown but cannot be changed -->
            <input type="number" name="id" min="1" value="<?php echo $trophyForm["Trophy_ID"]; ?>"
                <?php if ($trophyAction == "edit") { echo "readonly"; } ?>>
        </label>
        <label>Name
            <input type="text" name="name" maxlength="100" value="<?php echo htmlspecialchars($trophyForm["Trophy_Name"]); ?>">
        </label>
        <label>Category
            <select name="category">
                <option value="">-- choose --</option>
                <?php foreach ($trophyCategories as $trophyCategory) { ?>
                    <option value="<?php echo $trophyCategory; ?>"
                        <?php if ($trophyForm["Category"] == $trophyCategory) { echo "selected"; } ?>><?php echo $trophyCategory; ?></option>
                <?php } ?>
            </select>
        </label>

        <button type="submit" class="btn-save"><?php echo $trophyButton; ?></button>
        <?php if ($trophyAction == "edit") { ?>
            <a href="admin.php?tab=trophy" class="btn-cancel">Cancel</a>
        <?php } ?>
    </form>

    <table class="admin-table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Clubs that won it</th>
            <th></th>
        </tr>
        <?php foreach ($trophyRows as $trophyItem) { ?>
            <tr>
                <td><?php echo $trophyItem["Trophy_ID"]; ?></td>
                <td><?php echo htmlspecialchars($trophyItem["Trophy_Name"]); ?></td>
                <td><?php echo htmlspecialchars($trophyItem["Category"]); ?></td>
                <td><?php echo $trophyItem["Clubs"]; ?></td>
                <td class="admin-actions">
                    <a href="admin.php?tab=trophy&edit=<?php echo $trophyItem["Trophy_ID"]; ?>" class="btn-edit">Edit</a>
                    <form method="post" action="admin_trophy_action.php" class="inline-form">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $trophyItem["Trophy_ID"]; ?>">
                        <button type="submit" class="btn-delete" onclick="return confirm('Delete this trophy?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

    <script src="JS/admin_trophy.js"></script>
</section>
