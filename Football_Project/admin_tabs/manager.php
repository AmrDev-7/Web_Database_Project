<?php
$managerMsg = "";
$managerError = false;
if ($tab == "manager" && isset($_GET["msg"])) {
    switch ($_GET["msg"]) {
        case "added":
            $managerMsg = "Manager added";
            break;
        case "updated":
            $managerMsg = "Manager updated";
            break;
        case "deleted":
            $managerMsg = "Manager deleted";
            break;
        case "invalid":
            $managerMsg = "Please check the fields (wins cannot be more than matches)";
            $managerError = true;
            break;
        case "duplicate":
            $managerMsg = "This ID already exists";
            $managerError = true;
            break;
        case "used":
            $managerMsg = "You cannot delete this manager: he is used in Team or Managed";
            $managerError = true;
            break;
        default:
            $managerMsg = "Something went wrong, please try again";
            $managerError = true;
    }
}

$managerForm = ["Manager_ID" => "", "First_Name" => "", "Last_Name" => "", "Nationality" => "",
    "Birth_Date" => "", "Total_Matches_Managed" => "", "Total_Wins" => "", "Image_URL" => ""];
$managerAction = "add";
$managerButton = "Add manager";

if ($tab == "manager" && isset($_GET["edit"])) {
    $managerStmt = $conn->prepare("SELECT * FROM Manager WHERE Manager_ID = ?");
    $managerStmt->execute([(int) $_GET["edit"]]);
    $managerRow = $managerStmt->fetch(PDO::FETCH_ASSOC);
    if ($managerRow) {
        $managerForm = $managerRow;
        if ($managerForm["Image_URL"] == null) {
            $managerForm["Image_URL"] = "";
        }
        $managerAction = "edit";
        $managerButton = "Save changes";
    }
}

$managers = $conn->query("SELECT * FROM Manager ORDER BY Manager_ID")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="admin-tab" id="tab-manager">
    <h2>Managers</h2>

    <?php if ($managerMsg != "") { ?>
        <p class="admin-msg <?php if ($managerError) { echo "admin-msg-error"; } ?>">
            <?php echo $managerMsg; ?>
        </p>
    <?php } ?>

    <form class="admin-form" name="managerForm" method="post" action="admin_manager_action.php"
        onsubmit="return validateManager()">
        <input type="hidden" name="action" value="<?php echo $managerAction; ?>">

        <label>ID
            <input type="number" name="id" value="<?php echo $managerForm["Manager_ID"]; ?>"
                <?php if ($managerAction == "edit") { echo "readonly"; } ?>>
        </label>
        <label>First name
            <input type="text" name="first" value="<?php echo htmlspecialchars($managerForm["First_Name"]); ?>">
        </label>
        <label>Last name
            <input type="text" name="last" value="<?php echo htmlspecialchars($managerForm["Last_Name"]); ?>">
        </label>
        <label>Nationality
            <input type="text" name="nationality" value="<?php echo htmlspecialchars($managerForm["Nationality"]); ?>">
        </label>
        <label>Birth date
            <input type="date" name="birth" value="<?php echo $managerForm["Birth_Date"]; ?>">
        </label>
        <label>Matches
            <input type="number" name="matches" value="<?php echo $managerForm["Total_Matches_Managed"]; ?>">
        </label>
        <label>Wins
            <input type="number" name="wins" value="<?php echo $managerForm["Total_Wins"]; ?>">
        </label>
        <label>Image path
            <input type="text" name="image" value="<?php echo htmlspecialchars($managerForm["Image_URL"]); ?>">
        </label>

        <button type="submit" class="btn-save"><?php echo $managerButton; ?></button>
        <?php if ($managerAction == "edit") { ?>
            <a href="admin.php?tab=manager" class="btn-cancel">Cancel</a>
        <?php } ?>
    </form>

    <table class="admin-table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Nationality</th>
            <th>Birth date</th>
            <th>Matches</th>
            <th>Wins</th>
            <th></th>
        </tr>
        <?php foreach ($managers as $managerItem) { ?>
            <tr>
                <td><?php echo $managerItem["Manager_ID"]; ?></td>
                <td><?php echo htmlspecialchars($managerItem["First_Name"] . " " . $managerItem["Last_Name"]); ?></td>
                <td><?php echo htmlspecialchars($managerItem["Nationality"]); ?></td>
                <td><?php echo $managerItem["Birth_Date"]; ?></td>
                <td><?php echo $managerItem["Total_Matches_Managed"]; ?></td>
                <td><?php echo $managerItem["Total_Wins"]; ?></td>
                <td class="admin-actions">
                    <a href="admin.php?tab=manager&edit=<?php echo $managerItem["Manager_ID"]; ?>" class="btn-edit">Edit</a>
                    <form method="post" action="admin_manager_action.php" class="inline-form">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $managerItem["Manager_ID"]; ?>">
                        <button type="submit" class="btn-delete"
                            onclick="return confirm('Delete manager <?php echo $managerItem["Manager_ID"]; ?>?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

    <script src="JS/admin_manager.js"></script>
</section>