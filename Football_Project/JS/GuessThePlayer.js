let currentQuestion = 0;
let score = 0;
let answered = false;

function showQuestion() {

    answered = false;

    document.getElementById("question").innerHTML =
        "Question: " + (currentQuestion + 1) + " / 5";

    document.getElementById("score").innerHTML =
        "Score: " + score;

    // the photo path comes from Player.Image_URL; if the file is missing, show the site logo
    let photo = document.getElementById("playerPhoto");
    photo.onerror = function () {
        photo.onerror = null;
        photo.src = "images/logo2.jpg";
    };
    photo.src = players[currentQuestion].Image_URL;

    // jQuery: the new photo appears slowly (fadeTo)
    $("#playerPhoto").css("opacity", 0).fadeTo(600, 1);

    for (let i = 0; i < 4; i++) {

        document.getElementById("option" + i).innerHTML =
            players[currentQuestion].Options[i];

        document.getElementById("option" + i).disabled = false;
    }

    document.getElementById("result").innerHTML = "";

    document.getElementById("hint").innerHTML = "";

    document.getElementById("hintButton").disabled = false;

    document.getElementById("nextButton").hidden = true;
}

function checkAnswer(choice) {

    if (answered == true) {
        return;
    }

    answered = true;

    let selectedAnswer =
        players[currentQuestion].Options[choice];

    let correctAnswer =
        players[currentQuestion].Player_Name;

    if (selectedAnswer == correctAnswer) {

        score++;

        document.getElementById("result").innerHTML =
            "Correct Answer!";

    } else {

        document.getElementById("result").innerHTML =
            "Wrong Answer! Correct answer: " + correctAnswer;
    }

    document.getElementById("score").innerHTML =
        "Score: " + score;

    for (let i = 0; i < 4; i++) {

        document.getElementById("option" + i).disabled = true;
    }

    document.getElementById("hintButton").disabled = true;

    if (currentQuestion < 4) {

        document.getElementById("nextButton").hidden = false;

    } else {

        document.getElementById("finalScore").innerHTML =
            "Your Final Score: " + score + " / 5";

        document.getElementById("restartButton").hidden = false;

        // put the score in the hidden input of the Save Score form and show the form
        document.getElementById("scoreInput").value = score;
        document.getElementById("saveScoreForm").hidden = false;
        $("#saveScoreForm, #restartButton").hide().slideDown(500);
    }

    // jQuery: the result text appears slowly, the Next button slides down
    $("#result").hide().fadeIn(400);
    if (currentQuestion < 4) {
        $("#nextButton").hide().slideDown(400);
    }
}

function showHint() {

    let team = players[currentQuestion].Team_Name;

    // retired players have no current team (NULL)
    if (team === null) {
        team = "Retired";
    }

    document.getElementById("hint").innerHTML = "Club: " + team;

    // jQuery: the hint appears slowly
    $("#hint").hide().fadeIn(500);
}

function nextQuestion() {

    currentQuestion++;

    showQuestion();
}

function restartGame() {

    location.reload();
}

showQuestion();

// the saved message (after save_score.php) slides down
$(document).ready(function () {
    $(".saved-msg").hide().slideDown(600);
});
