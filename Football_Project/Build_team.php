<?php
require 'includes/auth.php';
require 'config/db.php';
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: CHOOSEMODBUILD.php");
    exit;
}
$mode = "";
$diff = "";
if (isset($_POST["mode"])) {
    $mode = $_POST["mode"];
}
if (isset($_POST["difficulty"])) {
    $diff = $_POST["difficulty"];
}
if (($mode != "normal" && $mode != "mystery") ||
    ($diff != "easy" && $diff != "normal" && $diff != "hard")) {
    header("Location: CHOOSEMODBUILD.php");
    exit;
}
try {
    $playerQuery = $conn->prepare("
        SELECT
            Player_ID AS player_id,
            Last_Name AS short_name,
            Overall_Rating AS rating,
            Detailed_Position AS player_position,
            Image_URL AS image_url
        FROM Player
        WHERE Overall_Rating IS NOT NULL
        AND Detailed_Position IS NOT NULL
        ORDER BY Player_ID
    ");
    $playerQuery->execute();
    $players = $playerQuery->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Player data is not available yet.";
    exit;
}
if (!$players) {
    echo "No player data found.";
    exit;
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
    <link rel="stylesheet" href="CSS/Build_team.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <table class="allside">
        <tr>
            <td class="left">
                <div class="pitch">
                    <table class="pos">
                        <tr>
                            <td class="col3 down">
                                <div class="card" id="slot0" onclick="selectSlot(0, 'LW')">
                                    <p class="take" id="rate0">+</p>
                                    <p class="name" id="name0">Pick</p>
                                </div>
                                <p class="posP">LW</p>
                            </td>
                            <td class="col3">
                                <div class="card" id="slot1" onclick="selectSlot(1, 'ST')">
                                    <p class="take" id="rate1">+</p>
                                    <p class="name" id="name1">Pick</p>
                                </div>
                                <p class="posP">ST</p>
                            </td>
                            <td class="col3 down">
                                <div class="card" id="slot2" onclick="selectSlot(2, 'RW')">
                                    <p class="take" id="rate2">+</p>
                                    <p class="name" id="name2">Pick</p>
                                </div>
                                <p class="posP">RW</p>
                            </td>
                        </tr>
                    </table>
                    <table class="pos">
                        <tr>
                            <td class="col3 down">
                                <div class="card" id="slot3" onclick="selectSlot(3, 'CM')">
                                    <p class="take" id="rate3">+</p>
                                    <p class="name" id="name3">Pick</p>
                                </div>
                                <p class="posP">CM</p>
                            </td>
                            <td class="col3">
                                <div class="card" id="slot4" onclick="selectSlot(4, 'CAM')">
                                    <p class="take" id="rate4">+</p>
                                    <p class="name" id="name4">Pick</p>
                                </div>
                                <p class="posP">CAM</p>
                            </td>
                            <td class="col3 down">
                                <div class="card" id="slot5" onclick="selectSlot(5, 'CM')">
                                    <p class="take" id="rate5">+</p>
                                    <p class="name" id="name5">Pick</p>
                                </div>
                                <p class="posP">CM</p>
                            </td>
                        </tr>
                    </table>
                    <table class="pos">
                        <tr>
                            <td class="col4">
                                <div class="card" id="slot6" onclick="selectSlot(6, 'LB')">
                                    <p class="take" id="rate6">+</p>
                                    <p class="name" id="name6">Pick</p>
                                </div>
                                <p class="posP">LB</p>
                            </td>
                            <td class="col4 down">
                                <div class="card" id="slot7" onclick="selectSlot(7, 'CB')">
                                    <p class="take" id="rate7">+</p>
                                    <p class="name" id="name7">Pick</p>
                                </div>
                                <p class="posP">CB</p>
                            </td>
                            <td class="col4 down">
                                <div class="card" id="slot8" onclick="selectSlot(8, 'CB')">
                                    <p class="take" id="rate8">+</p>
                                    <p class="name" id="name8">Pick</p>
                                </div>
                                <p class="posP">CB</p>
                            </td>
                            <td class="col4">
                                <div class="card" id="slot9" onclick="selectSlot(9, 'RB')">
                                    <p class="take" id="rate9">+</p>
                                    <p class="name" id="name9">Pick</p>
                                </div>
                                <p class="posP">RB</p>
                            </td>
                        </tr>
                    </table>
                    <table class="posLast">
                        <tr>
                            <td>
                                <div class="card" id="slot10" onclick="selectSlot(10, 'GK')">
                                    <p class="take" id="rate10">+</p>
                                    <p class="name" id="name10">Pick</p>
                                </div>
                                <p class="posP">GK</p>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
            <td class="right">
                <div class="boerd">
                    <div class="ratboerd">
                        <p class="modeBadge" id="modeBadge">NORMAL • NORMAL</p>
                        <table class="scoreTable">
                            <tr>
                                <td>
                                    <p class="lab"><strong>Team Rat</strong></p>
                                    <p class="ratNum" id="teamRat"><strong>0</strong></p>
                                </td>
                                <td>
                                    <p class="lab"><strong>Target</strong></p>
                                    <p class="targetNum" id="targetRat"><strong>--</strong></p>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="chooseboerd">
                        <p class="chooseplayer" id="chooseTitle">
                            <strong>Choose Player</strong>
                        </p>
                        <div class="pick" id="pick0" onclick="choosePlayer(0)">
                            <p class="pickRate" id="pickRate0"></p>
                            <p class="pickp" id="pickName0"><strong>Select</strong></p>
                        </div>
                        <div class="pick" id="pick1" onclick="choosePlayer(1)">
                            <p class="pickRate" id="pickRate1"></p>
                            <p class="pickp" id="pickName1"><strong>Select</strong></p>
                        </div>
                        <div class="pick" id="pick2" onclick="choosePlayer(2)">
                            <p class="pickRate" id="pickRate2"></p>
                            <p class="pickp" id="pickName2"><strong>Select</strong></p>
                        </div>
                        <div class="pick" id="pick3" onclick="choosePlayer(3)">
                            <p class="pickRate" id="pickRate3"></p>
                            <p class="pickp" id="pickName3"><strong>Select</strong></p>
                        </div>
                        <button class="passBtn" id="passBtn" type="button" onclick="passPlayer()">
                            <strong>Pass</strong>
                        </button>
                    </div>
                    <button class="reset" type="button" onclick="resetGame()">
                        <strong>Reset</strong>
                    </button>
                    <button class="backBtn" type="button" onclick="goBack()">
                        <strong>Change Mode</strong>
                    </button>
                </div>
            </td>
        </tr>
    </table>
    <div class="modalOverlay" id="resultModal">
        <div class="modalBox">
            <h2 class="modalTitle" id="modalTitle">YOU WIN!</h2>
            <p class="modalMsg" id="modalMsg"></p>
            <form method="post" action="squad_action.php" id="saveSquadForm">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="mode" id="saveMode"
                    value="<?php echo htmlspecialchars($mode); ?>">
                <input type="hidden" name="difficulty" id="saveDifficulty"
                    value="<?php echo htmlspecialchars($diff); ?>">
                <input type="hidden" name="team_rating" id="saveTeamRating">
                <p>Squad Name</p>
                <input
                    type="text"
                    name="squad_name"
                    id="squadName"
                    maxlength="30"
                    placeholder="Enter squad name"
                    required
                >
                <input type="hidden" name="players[]" id="savePlayer0">
                <input type="hidden" name="players[]" id="savePlayer1">
                <input type="hidden" name="players[]" id="savePlayer2">
                <input type="hidden" name="players[]" id="savePlayer3">
                <input type="hidden" name="players[]" id="savePlayer4">
                <input type="hidden" name="players[]" id="savePlayer5">
                <input type="hidden" name="players[]" id="savePlayer6">
                <input type="hidden" name="players[]" id="savePlayer7">
                <input type="hidden" name="players[]" id="savePlayer8">
                <input type="hidden" name="players[]" id="savePlayer9">
                <input type="hidden" name="players[]" id="savePlayer10">
                <input type="hidden" name="slots[]" id="saveSlot0">
                <input type="hidden" name="slots[]" id="saveSlot1">
                <input type="hidden" name="slots[]" id="saveSlot2">
                <input type="hidden" name="slots[]" id="saveSlot3">
                <input type="hidden" name="slots[]" id="saveSlot4">
                <input type="hidden" name="slots[]" id="saveSlot5">
                <input type="hidden" name="slots[]" id="saveSlot6">
                <input type="hidden" name="slots[]" id="saveSlot7">
                <input type="hidden" name="slots[]" id="saveSlot8">
                <input type="hidden" name="slots[]" id="saveSlot9">
                <input type="hidden" name="slots[]" id="saveSlot10">
                <button class="modalPlayBtn" type="submit">
                    <strong>Save Squad</strong>
                </button>
            </form>
            <button class="modalPlayBtn" type="button" onclick="resetGame()">
                <strong>Play Again</strong>
            </button>
            <button class="modalBackBtn" type="button" onclick="goBack()">
                <strong>Change Mode</strong>
            </button>
        </div>
    </div>
    <script>
        var selectedMode = <?php echo json_encode($mode); ?>;
        var selectedDifficulty = <?php echo json_encode($diff); ?>;
        var playersData = <?php echo json_encode($players); ?>;
    </script>
    <script src="JS/main.js"></script>
    <script src="JS/Build_team.js"></script>
</body>
</html>