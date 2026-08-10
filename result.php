<?php
session_start();

if (empty($_SESSION['questions'])) {
    header('Location: index.php');
    exit;
}

$questions = $_SESSION['questions'];
$total = $_SESSION['total'];
$answers = $_SESSION['answers'] ?? [];
$category = $_SESSION['category'] ?? 'All';
$elapsed = time() - ($_SESSION['start_time'] ?? time());

// Calculate results
$correct = 0;
$wrong = 0;
$skipped = 0;
$category_results = [];

foreach ($questions as $q) {
    $cat = $q['category'];
    if (!isset($category_results[$cat])) {
        $category_results[$cat] = ['correct' => 0, 'total' => 0];
    }
    $category_results[$cat]['total']++;

    if (isset($answers[$q['id']])) {
        if ($answers[$q['id']] === $q['answer']) {
            $correct++;
            $category_results[$cat]['correct']++;
        } else {
            $wrong++;
        }
    } else {
        $skipped++;
    }
}

$score_pct = $total > 0 ? round(($correct / $total) * 100) : 0;
$elapsed_min = floor($elapsed / 60);
$elapsed_sec = $elapsed % 60;

// Grade determination
if ($score_pct >= 90) { $grade = 'A+'; $grade_label = 'Expert'; $grade_color = '#10b981'; $grade_msg = "Outstanding! You\'ve mastered C programming!"; }
elseif ($score_pct >= 80) { $grade = 'A'; $grade_label = 'Proficient'; $grade_color = '#3b82f6'; $grade_msg = "Excellent! You have a strong grasp of C!"; }
elseif ($score_pct >= 70) { $grade = 'B'; $grade_label = 'Good'; $grade_color = '#8b5cf6'; $grade_msg = "Good job! A little more practice and you\'ll ace it!"; }
elseif ($score_pct >= 60) { $grade = 'C'; $grade_label = 'Average'; $grade_color = '#f59e0b'; $grade_msg = "Keep practicing! You\'re getting there!"; }
elseif ($score_pct >= 50) { $grade = 'D'; $grade_label = 'Below Average'; $grade_color = '#f97316'; $grade_msg = "Review the concepts and try again!"; }
else { $grade = 'F'; $grade_label = 'Needs Work'; $grade_color = '#ef4444'; $grade_msg = "Don\'t give up! Review and retake the quiz!"; }

