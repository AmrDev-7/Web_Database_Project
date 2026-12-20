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

<body class="register_body">
    <?php include 'includes/navbar.php'; ?>
    <div class="login_containor">
        <form action="home.php">
            <fieldset class="register_fieldset">
                <h1>Register</h1>

                <label for="name"><b>Name</b></label>
                <div class="input-box">
                    <input type="text" name="name" id=""> <br>
                    <i class="fa-solid fa-user"></i>
                </div>

                <label for="email"><b>Email</b></label>
                <div class="input-box">
                    <input type="email" name="email" id=""> <br>
                    <i class="fa-solid fa-envelope"></i>
                </div>

                <label for="password"><b>Password</b></label>
                <div class="input-box">
                    <input type="password" name="password" id=""> <br>
                    <i class="fa-solid fa-lock"></i>
                </div>

                <div class="buttons-container">
                    <input type="submit" value="Register">
                    <!-- <input type="submit" value="I have Account"> -->
                </div>
                <label for="Register"><b>Already have an account? <a class="change"
                            href="Login.php">Login</a>
                    </b></label>
            </fieldset>
        </form>
    </div>
</body>

</html>