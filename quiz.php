<?php
session_start();
require 'connexion.php';

if (!isset($_SESSION['utilisateur'])) {
    header('Location: connexion_user.php?retour=quiz');
    exit;
}

$questions = $pdo->query("SELECT * FROM quiz_questions ORDER BY RAND() LIMIT 10")->fetchAll();
$_SESSION['quiz_ids'] = array_column($questions, 'id');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz — Connaissez-vous le Burkina Faso ?</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/quiz.css">
</head>
<body>
<nav id="navbar">
    <a href="index.php" class="nav-logo">
        <img src="assets/images/logo.png" alt="Logo" class="logo-blason" onerror="this.style.display='none'">
        Burkina Faso
    </a>
    <div class="nav-links-right">
        <a href="index.php" class="nav-back">🏠 Accueil</a>
        <a href="index.php#regions" class="nav-back">Toutes les régions</a>
        <a href="classement.php" class="nav-back">🏆 Classement</a>
    </div>
</nav>

<div class="quiz-container">
    <div class="quiz-intro" id="quiz-intro">
        <span class="quiz-badge">🎯 Quiz culture générale</span>
        <h1>Connaissez-vous vraiment le Burkina Faso ?</h1>
        <p>10 questions aléatoires sur les régions, l'histoire et la culture du pays des Hommes intègres.</p>
        <div class="quiz-pseudo-form">
            <input type="text" id="pseudo-input" placeholder="Entrez votre pseudo" maxlength="30">
            <button id="btn-start-quiz" class="btn-primary">Commencer le quiz</button>
        </div>
    </div>

    <div class="quiz-game" id="quiz-game" style="display:none;">
        <div class="quiz-progress">
            <span id="quiz-counter">Question 1 / 10</span>
            <div class="quiz-progress-bar"><div class="quiz-progress-fill" id="progress-fill"></div></div>
            <span id="quiz-score-live">Score : 0</span>
        </div>

        <div class="quiz-question-box" id="question-box"></div>

        <div class="quiz-feedback" id="quiz-feedback" style="display:none;"></div>

        <button id="btn-next" class="btn-primary" style="display:none;">Question suivante →</button>
    </div>

    <div class="quiz-result" id="quiz-result" style="display:none;">
        <h2 id="result-title"></h2>
        <p id="result-score"></p>
        <div class="quiz-result-actions">
            <a href="quiz.php" class="btn-secondary">Rejouer</a>
            <a href="classement.php" class="btn-primary">Voir le classement</a>
        </div>
    </div>
</div>

<footer class="footer">
    <p>© 2025–2026 · Vitrine du <strong>Burkina Faso</strong> · Projet Web Dynamique</p>
</footer>

<script>
const questions = <?= json_encode($questions, JSON_UNESCAPED_UNICODE) ?>;
let current = 0;
let score = 0;
let pseudo = '';
let aRepondu = false;

const introBox   = document.getElementById('quiz-intro');
const gameBox     = document.getElementById('quiz-game');
const resultBox   = document.getElementById('quiz-result');
const questionBox = document.getElementById('question-box');
const feedbackBox = document.getElementById('quiz-feedback');
const btnNext      = document.getElementById('btn-next');
const counter       = document.getElementById('quiz-counter');
const progressFill = document.getElementById('progress-fill');
const scoreLive     = document.getElementById('quiz-score-live');

document.getElementById('btn-start-quiz').addEventListener('click', () => {
    const input = document.getElementById('pseudo-input').value.trim();
    pseudo = input || 'Anonyme';
    introBox.style.display = 'none';
    gameBox.style.display = 'block';
    afficherQuestion();
});

function afficherQuestion() {
    aRepondu = false;
    feedbackBox.style.display = 'none';
    btnNext.style.display = 'none';
    const q = questions[current];
    counter.textContent = `Question ${current + 1} / ${questions.length}`;
    progressFill.style.width = ((current) / questions.length * 100) + '%';
    scoreLive.textContent = `Score : ${score}`;

    questionBox.innerHTML = `
        <h3>${q.question}</h3>
        <div class="quiz-options">
            <button class="quiz-option" data-val="A">${q.reponse_a}</button>
            <button class="quiz-option" data-val="B">${q.reponse_b}</button>
            <button class="quiz-option" data-val="C">${q.reponse_c}</button>
            <button class="quiz-option" data-val="D">${q.reponse_d}</button>
        </div>
    `;

    document.querySelectorAll('.quiz-option').forEach(btn => {
        btn.addEventListener('click', () => verifierReponse(btn));
    });
}

function verifierReponse(btn) {
    if (aRepondu) return;
    aRepondu = true;
    const q = questions[current];
    const choix = btn.dataset.val;
    const correct = choix === q.bonne_reponse;

    document.querySelectorAll('.quiz-option').forEach(b => {
        b.disabled = true;
        if (b.dataset.val === q.bonne_reponse) b.classList.add('correcte');
        else if (b === btn) b.classList.add('incorrecte');
    });

    if (correct) score++;

    feedbackBox.style.display = 'block';
    feedbackBox.className = 'quiz-feedback ' + (correct ? 'feedback-ok' : 'feedback-ko');
    feedbackBox.innerHTML = `<strong>${correct ? '✅ Bonne réponse !' : '❌ Mauvaise réponse'}</strong><p>${q.explication}</p>`;

    btnNext.style.display = 'inline-block';
    scoreLive.textContent = `Score : ${score}`;
}

btnNext.addEventListener('click', () => {
    current++;
    if (current < questions.length) {
        afficherQuestion();
    } else {
        terminerQuiz();
    }
});

async function terminerQuiz() {
    gameBox.style.display = 'none';
    resultBox.style.display = 'block';
    progressFill.style.width = '100%';

    const pourcentage = Math.round((score / questions.length) * 100);
    let titre = '';
    if (pourcentage >= 80) titre = '🏆 Excellent ! Vous connaissez bien le Burkina Faso !';
    else if (pourcentage >= 50) titre = '👍 Pas mal ! Continuez à explorer le pays.';
    else titre = '📚 Continuez à explorer les régions pour en apprendre plus !';

    document.getElementById('result-title').textContent = titre;
    document.getElementById('result-score').textContent = `Votre score : ${score} / ${questions.length} (${pourcentage}%)`;

    await fetch('save_score.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `pseudo=${encodeURIComponent(pseudo)}&score=${score}&total=${questions.length}`
    });
}
</script>
</body>
</html>