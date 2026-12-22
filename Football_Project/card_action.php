<?php
// ============================================================
// Make Your Card action (Martinous)
// Receives the forms of Make_card.php (method="post"), does INSERT / UPDATE / DELETE on User_Card,
// then goes back:  Make_card.php?msg=saved | updated | deleted | invalid | error
// Every UPDATE / DELETE has "AND User_ID = ?" so a user can only change HIS OWN cards.
// ============================================================
require 'includes/auth.php';   // must be logged in -> $user_id
require 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: Make_card.php");
    exit;
}

$action = $_POST["action"];
$cardId = (int) $_POST["card_id"];

try {
    // ---------- DELETE ----------
    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM User_Card WHERE Card_ID = ? AND User_ID = ?");
        $stmt->execute([$cardId, $user_id]);
        header("Location: Make_card.php?msg=deleted");
        exit;
    }

    // ---------- read and check the card (add / edit) ----------
    $name = test_input($_POST["card_name"]);
    $position = strtoupper(test_input($_POST["position"]));
    $positions = array("GK", "LB", "CB", "RB", "CDM", "CM", "CAM", "LW", "RW", "ST");

    // rating + the 6 stats: each one must be a whole number from 1 to 99
    $numbers = array();
    $ok = true;
    foreach (array("rating", "pac", "dri", "sho", "def", "pas", "phy") as $field) {
        $value = test_input($_POST[$field]);
        if (!preg_match('/^[0-9]{1,2}$/', $value) || (int) $value < 1) {
            $ok = false;
        }
        $numbers[$field] = (int) $value;
    }

    if (!$ok || $name == "" || strlen($name) > 15 || !in_array($position, $positions)) {
        if ($action == "edit") {
            header("Location: Make_card.php?edit=" . $cardId . "&msg=invalid");
        } else {
            header("Location: Make_card.php?msg=invalid");
        }
        exit;
    }

    // ---------- UPDATE ----------
    if ($action == "edit") {
        $stmt = $conn->prepare("UPDATE User_Card
                                SET Card_Name = ?, Detailed_Position = ?, Rating = ?, PAC = ?, DRI = ?, SHO = ?, DEF = ?, PAS = ?, PHY = ?
                                WHERE Card_ID = ? AND User_ID = ?");
        $stmt->execute([$name, $position, $numbers["rating"], $numbers["pac"], $numbers["dri"], $numbers["sho"],
                        $numbers["def"], $numbers["pas"], $numbers["phy"], $cardId, $user_id]);
        header("Location: Make_card.php?edit=" . $cardId . "&msg=updated");
        exit;
    }

    // ---------- INSERT (Card_ID is AUTO_INCREMENT, Created_At has a DEFAULT) ----------
    $stmt = $conn->prepare("INSERT INTO User_Card (User_ID, Card_Name, Detailed_Position, Rating, PAC, DRI, SHO, DEF, PAS, PHY)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $name, $position, $numbers["rating"], $numbers["pac"], $numbers["dri"], $numbers["sho"],
                    $numbers["def"], $numbers["pas"], $numbers["phy"]]);
    // lastInsertId() = the Card_ID MySQL just gave the new card -> open it
    header("Location: Make_card.php?edit=" . $conn->lastInsertId() . "&msg=saved");
    exit;
} catch (PDOException $e) {
    header("Location: Make_card.php?msg=error");
    exit;
}
