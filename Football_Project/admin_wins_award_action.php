<?php
// Wins Award action file: receives add, edit and delete forms from admin_tabs/wins_award.php.
require 'includes/admin_check.php';
require 'config/db.php';

$winsAwardBack = "admin.php?tab=wins_award&msg=";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin.php?tab=wins_award");
    exit;
}

$winsAwardAction = "";
if (isset($_POST["action"])) {
    $winsAwardAction = $_POST["action"];
}

$winsAwardPlayerText = "";
$winsAwardAwardText = "";
$winsAwardTimesText = "";

if (isset($_POST["player_id"])) {
    $winsAwardPlayerText = test_input($_POST["player_id"]);
}
if (isset($_POST["award_id"])) {
    $winsAwardAwardText = test_input($_POST["award_id"]);
}
if (isset($_POST["times_won"])) {
    $winsAwardTimesText = test_input($_POST["times_won"]);
}

if (!preg_match('/^[0-9]+$/', $winsAwardPlayerText)
    || !preg_match('/^[0-9]+$/', $winsAwardAwardText)
    || (int) $winsAwardPlayerText <= 0
    || (int) $winsAwardAwardText <= 0) {
    header("Location: " . $winsAwardBack . "invalid");
    exit;
}

$winsAwardPlayerId = (int) $winsAwardPlayerText;
$winsAwardAwardId = (int) $winsAwardAwardText;

try {
    if ($winsAwardAction == "delete") {
        $winsAwardDeleteStmt = $conn->prepare(
            "DELETE FROM Wins_Award WHERE Player_ID = ? AND Award_ID = ?"
        );
        $winsAwardDeleteStmt->execute([$winsAwardPlayerId, $winsAwardAwardId]);

        header("Location: " . $winsAwardBack . "deleted");
        exit;
    }

    if ($winsAwardAction != "add" && $winsAwardAction != "edit") {
        header("Location: " . $winsAwardBack . "invalid");
        exit;
    }

    if (!preg_match('/^[0-9]+$/', $winsAwardTimesText)
        || (int) $winsAwardTimesText < 1
        || (int) $winsAwardTimesText > 2147483647) {
        header("Location: " . $winsAwardBack . "invalid");
        exit;
    }

    $winsAwardTimes = (int) $winsAwardTimesText;

    if ($winsAwardAction == "add") {
        $winsAwardInsertStmt = $conn->prepare(
            "INSERT INTO Wins_Award (Player_ID, Award_ID, Times_Won) VALUES (?, ?, ?)"
        );
        $winsAwardInsertStmt->execute([
            $winsAwardPlayerId,
            $winsAwardAwardId,
            $winsAwardTimes
        ]);

        header("Location: " . $winsAwardBack . "added");
        exit;
    }

    $winsAwardUpdateStmt = $conn->prepare(
        "UPDATE Wins_Award SET Times_Won = ? WHERE Player_ID = ? AND Award_ID = ?"
    );
    $winsAwardUpdateStmt->execute([
        $winsAwardTimes,
        $winsAwardPlayerId,
        $winsAwardAwardId
    ]);

    header("Location: " . $winsAwardBack . "updated");
    exit;

} catch (PDOException $e) {
    $winsAwardErrorText = $e->getMessage();

    if (strpos($winsAwardErrorText, "1062") !== false) {
        header("Location: " . $winsAwardBack . "duplicate");
    } elseif (strpos($winsAwardErrorText, "1452") !== false) {
        header("Location: " . $winsAwardBack . "invalid");
    } else {
        header("Location: " . $winsAwardBack . "error");
    }
    exit;
}
?>
