let questions = [];
let currentQuestionIndex = 0;
let userResponses = {}; // { questionId: optionId }
let questionStatus = {}; // { questionId: 'visited' | 'answered' | 'review' | 'not_visited' }
let timerInterval;
let remainingTime = 0; // in seconds

document.addEventListener('DOMContentLoaded', async () => {
    await initTest();
});

async function initTest() {
    try {
        // Fetch Test Details for Timer
        const testRes = await fetch(`/api/tests/${TEST_ID}`);
        const testData = await testRes.json();

        document.getElementById('test-title').innerText = testData.title;
        remainingTime = testData.duration_minutes * 60;
        startTimer();

        // Fetch Questions
        const qRes = await fetch(`/api/tests/${TEST_ID}/questions`);
        questions = await qRes.json();

        // Initialize status
        questions.forEach(q => {
            questionStatus[q.id] = 'not_visited';
        });

        renderPalette();
        loadQuestion(0);

        setupEventListeners();

    } catch (error) {
        console.error("Error initializing test:", error);
        alert("Failed to load test. Please refresh.");
    }
}

function startTimer() {
    const timerDisplay = document.getElementById('timer');
    timerInterval = setInterval(() => {
        if (remainingTime <= 0) {
            clearInterval(timerInterval);
            alert("Time is up! Submitting test.");
            submitTest();
            return;
        }
        remainingTime--;

        const hrs = Math.floor(remainingTime / 3600);
        const mins = Math.floor((remainingTime % 3600) / 60);
        const secs = remainingTime % 60;

        timerDisplay.innerText = `${hrs.toString().padStart(2, '0')}:${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
    }, 1000);
}

function loadQuestion(index) {
    if (index < 0 || index >= questions.length) return;

    currentQuestionIndex = index;
    const question = questions[index];

    // Update Question Display
    document.getElementById('current-q-num').innerText = index + 1;
    document.getElementById('marks-info').innerText = `Marks: +${question.marks}, -${question.negative_marks}`;
    document.getElementById('question-text').innerText = question.text;

    // Render Options
    const optionsList = document.getElementById('options-list');
    optionsList.innerHTML = '';

    question.options.forEach(opt => {
        const li = document.createElement('li');
        li.className = 'option-item';
        if (userResponses[question.id] == opt.id) {
            li.classList.add('selected');
        }

        li.innerText = opt.text;
        li.onclick = () => selectOption(opt.id);
        optionsList.appendChild(li);
    });

    // Update status to visited if not answered
    if (questionStatus[question.id] === 'not_visited') {
        questionStatus[question.id] = 'visited';
    }

    updatePalette();
    updateNavButtons();
}

function selectOption(optionId) {
    const question = questions[currentQuestionIndex];
    userResponses[question.id] = optionId;

    // Update UI
    const options = document.querySelectorAll('.option-item');
    options.forEach((opt, idx) => {
        if (question.options[idx].id === optionId) {
            opt.classList.add('selected');
        } else {
            opt.classList.remove('selected');
        }
    });
}

function updatePalette() {
    const palette = document.getElementById('palette');
    palette.innerHTML = '';

    questions.forEach((q, idx) => {
        const item = document.createElement('div');
        item.className = 'palette-item';
        item.innerText = idx + 1;

        if (idx === currentQuestionIndex) {
            item.classList.add('current');
        }

        const status = questionStatus[q.id];
        if (status === 'answered') {
            item.classList.add('answered');
            item.style.backgroundColor = '#28a745';
            item.style.color = 'white';
        } else if (status === 'review') {
            item.style.backgroundColor = '#6f42c1'; // Purple
            item.style.color = 'white';
        } else if (status === 'visited') {
            item.style.backgroundColor = '#e63946'; // Red
            item.style.color = 'white';
        }

        item.onclick = () => loadQuestion(idx);
        palette.appendChild(item);
    });
}

function renderPalette() {
    updatePalette();
}

function updateNavButtons() {
    document.getElementById('prev-btn').disabled = currentQuestionIndex === 0;

    const saveBtn = document.getElementById('save-next-btn');
    if (currentQuestionIndex === questions.length - 1) {
        saveBtn.innerText = "Save & Submit"; // Could be changed, but usually "Next" works or just finish
    } else {
        saveBtn.innerText = "Save & Next";
    }
}

function setupEventListeners() {
    document.getElementById('prev-btn').onclick = () => {
        loadQuestion(currentQuestionIndex - 1);
    };

    document.getElementById('save-next-btn').onclick = () => {
        saveAndNext();
    };

    document.getElementById('mark-review-btn').onclick = () => {
        markForReview();
    };

    document.getElementById('clear-btn').onclick = () => {
        clearResponse();
    };

    document.getElementById('submit-btn').onclick = () => {
        if(confirm("Are you sure you want to submit the test?")) {
            submitTest();
        }
    };
}

function saveAndNext() {
    const qId = questions[currentQuestionIndex].id;
    if (userResponses[qId]) {
        questionStatus[qId] = 'answered';
    } else {
        questionStatus[qId] = 'visited'; // Still visited if no answer
    }

    if (currentQuestionIndex < questions.length - 1) {
        loadQuestion(currentQuestionIndex + 1);
    } else {
        updatePalette(); // Just update if last
    }
}

function markForReview() {
    const qId = questions[currentQuestionIndex].id;
    questionStatus[qId] = 'review';

    if (currentQuestionIndex < questions.length - 1) {
        loadQuestion(currentQuestionIndex + 1);
    } else {
        updatePalette();
    }
}

function clearResponse() {
    const qId = questions[currentQuestionIndex].id;
    delete userResponses[qId];
    questionStatus[qId] = 'visited';
    loadQuestion(currentQuestionIndex); // Reload to clear selection
}

async function submitTest() {
    clearInterval(timerInterval);

    try {
        const response = await fetch(`/api/tests/${TEST_ID}/submit`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ responses: userResponses })
        });

        const result = await response.json();

        // Save result to localStorage to display on result page (or pass via URL params)
        localStorage.setItem('testResult', JSON.stringify(result));
        window.location.href = '/results';

    } catch (error) {
        console.error("Error submitting test:", error);
        alert("Error submitting test. Please try again.");
    }
}
