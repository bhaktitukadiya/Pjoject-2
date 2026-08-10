<?php
session_start();

// Redirect if no quiz session
if (empty($_SESSION['questions'])) {
    header('Location: index.php');
    exit;
}

$questions = $_SESSION['questions'];
$total = $_SESSION['total'];
$current_index = $_SESSION['current'] ?? 0;

// Handle answer submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answer'])) {
    $submitted_answer = (int)$_POST['answer'];
    $qid = (int)$_POST['qid'];
    
    $_SESSION['answers'][$qid] = $submitted_answer;
    $_SESSION['current'] = $current_index + 1;
    
    // Check if quiz is finished
    if ($_SESSION['current'] >= $total) {
        header('Location: result.php');
        exit;
    }
    
    header('Location: quiz.php');
    exit;
}

// Handle skip / navigation
if (isset($_POST['skip'])) {
    $_SESSION['current'] = $current_index + 1;
    if ($_SESSION['current'] >= $total) {
        header('Location: result.php');
        exit;
    }
    header('Location: quiz.php');
    exit;
}

$current_q = $questions[$current_index];
$answered_count = count($_SESSION['answers']);
$progress_percent = round(($current_index / $total) * 100);
$elapsed = time() - ($_SESSION['start_time'] ?? time());
$elapsed_min = floor($elapsed / 60);
$elapsed_sec = $elapsed % 60;

