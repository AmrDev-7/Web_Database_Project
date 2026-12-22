

const modeSelection = document.querySelector(".ModeSelection");
const gamePlay = document.getElementById("GamePlay");
const gameOverModal = document.getElementById("GameOverModal");

const modeTitle = document.getElementById("GameModeTitle");
const currentScoreText = document.getElementById("CurrentScore");
const highScoreText = document.getElementById("HighScore");
const vsBadge = document.getElementById("VsBadge");

const leftImg = document.getElementById("LeftPlayerImg");
const leftName = document.getElementById("LeftPlayerName");
const leftClub = document.getElementById("LeftPlayerClub");
const leftStat = document.getElementById("LeftPlayerStat");
const leftLabel = document.getElementById("LeftPlayerLabel");

const rightImg = document.getElementById("RightPlayerImg");
const rightName = document.getElementById("RightPlayerName");
const rightClub = document.getElementById("RightPlayerClub");
const guessButtonsBox = document.getElementById("GussButton");
const questionText = document.getElementById("QuestionText");
const rightStatBox = document.getElementById("RightStatBox");
const rightStat = document.getElementById("RightPlayerStat");
const rightLabel = document.getElementById("RightStatLabel");

const gameOverText = document.getElementById("GameOverText");
const finalScoreText = document.getElementById("FinalScore");
const finalHighScoreText = document.getElementById("FinalHighScore");
const gameNameInput = document.getElementById("GameNameInput");
const scoreInput = document.getElementById("ScoreInput");

const playGoalsBtn = document.getElementById("PlayGoalsButton");
const playAssistsBtn = document.getElementById("PlayAssistsButton");
const playPriceBtn = document.getElementById("PlayFantasyPriceButton");
const higherBtn = document.getElementById("HigherButton");
const lowerBtn = document.getElementById("LowerButton");
const backToModesBtn = document.getElementById("BackToModesButton");
const playAgainBtn = document.getElementById("PlayAgainButton");
const changeModeBtn = document.getElementById("ChangeModeButton");

let currentMode = "";
let score = 0;
let highScore = 0;
let leftPlayer = null;
let rightPlayer = null;
let isWaiting = false;

function getPlayerValue(player) {
    if (currentMode === "goals") {
        return Number(player.goals);
    } else if (currentMode === "assists") {
        return Number(player.assists);
    } else {
        return Number(player.price);
    }
}

function formatValue(value) {
    if (currentMode === "price") {
        return "€" + value + "m";
    } else {
        return value;
    }
}

function getModePlayers() {
    if (currentMode === "price") {
        let withValue = [];
        for (let i = 0; i < players.length; i++) {
            if (players[i].price !== null) {
                withValue.push(players[i]);
            }
        }
        return withValue;
    }
    return players;
}

function getRandomPlayer(otherPlayer) {
    let list = getModePlayers();
    let randomIndex = Math.floor(Math.random() * list.length);
    let chosenPlayer = list[randomIndex];

    while (otherPlayer !== null && chosenPlayer.name === otherPlayer.name) {
        randomIndex = Math.floor(Math.random() * list.length);
        chosenPlayer = list[randomIndex];
    }

    return chosenPlayer;
}

function getGameName() {
    if (currentMode === "goals") {
        return "HL_Goals";
    } else if (currentMode === "assists") {
        return "HL_Assists";
    } else {
        return "HL_Value";
    }
}

function getClub(player) {
    if (player.club === null) {
        return "Retired";
    }
    return player.club;
}

function showPhoto(imgElement, player) {
    imgElement.onerror = function () {
        imgElement.onerror = null;
        imgElement.src = "images/logo2.jpg";
    };
    if (player.img === null) {
        imgElement.src = "images/logo2.jpg";
    } else {
        imgElement.src = player.img;
    }
}

function displayPlayers() {
    let statTitle = "";
    let unitWord = "";

    if (currentMode === "goals") {
        statTitle = "Career Goals";
        unitWord = "goals";
    } else if (currentMode === "assists") {
        statTitle = "Career Assists";
        unitWord = "assists";
    } else {
        statTitle = "Market Value";
        unitWord = "market value";
    }

    currentScoreText.textContent = score;
    highScoreText.textContent = highScore;

    showPhoto(leftImg, leftPlayer);
    leftName.textContent = leftPlayer.name;
    leftClub.textContent = getClub(leftPlayer);
    leftStat.textContent = formatValue(getPlayerValue(leftPlayer));
    leftLabel.textContent = statTitle;

    showPhoto(rightImg, rightPlayer);
    rightName.textContent = rightPlayer.name;
    rightClub.textContent = getClub(rightPlayer);
    rightLabel.textContent = statTitle;
    questionText.textContent = "has ... " + unitWord + " than " + leftPlayer.name + "?";

    guessButtonsBox.classList.remove("hidden");
    rightStatBox.classList.add("hidden");

    vsBadge.textContent = "VS";
    vsBadge.classList.remove("correct");
    vsBadge.classList.remove("wrong");
}

