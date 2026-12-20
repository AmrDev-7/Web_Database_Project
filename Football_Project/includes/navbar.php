<?php
// Shared navbar. Every page adds it at the top of <body> with:
//     include 'includes/navbar.php';   (inside a PHP tag)
// It reads the login cookies to choose which links to show.
$navLoggedIn = isset($_COOKIE["user_id"]);
$navIsAdmin = $navLoggedIn && $_COOKIE["role"] == "Admin";
?>
<nav class="navbar">
    <img src="images/logo2.jpg" alt="Banner" class="logo">
    <ul>
        <li><a href="home.php">Home</a></li>
        <li><a href="Higher_Lower.php">Higher or Lower</a></li>
        <li><a href="GuessThePlayer.php">Guess Player</a></li>
        <li><a href="CHOOSEMODBUILD.php">Build Team</a></li>
        <li><a href="Make_card.php">Make Card</a></li>
        <li><a href="1v1-cards.php">1v1 Card</a></li>
        <?php if ($navIsAdmin) { ?>
            <li><a href="admin.php">Admin</a></li>
        <?php } ?>
        <?php if ($navLoggedIn) { ?>
            <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_COOKIE["username"]); ?>)</a></li>
        <?php } else { ?>
            <li><a href="Login.php">Sign In</a></li>
        <?php } ?>
    </ul>
</nav>
