// Step 3.1: the players array is NOT written here any more.
// Higher_Lower.php reads them from the database and writes them in a <script> before this file:
//     const players = [ {name, club, goals, assists, price, img}, ... ];
// Step 3.2: it also writes this user's best score of each mode from the Game_Score table:
//     const savedBest = {goals: 7, assists: 0, price: 3};

///////////////////////////////////////////////////

// --- الشاشات الأساسية ---
const modeSelection = document.querySelector(".ModeSelection");
const gamePlay = document.getElementById("GamePlay");
const gameOverModal = document.getElementById("GameOverModal");

// --- الهيدر ---
const modeTitle = document.getElementById("GameModeTitle");
const currentScoreText = document.getElementById("CurrentScore");
const highScoreText = document.getElementById("HighScore");
const vsBadge = document.getElementById("VsBadge");

// --- الكارت الشمال ---
const leftImg = document.getElementById("LeftPlayerImg");
const leftName = document.getElementById("LeftPlayerName");
const leftClub = document.getElementById("LeftPlayerClub");
const leftStat = document.getElementById("LeftPlayerStat");
const leftLabel = document.getElementById("LeftPlayerLabel");

// --- الكارت اليمين ---
const rightImg = document.getElementById("RightPlayerImg");
const rightName = document.getElementById("RightPlayerName");
const rightClub = document.getElementById("RightPlayerClub");
const guessButtonsBox = document.getElementById("GussButton");
const questionText = document.getElementById("QuestionText");
const rightStatBox = document.getElementById("RightStatBox");
const rightStat = document.getElementById("RightPlayerStat");
const rightLabel = document.getElementById("RightStatLabel");

// --- شاشة الخسارة ---
const gameOverText = document.getElementById("GameOverText");
const finalScoreText = document.getElementById("FinalScore");
const finalHighScoreText = document.getElementById("FinalHighScore");
const gameNameInput = document.getElementById("GameNameInput");     // hidden inputs of the Save Score form
const scoreInput = document.getElementById("ScoreInput");

// --- الأزرار ---
const playGoalsBtn = document.getElementById("PlayGoalsButton");
const playAssistsBtn = document.getElementById("PlayAssistsButton");
const playPriceBtn = document.getElementById("PlayFantasyPriceButton");
const higherBtn = document.getElementById("HigherButton");
const lowerBtn = document.getElementById("LowerButton");
const backToModesBtn = document.getElementById("BackToModesButton");
const playAgainBtn = document.getElementById("PlayAgainButton");
const changeModeBtn = document.getElementById("ChangeModeButton");

// --- متغيرات حالة اللعبة (اللي قيمتها بتتغير وإحنا بنلعب) ---
let currentMode = "";
let score = 0;
let highScore = 0;
let leftPlayer = null;
let rightPlayer = null;
let isWaiting = false;

///////////////////////////////////////////////////////////

// 1. دالة بتجيب الرقم الصح من اللاعب حسب المود اللي شغال
// Number(...) because the database can send numbers as text (Market_Value comes as "110.00"),
// and when we compare text "93" is bigger than "193"
function getPlayerValue(player) {
    if (currentMode === "goals") {
        return Number(player.goals);
    } else if (currentMode === "assists") {
        return Number(player.assists);
    } else {
        return Number(player.price);
    }
}

// 2. دالة بتنسّق شكل الرقم قبل ما يتعرض (تزود £ و m لو إحنا في مود الفانتازي)
function formatValue(value) {
    if (currentMode === "price") {
        return "€" + value + "m";
    } else {
        return value;
    }
}

// 3. the players we can use in this mode: in Market Value mode only players that HAVE a value
//    (retired legends have no market value in the database - it is NULL)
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

// 4. دالة بتختار لاعب عشوائي ومبتكررش اللاعب الموجود حالياً
function getRandomPlayer(otherPlayer) {
    let list = getModePlayers();
    let randomIndex = Math.floor(Math.random() * list.length);
    let chosenPlayer = list[randomIndex];

    // لو بالصدفة طلع نفس اللاعب اللي في الكارت الشمال، لف تاني وهات غيره
    while (otherPlayer !== null && chosenPlayer.name === otherPlayer.name) {
        randomIndex = Math.floor(Math.random() * list.length);
        chosenPlayer = list[randomIndex];
    }

    return chosenPlayer;
}