function startGame(modeName, titleText) {
    currentMode = modeName;
    modeTitle.textContent = titleText;
    score = 0;
    isWaiting = false;

    highScore = savedBest[currentMode];

    leftPlayer = getRandomPlayer(null);
    rightPlayer = getRandomPlayer(leftPlayer);

    displayPlayers();

    modeSelection.classList.add("hidden");
    gameOverModal.classList.add("hidden");
    gamePlay.classList.remove("hidden");

    $("#GamePlay").hide().fadeIn(500);

    window.scrollTo(0, 0);
}

function checkGuess(userChoice) {
    if (isWaiting === true) {
        return;
    }
    isWaiting = true;

    let leftValue = getPlayerValue(leftPlayer);
    let rightValue = getPlayerValue(rightPlayer);

    guessButtonsBox.classList.add("hidden");
    rightStatBox.classList.remove("hidden");
    rightStat.textContent = formatValue(rightValue);

    $("#RightStatBox").hide().fadeIn(400);

    let isCorrect = false;

    if (userChoice === "higher" && rightValue >= leftValue) {
        isCorrect = true;
    } else if (userChoice === "lower" && rightValue <= leftValue) {
        isCorrect = true;
    }

    if (isCorrect === true) {
        score = score + 1;
        currentScoreText.textContent = score;

        if (score > highScore) {
            highScore = score;
            highScoreText.textContent = highScore;
        }

        vsBadge.textContent = "✓";
        vsBadge.classList.add("correct");
        vsPulse();

        setTimeout(function () {
            leftPlayer = rightPlayer;
            rightPlayer = getRandomPlayer(leftPlayer);
            displayPlayers();
            isWaiting = false;
        }, 1200);

    } else {
        vsBadge.textContent = "✕";
        vsBadge.classList.add("wrong");
        vsPulse();

        setTimeout(function () {
            finalScoreText.textContent = score;
            finalHighScoreText.textContent = highScore;
            gameOverText.textContent = rightPlayer.name + " has " + formatValue(rightValue) + " vs " + leftPlayer.name + " (" + formatValue(leftValue) + ")";
            gameNameInput.value = getGameName();
            scoreInput.value = score;

            gameOverModal.classList.remove("hidden");
            $("#GameOverModal").hide().fadeIn(400);
            isWaiting = false;
        }, 1200);
    }
}

function goBackToModes() {
    isWaiting = false;
    gamePlay.classList.add("hidden");
    gameOverModal.classList.add("hidden");
    modeSelection.classList.remove("hidden");
    window.scrollTo(0, 0);
}

playGoalsBtn.addEventListener("click", function () {
    startGame("goals", "Goals Mode");
});

playAssistsBtn.addEventListener("click", function () {
    startGame("assists", "Assists Mode");
});

playPriceBtn.addEventListener("click", function () {
    startGame("price", "Market Value Mode");
});

higherBtn.addEventListener("click", function () {
    checkGuess("higher");
});

lowerBtn.addEventListener("click", function () {
    checkGuess("lower");
});

backToModesBtn.addEventListener("click", goBackToModes);
changeModeBtn.addEventListener("click", goBackToModes);

playAgainBtn.addEventListener("click", function () {
    startGame(currentMode, modeTitle.textContent);
});

function vsPulse() {
    $("#VsBadge").stop(true, true).fadeTo(150, 0.3).fadeTo(150, 1).fadeTo(150, 0.3).fadeTo(150, 1);
}

$(document).ready(function () {
    $(".GoalsMode, .AssistsMode, .FantasyPriceMode").hide();
    $(".GoalsMode").fadeIn(500, function () {
        $(".AssistsMode").fadeIn(500, function () {
            $(".FantasyPriceMode").fadeIn(500);
        });
    });

    $(".SavedMsg").hide().slideDown(600);
});
