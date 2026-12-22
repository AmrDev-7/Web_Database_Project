<?php
require 'includes/auth.php';   // must be logged in -> gives $user_id, $username, $role
require 'config/db.php';       // database connection -> $conn

// Step 3.1: the players come from the database (Player table) instead of the array in the JS file.
// AS gives every column the same name the JS file already uses (name, club, goals, assists, price, img).
// LEFT JOIN keeps the players who have no current team (retired legends): their club comes back as NULL.
$players = $conn->query("SELECT CONCAT(p.First_Name, ' ', p.Last_Name) AS name,
                                t.Team_Name AS club,
                                p.Total_Career_Goals AS goals,
                                p.Total_Career_Assists AS assists,
                                p.Market_Value AS price,
                                p.Image_URL AS img
                         FROM Player p LEFT JOIN Team t ON p.Current_Team_ID = t.Team_ID")->fetchAll(PDO::FETCH_ASSOC);

// Step 3.2: this user's high score in every mode comes from the Game_Score table (not from the browser).
// MAX(Score) + GROUP BY Game_Name = the best score of each mode, for this user only.
$stmt = $conn->prepare("SELECT Game_Name, MAX(Score) AS best
                        FROM Game_Score
                        WHERE User_ID = ? AND Game_Name IN ('HL_Goals', 'HL_Assists', 'HL_Value')
                        GROUP BY Game_Name");
$stmt->execute([$user_id]);
$bestRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// put each best score under the mode name the JS file uses (goals, assists, price); 0 if never played
$bestScores = ["goals" => 0, "assists" => 0, "price" => 0];
foreach ($bestRows as $row) {
    switch ($row["Game_Name"]) {
        case "HL_Goals":
            $bestScores["goals"] = (int) $row["best"];
            break;
        case "HL_Assists":
            $bestScores["assists"] = (int) $row["best"];
            break;
        case "HL_Value":
            $bestScores["price"] = (int) $row["best"];
            break;
    }
}

// Step 3.3: save_score.php sends us back here with ?saved=1 after it saved the score
$savedMsg = "";
if (isset($_GET["saved"])) {
    $savedMsg = "Your score was saved!";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script src="JS/jquery-3.6.0.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Higher or Lower | Football Zone</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/Higher_Lower.css">
    <script src="JS/main.js"></script>
    
</head>

<body>

    <?php include 'includes/navbar.php'; ?>
    <div class="ModeSelection">
        <h1 class="intro-head">Higher or Lower Game</h1>
        <p class="intro-text">Guess whether the next football player's higher or lower than the current one.</p>
        <?php if ($savedMsg != "") { ?>
            <p class="SavedMsg"><?php echo $savedMsg; ?></p>
        <?php } ?>
        <div class="GoalsMode">
            <img src="images/Goals.jpg" alt="Goals Image" class="GoalsImage">
            <div class="GoalsModeText">
                <h2>Goals Mode</h2>
                <p>In this mode, you will be presented with two football players. Your task is to guess whether the next
                    player's total goals scored in their premier league career is higher or lower than the current
                    player's
                    total goals.
                </p>
                <button id="PlayGoalsButton" class="PlayButton">Play</button>
            </div>
        </div>
        <div class="AssistsMode">

            <div class="AssistsModeText">
                <h2>Assists Mode</h2>
                <p>In this mode, you will be presented with two football players. Your task is to guess whether the next
                    player's total assists made in their premier league career is higher or lower than the current
                    player's
                    total assists.
                </p>
                <button id="PlayAssistsButton" class="PlayButton">Play</button>
            </div>
            <img src="images/Assists.jpg" alt="Assists Image" class="AssistsImage">
        </div>
        <div class="FantasyPriceMode">
            <img src="images/price.jpg" alt="Market Value Image" class="FantasyPriceImage">
            <div class="FantasyPriceModeText">
                <h2>Market Value Mode</h2>
                <p>In this mode, you will be presented with two football players. Your task is to guess whether the next
                    player's market value (in million euros) is higher or lower than the current player's market
                    value.
                </p>
                <button id="PlayFantasyPriceButton" class="PlayButton">Play</button>
            </div>
        </div>
    </div>
    <div class="GamePlay hidden" id="GamePlay">

        <div class="GameHeader">
            <h2 id="GameModeTitle">Goals Mode</h2>
            <div class="ScoreBox">
                <span>Score: <strong id="CurrentScore">0</strong></span>
                <span>High Score: <strong id="HighScore">0</strong></span>
            </div>
        </div>

        <div class="GameArena">

            <div class="PlayerCard" id="LeftCard">
                <img id="LeftPlayerImg" src="images/logo2.jpg"
                    class="PlayerImg">
                <h3 id="LeftPlayerName">Mohamed Salah</h3>
                <p id="LeftPlayerClub" class="PlayerClub">Liverpool</p>
                <div class="StatBox">
                    <span id="LeftPlayerStat" class="StatValue">165</span>
                    <span id="LeftPlayerLabel" class="StatLabel">Career Goals</span>
                </div>
            </div>

            <div class="VsBadge" id="VsBadge">VS</div>

            <div class="PlayerCard" id="RightCard">
                <img id="RightPlayerImg" src="images/logo2.jpg"
                    class="PlayerImg">
                <h3 id="RightPlayerName">Erling Haaland</h3>
                <p id="RightPlayerClub" class="PlayerClub">Manchester City</p>

                <div class="GusssButton" id="GussButton">
                    <p id="QuestionText" class="QuestionText">has ...goals than Mohamed Salah</p>
                    <button id="HigherButton" class="HigherBtn">Higher ▲</button>
                    <button id="LowerButton" class="LowerBtn">Lower ▼</button>
                </div>

                <div class="StatBox hidden" id="RightStatBox">
                    <span id="RightPlayerStat" class="StatValue">0</span>
                    <span id="RightStatLabel" class="StatLabel">Career Goals</span>
                </div>
            </div>
        </div>
        <button id="BackToModesButton" class="BackBtn">Back to Modes</button>
    </div>

    <div class="GameOverModal hidden" id="GameOverModal">
        <div class="ModalContent">
            <h2>Game Over!</h2>
            <p id="GameOverText">Wrong guess!</p>
            <div class="FinalScores">
                <span>Score: <strong id="FinalScore">0</strong></span>
                <span>High Score: <strong id="FinalHighScore">0</strong></span>
            </div>
            <!-- Step 3.3: send the score to save_score.php (like the lab: a form sent to a PHP file).
                 The JS fills the 2 hidden inputs when the game ends. -->
            <form action="save_score.php" method="post" class="SaveScoreForm">
                <input type="hidden" name="game_name" id="GameNameInput" value="HL_Goals">
                <input type="hidden" name="score" id="ScoreInput" value="0">
                <button type="submit" class="BackBtn SaveBtn">Save Score</button>
            </form>
            <button id="PlayAgainButton" class="BackBtn">Play Again</button>
            <button id="ChangeModeButton" class="BackBtn">Change Mode</button>
        </div>
    </div>

    <!-- the players from the database, as a JavaScript array, BEFORE the game file that uses them -->
    <script>
        const players = <?php echo json_encode($players); ?>;
        const savedBest = <?php echo json_encode($bestScores); ?>;
    </script>
    <script src="JS/Higher_Lower.js"></script>
</body>

</html>