// Step 3.3: the name this mode has in the Game_Score table
function getGameName() {
    if (currentMode === "goals") {
        return "HL_Goals";
    } else if (currentMode === "assists") {
        return "HL_Assists";
    } else {
        return "HL_Value";
    }
}

// 5. the club to show: retired players have no current team (NULL) -> "Retired"
function getClub(player) {
    if (player.club === null) {
        return "Retired";
    }
    return player.club;
}

// 6. put the player's photo in an <img>; if the photo is missing, show the site logo instead
function showPhoto(imgElement, player) {
    imgElement.onerror = function () {
        imgElement.onerror = null;              // only once, so it can never loop
        imgElement.src = "images/logo2.jpg";
    };
    if (player.img === null) {
        imgElement.src = "images/logo2.jpg";
    } else {
        imgElement.src = player.img;
    }
}

//////////////////////////////////////////////////////////////////

// دالة بتملى الكارتين ببيانات اللاعبين على الشاشة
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

    // تحديث السكور فوق
    currentScoreText.textContent = score;
    highScoreText.textContent = highScore;

    // تعبئة الكارت الشمال
    showPhoto(leftImg, leftPlayer);
    leftName.textContent = leftPlayer.name;
    leftClub.textContent = getClub(leftPlayer);
    leftStat.textContent = formatValue(getPlayerValue(leftPlayer));
    leftLabel.textContent = statTitle;

    // تعبئة الكارت اليمين
    showPhoto(rightImg, rightPlayer);
    rightName.textContent = rightPlayer.name;
    rightClub.textContent = getClub(rightPlayer);
    rightLabel.textContent = statTitle;
    questionText.textContent = "has ... " + unitWord + " than " + leftPlayer.name + "?";

    // إظهار أزرار التخمين وإخفاء الرقم بتاع اللاعب اليمين
    guessButtonsBox.classList.remove("hidden");
    rightStatBox.classList.add("hidden");

    // ترجيع علامة VS لأصلها
    vsBadge.textContent = "VS";
    vsBadge.classList.remove("correct");
    vsBadge.classList.remove("wrong");
}

// دالة بتبدأ لعبة جديدة في المود اللي اختاره اليوزر
function startGame(modeName, titleText) {
    currentMode = modeName;
    modeTitle.textContent = titleText;
    score = 0;
    isWaiting = false;

    // Step 3.2: the high score of this mode comes from the database (savedBest), not from localStorage
    highScore = savedBest[currentMode];

    // اختيار أول لاعبين
    leftPlayer = getRandomPlayer(null);
    rightPlayer = getRandomPlayer(leftPlayer);

    // عرض اللاعبين على الشاشة
    displayPlayers();

    // إخفاء شاشة المودات وشاشة الخسارة وإظهار شاشة اللعب
    modeSelection.classList.add("hidden");
    gameOverModal.classList.add("hidden");
    gamePlay.classList.remove("hidden");

    // Step 3.4 (jQuery): the game screen fades in instead of appearing suddenly
    $("#GamePlay").hide().fadeIn(500);

    // طلوع لأول الصفحة
    window.scrollTo(0, 0);
}

////////////////////////////////////////////////////

