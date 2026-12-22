<?php
// Register page (DISPLAY ONLY): shows the form.
// The form is sent to register_action.php, which checks the data and saves the new user (like our lab: form.html -> insert.php).
require 'config/db.php';

// Favorite_Team_ID is required (NOT NULL) in the Users table, so the user must choose a team.
// SELECT the teams to fill the drop-down list.
$teams = $conn->query("SELECT Team_ID, Team_Name FROM Team ORDER BY Team_Name")->fetchAll(PDO::FETCH_ASSOC);

// If register_action.php found a problem, it sends us back here with ?error=CODE in the link.
// Turn the short code into a message for the user.
$error = "";
if (isset($_GET["error"])) {
    switch ($_GET["error"]) {
        case "empty":
            $error = "Please fill all fields";
            break;
        case "username":
            $error = "Username: 3 to 20 letters, numbers or _ only";
            break;
        case "email":
            $error = "Please enter a valid email";
            break;
        case "short":
            $error = "Password must be at least 6 characters";
            break;
        case "match":
            $error = "The two passwords are not the same";
            break;
        case "team":
            $error = "Please choose your favorite team";
            break;
        case "taken":
            $error = "This username or email is already used";
            break;
        default:
            $error = "Something went wrong, please try again";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script src="JS/jquery-3.6.0.min.js"></script>
    <script src="JS/login_register.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Football Zone</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/login_register.css">
    <script src="JS/main.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="register_body">
    <?php include 'includes/navbar.php'; ?>
    <div class="login_containor">
        <form action="register_action.php" method="post" name="registerForm" onsubmit="return validateRegister()">
            <fieldset class="register_fieldset">
                <h1>Register</h1>
                <p id="registerError" class="login_error"><?php echo $error; ?></p>
                <label for="username"><b>Username</b></label>
                <div class="input-box">
                    <input type="text" name="username" id="username"> <br>
                    <i class="fa-solid fa-user"></i>
                </div>

                <label for="email"><b>Email</b></label>
                <div class="input-box">
                    <input type="email" name="email" id="email"> <br>
                    <i class="fa-solid fa-envelope"></i>
                </div>

                <label for="password"><b>Password</b></label>
                <div class="input-box">
                    <input type="password" name="password" id="password"> <br>
                    <i class="fa-solid fa-lock"></i>
                </div>

                <label for="confirm_password"><b>Confirm Password</b></label>
                <div class="input-box">
                    <input type="password" name="confirm_password" id="confirm_password"> <br>
                    <i class="fa-solid fa-lock"></i>
                </div>

                <label for="favorite_team"><b>Favorite Team</b></label>
                <div class="input-box">
                    <select name="favorite_team" id="favorite_team">
                        <option value="">-- choose your team --</option>
                        <?php foreach ($teams as $team) { ?>
                            <option value="<?php echo $team["Team_ID"]; ?>">
                                <?php echo htmlspecialchars($team["Team_Name"]); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="buttons-container">
                    <input type="submit" value="Register">
                </div>
                <label><b>Already have an account? <a class="change" href="Login.php">Login</a></b></label>
            </fieldset>
        </form>
    </div>
</body>

</html>