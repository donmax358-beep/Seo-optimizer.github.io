<?php include("navbar.php"); ?>
<?php
include("config.php");
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }

$userId = $_SESSION['user_id'];
$user   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$userId'"));
$xp     = (int)$user['xp'];

// ── QUIZ DATA ─────────────────────────────────────────────────────────────
$questions = [
    [
        "q"    => "How long should a good SEO title be?",
        "opts" => ["3–5 characters", "10–60 characters", "100+ characters", "It doesn't matter"],
        "ans"  => 1,
        "exp"  => "Titles between 10–60 characters show up properly in Google search results. Too short = ignored. Too long = gets cut off."
    ],
    [
        "q"    => "What is a 'focus keyword'?",
        "opts" => ["A password for your website", "The main word or phrase your content is about", "A special HTML tag", "Your domain name"],
        "ans"  => 1,
        "exp"  => "The focus keyword is the main topic of your page. Google uses it to understand what your content is about."
    ],
    [
        "q"    => "How many words should good SEO content have at minimum?",
        "opts" => ["50 words", "100 words", "300 words", "1000 words"],
        "ans"  => 2,
        "exp"  => "300 words is the general minimum. Google prefers longer content because it usually has more useful information."
    ],
    [
        "q"    => "Where should your focus keyword appear?",
        "opts" => ["Only in the title", "In the title AND in the content", "Only at the very end", "Nowhere — Google figures it out"],
        "ans"  => 1,
        "exp"  => "Your keyword should be in the title AND used naturally throughout the content — at least 3 times."
    ],
    [
        "q"    => "What does SEO stand for?",
        "opts" => ["Search Engine Operation", "Search Engine Optimization", "Site Engine Output", "Secure Encrypted Online"],
        "ans"  => 1,
        "exp"  => "SEO = Search Engine Optimization. It means making your content better so Google ranks it higher."
    ],
    [
        "q"    => "What happens if you use your keyword too many times (keyword stuffing)?",
        "opts" => ["Google ranks you higher", "Nothing happens", "Google can penalize your site", "Your page loads faster"],
        "ans"  => 2,
        "exp"  => "Keyword stuffing can actually get your site penalized. Use your keyword naturally — don't just spam it."
    ],
    [
        "q"    => "Which of these titles is better for SEO? (keyword: 'healthy breakfast')",
        "opts" => ["Page 1", "Click here now!!!", "10 Quick Healthy Breakfast Ideas for Busy Mornings", "aaa bbb ccc ddd"],
        "ans"  => 2,
        "exp"  => "The third option includes the keyword, is descriptive, and is the right length. That's what good SEO looks like."
    ],
    [
        "q"    => "What is 'reading time' in SEO?",
        "opts" => ["How fast your page loads", "How long it takes a reader to finish your content", "The time Google takes to index your page", "The date your page was published"],
        "ans"  => 1,
        "exp"  => "Reading time is estimated based on word count (usually 200 words per minute). Longer content = more reading time."
    ],
    [
        "q"    => "Which of these is a good SEO practice?",
        "opts" => ["Using the same keyword in every sentence", "Having very short 20-word pages", "Writing useful content with the keyword used naturally", "Hiding keywords in white text"],
        "ans"  => 2,
        "exp"  => "Writing useful, natural content with the keyword placed where it makes sense is always the best approach."
    ],
    [
        "q"    => "What does a high SEO score (80+) mean in this tool?",
        "opts" => ["Your website is hacked", "Your content passed all 4 SEO checks", "You have 80 users online", "Your page loads in 80ms"],
        "ans"  => 1,
        "exp"  => "A score of 80+ means your content passed all 4 checks: title length, keyword in title, content length, and keyword usage."
    ],
];

shuffle($questions); // random order every time!
$questions = array_slice($questions, 0, 5); // pick 5 out of 10

