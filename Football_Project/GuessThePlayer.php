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

    <title>Guess the Player</title>

    <link rel="stylesheet" href="CSS/GuessThePlayer.css">

    <!--for navbar-->
    <script src="JS/main.js"></script>
    <link rel="stylesheet" href="CSS/style.css">
    <!-- ------------------------------------ -->
</head>

<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="game-container">

        <h1>Guess the Player</h1>

        <p>Guess the Premier League Player!</p>

        <div class="game-info">

            <p id="question">Question: 1 / 5</p>

            <p id="score">Score: 0</p>

        </div>

        <div class="player-section">

            <h2>Who is this player?</h2>

            <div id="player-image">

                <img id="playerPhoto" src="images/salah.jpg" alt="Football Player">

            </div>

        </div>

        <div id="options">

            <button onclick="checkAnswer(0)" id="option0">Player 1</button>

            <button onclick="checkAnswer(1)" id="option1">Player 2</button>

            <button onclick="checkAnswer(2)" id="option2">Player 3</button>

            <button onclick="checkAnswer(3)" id="option3">Player 4</button>

        </div>

        <p id="result"></p>

        <button id="nextButton" onclick="nextQuestion()" hidden>
            Next Question
        </button>

        <h2 id="finalScore"></h2>

        <button id="restartButton" onclick="restartGame()" hidden>
            Play Again
        </button>

    </div>

    <script src="JS/GuessThePlayer.js"></script>

</body>

</html>