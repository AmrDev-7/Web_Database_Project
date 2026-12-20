<?php
// Login page: checks the username and password in the Users table,
// then saves the user in 3 cookies (lecture 11) so the other pages know who he is.
require 'config/db.php';

$error = "";
$typedName = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $typedName = test_input($_POST["username"]);
    $typedPassword = $_POST["password"];

    if (empty($typedName) || empty($typedPassword)) {
        $error = "Please enter your username and password";
    } else {
        $stmt = $conn->prepare("SELECT User_ID, Username, Role FROM Users WHERE Username = ? AND Password = ?");
        $stmt->execute([$typedName, $typedPassword]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // cookies must be sent before any HTML; they stay for one day, "/" = the whole site
            $oneDay = time() + 86400;
            setcookie("user_id", $user["User_ID"], $oneDay, "/");
            setcookie("username", $user["Username"], $oneDay, "/");
            setcookie("role", $user["Role"], $oneDay, "/");
            header("Location: home.php");
            exit;
        } else {
            $error = "Wrong username or password";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script src="JS/jquery-3.6.0.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Football League</title>
    <link rel="stylesheet" href="CSS/style.css">
    <script src="JS/main.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="login_body">

    <?php include 'includes/navbar.php'; ?>
    <div class="login_containor">
        <form action="Login.php" method="post">
            <fieldset class="login_fieldset">
                <h1>Login</h1>

                <?php if ($error != "") { ?>
                    <p class="login_error"><?php echo $error; ?></p>
                <?php } ?>

                <label for="username"><b>Username</b></label>
                <div class="input-box">
                    <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($typedName); ?>"> <br>
                    <i class="fa-solid fa-user"></i>
                </div>

                <label for="password"><b>Password</b></label>
                <div class="input-box">
                    <input type="password" name="password" id="password"> <br>
                    <i class="fa-solid fa-lock"></i>
                </div>

                <div class="buttons-container">
                    <input type="submit" value="Login">
                </div>

                <label for="register"><b>Don't have an account? <a class="change"
                            href="register.php">register</a>
                    </b></label>
            </fieldset>
        </form>
    </div>
</body>

</html>