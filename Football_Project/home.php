<?php
require 'config/db.php' // 3shan lw fe 2 bnfs el  name mybwzsh esm eluser
; 

$username = "";
if (isset($_COOKIE["username"])) {
    $username = $_COOKIE["username"];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script src="JS/jquery-3.6.0.min.js"></script>
    <script src="JS/home.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Football Game Hub</title>
  <link rel="stylesheet" href="CSS/style.css">
  <link rel="stylesheet" href="CSS/home.css">
  <script src="JS/main.js"></script>
</head>

<body>


  <?php include 'includes/navbar.php'; ?>


    
  <main>
    <h1>Welcome to Football League!</h1>
    <p class="intro">
      Play, compete, and create — choose your game and test your football knowledge.
    </p>


        <div class="welcome">
      <?php // if the name is not empty the user is logged in ?>
      <?php if ($username != "") { ?>
        <?php // htmlspecialchars shows special characters as text(<>!@#$!) so they don't run as code ?>
        <p>Welcome, <?php echo htmlspecialchars($username); ?>!</p>
      <?php } else { ?>
        <a href="Login.php" class="play">Login</a>
      <?php } ?>
    </div>

   



    <div class="game"id="game1">
      <div class="card">
        <img src="images/Home_H-L.png" alt="Higher or Lower">
        <div>
          <h2>Higher or Lower</h2>
          <p>
            Test your Premier League knowledge across three exciting modes: Career Goals, Career Assists, and Fantasy
            Price.
          </p>
          <a href="Higher_Lower.php" class="play">Play Now</a>
        </div>
      </div>
      <div class="info">
        <h3>How to play</h3>
        <p>Guess whether the next player's stat is higher or lower than the current one.</p>
        <ul>
          <li>Pick a mode: Goals, Assists, or Fantasy Price</li>
          <li>Compare the two Premier League players</li>
          <li>Keep your streak going and beat your high score</li>
        </ul>
      </div>
    </div>


    <div class="game"id="game2">
      <div class="card">
        <img src="images/Home_GuThPlayer.png" alt="Guess the Player">
        <div>
          <h2>Guess the Player</h2>
          <p>
            Can you recognize Premier League stars just from their photo? Challenge yourself across 5 quick rounds.
          </p>
          <a href="GuessThePlayer.php" class="play">Play Now</a>
        </div>
      </div>
      <div class="info">
        <h3>How to play</h3>
        <p>Identify the football player shown on the screen and build your score.</p>
        <ul>
          <li>Look closely at the player's photo</li>
          <li>Choose the right name out of four options</li>
          <li>Score as many correct answers as you can out of 5</li>
        </ul>
      </div>
    </div>


    <div class="game" id="game3">
      <div class="card">
        <img src="images/Home_BulSquad.png" alt="Build Team">
        <div>
          <h2>Build Your Squad</h2>
          <p>
            Draft the ultimate Premier League lineup by picking the strongest player cards across different modes and
            difficulties.
          </p>
          <a href="CHOOSEMODBUILD.php" class="play">Play Now</a>
        </div>
      </div>
      <div class="info">
        <h3>How to play</h3>
        <p>Assemble the highest-rated squad possible to dominate the pitch.</p>
        <ul>
          <li>Choose Normal Mode or Mystery Mode (Pass or Pick)</li>
          <li>Select your preferred difficulty level</li>
          <li>Pick the best cards to boost your overall squad rating</li>
        </ul>
      </div>
    </div>


    <div class="game" id="game4">
      <div class="card">
        <img src="images/Home_MakeCard.png" alt="Make Card">
        <div>
          <h2>Make Your Card</h2>
          <p>
            Design your very own custom football player card with personalized stats, club, position, and overall
            rating.
          </p>
          <a href="Make_card.php" class="play">Create Now</a>
        </div>
      </div>
      <div class="info">
        <h3>How to play</h3>
        <p>Customize every detail to bring your dream player card to life.</p>
        <ul>
          <li>Enter the player's name, club, and position</li>
          <li>Upload a photo and customize the stats and rating</li>
          <li>Preview your custom card ready to share</li>
        </ul>
      </div>
    </div>


    <div class="game" id="game5">
      <div class="card">
        <img src="images/Home_1v1Cards.png" alt="1v1 Cards">
        <div>
          <h2>1v1 Cards</h2>
          <p>
            Face off in a head-to-head card battle by picking hidden player cards for every position on the pitch.
          </p>
          <a href="1v1-cards.php" class="play">Play Now</a>
        </div>
      </div>
      <div class="info">
        <h3 id="how1">How to play</h3>
        <p>Pick hidden player cards, one for each position, and beat your opponent.</p>
        <ul>
          <li>Choose one face-down card per position</li>
          <li>Your opponent picks a card for the same spot</li>
          <li>The higher rating wins the point</li>
        </ul>
      </div>
    </div>
      <h2 class="board-title">Leaderboard</h2>
    <div class="leaderboard">
      <?php // $game HL_goals , HL_Assists .... all the name of the games the oppisite is the value of it 
      $games = array(  
          "HL_Goals" => "Higher or Lower: Goals",
          "HL_Assists" => "Higher or Lower: Assists",
          "HL_Value" => "Higher or Lower: Price",
          "Guess" => "Guess the Player",
          "BuildSquad" => "Build Your Squad",
          "1v1" => "1v1 Cards"
      );

      try {

      // trying the code if the databaes has an  error we go to catch
          $stmt = $conn->prepare("SELECT Users.Username, Game_Score.Score 
              FROM Game_Score
              JOIN Users ON Game_Score.User_ID = Users.User_ID
              WHERE Game_Score.Game_Name = ?
              ORDER BY Game_Score.Score DESC
              LIMIT 5");

          foreach ($games as $gameName => $gameTitle) {
              $stmt->execute([$gameName]);
              $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

              echo "<div class='board'>";
              echo "<h3>" . $gameTitle . "</h3>";
              echo "<ol>";
              foreach ($rows as $row) {
                  echo "<li>" . htmlspecialchars($row["Username"]) . " - " . $row["Score"] . "</li>";
              }
              echo "</ol>";
              if (count($rows) == 0) {
                  echo "<p>No scores yet</p>";
              }
              echo "</div>";
          }
      } catch (PDOException $e) {
          echo "<p>Could not load the leaderboard.</p>";
      }
      ?>
    </div>
  </main>

</body>

</html>