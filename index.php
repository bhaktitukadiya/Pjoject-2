<?php
session_start();
$all_questions = require 'questions.php';

// Handle quiz start
if (isset($_POST['start_quiz'])) {
    $selected_category = $_POST['category'] ?? 'All';
    $question_count = (int)($_POST['question_count'] ?? 20);
    
    if ($selected_category === 'All') {
        $pool = $all_questions;
    } else {
        $pool = array_values(array_filter($all_questions, fn($q) => $q['category'] === $selected_category));
    }
    
    shuffle($pool);
    $selected = array_slice($pool, 0, min($question_count, count($pool)));
    
    $_SESSION['questions'] = $selected;
    $_SESSION['total'] = count($selected);
    $_SESSION['category'] = $selected_category;
    $_SESSION['answers'] = [];
    $_SESSION['current'] = 0;
    $_SESSION['start_time'] = time();
    
    header('Location: quiz.php');
    exit;
}

// Get categories
$categories = ['All'];
foreach ($all_questions as $q) {
    if (!in_array($q['category'], $categories)) {
        $categories[] = $q['category'];
    }
}

$total_questions = count($all_questions);
$category_counts = [];
foreach ($all_questions as $q) {
    $cat = $q['category'];
    $category_counts[$cat] = ($category_counts[$cat] ?? 0) + 1;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Master C Programming with 110+ interactive MCQ questions covering basics, pointers, memory, structures, and more.">
    <title>C Language MCQ Quiz | Master C Programming</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-canvas">
        <div class="particle" style="--x:10%;--y:20%;--d:8s;--size:200px"></div>
        <div class="particle" style="--x:80%;--y:10%;--d:12s;--size:300px"></div>
        <div class="particle" style="--x:50%;--y:70%;--d:10s;--size:250px"></div>
        <div class="particle" style="--x:20%;--y:80%;--d:15s;--size:150px"></div>
        <div class="particle" style="--x:90%;--y:60%;--d:9s;--size:180px"></div>
    </div>

    <!-- Floating Code Snippets -->
    <div class="floating-code" style="top:15%;left:2%;animation-delay:0s">#include &lt;stdio.h&gt;</div>
    <div class="floating-code" style="top:35%;right:3%;animation-delay:2s">int main() {</div>
    <div class="floating-code" style="top:60%;left:5%;animation-delay:4s">printf("Hello!");</div>
    <div class="floating-code" style="top:75%;right:6%;animation-delay:1s">return 0;</div>
    <div class="floating-code" style="top:85%;left:15%;animation-delay:3s">malloc(sizeof(int));</div>

    <div class="container">
        <!-- Header -->
        <header class="hero">
            <div class="hero-badge">
                <span class="badge-dot"></span>
                <?= $total_questions ?>+ Questions Available
            </div>
            <div class="hero-icon">
                <span class="c-icon">C</span>
            </div>
            <h1 class="hero-title">C Language MCQ Quiz</h1>
            <p class="hero-subtitle">Master C Programming through Interactive Questions</p>
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-num"><?= $total_questions ?>+</span>
                    <span class="stat-label">Questions</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-num"><?= count($categories) - 1 ?></span>
                    <span class="stat-label">Topics</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-num">∞</span>
                    <span class="stat-label">Attempts</span>
                </div>
            </div>
        </header>

        <!-- Category Cards -->
        <section class="categories-section">
            <h2 class="section-title">Choose Your Topic</h2>
            <div class="category-grid">
                <?php
                $icons = [
                    'Basics' => '📘', 'Data Types' => '🔢', 'Operators' => '⚙️',
                    'Control Flow' => '🔀', 'Functions' => '🧩', 'Arrays & Strings' => '📦',
                    'Pointers' => '🎯', 'Structures' => '🏗️', 'File I/O' => '📁',
                    'Preprocessor' => '#️⃣', 'Memory' => '💾', 'Advanced' => '🚀'
                ];
                $colors = [
                    'Basics' => 'blue', 'Data Types' => 'purple', 'Operators' => 'green',
                    'Control Flow' => 'orange', 'Functions' => 'pink', 'Arrays & Strings' => 'cyan',
                    'Pointers' => 'red', 'Structures' => 'yellow', 'File I/O' => 'teal',
                    'Preprocessor' => 'indigo', 'Memory' => 'rose', 'Advanced' => 'violet'
                ];
                foreach (array_slice($categories, 1) as $cat): ?>
                <div class="category-card" data-category="<?= htmlspecialchars($cat) ?>" data-color="<?= $colors[$cat] ?? 'blue' ?>">
                    <div class="card-icon"><?= $icons[$cat] ?? '📚' ?></div>
                    <div class="card-name"><?= htmlspecialchars($cat) ?></div>
                    <div class="card-count"><?= $category_counts[$cat] ?? 0 ?> Questions</div>
                    <div class="card-glow"></div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Quiz Setup Form -->
        <section class="quiz-setup">
            <div class="setup-card">
                <div class="setup-header">
                    <h2>Configure Your Quiz</h2>
                    <p>Customize your learning experience</p>
                </div>
                <form method="POST" action="" id="quizForm">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="category">
                                <span class="label-icon">📂</span>
                                Category
                            </label>
                            <div class="select-wrapper">
                                <select name="category" id="category">
                                    <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat) ?>">
                                        <?= $cat === 'All' ? '🌐 All Categories' : (($icons[$cat] ?? '📚') . ' ' . $cat) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="select-arrow">▼</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="question_count">
                                <span class="label-icon">🔢</span>
                                Number of Questions
                            </label>
                            <div class="select-wrapper">
                                <select name="question_count" id="question_count">
                                    <option value="10">10 Questions</option>
                                    <option value="20" selected>20 Questions</option>
                                    <option value="30">30 Questions</option>
                                    <option value="50">50 Questions</option>
                                    <option value="110">All 110 Questions</option>
                                </select>
                                <span class="select-arrow">▼</span>
                            </div>
                        </div>
                    </div>

                    <div class="selected-category-display" id="selectedDisplay">
                        <div class="selected-icon">🌐</div>
                        <div class="selected-info">
                            <span class="selected-name">All Categories</span>
                            <span class="selected-desc">Testing all C programming concepts</span>
                        </div>
                    </div>

                    <button type="submit" name="start_quiz" class="start-btn" id="startBtn">
                        <span class="btn-text">Start Quiz</span>
                        <span class="btn-icon">→</span>
                        <div class="btn-shine"></div>
                    </button>
                </form>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features">
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Instant Feedback</h3>
                <p>Get explanations for every answer</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🎯</div>
                <h3>Track Progress</h3>
                <p>See your score in real-time</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔄</div>
                <h3>Randomized</h3>
                <p>Questions shuffle every attempt</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Detailed Results</h3>
                <p>Full analysis at the end</p>
            </div>
        </section>
    </div>

    <footer class="footer">
        <p>🖥️ C Language MCQ Quiz &nbsp;|&nbsp; <?= $total_questions ?>+ Questions &nbsp;|&nbsp; Built with PHP</p>
    </footer>

    <script>
    const catData = {
        'All': { icon: '🌐', desc: 'Testing all C programming concepts' },
        'Basics': { icon: '📘', desc: 'Fundamentals of C language' },
        'Data Types': { icon: '🔢', desc: 'int, float, char, double and more' },
        'Operators': { icon: '⚙️', desc: 'Arithmetic, logical, bitwise operators' },
        'Control Flow': { icon: '🔀', desc: 'if, else, for, while, switch' },
        'Functions': { icon: '🧩', desc: 'User-defined and library functions' },
        'Arrays & Strings': { icon: '📦', desc: 'Array operations and string handling' },
        'Pointers': { icon: '🎯', desc: 'Memory addresses and pointer operations' },
        'Structures': { icon: '🏗️', desc: 'struct, union, enum, typedef' },
        'File I/O': { icon: '📁', desc: 'File operations in C' },
        'Preprocessor': { icon: '#️⃣', desc: 'Macros, #include, conditional compilation' },
        'Memory': { icon: '💾', desc: 'Stack, heap, malloc, free' },
        'Advanced': { icon: '🚀', desc: 'Advanced C programming concepts' }
    };

    const catSelect = document.getElementById('category');
    const display = document.getElementById('selectedDisplay');

    function updateDisplay(val) {
        const data = catData[val] || { icon: '📚', desc: 'Selected category' };
        display.querySelector('.selected-icon').textContent = data.icon;
        display.querySelector('.selected-name').textContent = val === 'All' ? 'All Categories' : val;
        display.querySelector('.selected-desc').textContent = data.desc;
    }

    catSelect.addEventListener('change', (e) => updateDisplay(e.target.value));

    // Category card clicks
    document.querySelectorAll('.category-card').forEach(card => {
        card.addEventListener('click', () => {
            document.querySelectorAll('.category-card').forEach(c => c.classList.remove('selected'));
            card.classList.add('selected');
            const cat = card.dataset.category;
            catSelect.value = cat;
            updateDisplay(cat);
            document.querySelector('.quiz-setup').scrollIntoView({ behavior: 'smooth' });
        });
    });

    // Animate stats on load
    document.querySelectorAll('.stat-num').forEach(el => {
        if (el.textContent !== '∞') {
            const target = parseInt(el.textContent);
            let count = 0;
            const inc = Math.ceil(target / 40);
            const interval = setInterval(() => {
                count = Math.min(count + inc, target);
                el.textContent = count + (el.textContent.includes('+') ? '+' : '');
                if (count >= target) clearInterval(interval);
            }, 40);
        }
    });
    </script>
</body>
</html>