// ── HANDLE SUBMISSION ──────────────────────────────────────────────────────
$result = null;
if(isset($_POST['submit_quiz'])){
    $correct = 0;
    $feedback = [];
    foreach($questions as $i => $q){
        $given = isset($_POST["q$i"]) ? (int)$_POST["q$i"] : -1;
        $isCorrect = ($given === $q['ans']);
        if($isCorrect) $correct++;
        $feedback[] = [
            'question' => $q['q'],
            'given'    => $given,
            'correct'  => $q['ans'],
            'isCorrect'=> $isCorrect,
            'opts'     => $q['opts'],
            'exp'      => $q['exp'],
        ];
    }
    $xpEarned = $correct * 10;
    if($xpEarned > 0){
        mysqli_query($conn, "UPDATE users SET xp = xp + $xpEarned WHERE id = $userId");
        $xp += $xpEarned; // update local value too
    }
    $result = ['correct' => $correct, 'xpEarned' => $xpEarned, 'feedback' => $feedback];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>SEO Quiz Game — SEO Game</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500&family=Jost:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        /* ── Quiz Styles ── */
        .quiz-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            cursor: pointer;
            transition: all .25s;
            background: white;
            margin-bottom: 10px;
            user-select: none;
        }
        .quiz-option:hover { border-color: var(--primary); background: #f5f0ff; transform: translateX(4px); }
        .quiz-option input[type=radio] { accent-color: var(--primary); width: 18px; height: 18px; flex-shrink: 0; }
        .quiz-option.selected { border-color: var(--primary); background: #ede9fe; }
        .q-card {
            background: white;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,.07);
            margin-bottom: 24px;
            border-left: 5px solid var(--primary);
        }
        .q-number { font-size: 12px; font-weight: 700; color: var(--primary); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 8px; }
        .q-text { font-size: 18px; font-weight: 600; color: #1e293b; margin-bottom: 20px; }

        /* result feedback */
        .fb-card { border-radius: 14px; padding: 20px; margin-bottom: 16px; }
        .fb-correct { background: #dcfce7; border-left: 5px solid #16a34a; }
        .fb-wrong   { background: #fee2e2; border-left: 5px solid #dc2626; }
        .fb-exp { font-size: 14px; color: #475569; margin-top: 8px; }

        /* score circle */
        .score-ring {
            width: 140px; height: 140px;
            border-radius: 50%;
            background: conic-gradient(var(--primary) 0%, var(--primary) var(--pct), #e5e7eb var(--pct), #e5e7eb 100%);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            position: relative;
        }
        .score-ring-inner {
            width: 110px; height: 110px;
            border-radius: 50%; background: white;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
        }
        .score-ring-inner span { font-size: 32px; font-weight: 700; color: var(--primary); line-height: 1; }
        .score-ring-inner small { font-size: 12px; color: #94a3b8; }

        /* timer */
        #timer-bar { height: 6px; border-radius: 3px; background: var(--secondary); transition: width .9s linear; }
        #timer-text { font-size: 13px; font-weight: 600; color: var(--secondary); }

        /* xp pop */
        @keyframes popIn { 0%{transform:scale(0) rotate(-10deg);opacity:0} 70%{transform:scale(1.15) rotate(3deg)} 100%{transform:scale(1) rotate(0deg);opacity:1} }
        .xp-pop { animation: popIn .5s ease forwards; }
        @keyframes floatUp { 0%{opacity:1;transform:translateY(0)} 100%{opacity:0;transform:translateY(-60px)} }
        .float-xp { position:fixed; font-size:22px; font-weight:800; color:var(--secondary); pointer-events:none; animation: floatUp 1.2s ease forwards; z-index:9999; }
    </style>
</head>
<body>
<div class="container-xxl bg-white p-0">

    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" style="width:3rem;height:3rem;" role="status"><span class="sr-only">Loading...</span></div>
    </div>

    <!-- Navbar -->
    <div class="container-xxl position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
            <a href="index.php" class="navbar-brand p-0"><h1 class="m-0">SEO Game</h1></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav mx-auto py-0">
                    <a href="index.php" class="nav-item nav-link">Home</a>
                    <a href="dashboard.php" class="nav-item nav-link">Dashboard</a>
                    <a href="quiz.php" class="nav-item nav-link active">Quiz Game</a>
                    <a href="leaderboard.php" class="nav-item nav-link">Leaderboard</a>
                    <a href="premium_seo.php" class="nav-item nav-link">⭐ Premium</a>
                </div>
                <a href="logout.php" class="btn rounded-pill py-2 px-4 ms-3 d-none d-lg-block">Logout</a>
            </div>
        </nav>

        <div class="container-xxl bg-primary hero-header" style="min-height:280px;">
            <div class="container px-lg-5">
                <div class="col-12 text-center py-5 mt-3">
                    <h1 class="text-white animated slideInDown">🎮 SEO Quiz Game</h1>
                    <p class="text-white animated slideInDown">Answer 5 questions — earn <strong>10 XP per correct answer</strong>. Max 50 XP per round!</p>
                    <span class="badge rounded-pill px-4 py-2" style="background:var(--secondary);color:#000;font-size:15px;">You have <?php echo $xp; ?> XP total</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xxl py-5">
        <div class="container py-5 px-lg-5">

        <?php if($result === null): ?>
        <!-- ── QUIZ FORM ── -->
            <!-- Timer -->
            <div class="row justify-content-center mb-4">
                <div class="col-lg-8">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold text-primary">⏱ Time Left</span>
                        <span id="timer-text">2:30</span>
                    </div>
                    <div style="background:#e5e7eb;border-radius:3px;height:6px;">
                        <div id="timer-bar" style="width:100%;"></div>
                    </div>
                </div>
            </div>

            <form method="POST" id="quizForm">
            <?php foreach($questions as $i => $q): ?>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="q-card wow fadeInUp" data-wow-delay="<?php echo $i*0.1; ?>s">
                            <div class="q-number">Question <?php echo $i+1; ?> of 5 &nbsp;·&nbsp; +10 XP</div>
                            <div class="q-text"><?php echo htmlspecialchars($q['q']); ?></div>
                            <?php foreach($q['opts'] as $j => $opt): ?>
                                <label class="quiz-option d-flex" id="opt_<?php echo $i.'_'.$j; ?>">
                                    <input type="radio" name="q<?php echo $i; ?>" value="<?php echo $j; ?>" required>
                                    <span><?php echo htmlspecialchars($opt); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

                <div class="row justify-content-center mt-2">
                    <div class="col-lg-8 text-center">
                        <button type="submit" name="submit_quiz" class="btn btn-primary py-3 px-5 rounded-pill" style="font-size:18px;">
                            <i class="fa fa-paper-plane me-2"></i>Submit Answers &amp; Claim XP
                        </button>
                    </div>
                </div>
            </form>

        <?php else: ?>
        <!-- ── RESULTS ── -->
            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <!-- Score card -->
                    <?php
                    $pct = ($result['correct'] / 5) * 100;
                    $msg = $result['correct'] == 5 ? "Perfect Score! 🔥 You are an SEO genius!" :
                          ($result['correct'] >= 4 ? "Really good! Almost perfect 💪" :
                          ($result['correct'] >= 3 ? "Not bad! Keep practicing 👍" :
                          ($result['correct'] >= 2 ? "Getting there! Try again 📚" : "Don't worry, read the tips below and try again! 💡")));
                    ?>
                    <div class="text-center bg-light rounded p-5 mb-4 wow fadeInUp xp-pop">
                        <div class="score-ring" style="--pct:<?php echo $pct; ?>%">
                            <div class="score-ring-inner">
                                <span><?php echo $result['correct']; ?>/5</span>
                                <small>correct</small>
                            </div>
                        </div>
                        <h2 class="mb-1"><?php echo $msg; ?></h2>
                        <p class="text-muted mb-3">You answered <?php echo $result['correct']; ?> out of 5 questions correctly.</p>
                        <?php if($result['xpEarned'] > 0): ?>
                        <div class="d-inline-block px-4 py-2 rounded-pill fw-bold" style="background:var(--secondary);color:#000;font-size:20px;">
                            +<?php echo $result['xpEarned']; ?> XP earned! ⚡
                        </div>
                        <?php else: ?>
                        <div class="d-inline-block px-4 py-2 rounded-pill fw-bold bg-light text-muted" style="font-size:16px;">
                            No XP this time — try again!
                        </div>
                        <?php endif; ?>
                        <p class="mt-3 text-muted small">Your new total: <strong><?php echo $xp; ?> XP</strong></p>
                    </div>

                    <!-- Per-question feedback -->
                    <h4 class="mb-3 fw-bold">How did each question go?</h4>
                    <?php foreach($result['feedback'] as $i => $fb): ?>
                    <div class="fb-card <?php echo $fb['isCorrect'] ? 'fb-correct' : 'fb-wrong'; ?> wow fadeInUp" data-wow-delay="<?php echo $i*0.08; ?>s">
                        <div class="d-flex align-items-start gap-3">
                            <i class="fa <?php echo $fb['isCorrect'] ? 'fa-check-circle text-success' : 'fa-times-circle text-danger'; ?> fa-lg mt-1"></i>
                            <div class="w-100">
                                <div class="fw-bold mb-2"><?php echo htmlspecialchars($fb['question']); ?></div>
                                <?php if(!$fb['isCorrect']): ?>
                                <div class="mb-1"><small class="text-danger">Your answer: <strong><?php echo htmlspecialchars($fb['opts'][$fb['given']] ?? 'No answer'); ?></strong></small></div>
                                <div class="mb-1"><small class="text-success">Correct answer: <strong><?php echo htmlspecialchars($fb['opts'][$fb['correct']]); ?></strong></small></div>
                                <?php else: ?>
                                <div class="mb-1"><small class="text-success">✅ <strong><?php echo htmlspecialchars($fb['opts'][$fb['correct']]); ?></strong></small></div>
                                <?php endif; ?>
                                <div class="fb-exp">💡 <?php echo htmlspecialchars($fb['exp']); ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <!-- Actions -->
                    <div class="text-center mt-4">
                        <a href="quiz.php" class="btn btn-primary py-3 px-5 rounded-pill me-3 mb-3">
                            <i class="fa fa-redo me-2"></i>Play Again
                        </a>
                        <a href="dashboard.php" class="btn btn-secondary py-3 px-5 rounded-pill me-3 mb-3">
                            <i class="fa fa-chart-bar me-2"></i>My Dashboard
                        </a>
                        <?php if($xp >= 200): ?>
                        <a href="premium_seo.php" class="btn btn-warning py-3 px-5 rounded-pill mb-3">
                            <i class="fa fa-star me-2"></i>Try Premium SEO
                        </a>
                        <?php else: ?>
                        <div class="alert rounded-pill text-center mt-2" style="background:#fef3c7;color:#92400e;border:none;">
                            <i class="fa fa-lock me-2"></i>Get to <strong>200 XP</strong> to unlock Premium SEO. You need <?php echo max(0, 200 - $xp); ?> more XP!
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        </div>
    </div>

<?php include("footer.php"); ?>

<script>
// ── Highlight selected option ──
document.querySelectorAll('.quiz-option input[type=radio]').forEach(radio => {
    radio.addEventListener('change', () => {
        const name = radio.name;
        document.querySelectorAll(`input[name="${name}"]`).forEach(r => {
            r.closest('.quiz-option').classList.remove('selected');
        });
        radio.closest('.quiz-option').classList.add('selected');

        // XP float animation
        const rect = radio.closest('.quiz-option').getBoundingClientRect();
        const el = document.createElement('div');
        el.className = 'float-xp';
        el.textContent = '+10 XP';
        el.style.left = rect.left + 'px';
        el.style.top  = (rect.top + window.scrollY) + 'px';
        document.body.appendChild(el);
        setTimeout(() => el.remove(), 1300);
    });
});

// ── Countdown Timer ──
<?php if($result === null): ?>
let total = 150; // 2 min 30 sec
const bar  = document.getElementById('timer-bar');
const txt  = document.getElementById('timer-text');
const tick = setInterval(() => {
    total--;
    const m = Math.floor(total / 60);
    const s = total % 60;
    txt.textContent = m + ':' + String(s).padStart(2,'0');
    bar.style.width = ((total / 150) * 100) + '%';
    if(total <= 30) bar.style.background = '#ef4444';
    if(total <= 0){
        clearInterval(tick);
        document.getElementById('quizForm').submit();
    }
}, 1000);
<?php endif; ?>
</script>
