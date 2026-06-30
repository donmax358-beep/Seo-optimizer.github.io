<?php include("navbar.php"); ?>
<?php
include("config.php");
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
$userId = $_SESSION['user_id'];
$user   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$userId'"));
$xp     = (int)$user['xp'];
$level  = floor($xp / 100) + 1;
$xpInLevel  = $xp % 100;
$rank   = $xp < 100 ? 'SEO Rookie' : ($xp < 300 ? 'SEO Apprentice' : ($xp < 600 ? 'SEO Warrior' : ($xp < 1000 ? 'SEO Master' : 'SEO Legend')));
$rankIcon = $xp < 100 ? '⭐' : ($xp < 300 ? '🎓' : ($xp < 600 ? '🛡️' : ($xp < 1000 ? '👑' : '⚡')));

// Badges
$badges = [];
if($xp >= 30)  $badges[] = ['🎯','Keyword Hunter',  'Earned by doing your first analyses'];
if($xp >= 100) $badges[] = ['📚','Content Creator', 'Reached 100 XP'];
if($xp >= 300) $badges[] = ['🚀','Ranking Hero',    'Reached 300 XP'];
if($xp >= 200) $premiumUnlocked = true; else $premiumUnlocked = false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dashboard — SEO Game</title>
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
        .badge-card {
            border-radius: 16px; padding: 20px; text-align: center;
            background: white; border: 2px solid #e2e8f0;
            transition: transform .2s, box-shadow .2s;
        }
        .badge-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.1); }
        .badge-card .badge-icon { font-size: 40px; margin-bottom: 8px; }
        .badge-locked { opacity: .4; filter: grayscale(1); }
        .action-card {
            border-radius: 16px; padding: 28px 22px; text-align: center;
            background: white; border: 2px solid #e2e8f0;
            transition: all .25s; text-decoration: none; display: block; color: inherit;
        }
        .action-card:hover { border-color: var(--primary); transform: translateY(-4px); box-shadow: 0 8px 24px rgba(98,34,204,.15); color: inherit; }
        .action-card.premium-card { border-color: #f59e0b; background: linear-gradient(135deg,#fffbeb,#fef3c7); }
        .action-card.premium-card:hover { border-color: #d97706; box-shadow: 0 8px 24px rgba(245,158,11,.25); }
        .action-icon { font-size: 36px; margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="container-xxl bg-white p-0">

    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" style="width:3rem;height:3rem;" role="status"><span class="sr-only">Loading...</span></div>
    </div>

    <div class="container-xxl position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
            <a href="index.php" class="navbar-brand p-0"><h1 class="m-0">SEO Game</h1></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav mx-auto py-0">
                    <a href="index.php" class="nav-item nav-link">Home</a>
                    <a href="dashboard.php" class="nav-item nav-link active">Dashboard</a>
                    <a href="quiz.php" class="nav-item nav-link">🎮 Quiz</a>
                    <a href="leaderboard.php" class="nav-item nav-link">Leaderboard</a>
                    <a href="premium_seo.php" class="nav-item nav-link">⭐ Premium</a>
                </div>
                <a href="logout.php" class="btn rounded-pill py-2 px-4 ms-3 d-none d-lg-block">Logout</a>
            </div>
        </nav>

        <div class="container-xxl bg-primary hero-header" style="min-height:300px;">
            <div class="container px-lg-5">
                <div class="col-12 text-center py-5 mt-4">
                    <h1 class="text-white animated slideInDown">
                        <?php echo $rankIcon; ?> Hey <?php echo htmlspecialchars($user['username']); ?>!
                    </h1>
                    <p class="text-white animated slideInDown mb-3">
                        Rank: <strong><?php echo $rank; ?></strong> &nbsp;·&nbsp; Level <?php echo $level; ?> &nbsp;·&nbsp; <?php echo $xp; ?> XP
                    </p>
                    <?php if($premiumUnlocked): ?>
                    <span class="badge rounded-pill px-4 py-2" style="background:#f59e0b;color:#000;font-size:14px;font-weight:700;">⭐ Premium SEO Unlocked!</span>
                    <?php else: ?>
                    <span class="badge rounded-pill px-4 py-2" style="background:rgba(255,255,255,.2);color:white;font-size:13px;">🔒 <?php echo 200-$xp; ?> more XP to unlock Premium SEO</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xxl py-5">
        <div class="container py-5 px-lg-5">

            <!-- XP Progress Bar -->
            <div class="row justify-content-center mb-5 wow fadeInUp" data-wow-delay="0.1s">
                <div class="col-lg-9">
                    <div class="bg-light rounded p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0 text-primary fw-bold">Level <?php echo $level; ?> Progress</h6>
                            <small class="text-muted"><?php echo $xpInLevel; ?>/100 XP to Level <?php echo $level+1; ?></small>
                        </div>
                        <div class="progress" style="height:18px;border-radius:30px;">
                            <div class="progress-bar bg-primary" role="progressbar"
                                style="width:<?php echo $xpInLevel; ?>%;border-radius:30px;transition:1.2s;font-size:11px;font-weight:700;"
                                ><?php echo $xpInLevel; ?>%</div>
                        </div>

                        <!-- Also show progress to premium unlock -->
                        <?php if(!$premiumUnlocked): ?>
                        <div class="mt-3 pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0 fw-bold" style="color:#f59e0b;">⭐ Premium SEO Unlock</h6>
                                <small class="text-muted"><?php echo $xp; ?>/200 XP</small>
                            </div>
                            <div class="progress" style="height:12px;border-radius:30px;">
                                <div class="progress-bar" role="progressbar"
                                    style="width:<?php echo min(100,($xp/200)*100); ?>%;border-radius:30px;background:#f59e0b;transition:1.2s;"></div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Stat Cards -->
            <div class="row g-4 mb-5">
                <div class="col-md-3 col-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="feature-item bg-light rounded text-center p-4">
                        <i class="fa fa-bolt fa-3x text-primary mb-3"></i>
                        <h3 class="text-primary"><?php echo $xp; ?></h3>
                        <p class="mb-0 fw-bold">Total XP</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="feature-item bg-light rounded text-center p-4">
                        <i class="fa fa-layer-group fa-3x text-primary mb-3"></i>
                        <h3 class="text-primary"><?php echo $level; ?></h3>
                        <p class="mb-0 fw-bold">Current Level</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="feature-item bg-light rounded text-center p-4">
                        <i class="fa fa-trophy fa-3x text-secondary mb-3"></i>
                        <div style="font-size:28px;"><?php echo $rankIcon; ?></div>
                        <p class="mb-1 fw-bold"><?php echo $rank; ?></p>
                    </div>
                </div>
                <div class="col-md-3 col-6 wow fadeInUp" data-wow-delay="0.4s">
                    <div class="feature-item bg-light rounded text-center p-4">
                        <i class="fa fa-medal fa-3x text-primary mb-3"></i>
                        <h3 class="text-primary"><?php echo count($badges); ?></h3>
                        <p class="mb-0 fw-bold">Badges Earned</p>
                    </div>
                </div>
            </div>

            <!-- Badges Section -->
            <div class="row justify-content-center mb-5 wow fadeInUp" data-wow-delay="0.2s">
                <div class="col-lg-9">
                    <h4 class="fw-bold mb-3">Your Badges</h4>
                    <div class="row g-3">
                        <?php
                        $allBadges = [
                            ['🎯','Keyword Hunter',  'Do your first few analyses',         $xp >= 30],
                            ['📚','Content Creator', 'Reach 100 XP',                       $xp >= 100],
                            ['🚀','Ranking Hero',    'Reach 300 XP',                       $xp >= 300],
                            ['⭐','Premium Player',  'Unlock Premium SEO at 200 XP',       $xp >= 200],
                            ['🧠','Quiz Master',     'Earn XP from the Quiz Game',         $xp >= 50],
                            ['👑','SEO Legend',      'Reach 1000 XP — the highest rank',   $xp >= 1000],
                        ];
                        foreach($allBadges as $b){
                            $locked = !$b[3];
                            echo "<div class='col-6 col-md-4'>
                                <div class='badge-card ".($locked ? 'badge-locked' : '')."'>
                                    <div class='badge-icon'>{$b[0]}</div>
                                    <div class='fw-bold' style='font-size:14px;'>{$b[1]}</div>
                                    <div class='text-muted' style='font-size:12px;'>{$b[2]}</div>
                                    ".(!$locked ? "<div class='mt-2'><span class='badge rounded-pill bg-success px-3'>Earned ✓</span></div>" : "<div class='mt-2'><span class='badge rounded-pill bg-secondary px-3'>Locked</span></div>")."
                                </div>
                            </div>";
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Action Cards -->
            <div class="row justify-content-center wow fadeInUp" data-wow-delay="0.3s">
                <div class="col-lg-9">
                    <h4 class="fw-bold mb-3">What do you want to do?</h4>
                    <div class="row g-3">
                        <div class="col-md-4 col-6">
                            <a href="index.php#analyze" class="action-card">
                                <div class="action-icon">🔍</div>
                                <div class="fw-bold">Analyze Content</div>
                                <small class="text-muted">Get your SEO score</small>
                            </a>
                        </div>
                        <div class="col-md-4 col-6">
                            <a href="quiz.php" class="action-card">
                                <div class="action-icon">🎮</div>
                                <div class="fw-bold">Play Quiz</div>
                                <small class="text-muted">Earn up to +50 XP</small>
                            </a>
                        </div>
                        <div class="col-md-4 col-6">
                            <a href="premium_seo.php" class="action-card <?php echo $premiumUnlocked ? 'premium-card' : ''; ?>">
                                <div class="action-icon">⭐</div>
                                <div class="fw-bold">Premium SEO</div>
                                <small class="text-muted"><?php echo $premiumUnlocked ? 'Unlocked! 8 checks' : 'Need 200 XP'; ?></small>
                            </a>
                        </div>
                        <div class="col-md-4 col-6">
                            <a href="leaderboard.php" class="action-card">
                                <div class="action-icon">🏆</div>
                                <div class="fw-bold">Leaderboard</div>
                                <small class="text-muted">See top players</small>
                            </a>
                        </div>
                        <div class="col-md-4 col-6">
                            <a href="about.php" class="action-card">
                                <div class="action-icon">📖</div>
                                <div class="fw-bold">About</div>
                                <small class="text-muted">About this project</small>
                            </a>
                        </div>
                        <div class="col-md-4 col-6">
                            <a href="logout.php" class="action-card">
                                <div class="action-icon">🚪</div>
                                <div class="fw-bold">Logout</div>
                                <small class="text-muted">See you next time</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Rank Roadmap -->
    <div class="container-xxl bg-primary fact py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5 px-lg-5">
            <h4 class="text-white text-center mb-5">Your Progress So Far</h4>
            <div class="row g-4">
                <?php
                $ranks = [
                    ['⭐','Rookie','0'],
                    ['🎓','Apprentice','100'],
                    ['🛡️','Warrior','300'],
                    ['👑','Master','600'],
                    ['⚡','Legend','1000'],
                ];
                $thresholds = [0,100,300,600,1000];
                foreach($ranks as $i => $r){
                    $active = $xp >= $thresholds[$i];
                    echo "<div class='col text-center wow fadeIn' data-wow-delay='".($i*0.15)."s'>
                        <div style='font-size:32px;filter:".($active?'none':'grayscale(1) opacity(.4)')."'>{$r[0]}</div>
                        <p class='text-white mb-0 small mt-1'>{$r[1]}<br><small>{$r[2]} XP</small></p>
                        ".($active ? "<span class='badge bg-secondary mt-1'>✓</span>" : "")."
                    </div>";
                }
                ?>
            </div>
        </div>
    </div>

<?php include("footer.php"); ?>
