
let players = [

    {
        name: "Mohamed Salah",
        image: "salah.jpg",
        options: ["Mohamed Salah", "Sadio Mane", "Son Heung-min", "Bukayo Saka"]
    },

    {
        name: "Erling Haaland",
        image: "haaland.jpg",
        options: ["Harry Kane", "Erling Haaland", "Darwin Nunez", "Ollie Watkins"]
    },

    {
        name: "Bukayo Saka",
        image: "saka.jpg",
        options: ["Phil Foden", "Cole Palmer", "Bukayo Saka", "Marcus Rashford"]
    },

    {
        name: "Bruno Fernandes",
        image: "bruno.jpg",
        options: ["Kevin De Bruyne", "Bruno Fernandes", "Martin Odegaard", "Declan Rice"]
    },

    {
        name: "Cole Palmer",
        image: "palmer.jpg",
        options: ["Cole Palmer", "Bukayo Saka", "Anthony Gordon", "James Maddison"]
    }

];

let currentQuestion = 0;

let score = 0;

let answered = false;


function showQuestion() {

    answered = false;

    document.getElementById("question").innerHTML =
        "Question: " + (currentQuestion + 1) + " / 5";

    document.getElementById("score").innerHTML =
        "Score: " + score;

    document.getElementById("playerPhoto").src =
        players[currentQuestion].image;

    for (let i = 0; i < 4; i++) {

        document.getElementById("option" + i).innerHTML =
            players[currentQuestion].options[i];

        document.getElementById("option" + i).disabled = false;

    }

    document.getElementById("result").innerHTML = "";

    document.getElementById("nextButton").hidden = true;

}


function checkAnswer(choice) {

    if (answered == true) {

        return;

    }

    answered = true;

    let selectedAnswer =
        players[currentQuestion].options[choice];

    let correctAnswer =
        players[currentQuestion].name;


    if (selectedAnswer == correctAnswer) {

        score++;

        document.getElementById("result").innerHTML =
            "Correct Answer!";

    }

    else {

        document.getElementById("result").innerHTML =
            "Wrong Answer! Correct answer: " + correctAnswer;

    }


    document.getElementById("score").innerHTML =
        "Score: " + score;


    for (let i = 0; i < 4; i++) {

        document.getElementById("option" + i).disabled = true;

    }


    if (currentQuestion < 4) {

        document.getElementById("nextButton").hidden = false;

    }

    else {

        document.getElementById("finalScore").innerHTML =
            "Your Final Score: " + score + " / 5";

        document.getElementById("restartButton").hidden = false;

    }

}


function nextQuestion() {

    currentQuestion++;

    showQuestion();

}


function restartGame() {

    currentQuestion = 0;

    score = 0;

    document.getElementById("finalScore").innerHTML = "";

    document.getElementById("restartButton").hidden = true;

    showQuestion();

}


showQuestion();


