<?php
require 'includes/auth.php';
require 'config/db.php';
$squads = [];
$openedSquad = null;
$openedPlayers = [];
$dbError = false;
$openNotFound = false;
try {
    // Get this user's saved squads
    $squadQuery = $conn->prepare("
        SELECT Squad_ID, Squad_Name, Mode, Difficulty, Team_Rating, Created_At
        FROM Saved_Squad
        WHERE User_ID = ?
        ORDER BY Created_At DESC
    ");
    $squadQuery->execute([$user_id]);
    $squads = $squadQuery->fetchAll(PDO::FETCH_ASSOC);
    // Open a selected squad
    if (isset($_GET['open'])) {
        if (preg_match('/^[0-9]+$/', $_GET['open']) && (int)$_GET['open'] > 0) {
            $squadID = (int)$_GET['open'];
            $openQuery = $conn->prepare("
                SELECT Squad_ID, Squad_Name, Mode, Difficulty, Team_Rating
                FROM Saved_Squad
                WHERE Squad_ID = ? AND User_ID = ?
            ");
            $openQuery->execute([$squadID, $user_id]);
            $openedSquad = $openQuery->fetch(PDO::FETCH_ASSOC);
            if ($openedSquad) {
                // Get the players of this squad
                $playersQuery = $conn->prepare("
                    SELECT
                        Squad_Player.Slot_Position,
                        Player.First_Name,
                        Player.Last_Name,
                        Player.Overall_Rating,
                        Player.Detailed_Position
                    FROM Squad_Player
                    INNER JOIN Player
                    ON Squad_Player.Player_ID = Player.Player_ID
                    WHERE Squad_Player.Squad_ID = ?
                    ORDER BY Squad_Player.Slot_Position
                ");
                $playersQuery->execute([$squadID]);
                $openedPlayers = $playersQuery->fetchAll(PDO::FETCH_ASSOC);
            } else {
                $openNotFound = true;
            }
        } else {
            $openNotFound = true;
        }
    }
} catch (PDOException $e) {
    $dbError = true;
}
?>
<!DOCTYPE html>
<html>
<head>
    <script src="JS/jquery-3.6.0.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Build Your Squad | Football Zone</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/CHOOSEMODBUILD.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <!-- Choose Mode and Difficulty -->
    <form method="post" action="Build_team.php" onsubmit="return startGame();">
        <div class="setupBox">
            <p class="topTag"><strong>PREMIER LEAGUE SQUAD BUILDER</strong></p>
            <h1 class="mainTitle">Build Your Squad</h1>
            <p class="subTitle">
                Choose your game mode and difficulty level to enter the pitch
            </p>
            <table class="modesTable">
                <tr>
                    <td class="modeCell">
                        <div class="modeCard" id="cardMystery" onclick="selectMode('mystery')">
                            <label class="modeHeader">
                                <input type="radio" name="mode" id="modeMystery" value="mystery">
                                <strong>Mystery Mode (Pass or Pick)</strong>
                            </label>
                            <p class="modePreview">
                                <strong>[ Player 1 ] - [ ? ] - [ ? ] - [ ? ]</strong>
                            </p>
                            <p class="modeDesc">
                                Only the first player card is revealed, while the other 3 cards stay hidden behind question
                                marks (?). Decide whether to pick the revealed player or pass to uncover the next card.
                            </p>
                        </div>
                    </td>
                    <td class="modeCell">
                        <div class="modeCard" id="cardNormal" onclick="selectMode('normal')">
                            <label class="modeHeader">
                                <input type="radio" name="mode" id="modeNormal" value="normal">
                                <strong>Normal Mode (Classic)</strong>
                            </label>
                            <p class="modePreview">
                                <strong>[ Card 1 ] - [ Card 2 ] - [ Card 3 ] - [ Card 4 ]</strong>
                            </p>
                            <p class="modeDesc">
                                All 4 player cards are revealed at the same time. Compare all available players freely and
                                pick the best one to boost your squad rating.
                            </p>
                        </div>
                    </td>
                </tr>
            </table>
            <div class="diffBox">
                <p class="diffLabel">
                    <strong>DIFFICULTY LEVEL</strong>
                </p>
                <select class="diffSelect" name="difficulty" id="diffSelect">
                    <option class="diffOpt" value="">Choose Difficulty</option>
                    <option class="diffOpt" value="easy">
                        Easy (Target: 70 - 80)
                    </option>
                    <option class="diffOpt" value="normal">
                        Normal (Target: 80 - 90)
                    </option>
                    <option class="diffOpt" value="hard">
                        Hard (Target: 90 - 95)
                    </option>
                </select>
            </div>
            <button class="playBtn" type="submit">
                <strong>PLAY</strong>
            </button>
        </div>
    </form>
    <!-- My Squads -->
    <div class="mySquads">
        <h2>My Squads</h2>
        <?php if ($dbError) { ?>
            <p>Saved squads are not available right now.</p>
        <?php } else { ?>
            <?php if (isset($_GET['msg'])) { ?>
                <?php
                switch ($_GET['msg']) {
                    case 'saved':
                        echo '<p>Squad saved successfully!</p>';
                        break;
                    case 'renamed':
                        echo '<p>Squad name updated successfully!</p>';
                        break;
                    case 'deleted':
                        echo '<p>Squad deleted successfully!</p>';
                        break;
                    case 'invalid':
                        echo '<p>Invalid request.</p>';
                        break;
                    case 'save_error':
                        echo '<p>Something went wrong. Please try again.</p>';
                        break;
                }
                ?>
            <?php } ?>
            <?php if (count($squads) == 0) { ?>
                <p>You have no saved squads yet.</p>
            <?php } else { ?>
                <?php foreach ($squads as $squad) { ?>
                    <div class="squadItem">
                        <h3>
                            <?php echo htmlspecialchars($squad['Squad_Name']); ?>
                        </h3>
                        <p>
                            Mode:
                            <?php echo htmlspecialchars($squad['Mode']); ?>
                        </p>
                        <p>
                            Difficulty:
                            <?php echo htmlspecialchars($squad['Difficulty']); ?>
                        </p>
                        <p>
                            Team Rating:
                            <?php echo htmlspecialchars($squad['Team_Rating']); ?>
                        </p>
                        <p>
                            Created:
                            <?php echo htmlspecialchars($squad['Created_At']); ?>
                        </p>
                        <!-- Open Squad -->
                        <form method="post" action="squad_action.php">
                            <input type="hidden" name="action" value="open">
                            <input type="hidden" name="squad_id"
                                value="<?php echo htmlspecialchars($squad['Squad_ID']); ?>">
                            <button type="submit">Open Squad</button>
                        </form>
                        <!-- Rename Squad -->
                        <form method="post" action="squad_action.php">
                            <input type="hidden" name="action" value="rename">
                            <input type="hidden" name="squad_id"
                                value="<?php echo htmlspecialchars($squad['Squad_ID']); ?>">
                            <input type="text" name="squad_name"
                                maxlength="30" placeholder="New squad name" required>
                            <button type="submit">Rename</button>
                        </form>
                        <!-- Delete Squad -->
                        <form method="post" action="squad_action.php"
                            onsubmit="return confirm('Are you sure you want to delete this squad?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="squad_id"
                                value="<?php echo htmlspecialchars($squad['Squad_ID']); ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </div>
                <?php } ?>
            <?php } ?>
            <!-- Show Opened Squad -->
            <?php if ($openNotFound) { ?>
                <p>Squad not found.</p>
            <?php } ?>
            <?php if ($openedSquad) { ?>
                <div class="openedSquad">
                    <h2>
                        <?php echo htmlspecialchars($openedSquad['Squad_Name']); ?>
                    </h2>
                    <p>
                        Team Rating:
                        <?php echo htmlspecialchars($openedSquad['Team_Rating']); ?>
                    </p>
                    <h3>Players</h3>
                    <?php foreach ($openedPlayers as $player) { ?>
                        <div class="squadPlayer">
                            <p>
                                Position:
                                <?php echo htmlspecialchars($player['Slot_Position']); ?>
                            </p>
                            <p>
                                Player:
                                <?php echo htmlspecialchars($player['First_Name'] . ' ' . $player['Last_Name']); ?>
                            </p>
                            <p>
                                Rating:
                                <?php echo htmlspecialchars($player['Overall_Rating']); ?>
                            </p>
                            <p>
                                Detailed Position:
                                <?php echo htmlspecialchars($player['Detailed_Position']); ?>
                            </p>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        <?php } ?>
    </div>
    <script src="JS/main.js"></script>
    <script src="JS/CHOOSEMODBUILD.js"></script>
</body>
</html>