// Clear session after results
// (Preserve for review display on this page)
$session_backup = $_SESSION;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Results | C Language Quiz</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="result-page">
    <div class="bg-canvas">
        <div class="particle" style="--x:10%;--y:20%;--d:8s;--size:300px"></div>
        <div class="particle" style="--x:85%;--y:15%;--d:12s;--size:250px"></div>
        <div class="particle" style="--x:50%;--y:80%;--d:10s;--size:200px"></div>
    </div>

    <div class="result-container">
        <!-- Score Hero -->
        <section class="score-hero">
            <div class="confetti-area" id="confetti"></div>

            <div class="grade-badge" style="background: <?= $grade_color ?>15; border-color: <?= $grade_color ?>40">
                <span class="grade-letter" style="color: <?= $grade_color ?>"><?= $grade ?></span>
                <span class="grade-label-text"><?= $grade_label ?></span>
            </div>

            <div class="score-circle-wrapper">
                <svg class="score-ring" viewBox="0 0 200 200">
                    <circle cx="100" cy="100" r="80" fill="none" stroke="#ffffff0d" stroke-width="12"/>
                    <circle cx="100" cy="100" r="80" fill="none"
                            stroke="<?= $grade_color ?>"
                            stroke-width="12"
                            stroke-linecap="round"
                            stroke-dasharray="<?= round(2 * M_PI * 80) ?>"
                            stroke-dashoffset="<?= round(2 * M_PI * 80 * (1 - $score_pct/100)) ?>"
                            transform="rotate(-90 100 100)"
                            id="scoreRing"
                            style="transition: stroke-dashoffset 2s ease"/>
                    <text x="100" y="92" text-anchor="middle" fill="white" font-size="40" font-weight="800" font-family="Inter" id="scoreText">0%</text>
                    <text x="100" y="115" text-anchor="middle" fill="#9ca3af" font-size="14" font-family="Inter">Score</text>
                </svg>
            </div>

            <h1 class="result-title"><?= $grade_msg ?></h1>
            <p class="result-subtitle">
                Category: <strong><?= htmlspecialchars($category) ?></strong> &nbsp;|&nbsp;
                Time: <strong><?= sprintf('%02d:%02d', $elapsed_min, $elapsed_sec) ?></strong>
            </p>
        </section>

        <!-- Stats Row -->
        <section class="result-stats">
            <div class="result-stat-card correct-card">
                <div class="rs-icon">✅</div>
                <div class="rs-num"><?= $correct ?></div>
                <div class="rs-label">Correct</div>
                <div class="rs-bar" style="background: #10b98140"><div class="rs-fill" style="width: <?= $total > 0 ? round($correct/$total*100) : 0 ?>%; background: #10b981"></div></div>
            </div>
            <div class="result-stat-card wrong-card">
                <div class="rs-icon">❌</div>
                <div class="rs-num"><?= $wrong ?></div>
                <div class="rs-label">Incorrect</div>
                <div class="rs-bar" style="background: #ef444440"><div class="rs-fill" style="width: <?= $total > 0 ? round($wrong/$total*100) : 0 ?>%; background: #ef4444"></div></div>
            </div>
            <div class="result-stat-card skipped-card">
                <div class="rs-icon">⏭️</div>
                <div class="rs-num"><?= $skipped ?></div>
                <div class="rs-label">Skipped</div>
                <div class="rs-bar" style="background: #6366f140"><div class="rs-fill" style="width: <?= $total > 0 ? round($skipped/$total*100) : 0 ?>%; background: #6366f1"></div></div>
            </div>
            <div class="result-stat-card total-card">
                <div class="rs-icon">📝</div>
                <div class="rs-num"><?= $total ?></div>
                <div class="rs-label">Total</div>
                <div class="rs-bar" style="background: #f59e0b40"><div class="rs-fill" style="width: 100%; background: #f59e0b"></div></div>
            </div>
        </section>

        <!-- Category Breakdown -->
        <?php if (count($category_results) > 1): ?>
        <section class="category-breakdown">
            <h2 class="section-title">📊 Performance by Topic</h2>
            <div class="breakdown-grid">
                <?php foreach ($category_results as $cat => $data):
                    $cat_pct = $data['total'] > 0 ? round($data['correct']/$data['total']*100) : 0;
                    $cat_color_map = ['Basics'=>'#3b82f6','Data Types'=>'#8b5cf6','Operators'=>'#10b981',
                                      'Control Flow'=>'#f59e0b','Functions'=>'#ec4899','Arrays & Strings'=>'#06b6d4',
                                      'Pointers'=>'#ef4444','Structures'=>'#eab308','File I/O'=>'#14b8a6',
                                      'Preprocessor'=>'#6366f1','Memory'=>'#f43f5e','Advanced'=>'#a855f7'];
                    $cc = $cat_color_map[$cat] ?? '#3b82f6';
                ?>
                <div class="breakdown-item">
                    <div class="breakdown-header">
                        <span class="breakdown-cat"><?= htmlspecialchars($cat) ?></span>
                        <span class="breakdown-score" style="color:<?= $cc ?>"><?= $cat_pct ?>%</span>
                    </div>
                    <div class="breakdown-bar-bg">
                        <div class="breakdown-bar-fill" style="width:<?= $cat_pct ?>%;background:<?= $cc ?>"></div>
                    </div>
                    <div class="breakdown-detail"><?= $data['correct'] ?>/<?= $data['total'] ?> correct</div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Detailed Review -->
        <section class="review-section">
            <h2 class="section-title">📖 Answer Review</h2>
            <div class="review-list">
                <?php foreach ($questions as $qi => $q):
                    $user_ans = $answers[$q['id']] ?? null;
                    $is_correct = $user_ans !== null && $user_ans === $q['answer'];
                    $is_skipped = $user_ans === null;
                    $letters = ['A', 'B', 'C', 'D'];
                ?>
                <div class="review-item <?= $is_correct ? 'review-correct' : ($is_skipped ? 'review-skipped' : 'review-wrong') ?>">
                    <div class="review-header" onclick="toggleReview(<?= $qi ?>)">
                        <div class="review-meta">
                            <span class="review-num"><?= $qi + 1 ?></span>
                            <span class="review-status-icon"><?= $is_correct ? '✅' : ($is_skipped ? '⏭️' : '❌') ?></span>
                            <span class="review-cat-tag"><?= htmlspecialchars($q['category']) ?></span>
                        </div>
                        <p class="review-q"><?= htmlspecialchars(substr($q['question'], 0, 80)) ?><?= strlen($q['question']) > 80 ? '...' : '' ?></p>
                        <span class="review-toggle" id="toggle_<?= $qi ?>">▼</span>
                    </div>
                    <div class="review-body" id="review_<?= $qi ?>" style="display:none">
                        <p class="review-full-q"><?= htmlspecialchars($q['question']) ?></p>
                        <div class="review-options">
                            <?php foreach ($q['options'] as $oi => $opt): ?>
                            <div class="review-option
                                <?= $oi === $q['answer'] ? 'correct-opt' : '' ?>
                                <?= ($user_ans !== null && $oi === $user_ans && $oi !== $q['answer']) ? 'wrong-opt' : '' ?>">
                                <span class="rev-letter"><?= $letters[$oi] ?></span>
                                <span class="rev-text"><?= htmlspecialchars($opt) ?></span>
                                <?php if ($oi === $q['answer']): ?><span class="rev-mark">✓ Correct</span><?php endif; ?>
                                <?php if ($user_ans !== null && $oi === $user_ans && $oi !== $q['answer']): ?><span class="rev-mark wrong-mark">✗ Your answer</span><?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if ($is_skipped): ?>
                        <div class="review-skipped-note">⏭️ This question was skipped.</div>
                        <?php endif; ?>
                        <div class="review-explanation">
                            <span class="exp-icon">💡</span>
                            <p><?= htmlspecialchars($q['explanation']) ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Action Buttons -->
        <div class="result-actions">
            <a href="index.php" class="action-btn home-btn">
                🏠 Back to Home
            </a>
            <a href="index.php" class="action-btn retry-btn" style="background: <?= $grade_color ?>">
                🔄 Retake Quiz
            </a>
        </div>
    </div>

    <script>
    // Animate score counter
    const targetScore = <?= $score_pct ?>;
    const scoreTextEl = document.getElementById('scoreText');
    let currentScore = 0;
    const scoreInterval = setInterval(() => {
        currentScore = Math.min(currentScore + 2, targetScore);
        scoreTextEl.textContent = currentScore + '%';
        if (currentScore >= targetScore) clearInterval(scoreInterval);
    }, 30);

    // Confetti for high scores
    <?php if ($score_pct >= 70): ?>
    function createConfetti() {
        const colors = ['#10b981', '#3b82f6', '#8b5cf6', '#f59e0b', '#ec4899'];
        const container = document.getElementById('confetti');
        for (let i = 0; i < 60; i++) {
            const c = document.createElement('div');
            c.style.cssText = `
                position: absolute;
                width: ${Math.random() * 10 + 5}px;
                height: ${Math.random() * 10 + 5}px;
                background: ${colors[Math.floor(Math.random() * colors.length)]};
                border-radius: ${Math.random() > 0.5 ? '50%' : '0'};
                left: ${Math.random() * 100}%;
                top: -20px;
                animation: confettiFall ${Math.random() * 3 + 2}s linear ${Math.random() * 2}s forwards;
                transform: rotate(${Math.random() * 360}deg);
            `;
            container.appendChild(c);
        }
    }
    setTimeout(createConfetti, 500);
    <?php endif; ?>

    // Toggle review items
    function toggleReview(idx) {
        const body = document.getElementById(`review_${idx}`);
        const toggle = document.getElementById(`toggle_${idx}`);
        if (body.style.display === 'none') {
            body.style.display = 'block';
            toggle.textContent = '▲';
        } else {
            body.style.display = 'none';
            toggle.textContent = '▼';
        }
    }

    // Animate stat bars on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.result-stat-card, .breakdown-item').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(el);
    });
    </script>
    <style>
    @keyframes confettiFall {
        to { top: 110%; transform: rotate(720deg); opacity: 0; }
    }
    </style>
</body>
</html>

<?php
// Clear session after page load
session_destroy();
?>