// Category colors map
$cat_colors = [
    'Basics' => '#3b82f6', 'Data Types' => '#8b5cf6', 'Operators' => '#10b981',
    'Control Flow' => '#f59e0b', 'Functions' => '#ec4899', 'Arrays & Strings' => '#06b6d4',
    'Pointers' => '#ef4444', 'Structures' => '#eab308', 'File I/O' => '#14b8a6',
    'Preprocessor' => '#6366f1', 'Memory' => '#f43f5e', 'Advanced' => '#a855f7'
];
$cat_color = $cat_colors[$current_q['category']] ?? '#3b82f6';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Question <?= $current_index + 1 ?> of <?= $total ?> | C Language Quiz</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="quiz-page">
    <!-- Background -->
    <div class="bg-canvas quiz-bg">
        <div class="particle" style="--x:15%;--y:15%;--d:12s;--size:200px"></div>
        <div class="particle" style="--x:75%;--y:20%;--d:10s;--size:250px"></div>
        <div class="particle" style="--x:85%;--y:80%;--d:8s;--size:180px"></div>
    </div>

    <div class="quiz-container">
        <!-- Quiz Header -->
        <header class="quiz-header">
            <div class="quiz-meta">
                <a href="index.php" class="back-btn" onclick="return confirm('Exit quiz? Your progress will be lost.')">
                    ← Exit
                </a>
                <div class="quiz-title-area">
                    <span class="quiz-category-badge" style="background: <?= $cat_color ?>20; color: <?= $cat_color ?>; border-color: <?= $cat_color ?>40">
                        <?= htmlspecialchars($current_q['category']) ?>
                    </span>
                </div>
                <div class="quiz-timer" id="timer">
                    ⏱ <?= sprintf('%02d:%02d', $elapsed_min, $elapsed_sec) ?>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="progress-container">
                <div class="progress-info">
                    <span class="progress-text">Question <strong><?= $current_index + 1 ?></strong> of <strong><?= $total ?></strong></span>
                    <span class="progress-pct"><?= $progress_percent ?>%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?= $progress_percent ?>%; background: <?= $cat_color ?>"></div>
                </div>
                <div class="progress-dots">
                    <?php for ($i = 0; $i < min($total, 30); $i++): ?>
                    <div class="dot <?= $i < $current_index ? 'answered' : ($i === $current_index ? 'current' : '') ?>"
                         style="<?= $i === $current_index ? "background: {$cat_color}" : ($i < $current_index ? "background: {$cat_color}80" : '') ?>">
                    </div>
                    <?php endfor; ?>
                    <?php if ($total > 30): ?>
                    <span class="dot-more">+<?= $total - 30 ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <!-- Question Card -->
        <main class="question-section">
            <form method="POST" id="answerForm">
                <input type="hidden" name="qid" value="<?= $current_q['id'] ?>">

                <div class="question-card" id="questionCard">
                    <div class="question-number">
                        <span style="color: <?= $cat_color ?>">#<?= $current_index + 1 ?></span>
                    </div>
                    <h2 class="question-text" id="questionText">
                        <?= htmlspecialchars($current_q['question']) ?>
                    </h2>

                    <!-- Code hint if question contains code -->
                    <?php if (strpos($current_q['question'], ':') !== false && strpos($current_q['question'], '(') !== false): ?>
                    <div class="code-hint">
                        <span class="code-label">💡 C Code Question</span>
                    </div>
                    <?php endif; ?>

                    <div class="options-grid" id="optionsGrid">
                        <?php
                        $letters = ['A', 'B', 'C', 'D'];
                        foreach ($current_q['options'] as $idx => $option):
                        ?>
                        <label class="option-label" for="opt_<?= $idx ?>" id="optLabel_<?= $idx ?>">
                            <input type="radio" name="answer" id="opt_<?= $idx ?>" value="<?= $idx ?>" required
                                   onchange="selectOption(<?= $idx ?>)">
                            <div class="option-content">
                                <span class="option-letter" style="border-color: <?= $cat_color ?>40"><?= $letters[$idx] ?></span>
                                <span class="option-text"><?= htmlspecialchars($option) ?></span>
                            </div>
                            <span class="option-check">✓</span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="quiz-actions">
                    <button type="button" name="skip" class="skip-btn" onclick="document.getElementById('skipForm').submit()">
                        Skip Question
                    </button>
                    <button type="submit" class="submit-btn" id="submitBtn" disabled style="background: <?= $cat_color ?>">
                        <span id="submitBtnText"><?= ($current_index + 1 >= $total) ? 'Finish Quiz' : 'Next Question' ?></span>
                        <span class="btn-arrow">→</span>
                    </button>
                </div>
            </form>

            <form method="POST" id="skipForm" style="display:none">
                <input type="hidden" name="skip" value="1">
            </form>
        </main>

        <!-- Side Stats -->
        <aside class="quiz-sidebar">
            <div class="sidebar-card">
                <h3>📊 Progress</h3>
                <div class="sidebar-stats">
                    <div class="sidebar-stat">
                        <span class="ss-num"><?= $current_index + 1 ?></span>
                        <span class="ss-label">Current</span>
                    </div>
                    <div class="sidebar-stat">
                        <span class="ss-num"><?= $total - $current_index - 1 ?></span>
                        <span class="ss-label">Remaining</span>
                    </div>
                    <div class="sidebar-stat">
                        <span class="ss-num" style="color: <?= $cat_color ?>"><?= $answered_count ?></span>
                        <span class="ss-label">Answered</span>
                    </div>
                </div>
            </div>

            <div class="sidebar-card category-info-card" style="border-color: <?= $cat_color ?>30">
                <div class="cat-info-icon"><?php
                    $icons = ['Basics'=>'📘','Data Types'=>'🔢','Operators'=>'⚙️','Control Flow'=>'🔀',
                              'Functions'=>'🧩','Arrays & Strings'=>'📦','Pointers'=>'🎯','Structures'=>'🏗️',
                              'File I/O'=>'📁','Preprocessor'=>'#️⃣','Memory'=>'💾','Advanced'=>'🚀'];
                    echo $icons[$current_q['category']] ?? '📚';
                ?></div>
                <span class="cat-info-name"><?= htmlspecialchars($current_q['category']) ?></span>
                <div class="cat-color-bar" style="background: <?= $cat_color ?>"></div>
            </div>

            <div class="sidebar-card tips-card">
                <h3>💡 Tips</h3>
                <p>Read all options carefully before selecting your answer.</p>
            </div>
        </aside>
    </div>

    <script>
    // Live timer
    let seconds = <?= $elapsed ?>;
    const timerEl = document.getElementById('timer');
    setInterval(() => {
        seconds++;
        const m = Math.floor(seconds / 60).toString().padStart(2, '0');
        const s = (seconds % 60).toString().padStart(2, '0');
        timerEl.textContent = '⏱ ' + m + ':' + s;
    }, 1000);

    // Option selection
    function selectOption(idx) {
        document.querySelectorAll('.option-label').forEach((el, i) => {
            el.classList.remove('selected');
        });
        document.querySelector(`#optLabel_${idx}`).classList.add('selected');
        document.getElementById('submitBtn').disabled = false;
        document.getElementById('submitBtn').classList.add('active');
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', (e) => {
        if (e.key >= '1' && e.key <= '4') {
            const idx = parseInt(e.key) - 1;
            const radio = document.getElementById(`opt_${idx}`);
            if (radio) {
                radio.checked = true;
                selectOption(idx);
            }
        }
        if (e.key === 'Enter' && !document.getElementById('submitBtn').disabled) {
            document.getElementById('answerForm').submit();
        }
    });

    // Animate question card in
    window.addEventListener('load', () => {
        document.getElementById('questionCard').style.animation = 'slideInUp 0.5s ease forwards';
    });
    </script>
</body>
</html>
