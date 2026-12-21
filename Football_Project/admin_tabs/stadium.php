<?php
// ============================================================
// Admin tab: STADIUM - DISPLAY ONLY  (model tab - copy this file for your own table)
// Included by admin.php, so $conn and $tab already exist.
// The forms are sent to admin_stadium_action.php, which does INSERT / UPDATE / DELETE
// and comes back here with ?msg=... (like our lab: form.html -> insert.php).
// Variable names start with "stadium" because all tabs run inside the same page.
// ============================================================

// ---------- 1) message coming back from admin_stadium_action.php ----------
$stadiumMsg = "";
$stadiumError = false;
if ($tab == "stadium" && isset($_GET["msg"])) {
    switch ($_GET["msg"]) {
        case "added":
            $stadiumMsg = "Stadium added";
            break;
        case "updated":
            $stadiumMsg = "Stadium updated";
            break;
        case "deleted":
            $stadiumMsg = "Stadium deleted";
            break;
        case "invalid":
            $stadiumMsg = "Please fill all fields (ID and capacity must be more than 0)";
            $stadiumError = true;
            break;
        case "duplicate":
            $stadiumMsg = "This ID or stadium name already exists";
            $stadiumError = true;
            break;
        case "used":
            $stadiumMsg = "You cannot delete this stadium: a team plays in it";
            $stadiumError = true;
            break;
        default:
            $stadiumMsg = "Something went wrong, please try again";
            $stadiumError = true;
    }
}

// ---------- 2) edit mode: fill the form with the chosen row (admin.php?tab=stadium&edit=ID) ----------
$stadiumForm = ["Stadium_ID" => "", "Stadium_Name" => "", "City" => "", "Capacity" => ""];
$stadiumAction = "add";
$stadiumButton = "Add stadium";

if ($tab == "stadium" && isset($_GET["edit"])) {
    $stmt = $conn->prepare("SELECT * FROM Stadium WHERE Stadium_ID = ?");
    $stmt->execute([(int) $_GET["edit"]]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $stadiumForm = $row;
        $stadiumAction = "edit";
        $stadiumButton = "Save changes";
    }
}

// ---------- 3) read all rows for the table (SELECT) ----------
$stadiums = $conn->query("SELECT * FROM Stadium ORDER BY Stadium_ID")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="admin-tab" id="tab-stadium">
    <h2>Stadiums</h2>

    <?php if ($stadiumMsg != "") { ?>
        <p class="admin-msg <?php if ($stadiumError) { echo "admin-msg-error"; } ?>">
            <?php echo $stadiumMsg; ?>
        </p>
    <?php } ?>

    <!-- Add / Edit form (INSERT or UPDATE) -->
    <form class="admin-form" name="stadiumForm" method="post" action="admin_stadium_action.php"
        onsubmit="return validateStadium()">
        <input type="hidden" name="action" value="<?php echo $stadiumAction; ?>">

        <label>ID
            <input type="number" name="id" value="<?php echo $stadiumForm["Stadium_ID"]; ?>"
                <?php if ($stadiumAction == "edit") { echo "readonly"; } ?>>
        </label>
        <label>Name
            <input type="text" name="name" value="<?php echo htmlspecialchars($stadiumForm["Stadium_Name"]); ?>">
        </label>
        <label>City
            <input type="text" name="city" value="<?php echo htmlspecialchars($stadiumForm["City"]); ?>">
        </label>
        <label>Capacity
            <input type="number" name="capacity" value="<?php echo $stadiumForm["Capacity"]; ?>">
        </label>

        <button type="submit" class="btn-save"><?php echo $stadiumButton; ?></button>
        <?php if ($stadiumAction == "edit") { ?>
            <a href="admin.php?tab=stadium" class="btn-cancel">Cancel</a>
        <?php } ?>
    </form>

    <!-- All rows (SELECT) + Edit / Delete -->
    <table class="admin-table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>City</th>
            <th>Capacity</th>
            <th></th>
        </tr>
        <?php foreach ($stadiums as $s) { ?>
            <tr>
                <td><?php echo $s["Stadium_ID"]; ?></td>
                <td><?php echo htmlspecialchars($s["Stadium_Name"]); ?></td>
                <td><?php echo htmlspecialchars($s["City"]); ?></td>
                <td><?php echo $s["Capacity"]; ?></td>
                <td class="admin-actions">
                    <a href="admin.php?tab=stadium&edit=<?php echo $s["Stadium_ID"]; ?>" class="btn-edit">Edit</a>
                    <form method="post" action="admin_stadium_action.php" class="inline-form">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $s["Stadium_ID"]; ?>">
                        <button type="submit" class="btn-delete"
                            onclick="return confirm('Delete stadium <?php echo $s["Stadium_ID"]; ?>?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

    <script src="JS/admin_stadium.js"></script>
</section>
