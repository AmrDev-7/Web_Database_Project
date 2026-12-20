<?php
require 'includes/auth.php';   // must be logged in -> gives $user_id, $username, $role
require 'config/db.php';       // database connection -> $conn
?>
<!DOCTYPE html>
<html>

<head>
    <script src="JS/jquery-3.6.0.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Mode</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/CHOOSEMODBUILD.css">
</head>

<body>

    <?php include 'includes/navbar.php'; ?>

    <div class="setupBox">
        <p class="topTag"><strong>PREMIER LEAGUE SQUAD BUILDER</strong></p>
        <h1 class="mainTitle">Build Your Squad</h1>
        <p class="subTitle">Choose your game mode and difficulty level to enter the pitch</p>
        <table class="modesTable">
            <tr>
                <td class="modeCell">
                    <div class="modeCard" id="cardMystery" onclick="selectMode('mystery')">
                        <label class="modeHeader">
                            <input type="radio" name="mode" id="modeMystery" value="mystery">
                            <strong>Mystery Mode (Pass or Pick)</strong>
                        </label>
                        <p class="modePreview"><strong>[ Player 1 ] - [ ? ] - [ ? ] - [ ? ]</strong></p>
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
                        <p class="modePreview"><strong>[ Card 1 ] - [ Card 2 ] - [ Card 3 ] - [ Card 4 ]</strong></p>
                        <p class="modeDesc">
                            All 4 player cards are revealed at the same time. Compare all available players freely and
                            pick the best one to boost your squad rating.
                        </p>
                    </div>
                </td>
            </tr>
        </table>
        <div class="diffBox">
            <p class="diffLabel"><strong>DIFFICULTY LEVEL</strong></p>
            <select class="diffSelect" name="difficulty" id="diffSelect">
                <option class="diffOpt" value="">Choose Difficulty</option>
                <option class="diffOpt" value="easy">Easy (Target: 70 - 80)</option>
                <option class="diffOpt" value="normal">Normal (Target: 80 - 90)</option>
                <option class="diffOpt" value="hard">Hard (Target: 90 - 95)</option>
            </select>
        </div>
        <button class="playBtn" type="button" onclick="startGame()"><strong>PLAY</strong></button>
    </div>
    <script src="JS/main.js"></script>
    <script src="JS/CHOOSEMODBUILD.js"></script>
</body>

</html>