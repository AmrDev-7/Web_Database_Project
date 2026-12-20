<?php
// ============================================================
// Admin tab: STADIUM  (model tab - copy this file for your own table)
// Included by admin.php, so $conn already exists.
// Use variable names that start with your table name ($stadium...)
// because all tabs run inside the same page.
//   SELECT = the table below
//   INSERT = the form when it is empty           (action = add)
//   UPDATE = admin.php?tab=stadium&edit=ID       (action = edit)
//   DELETE = the Delete button in every row      (action = delete)
// ============================================================

$stadiumMsg = "";
$stadiumError = false;

// ---------- 1) handle the forms of THIS tab only ----------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["table"]) && $_POST["table"] == "stadium") {
    $action = $_POST["action"];
    $id = (int) $_POST["id"];

    try {
        if ($action == "delete") {
            $stmt = $conn->prepare("DELETE FROM Stadium WHERE Stadium_ID = ?");
            $stmt->execute([$id]);
            $stadiumMsg = "Stadium " . $id . " deleted";
        } else {
            // add / edit: check the inputs on the server too (the user can switch JavaScript off)
            $name = test_input($_POST["name"]);
            $city = test_input($_POST["city"]);
            $capacity = (int) $_POST["capacity"];

            if ($id <= 0 || $name == "" || $city == "" || $capacity <= 0) {
                $stadiumMsg = "Please fill all fields (ID and capacity must be more than 0)";
                $stadiumError = true;
            } elseif ($action == "add") {
                $stmt = $conn->prepare("INSERT INTO Stadium (Stadium_ID, Stadium_Name, City, Capacity) VALUES (?, ?, ?, ?)");
                $stmt->execute([$id, $name, $city, $capacity]);
                $stadiumMsg = "Stadium added";
            } elseif ($action == "edit") {
                $stmt = $conn->prepare("UPDATE Stadium SET Stadium_Name = ?, City = ?, Capacity = ? WHERE Stadium_ID = ?");
                $stmt->execute([$name, $city, $capacity, $id]);
                $stadiumMsg = "Stadium updated";
            }
        }
    } catch (PDOException $e) {
        // 1062 = duplicate ID or name, 1451 = this stadium is used by a team
        $stadiumMsg = "Error: " . $e->getMessage();
        $stadiumError = true;
    }
}

// ---------- 2) edit mode: fill the form with the chosen row ----------
$stadiumForm = ["Stadium_ID" => "", "Stadium_Name" => "", "City" => "", "Capacity" => ""];
$stadiumAction = "add";
$stadiumButton = "Add stadium";

if (isset($_GET["edit"]) && $tab == "stadium") {
    $stmt = $conn->prepare("SELECT * FROM Stadium WHERE Stadium_ID = ?");
    $stmt->execute([(int) $_GET["edit"]]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $stadiumForm = $row;
        $stadiumAction = "edit";
        $stadiumButton = "Save changes";
    }
}

// ---------- 3) read all rows for the table ----------
$stadiums = $conn->query("SELECT * FROM Stadium ORDER BY Stadium_ID")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="admin-tab" id="tab-stadium">
    <h2>Stadiums</h2>

    <?php if ($stadiumMsg != "") { ?>
        <p class="admin-msg <?php if ($stadiumError) { echo "admin-msg-error"; } ?>">
            <?php echo htmlspecialchars($stadiumMsg); ?>
        </p>
    <?php } ?>

    <!-- Add / Edit form -->
    <form class="admin-form" name="stadiumForm" method="post" action="admin.php?tab=stadium"
        onsubmit="return validateStadium()">
        <input type="hidden" name="table" value="stadium">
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

    <!-- All rows -->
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
                    <form method="post" action="admin.php?tab=stadium" class="inline-form">
                        <input type="hidden" name="table" value="stadium">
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
