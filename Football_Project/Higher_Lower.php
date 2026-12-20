<?php
require 'includes/auth.php';   // must be logged in -> gives $user_id, $username, $role
require 'config/db.php';       // database connection -> $conn
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script src="JS/jquery-3.6.0.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Football League</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/Higher_Lower.css">
    <script src="JS/main.js"></script>
    
</head>

<body>

    <?php include 'includes/navbar.php'; ?>
    <div class="ModeSelection">
        <h1 class="intro-head">Higher or Lower Game</h1>
        <p class="intro-text">Guess whether the next football player's higher or lower than the current one.</p>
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
            <img src="images/price.jpg" alt="Fantasy Price Image" class="FantasyPriceImage">
            <div class="FantasyPriceModeText">
                <h2>Fantasy Price Mode</h2>
                <p>In this mode, you will be presented with two football players. Your task is to guess whether the next
                    player's fantasy price in the premier league is higher or lower than the current player's fantasy
                    price.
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
                <img id="LeftPlayerImg"
                    src="https://e3.365dm.com/25/01/1600x900/skynews-mo-salah-liverpool_6790690.jpg?20250103172715"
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
                <img id="RightPlayerImg"
                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS8egfthSmT9fLxfVHwvhoMpkkPexk6HmloS42qqSzCvA&s=10"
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
            <button id="PlayAgainButton" class="BackBtn">Play Again</button>
            <button id="ChangeModeButton" class="BackBtn">Change Mode</button>
        </div>
    </div>

    <script src="JS/Higher_Lower.js"></script>
</body>

</html>