<?php
require 'includes/auth.php';
require 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: Make_card.php");
    exit;
}

$action = $_POST["action"];
$cardId = (int) $_POST["card_id"];

try {
    // DELETE
    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM User_Card WHERE Card_ID = ? AND User_ID = ?");
        $stmt->execute([$cardId, $user_id]);
        header("Location: Make_card.php?msg=deleted");
        exit;
    }

    $name = test_input($_POST["card_name"]);
    $position = strtoupper(test_input($_POST["position"]));
    $positions = array("GK", "LB", "CB", "RB", "CDM", "CM", "CAM", "LW", "RW", "ST");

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

    // UPDATE
    if ($action == "edit") {
        $stmt = $conn->prepare("UPDATE User_Card
                                SET Card_Name = ?, Detailed_Position = ?, Rating = ?, PAC = ?, DRI = ?, SHO = ?, DEF = ?, PAS = ?, PHY = ?
                                WHERE Card_ID = ? AND User_ID = ?");
        $stmt->execute([$name, $position, $numbers["rating"], $numbers["pac"], $numbers["dri"], $numbers["sho"],
                        $numbers["def"], $numbers["pas"], $numbers["phy"], $cardId, $user_id]);
        header("Location: Make_card.php?edit=" . $cardId . "&msg=updated");
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO User_Card (User_ID, Card_Name, Detailed_Position, Rating, PAC, DRI, SHO, DEF, PAS, PHY)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $name, $position, $numbers["rating"], $numbers["pac"], $numbers["dri"], $numbers["sho"],
                    $numbers["def"], $numbers["pas"], $numbers["phy"]]);
    header("Location: Make_card.php?edit=" . $conn->lastInsertId() . "&msg=saved");
    exit;
} catch (PDOException $e) {
    header("Location: Make_card.php?msg=error");
    exit;
}