function checkGuess(userChoice) {
    // لو اللعبة مستنية ثانية عشان تنقل للجولة الجاية، متعملش حاجة
    if (isWaiting === true) {
        return;
    }
    isWaiting = true;

    // هات أرقام اللاعبين
    let leftValue = getPlayerValue(leftPlayer);
    let rightValue = getPlayerValue(rightPlayer);

    // اخفي أزرار التخمين واظهر رقم اللاعب اليمين
    guessButtonsBox.classList.add("hidden");
    rightStatBox.classList.remove("hidden");
    rightStat.textContent = formatValue(rightValue);

    // Step 3.4 (jQuery): the hidden number of the right player appears slowly
    $("#RightStatBox").hide().fadeIn(400);

    // تحقق هل الإجابة صح ولا غلط (التعادل بنحسبه صح)
    let isCorrect = false;

    if (userChoice === "higher" && rightValue >= leftValue) {
        isCorrect = true;
    } else if (userChoice === "lower" && rightValue <= leftValue) {
        isCorrect = true;
    }

    if (isCorrect === true) {
        // الإجابة صح: زوّد السكور
        score = score + 1;
        currentScoreText.textContent = score;

        // لو كسر الرقم القياسي، حدّثه على الشاشة (بيتحفظ في الداتا بيز لما يدوس Save Score)
        if (score > highScore) {
            highScore = score;
            highScoreText.textContent = highScore;
        }

        vsBadge.textContent = "✓";
        vsBadge.classList.add("correct");
        vsPulse();

        // استنى 1.2 ثانية وبعدين انقل اللاعب اليمين للشمال وهات لاعب جديد
        setTimeout(function () {
            leftPlayer = rightPlayer;
            rightPlayer = getRandomPlayer(leftPlayer);
            displayPlayers();
            isWaiting = false;
        }, 1200);

    } else {
        // الإجابة غلط: أظهر علامة X
        vsBadge.textContent = "✕";
        vsBadge.classList.add("wrong");
        vsPulse();

        // استنى 1.2 ثانية عشان اليوزر يلحق يشوف الرقم الحقيقي وبعدين أظهر شاشة الخسارة
        setTimeout(function () {
            finalScoreText.textContent = score;
            finalHighScoreText.textContent = highScore;
            gameOverText.textContent = rightPlayer.name + " has " + formatValue(rightValue) + " vs " + leftPlayer.name + " (" + formatValue(leftValue) + ")";
            // Step 3.3: fill the hidden inputs of the Save Score form with this game's mode and score
            gameNameInput.value = getGameName();
            scoreInput.value = score;

            gameOverModal.classList.remove("hidden");
            $("#GameOverModal").hide().fadeIn(400);     // Step 3.4 (jQuery): the Game Over window fades in
            isWaiting = false;
        }, 1200);
    }
}


/////////////////////////////////////////////////////////////////////////////

// دالة الرجوع لصفحة اختيار المود
function goBackToModes() {
    isWaiting = false;
    gamePlay.classList.add("hidden");
    gameOverModal.classList.add("hidden");
    modeSelection.classList.remove("hidden");
    window.scrollTo(0, 0);
}

// أزرار Play التلاتة
playGoalsBtn.addEventListener("click", function () {
    startGame("goals", "Goals Mode");
});

playAssistsBtn.addEventListener("click", function () {
    startGame("assists", "Assists Mode");
});

playPriceBtn.addEventListener("click", function () {
    startGame("price", "Market Value Mode");
});

// أزرار Higher و Lower
higherBtn.addEventListener("click", function () {
    checkGuess("higher");
});

lowerBtn.addEventListener("click", function () {
    checkGuess("lower");
});

// زرار الرجوع وزرار Change Mode في شاشة الخسارة
backToModesBtn.addEventListener("click", goBackToModes);
changeModeBtn.addEventListener("click", goBackToModes);

// زرار Play Again في شاشة الخسارة (يعيد نفس المود اللي كان شغال)
playAgainBtn.addEventListener("click", function () {
    startGame(currentMode, modeTitle.textContent);
});

/////////////////////////////////////////////////////////////////////////////
// Step 3.4: jQuery effects (lecture 9)

// the VS circle blinks when it shows ✓ or ✕ (fadeTo + chaining; stop so fast clicks do not pile up)
function vsPulse() {
    $("#VsBadge").stop(true, true).fadeTo(150, 0.3).fadeTo(150, 1).fadeTo(150, 0.3).fadeTo(150, 1);
}

$(document).ready(function () {
    // the 3 mode boxes appear one after the other: each fadeIn starts in the callback of the one before
    $(".GoalsMode, .AssistsMode, .FantasyPriceMode").hide();
    $(".GoalsMode").fadeIn(500, function () {
        $(".AssistsMode").fadeIn(500, function () {
            $(".FantasyPriceMode").fadeIn(500);
        });
    });

    // the "Your score was saved!" message slides down so the user notices it
    $(".SavedMsg").hide().slideDown(600);
});
