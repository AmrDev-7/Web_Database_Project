<?php
require 'includes/auth.php';
require 'config/db.php';

$positions = array(
    "LW" => "LW", "ST" => "ST", "RW" => "RW",
    "CM1" => "CM", "CAM" => "CAM", "CM2" => "CM",
    "LB" => "LB", "CB1" => "CB", "CB2" => "CB", "RB" => "RB",
    "GK" => "GK"
);
$playersByPosition = array();

try {
    $stmt = $conn->prepare("SELECT p.Player_ID AS id,
            CONCAT(p.First_Name, ' ', p.Last_Name) AS name,
            t.Team_Name AS club,
            p.Overall_Rating AS rating,
            p.Image_URL AS photo
        FROM Player p
        LEFT JOIN Team t ON p.Current_Team_ID = t.Team_ID
        WHERE p.Detailed_Position = ?");

    foreach ($positions as $slotName => $position) {
        $stmt->execute([$position]);
        $playersByPosition[$slotName] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    echo "Could not load the players.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script src="JS/jquery-3.6.0.min.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>1v1 Cards | Football Zone</title>
  <link rel="stylesheet" href="CSS/style.css">
  <link rel="stylesheet" href="CSS/1v1-cards.css">
  <script src="JS/main.js" defer></script>
<script>const playersByPosition = <?php echo json_encode($playersByPosition); ?>;</script>
  <script src="JS/1v1-cards.js" defer></script>
</head>

<body>

  <?php include 'includes/navbar.php'; ?>

  <main>

    <section id="pitch-view">
      <h1>1v1 Cards</h1>
      <p class="note">Click a position to pick your player. <span id="progress">Picked 0 / 11</span></p>

      <div class="pitch">
        <div class="mark center-circle"></div>
        <div class="mark center-spot"></div>
        <div class="mark penalty-arc"></div>
        <div class="mark box"></div>
        <div class="mark small-box"></div>
        <div class="mark penalty-spot"></div>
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
        <div class="slot choice"></div>
        <div class="slot choice"></div>
        <div class="slot choice"></div>
      </div>

      <div class="your-pick">
        <p class="pick-label">Your player</p>
        <div id="selected-card" class="slot selected"></div>
      </div>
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
<form id="save-form" action="save_score.php" method="post">
  <input type="hidden" name="game_name" value="1v1">
  <input type="hidden" name="score" id="scoreInput">
  <button type="submit" class="pill-btn">Save Score</button>
</form>
      <button id="again-btn" class="pill-btn">Try again</button>
    </section>

  </main>

</body>
</html>