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
  <title>1v1 Cards</title>
  <link rel="stylesheet" href="CSS/style.css">
  <link rel="stylesheet" href="CSS/1v1-cards.css">
  <script src="JS/main.js" defer></script>
  <script src="JS/players.js" defer></script>
  <script src="JS/1v1-cards.js" defer></script>
</head>

<body>

  <?php include 'includes/navbar.php'; ?>

  <main>

    <section id="pitch-view">
      <h1>1v1 Cards</h1>
      <p class="note">Click a position to pick your player. <span id="progress">Picked 0 / 11</span></p>

      <div class="pitch">
        <div class="line">
          <div class="slot" data-pos="LW">LW</div>
          <div class="slot" data-pos="ST">ST</div>
          <div class="slot" data-pos="RW">RW</div>
        </div>
        <div class="line">
          <div class="slot" data-pos="CM1">CM</div>
          <div class="slot" data-pos="CAM">CAM</div>
          <div class="slot" data-pos="CM2">CM</div>
        </div>
        <div class="line">
          <div class="slot" data-pos="LB">LB</div>
          <div class="slot" data-pos="CB1">CB</div>
          <div class="slot" data-pos="CB2">CB</div>
          <div class="slot" data-pos="RB">RB</div>
        </div>
        <div class="line">
          <div class="slot" data-pos="GK">GK</div>
        </div>
      </div>
    </section>

    <section id="stage-view" class="hidden">
      <button id="back-btn" class="pill-btn">&larr; back to pitch</button>
      <p id="stage-msg"></p>

      <div class="choices">
        <div class="slot choice gold"></div>
        <div class="slot choice red"></div>
        <div class="slot choice purple"></div>
      </div>

      <div id="selected-card" class="slot selected"></div>
      <div class="pedestal"></div>
    </section>

    <section id="results-view" class="hidden">
      <h1>Match Result</h1>
      <h2 id="result-text"></h2>
      <p id="result-score"></p>

      <div class="result-head">
        <span>You</span>
        <span></span>
        <span>Bot</span>
      </div>
      <div id="result-list"></div>

      <button id="again-btn" class="pill-btn">Try again</button>
    </section>

  </main>

</body>
</html>