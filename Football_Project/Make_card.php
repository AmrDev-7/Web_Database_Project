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

    <link rel="stylesheet" href="CSS/make_card.css">
    <link rel="stylesheet" href="CSS/style.css">
    <title>Make Your Card</title>
</head>

<body>


    <?php include 'includes/navbar.php'; ?>


    <div class="header">
        <h1>Make Your Pro Card</h1>
        <p>Click any stat, name, or photo to customize — or try your luck with Random Card!</p>
    </div>


    <div class="card-template" id="card-to-download">
        <img src="images/card.png" alt="Card Template" class="bg-img">

        <input type="text" class="rating" id="card-ovr" value="85" maxlength="3">
        <input type="text" class="position" id="card-pos" value="ST" maxlength="3">

        <div class="photo-wrapper">
            <label for="photo-input" class="photo-area" id="drop-area" title="Click or drag to change photo">
                <span id="photo-placeholder">Drag or Click<br>Your Photo</span>
                <img src="" alt="" id="card-photo" style="display: none;">
            </label>
            <button type="button" id="remove-photo-btn" title="Remove photo" style="display: none;">&times;</button>
        </div>
        <input type="file" id="photo-input" accept="image/*" style="display: none;">

        <input type="text" class="player-name" value="YOUR NAME" maxlength="15">

        <div class="stats">
            <div><input type="number" class="stat-num" value="85" min="1" max="99"> PAC</div>
            <div><input type="number" class="stat-num" value="85" min="1" max="99"> DRI</div>
            <div><input type="number" class="stat-num" value="85" min="1" max="99"> SHO</div>
            <div><input type="number" class="stat-num" value="85" min="1" max="99"> DEF</div>
            <div><input type="number" class="stat-num" value="85" min="1" max="99"> PAS</div>
            <div><input type="number" class="stat-num" value="85" min="1" max="99"> PHY</div>
        </div>
    </div>


    <div class="actions-box">
        <button type="button" id="random-btn">Random Card</button>
        <button type="button" id="download-btn">Download Card</button>
    </div>


    <div class="tips-box">
        <h3>How to play & customize:</h3>
        <ul>
            <li>Click on the rating, position, or stats to type your numbers.</li>
            <li>Click <b>Random Card</b> to spin random pro stats and position.</li>
            <li>Click or drag your photo into the card, then hit <b>Download Card</b>.</li>
        </ul>
    </div>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="JS/main.js"></script>
    <script src="JS/Make_card.js"></script>
</body>

</html>