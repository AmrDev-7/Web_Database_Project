const players = [
    {
        name: "Mohamed Salah",
        club: "Liverpool",
        goals: 193,
        assists: 94,
        price: 14.5,
        img: "https://e3.365dm.com/25/01/1600x900/skynews-mo-salah-liverpool_6790690.jpg?20250103172715"
    },
    {
        name: "Erling Haaland",
        club: "Manchester City",
        goals: 121,
        assists: 24,
        price: 15.5,
        img: "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS8egfthSmT9fLxfVHwvhoMpkkPexk6HmloS42qqSzCvA&s=10"
    },
    {
        name: "Kevin De Bruyne",
        club: "Manchester City",
        goals: 72,
        assists: 119,
        price: 12.0,
        img: "https://i.guim.co.uk/img/media/4428df8f389237e6320571ba442f23d41951ccb5/0_400_6000_3600/master/6000.jpg?width=1200&height=1200&quality=85&auto=format&fit=crop&s=6da3df5fd4898113d2abc367aaeffa11"
    },
    {
        name: "Son Heung-min",
        club: "Tottenham",
        goals: 127,
        assists: 71,
        price: 12.0,
        img: "https://i.guim.co.uk/img/media/d945c276889127fffcf5bc30777de46e3fed1fb7/0_147_2700_1620/master/2700.jpg?width=1200&height=1200&quality=85&auto=format&fit=crop&s=c3657d167553351129bafded1f9ae8bd"
    },
    {
        name: "Bukayo Saka",
        club: "Arsenal",
        goals: 63,
        assists: 50,
        price: 10.0,
        img: "https://static01.nyt.com/athletic/uploads/wp/2025/10/08112055/GettyImages-2230842559-scaled-e1759936947908.jpg?width=1200&height=1200&fit=crop"
    },
    {
        name: "Cole Palmer",
        club: "Chelsea",
        goals: 50,
        assists: 24,
        price: 10.5,
        img: "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRrmK5DQ-av6sUpyuuVY2ZDb3k9zvnHANXTi3qb6ULmHrivggbNTVOiWMvL&s=10"
    }
];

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
function getPlayerValue(player) {
    if (currentMode === "goals") {
        return player.goals;
    } else if (currentMode === "assists") {
        return player.assists;
    } else {
        return player.price;
    }
}

// 2. دالة بتنسّق شكل الرقم قبل ما يتعرض (تزود £ و m لو إحنا في مود الفانتازي)
function formatValue(value) {
    if (currentMode === "price") {
        return "£" + value + "m";
    } else {
        return value;
    }
}

// 3. دالة بتختار لاعب عشوائي ومبتكررش اللاعب الموجود حالياً
function getRandomPlayer(otherPlayer) {
    let randomIndex = Math.floor(Math.random() * players.length);
    let chosenPlayer = players[randomIndex];

    // لو بالصدفة طلع نفس اللاعب اللي في الكارت الشمال، لف تاني وهات غيره
    while (otherPlayer !== null && chosenPlayer.name === otherPlayer.name) {
        randomIndex = Math.floor(Math.random() * players.length);
        chosenPlayer = players[randomIndex];
    }

    return chosenPlayer;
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
        statTitle = "Fantasy Price";
        unitWord = "fantasy price";
    }

    // تحديث السكور فوق
    currentScoreText.textContent = score;
    highScoreText.textContent = highScore;

    // تعبئة الكارت الشمال
    leftImg.src = leftPlayer.img;
    leftName.textContent = leftPlayer.name;
    leftClub.textContent = leftPlayer.club;
    leftStat.textContent = formatValue(getPlayerValue(leftPlayer));
    leftLabel.textContent = statTitle;

    // تعبئة الكارت اليمين
    rightImg.src = rightPlayer.img;
    rightName.textContent = rightPlayer.name;
    rightClub.textContent = rightPlayer.club;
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

    // قراءة أعلى سكور محفوظ في المتصفح للمود ده
    let savedHighScore = localStorage.getItem("highScore_" + currentMode);
    if (savedHighScore !== null) {
        highScore = Number(savedHighScore);
    } else {
        highScore = 0;
    }

    // اختيار أول لاعبين
    leftPlayer = getRandomPlayer(null);
    rightPlayer = getRandomPlayer(leftPlayer);

    // عرض اللاعبين على الشاشة
    displayPlayers();

    // إخفاء شاشة المودات وشاشة الخسارة وإظهار شاشة اللعب
    modeSelection.classList.add("hidden");
    gameOverModal.classList.add("hidden");
    gamePlay.classList.remove("hidden");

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

        // لو كسر الرقم القياسي، حدّثه واحفظه
        if (score > highScore) {
            highScore = score;
            highScoreText.textContent = highScore;
            localStorage.setItem("highScore_" + currentMode, highScore);
        }

        vsBadge.textContent = "✓";
        vsBadge.classList.add("correct");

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

        // استنى 1.2 ثانية عشان اليوزر يلحق يشوف الرقم الحقيقي وبعدين أظهر شاشة الخسارة
        setTimeout(function () {
            finalScoreText.textContent = score;
            finalHighScoreText.textContent = highScore;
            gameOverText.textContent = rightPlayer.name + " has " + formatValue(rightValue) + " vs " + leftPlayer.name + " (" + formatValue(leftValue) + ")";
            gameOverModal.classList.remove("hidden");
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
    startGame("price", "Fantasy Price Mode");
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