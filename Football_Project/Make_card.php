<?php
// Make Your Card (Martinous) - DISPLAY ONLY
// The card is saved in the User_Card table. The forms go to card_action.php,
// which does INSERT / UPDATE / DELETE and comes back with ?msg=...
// The photo is NOT saved in the database (file upload is not in the course): it is only for Download.
require 'includes/auth.php';   // must be logged in -> gives $user_id, $username, $role
require 'config/db.php';       // database connection -> $conn

// ---------- 1) message from card_action.php ----------
$cardMsg = "";
$cardError = false;
if (isset($_GET["msg"])) {
    switch ($_GET["msg"]) {
        case "saved":
            $cardMsg = "Your card was saved!";
            break;
        case "updated":
            $cardMsg = "Your card was updated!";
            break;
        case "deleted":
            $cardMsg = "Your card was deleted";
            break;
        case "invalid":
            $cardMsg = "Please check the card: name 1-15 letters, a valid position, and numbers from 1 to 99";
            $cardError = true;
            break;
        default:
            $cardMsg = "Something went wrong, please try again";
            $cardError = true;
    }
}

// ---------- 2) the card shown on the page (new card = default values) ----------
$card = array(
    "Card_ID" => 0, "Card_Name" => "YOUR NAME", "Detailed_Position" => "ST", "Rating" => 85,
    "PAC" => 85, "DRI" => 85, "SHO" => 85, "DEF" => 85, "PAS" => 85, "PHY" => 85
);
$cardAction = "add";

// ---------- 3) edit mode: open one of MY cards (AND User_ID = ? -> nobody can open another user's card) ----------
if (isset($_GET["edit"])) {
    $stmt = $conn->prepare("SELECT * FROM User_Card WHERE Card_ID = ? AND User_ID = ?");
    $stmt->execute([(int) $_GET["edit"], $user_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $card = $row;
        $cardAction = "edit";
    }
}

// ---------- 4) all my saved cards ----------
$stmt = $conn->prepare("SELECT Card_ID, Card_Name, Detailed_Position, Rating, Created_At
                        FROM User_Card WHERE User_ID = ? ORDER BY Created_At DESC, Card_ID DESC");
$stmt->execute([$user_id]);
$myCards = $stmt->fetchAll(PDO::FETCH_ASSOC);

// the 6 stats in the order they appear on the card
$stats = array("PAC", "DRI", "SHO", "DEF", "PAS", "PHY");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script src="JS/jquery-3.6.0.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="CSS/make_card.css">
    <link rel="stylesheet" href="CSS/style.css">
    <title>Make Your Card | Football Zone</title>
</head>

<body>


    <?php include 'includes/navbar.php'; ?>


    <div class="header">
        <h1>Make Your Pro Card</h1>
        <p>Click any stat, name, or photo to customize — or try your luck with Random Card!</p>
    </div>

    <?php if ($cardMsg != "") { ?>
        <p class="card-msg <?php if ($cardError) { echo "card-msg-error"; } ?>"><?php echo $cardMsg; ?></p>
    <?php } ?>

    <?php if ($cardAction == "edit") { ?>
        <p class="edit-note">Editing your card: <b><?php echo htmlspecialchars($card["Card_Name"]); ?></b>
            <a href="Make_card.php">New card</a></p>
    <?php } ?>


    <div class="card-template" id="card-to-download">
        <img src="images/card.png" alt="Card Template" class="bg-img">

        <input type="text" class="rating" id="card-ovr" value="<?php echo $card["Rating"]; ?>" maxlength="3">
        <input type="text" class="position" id="card-pos" value="<?php echo htmlspecialchars($card["Detailed_Position"]); ?>" maxlength="3">

        <div class="photo-wrapper">
            <label for="photo-input" class="photo-area" id="drop-area" title="Click or drag to change photo">
                <span id="photo-placeholder">Drag or Click<br>Your Photo</span>
                <img src="" alt="" id="card-photo" style="display: none;">
            </label>
            <button type="button" id="remove-photo-btn" title="Remove photo" style="display: none;">&times;</button>
        </div>
        <input type="file" id="photo-input" accept="image/*" style="display: none;">

        <input type="text" class="player-name" id="card-name" value="<?php echo htmlspecialchars($card["Card_Name"]); ?>" maxlength="15">

        <div class="stats">
            <?php foreach ($stats as $stat) { ?>
                <div><input type="number" class="stat-num" id="card-<?php echo strtolower($stat); ?>"
                    value="<?php echo $card[$stat]; ?>" min="1" max="99"> <?php echo $stat; ?></div>
            <?php } ?>
        </div>
    </div>


    <!-- Save: a normal form sent to card_action.php. The JS copies the card values into the hidden inputs. -->
    <form id="save-form" name="saveCardForm" method="post" action="card_action.php" onsubmit="return fillAndCheckCard()">
        <input type="hidden" name="action" value="<?php echo $cardAction; ?>">
        <input type="hidden" name="card_id" value="<?php echo $card["Card_ID"]; ?>">
        <input type="hidden" name="card_name">
        <input type="hidden" name="position">
        <input type="hidden" name="rating">
        <?php foreach ($stats as $stat) { ?>
            <input type="hidden" name="<?php echo strtolower($stat); ?>">
        <?php } ?>

        <div class="actions-box">
            <button type="button" id="random-btn">Random Card</button>
            <button type="submit" id="save-btn"><?php if ($cardAction == "edit") { echo "Save Changes"; } else { echo "Save Card"; } ?></button>
            <button type="button" id="download-btn">Download Card</button>
        </div>
    </form>


    <!-- My saved cards (Read + open for Update + Delete) -->
    <div class="my-cards">
        <h2>My Cards (<?php echo count($myCards); ?>)</h2>

        <?php if (count($myCards) == 0) { ?>
            <p class="no-cards">You have no saved cards yet. Make one and press Save Card.</p>
        <?php } ?>

        <div class="cards-list">
            <?php foreach ($myCards as $myCard) { ?>
                <div class="mini-card <?php if ($myCard["Card_ID"] == $card["Card_ID"]) { echo "mini-card-open"; } ?>">
                    <div class="mini-rating"><?php echo $myCard["Rating"]; ?></div>
                    <div class="mini-pos"><?php echo htmlspecialchars($myCard["Detailed_Position"]); ?></div>
                    <div class="mini-name"><?php echo htmlspecialchars($myCard["Card_Name"]); ?></div>
                    <div class="mini-buttons">
                        <a href="Make_card.php?edit=<?php echo $myCard["Card_ID"]; ?>" class="mini-open">Open</a>
                        <form method="post" action="card_action.php" class="mini-delete-form">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="card_id" value="<?php echo $myCard["Card_ID"]; ?>">
                            <button type="submit" class="mini-delete" onclick="return confirm('Delete this card?')">Delete</button>
                        </form>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>


    <div class="tips-box">
        <h3>How to play & customize:</h3>
        <ul>
            <li>Click on the rating, position, or stats to type your numbers.</li>
            <li>Click <b>Random Card</b> to spin random pro stats and position.</li>
            <li>Press <b>Save Card</b> to keep it in <b>My Cards</b>; open it later to edit or delete it.</li>
            <li>Click or drag your photo into the card, then hit <b>Download Card</b> (the photo is not saved).</li>
        </ul>
    </div>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="JS/main.js"></script>
    <script src="JS/Make_card.js"></script>
</body>

</html>
