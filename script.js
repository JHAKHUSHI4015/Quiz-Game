let currentQuestionIndex = 0;
let score = 0;
let currentCategory = "";
let questions = [];

// Quiz data (Math, Science, History, English)
const quizData = {
    math: [
        { question: "What is 5 + 3?", options: [ "6", "7", "8", "9"], correct: 2 },
        { question: "What is 10 * 2?", options: ["15", "20", "25", "30"], correct: 1 },
        { question: "What is 12 / 4?", options: ["2", "3", "4", "5"], correct: 1 }
    ],
    science: [
        { question: "What is the chemical symbol for water?", options: ["H2O", "O2", "CO2", "N2"], correct: 0 },
        { question: "What planet is known as the Red Planet?", options: ["Earth", "Mars", "Jupiter", "Saturn"], correct: 1 },
        { question: "What is the chemical symbol for gold?", options: ["Ag", "Au", "Fe", "Cu"], correct: 1 }
    ],
    history: [
        { question: "Who was the first president of the United States?", options: ["George Washington", "Abraham Lincoln", "Thomas Jefferson", "John Adams"], correct: 0 },
        { question: "In which year did World War II end?", options: ["1943", "1944", "1945", "1946"], correct: 2 },
        { question: "Who was the first emperor of China?", options: ["Qin Shi Huang", "Wu Zetian", "Tang Taizong", "Emperor Meiji"], correct: 0 }
    ],
    english: [
        { question: "Which of these is a synonym for 'happy'?", options: ["Sad", "Joyful", "Angry", "Tired"], correct: 1 },
        { question: "Which word is a noun?", options: ["Run", "Quick", "Dog", "Swift"], correct: 2 },
        { question: "What is the antonym of 'beautiful'?", options: ["Ugly", "Pretty", "Lovely", "Nice"], correct: 0 }
    ]
};

// Start quiz based on selected category
function startQuiz(category) {
    document.getElementById('category-selection').style.display = 'none';
    document.getElementById('quiz-container').style.display = 'block';
    currentCategory = category;
    questions = quizData[category];
    currentQuestionIndex = 0;
    score = 0;
    loadQuestion();
}

// Load question and options
function loadQuestion() {
    const question = questions[currentQuestionIndex];
    document.getElementById("question-text").textContent = question.question;

    const optionsContainer = document.getElementById("options-container");
    optionsContainer.innerHTML = ""; // Clear previous options

    question.options.forEach((option, index) => {
        const optionButton = document.createElement("button");
        optionButton.textContent = option;
        optionButton.onclick = () => checkAnswer(index);
        optionsContainer.appendChild(optionButton);
    });
}

// Check if the selected answer is correct
function checkAnswer(selectedIndex) {
    const question = questions[currentQuestionIndex];
    if (selectedIndex === question.correct) {
        score++;
    }
    nextQuestion();
}

// Move to next question or show result
function nextQuestion() {
    currentQuestionIndex++;

    if (currentQuestionIndex < questions.length) {
        loadQuestion();
    } else {
        showResult();
    }
}

// Show result after quiz is finished
function showResult() {
    document.getElementById("quiz-container").style.display = "none";
    document.getElementById("result-container").style.display = "block";
    document.getElementById("score").textContent = `${score} / ${questions.length}`;
}

// Restart quiz
function restartQuiz() {
    document.getElementById("quiz-container").style.display = "none";
    document.getElementById("result-container").style.display = "none";
    document.getElementById('category-selection').style.display = 'flex';
}
