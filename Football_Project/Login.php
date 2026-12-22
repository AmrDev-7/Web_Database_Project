<?php
// Login page: shows the form only. The form is sent to login_action.php (like our lab: form.html -> insert.php).
// If the login failed, login_action.php sends us back here with ?error=... in the link.
$error = "";
if (isset($_GET["error"])) {
    switch ($_GET["error"]) {
        case "empty":
            $error = "Please enter your username and password";
            break;
        case "wrong":
            $error = "Wrong username or password";
            break;
    }
}


// register_action.php sends new users here with ?registered=1
$success = "";
if (isset($_GET["registered"])) {
    $success = "Account created! You can log in now";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script src="JS/jquery-3.6.0.min.js"></script>
    <script src="JS/login_register.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | Football Zone</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/login_register.css">
    <script src="JS/main.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="login_body">

    <?php include 'includes/navbar.php'; ?>
    <div class="login_containor">
        <form action="login_action.php" method="post">
            <fieldset class="login_fieldset">
                <h1>Login</h1>

                <?php if ($success != "") { ?>
                    <p class="login_success"><?php echo $success; ?></p>
                <?php } ?>

                <?php if ($error != "") { ?>
                    <p class="login_error"><?php echo $error; ?></p>
                <?php } ?>

                <label for="username"><b>Username</b></label>
                <div class="input-box">
                    <input type="text" name="username" id="username"> <br>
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

                <label for="register"><b>Don't have an account? <a class="change" href="register.php">register</a>
                    </b></label>
            </fieldset>
        </form>
    </div>
</body>

</html>