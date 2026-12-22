let currentQuestion = 0;
let score = 0;
let answered = false;

function showQuestion() {

    answered = false;

    document.getElementById("question").innerHTML =
        "Question: " + (currentQuestion + 1) + " / 5";

    document.getElementById("score").innerHTML =
        "Score: " + score;

    let photo = document.getElementById("playerPhoto");
    photo.onerror = function () {
        photo.onerror = null;
        photo.src = "images/logo2.jpg";
    };
    photo.src = players[currentQuestion].Image_URL;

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

        document.getElementById("scoreInput").value = score;
        document.getElementById("saveScoreForm").hidden = false;
        $("#saveScoreForm, #restartButton").hide().slideDown(500);
    }

    $("#result").hide().fadeIn(400);
    if (currentQuestion < 4) {
        $("#nextButton").hide().slideDown(400);
    }
}

function showHint() {

    let team = players[currentQuestion].Team_Name;

    if (team === null) {
        team = "Retired";
    }

    document.getElementById("hint").innerHTML = "Club: " + team;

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

$(document).ready(function () {
    $(".saved-msg").hide().slideDown(600);
});
