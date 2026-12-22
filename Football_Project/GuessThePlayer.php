<?php
require 'includes/auth.php';
require 'config/db.php';

// The score is saved by save_score.php (form at the end of the game, like the lab: form -> PHP file).
// save_score.php sends us back here with ?saved=1
$savedMsg = "";
if (isset($_GET["saved"])) {
    $savedMsg = "Your score was saved!";
}

// Get players from database
$stmt = $conn->query("
    SELECT
        Player.Player_ID,
        CONCAT(Player.First_Name, ' ', Player.Last_Name) AS Player_Name,
        Player.Image_URL,
        Team.Team_Name
    FROM Player
    LEFT JOIN Team
        ON Player.Current_Team_ID = Team.Team_ID
    WHERE Player.Image_URL IS NOT NULL
      AND Player.Image_URL != ''
    ORDER BY RAND()
");

$allPlayers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Select 5 random players
if (count($allPlayers) >= 5) {

    $gamePlayers = array_slice($allPlayers, 0, 5);

    foreach ($gamePlayers as $i => $player) {

        $wrongOptions = [];

        foreach ($allPlayers as $otherPlayer) {

            if ($otherPlayer["Player_ID"] != $player["Player_ID"]) {
                $wrongOptions[] = $otherPlayer["Player_Name"];
            }
        }

        shuffle($wrongOptions);

        $options = array_slice($wrongOptions, 0, 3);

        $options[] = $player["Player_Name"];

        shuffle($options);

        $gamePlayers[$i]["Options"] = $options;
    }

} else {
    $gamePlayers = [];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Guess the Player | Football Zone</title>

    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/GuessThePlayer.css">

    <script src="JS/jquery-3.6.0.min.js"></script>
    <script src="JS/main.js"></script>
</head>

<body>

    <?php include 'includes/navbar.php'; ?>

    <div class="game-container">

        <h1>Guess the Player</h1>
        <p>Guess the Premier League Player!</p>

        <?php if ($savedMsg != "") { ?>
            <p class="saved-msg"><?php echo $savedMsg; ?></p>
        <?php } ?>

        <?php if (count($gamePlayers) < 5) { ?>

            <p>Not enough players with images in the database.</p>

        <?php } else { ?>

            <p id="question">Question: 1 / 5</p>

            <p id="score">Score: 0</p>

            <div class="player-section">

                <h2>Who is this player?</h2>

                <div id="player-image">
                    <img id="playerPhoto" src="" alt="Football Player">
                </div>

            </div>

            <div id="options">

                <button onclick="checkAnswer(0)" id="option0"></button>

                <button onclick="checkAnswer(1)" id="option1"></button>

                <button onclick="checkAnswer(2)" id="option2"></button>

                <button onclick="checkAnswer(3)" id="option3"></button>

            </div>

            <button id="hintButton" onclick="showHint()">Hint</button>

            <p id="hint"></p>

            <p id="result"></p>

            <button id="nextButton" onclick="nextQuestion()" hidden>
                Next Question
            </button>

            <h2 id="finalScore"></h2>

            <!-- Save the score: a normal form sent to save_score.php (game_name = Guess). The JS fills the score. -->
            <form id="saveScoreForm" action="save_score.php" method="post" hidden>
                <input type="hidden" name="game_name" value="Guess">
                <input type="hidden" name="score" id="scoreInput" value="0">
                <button type="submit" id="saveButton">Save Score</button>
            </form>

            <button id="restartButton" onclick="restartGame()" hidden>
                Play Again
            </button>

            <script>
                // the 5 questions from the database (name, photo, club, 4 options), before the game file
                let players = <?php echo json_encode($gamePlayers); ?>;
            </script>

            <script src="JS/GuessThePlayer.js"></script>

        <?php } ?>

    </div>

</body>
</html>