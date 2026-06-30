<?php include("navbar.php"); ?>
<?php
include("config.php");
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }

$userId = $_SESSION['user_id'];
$user   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$userId'"));
$xp     = (int)$user['xp'];
$unlocked = $xp >= 200;

$score = null;
if($unlocked && isset($_POST['analyze_premium'])){
    $title   = trim($_POST['title']);
    $keyword = trim($_POST['keyword']);
    $content = trim($_POST['content']);
    $meta    = trim($_POST['meta'] ?? '');

    $wordCount     = str_word_count($content);
    $readingTime   = max(1, ceil($wordCount / 200));
    $keywordCount  = substr_count(strtolower($content), strtolower($keyword));
    $sentences     = preg_split('/[.!?]+/', $content, -1, PREG_SPLIT_NO_EMPTY);
    $longSentences = 0;
    foreach($sentences as $s){ if(str_word_count(trim($s)) > 25) $longSentences++; }
    $keywordDensity = $wordCount > 0 ? round(($keywordCount / $wordCount) * 100, 2) : 0;

    // Basic 4 checks
    $titleLengthPass   = strlen($title) >= 10;
    $keywordTitlePass  = stripos($title, $keyword) !== false;
    $contentLengthPass = $wordCount >= 300;
    $keywordUsagePass  = $keywordCount >= 3;

    // Premium extra checks
    $metaPass          = strlen($meta) >= 50 && strlen($meta) <= 160;
    $densityPass       = $keywordDensity >= 0.5 && $keywordDensity <= 3.0;
    $readabilityPass   = $longSentences <= 3;
    $titleKeywordFirst = stripos($title, $keyword) !== false && stripos($title, $keyword) < 20;

    $basicScore   = 0;
    $premiumScore = 0;
    if($titleLengthPass)   $basicScore += 15;
    if($keywordTitlePass)  $basicScore += 15;
    if($contentLengthPass) $basicScore += 20;
    if($keywordUsagePass)  $basicScore += 20;
    if($metaPass)          $premiumScore += 10;
    if($densityPass)       $premiumScore += 10;
    if($readabilityPass)   $premiumScore += 5;
    if($titleKeywordFirst) $premiumScore += 5;

    $totalScore = $basicScore + $premiumScore;
    $grade = $totalScore >= 85 ? 'A+' : ($totalScore >= 70 ? 'A' : ($totalScore >= 55 ? 'B' : ($totalScore >= 40 ? 'C' : 'D')));

    // XP for premium analysis = totalScore / 2 (capped)
    $xpEarned = min(50, intval($totalScore / 2));
    mysqli_query($conn, "UPDATE users SET xp = xp + $xpEarned WHERE id=$userId");
    $xp += $xpEarned;

    $score = compact(
        'title','keyword','content','meta',
        'wordCount','readingTime','keywordCount','keywordDensity','longSentences','sentences',
        'titleLengthPass','keywordTitlePass','contentLengthPass','keywordUsagePass',
        'metaPass','densityPass','readabilityPass','titleKeywordFirst',
        'basicScore','premiumScore','totalScore','grade','xpEarned'
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>⭐ Premium SEO — SEO Game</title>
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
        .premium-badge {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            color: #000;
            border-radius: 30px;
            padding: 4px 14px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .5px;
        }
        .lock-overlay {
            background: linear-gradient(135deg, #1e1b4b, #312e81);
            border-radius: 20px;
            padding: 60px 40px;
            text-align: center;
            color: white;
        }
        .lock-overlay .lock-icon {
            font-size: 72px;
            margin-bottom: 20px;
            display: block;
            filter: drop-shadow(0 0 20px rgba(251,191,36,.6));
        }
        .xp-bar-wrap { background: #e5e7eb; border-radius: 30px; height: 14px; overflow: hidden; }
        .xp-bar-fill { height: 100%; border-radius: 30px; background: linear-gradient(90deg, #f59e0b, #fbbf24); transition: width 1.2s ease; }
        .check-row {
            display: flex; align-items: flex-start; gap: 14px;
            padding: 14px 18px; border-radius: 12px; margin-bottom: 12px;
        }
        .check-pass { background: #dcfce7; }
        .check-fail { background: #fee2e2; }
        .check-icon { font-size: 20px; flex-shrink: 0; margin-top: 2px; }
        .check-title { font-weight: 700; margin-bottom: 2px; }
        .check-desc  { font-size: 13px; color: #64748b; }
        .premium-tag {
            display: inline-block;
            background: linear-gradient(135deg,#f59e0b,#fbbf24);
            color:#000; border-radius:20px;
            padding: 2px 10px; font-size:11px; font-weight:700;
            margin-left: 8px; vertical-align: middle;
        }
        .gauge-wrap { position: relative; width: 170px; height: 85px; overflow: hidden; margin: 0 auto 12px; }
        .gauge-bg { width:170px; height:170px; border-radius:50%; border:16px solid #e5e7eb; position:absolute; top:0;left:0; clip-path:inset(0 0 50% 0); }
        .gauge-fill { width:170px; height:170px; border-radius:50%; border:16px solid var(--primary); position:absolute; top:0;left:0; clip-path:inset(0 0 50% 0); transform-origin: 50% 50%; transition: transform 1.4s ease; }
        .grade-big { font-size: 54px; font-weight: 900; color: var(--primary); line-height: 1; }
        .stat-pill {
            display: inline-flex; flex-direction: column; align-items: center;
            background: #f8fafc; border: 2px solid #e2e8f0;
            border-radius: 16px; padding: 14px 22px; min-width: 100px;
        }
        .stat-pill-val { font-size: 26px; font-weight: 800; color: var(--primary); }
        .stat-pill-lbl { font-size: 12px; color: #94a3b8; font-weight: 600; }
        @keyframes shimmer { 0%{background-position:-400px 0} 100%{background-position:400px 0} }
        .shimmer-btn {
            background: linear-gradient(90deg,#f59e0b 25%,#fff8e1 50%,#f59e0b 75%);
            background-size: 400px 100%;
            animation: shimmer 2s infinite linear;
            border: none; color: #000; font-weight: 800;
        }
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
                    <a href="quiz.php" class="nav-item nav-link">🎮 Quiz Game</a>
                    <a href="leaderboard.php" class="nav-item nav-link">Leaderboard</a>
                    <a href="premium_seo.php" class="nav-item nav-link active">⭐ Premium</a>
                </div>
                <a href="logout.php" class="btn rounded-pill py-2 px-4 ms-3 d-none d-lg-block">Logout</a>
            </div>
        </nav>

        <!-- Hero -->
        <div class="container-xxl hero-header" style="min-height:300px; background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #6222CC 100%);">
            <div class="container px-lg-5">
                <div class="col-12 text-center py-5 mt-3">
                    <span class="premium-badge mb-3 d-inline-block">⭐ PREMIUM FEATURE</span>
                    <h1 class="text-white animated slideInDown mt-2">Advanced SEO Analyzer</h1>
                    <p class="text-white animated slideInDown">8 checks instead of 4. Meta description, keyword density, readability and more.</p>
                    <span class="badge rounded-pill px-4 py-2 mt-1" style="background:rgba(255,255,255,.15);color:white;font-size:14px;">
                        🔓 Unlocks at 200 XP &nbsp;·&nbsp; You have <strong><?php echo $xp; ?> XP</strong>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xxl py-5">
        <div class="container py-5 px-lg-5">

        <?php if(!$unlocked): ?>
        <!-- ── LOCKED STATE ── -->
        <div class="row justify-content-center">
            <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.1s">
                <div class="lock-overlay">
                    <span class="lock-icon">🔒</span>
                    <h2 class="mb-2">Premium SEO is Locked</h2>
                    <p class="mb-4" style="color:rgba(255,255,255,.7);">You need <strong>200 XP</strong> to unlock this. You currently have <strong><?php echo $xp; ?> XP</strong>.</p>

                    <!-- XP progress to 200 -->
                    <div class="mb-4 px-3">
                        <div class="d-flex justify-content-between mb-1" style="color:rgba(255,255,255,.6);font-size:13px;">
                            <span><?php echo $xp; ?> XP</span><span>200 XP needed</span>
                        </div>
                        <div class="xp-bar-wrap">
                            <div class="xp-bar-fill" style="width:<?php echo min(100, ($xp/200)*100); ?>%"></div>
                        </div>
                        <p class="mt-2" style="color:rgba(255,255,255,.5);font-size:13px;">
                            <?php echo max(0,200-$xp); ?> XP to go!
                        </p>
                    </div>

                    <h5 class="mb-3" style="color:#fbbf24;">How to earn XP fast:</h5>
                    <div class="d-flex flex-column gap-2 text-start mb-4 px-2">
                        <div class="d-flex align-items-center gap-3 p-3 rounded" style="background:rgba(255,255,255,.1);">
                            <span style="font-size:24px;">🎮</span>
                            <div>
                                <div style="color:white;font-weight:700;">Play the Quiz Game</div>
                                <div style="color:rgba(255,255,255,.6);font-size:13px;">Up to +50 XP per round — 5 questions, 10 XP each</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3 p-3 rounded" style="background:rgba(255,255,255,.1);">
                            <span style="font-size:24px;">🔍</span>
                            <div>
                                <div style="color:white;font-weight:700;">Analyze Your Content</div>
                                <div style="color:rgba(255,255,255,.6);font-size:13px;">Each analysis gives XP equal to your score (max 100)</div>
                            </div>
                        </div>
                    </div>
                    <a href="quiz.php" class="btn shimmer-btn rounded-pill py-3 px-5 me-3 mb-2">
                        🎮 Play Quiz Now
                    </a>
                    <a href="index.php#analyze" class="btn btn-outline-light rounded-pill py-3 px-5 mb-2">
                        🔍 Analyze Content
                    </a>
                </div>

                <!-- What's inside premium -->
                <div class="mt-4 bg-light rounded p-4">
                    <h5 class="mb-3 fw-bold">What you get with Premium SEO:</h5>
                    <?php
                    $premFeatures = [
                        ['⭐','Meta Description Check','Checks if your meta description is the right length (50–160 chars)'],
                        ['⭐','Keyword Density Analysis','Makes sure your keyword isn\'t used too little or too much (0.5%–3%)'],
                        ['⭐','Readability Score','Flags sentences that are too long and hard to read'],
                        ['⭐','Keyword Position in Title','Checks if your keyword appears near the start of the title'],
                        ['🎯','Grade A+ System','Scores out of 100 with letter grades A+ to D'],
                        ['💡','Detailed Recommendations','Specific tips for every check that fails'],
                    ];
                    foreach($premFeatures as $f){
                        echo "<div class='d-flex align-items-start gap-3 mb-3'>
                            <span style='font-size:20px;'>{$f[0]}</span>
                            <div><div class='fw-bold'>{$f[1]}</div><div class='text-muted' style='font-size:13px;'>{$f[2]}</div></div>
                        </div>";
                    }
                    ?>
                </div>
            </div>
        </div>

        <?php elseif($score === null): ?>
        <!-- ── UNLOCKED — SHOW FORM ── -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center wow fadeInUp" data-wow-delay="0.1s">
                <span class="premium-badge mb-3 d-inline-block">✅ UNLOCKED — <?php echo $xp; ?> XP</span>
                <p class="section-title text-secondary justify-content-center"><span></span>Premium Analysis<span></span></p>
                <h2 class="mb-2">Run Your Advanced SEO Check</h2>
                <p class="text-muted">This checks 8 things instead of 4. Fill in all fields for the best results.</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- What's extra -->
                <div class="row g-3 mb-4">
                    <?php
                    $extras = [
                        ['fa-file-alt','Meta Description','A summary Google shows in search results. 50–160 chars.'],
                        ['fa-percent','Keyword Density','Your keyword should be 0.5%–3% of your total word count.'],
                        ['fa-align-left','Readability','Sentences over 25 words are too long and hurt SEO.'],
                        ['fa-bullseye','Keyword Position','Having your keyword near the start of the title is better.'],
                    ];
                    foreach($extras as $e){
                        echo "<div class='col-md-6 wow fadeInUp'>
                            <div class='d-flex gap-3 p-3 bg-light rounded h-100'>
                                <i class='fa {$e[0]} text-primary mt-1'></i>
                                <div>
                                    <div class='fw-bold' style='font-size:14px;'>{$e[1]} <span class='premium-tag'>NEW</span></div>
                                    <div class='text-muted' style='font-size:13px;'>{$e[2]}</div>
                                </div>
                            </div>
                        </div>";
                    }
                    ?>
                </div>

                <div class="bg-light rounded p-5 wow fadeInUp" data-wow-delay="0.2s">
                    <form method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Page Title</label>
                            <input type="text" name="title" class="form-control form-control-lg border-0 rounded-pill px-4" placeholder="Enter your page title..." required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Focus Keyword</label>
                            <input type="text" name="keyword" class="form-control form-control-lg border-0 rounded-pill px-4" placeholder="Enter your focus keyword..." required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                Meta Description <span class="premium-tag">PREMIUM</span>
                            </label>
                            <textarea name="meta" rows="3" class="form-control border-0 rounded-4 px-4 py-3" placeholder="Write a short description of your page (50–160 characters)..." maxlength="200"></textarea>
                            <small class="text-muted ms-2">Characters: <span id="metaCount">0</span>/160</small>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Your Content</label>
                            <textarea name="content" rows="10" class="form-control border-0 rounded-4 px-4 py-3" placeholder="Paste your content here..." required></textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit" name="analyze_premium" class="btn shimmer-btn rounded-pill py-3 px-5" style="font-size:17px;">
                                ⭐ Run Premium Analysis
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php else: ?>
        <!-- ── PREMIUM RESULTS ── -->
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <!-- Score Header -->
                <div class="text-center bg-light rounded p-5 mb-4 wow fadeInUp">
                    <span class="premium-badge mb-3 d-inline-block">⭐ PREMIUM ANALYSIS</span>
                    <div class="grade-big mb-1"><?php echo $score['grade']; ?></div>
                    <h2 class="mb-3">Total Score: <?php echo $score['totalScore']; ?>/100</h2>

                    <div class="d-flex flex-wrap justify-content-center gap-3 mb-4">
                        <div class="stat-pill">
                            <span class="stat-pill-val"><?php echo $score['wordCount']; ?></span>
                            <span class="stat-pill-lbl">WORDS</span>
                        </div>
                        <div class="stat-pill">
                            <span class="stat-pill-val"><?php echo $score['keywordCount']; ?>x</span>
                            <span class="stat-pill-lbl">KEYWORD USED</span>
                        </div>
                        <div class="stat-pill">
                            <span class="stat-pill-val"><?php echo $score['keywordDensity']; ?>%</span>
                            <span class="stat-pill-lbl">DENSITY</span>
                        </div>
                        <div class="stat-pill">
                            <span class="stat-pill-val"><?php echo $score['readingTime']; ?>m</span>
                            <span class="stat-pill-lbl">READ TIME</span>
                        </div>
                        <div class="stat-pill">
                            <span class="stat-pill-val"><?php echo $score['longSentences']; ?></span>
                            <span class="stat-pill-lbl">LONG SENTENCES</span>
                        </div>
                    </div>

                    <div class="d-inline-block px-4 py-2 rounded-pill fw-bold" style="background:var(--secondary);color:#000;font-size:18px;">
                        +<?php echo $score['xpEarned']; ?> XP earned! ⚡
                    </div>
                    <p class="mt-2 text-muted small">New total: <strong><?php echo $xp; ?> XP</strong></p>
                </div>

                <!-- Score Breakdown -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="bg-light rounded p-4 h-100">
                            <h5 class="fw-bold mb-3"><i class="fa fa-list-check text-primary me-2"></i>Basic Checks <small class="text-muted">(up to 70 pts)</small></h5>
                            <?php
                            $basicChecks = [
                                [$score['titleLengthPass'],  'Title Length',        'Title is 10+ characters long', '+15 pts'],
                                [$score['keywordTitlePass'], 'Keyword in Title',    'Keyword "'.$score['keyword'].'" found in title', '+15 pts'],
                                [$score['contentLengthPass'],'Content Length',      'Content is 300+ words ('.$score['wordCount'].' words)', '+20 pts'],
                                [$score['keywordUsagePass'], 'Keyword Usage',       'Keyword used '.$score['keywordCount'].'x (need 3+)', '+20 pts'],
                            ];
                            foreach($basicChecks as $c){
                                $cls = $c[0] ? 'check-pass' : 'check-fail';
                                $ico = $c[0] ? '<i class="fa fa-check-circle text-success check-icon"></i>' : '<i class="fa fa-times-circle text-danger check-icon"></i>';
                                echo "<div class='check-row $cls'>$ico<div><div class='check-title'>{$c[1]}</div><div class='check-desc'>{$c[2]}</div></div><div class='ms-auto fw-bold text-primary small'>{$c[3]}</div></div>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.2s">
                        <div class="bg-light rounded p-4 h-100">
                            <h5 class="fw-bold mb-3"><i class="fa fa-star text-warning me-2"></i>Premium Checks <span class="premium-tag">NEW</span> <small class="text-muted">(up to 30 pts)</small></h5>
                            <?php
                            $premChecks = [
                                [$score['metaPass'],         'Meta Description',    'Length: '.strlen($score['meta']).' chars (need 50–160)', '+10 pts'],
                                [$score['densityPass'],      'Keyword Density',     'Density: '.$score['keywordDensity'].'% (ideal: 0.5–3%)', '+10 pts'],
                                [$score['readabilityPass'],  'Readability',         $score['longSentences'].' long sentences (max 3 allowed)', '+5 pts'],
                                [$score['titleKeywordFirst'],'Keyword at Start',    'Keyword near the beginning of title', '+5 pts'],
                            ];
                            foreach($premChecks as $c){
                                $cls = $c[0] ? 'check-pass' : 'check-fail';
                                $ico = $c[0] ? '<i class="fa fa-check-circle text-success check-icon"></i>' : '<i class="fa fa-times-circle text-danger check-icon"></i>';
                                echo "<div class='check-row $cls'>$ico<div><div class='check-title'>{$c[1]} <span class='premium-tag'>⭐</span></div><div class='check-desc'>{$c[2]}</div></div><div class='ms-auto fw-bold text-warning small'>{$c[3]}</div></div>";
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <!-- Recommendations -->
                <?php
                $recs = [];
                if(!$score['titleLengthPass'])   $recs[] = ['Make your title longer.', 'It needs to be at least 10 characters. Right now it is too short.'];
                if(!$score['keywordTitlePass'])   $recs[] = ['Add your keyword to the title.', 'The keyword "'.$score['keyword'].'" was not found in your title.'];
                if(!$score['contentLengthPass'])  $recs[] = ['Write more content.', 'You have '.$score['wordCount'].' words. You need at least 300.'];
                if(!$score['keywordUsagePass'])   $recs[] = ['Use your keyword more.', 'It only appeared '.$score['keywordCount'].' times. Use it at least 3 times.'];
                if(!$score['metaPass'])           $recs[] = ['Fix your meta description.', 'It should be between 50 and 160 characters. You have '.strlen($score['meta']).' chars.'];
                if(!$score['densityPass'])        $recs[] = ['Adjust keyword density.', 'Your density is '.$score['keywordDensity'].'%. The ideal range is 0.5% to 3%.'];
                if(!$score['readabilityPass'])    $recs[] = ['Shorten some sentences.', 'You have '.$score['longSentences'].' sentences over 25 words. Break them up.'];
                if(!$score['titleKeywordFirst'])  $recs[] = ['Move keyword closer to start.', 'Try to put "'.$score['keyword'].'" within the first 20 characters of your title.'];
                ?>
                <?php if(!empty($recs)): ?>
                <div class="bg-light rounded p-4 mb-4 wow fadeInUp" data-wow-delay="0.3s">
                    <h5 class="fw-bold mb-3"><i class="fa fa-lightbulb text-warning me-2"></i>How to improve your score</h5>
                    <?php foreach($recs as $i => $r): ?>
                    <div class="d-flex gap-3 mb-3 p-3 rounded" style="background:white;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:32px;height:32px;background:var(--primary);color:white;font-weight:800;font-size:14px;"><?php echo $i+1; ?></div>
                        <div><div class="fw-bold"><?php echo $r[0]; ?></div><div class="text-muted" style="font-size:13px;"><?php echo $r[1]; ?></div></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="text-center bg-light rounded p-4 mb-4 wow fadeInUp">
                    <div style="font-size:50px;">🏆</div>
                    <h4 class="mt-2 text-success">All checks passed!</h4>
                    <p class="text-muted">Your content passed every single check including all the premium ones. That is a really strong result.</p>
                </div>
                <?php endif; ?>

                <!-- Actions -->
                <div class="text-center wow fadeInUp" data-wow-delay="0.4s">
                    <a href="premium_seo.php" class="btn shimmer-btn rounded-pill py-3 px-5 me-3 mb-3">
                        ⭐ Analyze Again
                    </a>
                    <a href="dashboard.php" class="btn btn-primary py-3 px-5 rounded-pill me-3 mb-3">
                        <i class="fa fa-chart-bar me-2"></i>Dashboard
                    </a>
                    <a href="leaderboard.php" class="btn btn-secondary py-3 px-5 rounded-pill mb-3">
                        <i class="fa fa-trophy me-2"></i>Leaderboard
                    </a>
                </div>

            </div>
        </div>
        <?php endif; ?>
        </div>
    </div>

<?php include("footer.php"); ?>

<script>
// Meta character counter
const metaField = document.querySelector('textarea[name="meta"]');
const metaCount = document.getElementById('metaCount');
if(metaField && metaCount){
    metaField.addEventListener('input', () => {
        const len = metaField.value.length;
        metaCount.textContent = len;
        metaCount.style.color = len < 50 ? '#ef4444' : (len <= 160 ? '#16a34a' : '#ef4444');
    });
}
</script>
