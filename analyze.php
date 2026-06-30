<?php
session_start();
include("config.php");
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }

$title   = trim($_POST['title']   ?? '');
$keyword = trim($_POST['keyword'] ?? '');
$content = trim($_POST['content'] ?? '');

$score = 0;
$wordCount    = str_word_count($content);
$readingTime  = max(1, ceil($wordCount / 200));
$keywordCount = substr_count(strtolower($content), strtolower($keyword));

$titleLengthPass  = strlen($title) >= 10;
$keywordTitlePass = strpos(strtolower($title), strtolower($keyword)) !== false;
$contentLengthPass = $wordCount >= 300;
$keywordUsagePass  = $keywordCount >= 3;

if($titleLengthPass)   $score += 20;
if($keywordTitlePass)  $score += 20;
if($contentLengthPass) $score += 30;
if($keywordUsagePass)  $score += 30;

if($score >= 80)      { $grade = "A"; $gradeColor = "#16a34a"; $gradeBg = "#dcfce7"; }
elseif($score >= 60)  { $grade = "B"; $gradeColor = "#d97706"; $gradeBg = "#fef3c7"; }
elseif($score >= 40)  { $grade = "C"; $gradeColor = "#dc2626"; $gradeBg = "#fee2e2"; }
else                  { $grade = "D"; $gradeColor = "#991b1b"; $gradeBg = "#fecaca"; }

$badges = [];
if($keywordCount >= 3) $badges[] = ["icon" => "🎯", "name" => "Keyword Hunter",   "desc" => "Used the keyword 3+ times"];
if($wordCount >= 300)  $badges[] = ["icon" => "📚", "name" => "Content Creator",  "desc" => "Wrote 300+ words"];
if($score >= 80)       $badges[] = ["icon" => "🚀", "name" => "Ranking Hero",     "desc" => "Scored 80+ on SEO"];

$userId = $_SESSION['user_id'];
mysqli_query($conn, "UPDATE users SET xp = xp + $score WHERE id = $userId");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>SEO Results — SEO Game</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500&family=Jost:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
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
                    <a href="leaderboard.php" class="nav-item nav-link">Leaderboard</a>
                    <a href="quiz.php" class="nav-item nav-link">🎮 Quiz</a>
                    <a href="premium_seo.php" class="nav-item nav-link">⭐ Premium</a>
                    <a href="about.php" class="nav-item nav-link">About</a>
                </div>
                <a href="logout.php" class="btn rounded-pill py-2 px-4 ms-3 d-none d-lg-block">Logout</a>
            </div>
        </nav>

        <div class="container-xxl bg-primary hero-header" style="min-height:260px;">
            <div class="container px-lg-5">
                <div class="col-12 text-center py-5 mt-3">
                    <h1 class="text-white animated slideInDown">Your SEO Results</h1>
                    <p class="text-white animated slideInDown">Here is what the tool found</p>
                </div>
            </div>
        </div>
    </div>


    <!-- Results -->
    <div class="container-xxl py-5">
        <div class="container py-5 px-lg-5">
            <div class="row justify-content-center">
                <div class="col-lg-9">

                    <!-- Score Hero Card -->
                    <div class="text-center bg-light rounded p-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary mb-4" style="width:130px;height:130px;">
                            <span id="scoreNumber" class="text-white fw-bold" style="font-size:48px;">0</span>
                        </div>
                        <h2>SEO Score: <span id="scoreFinal"><?php echo $score; ?></span>/100</h2>
                        <div class="progress mt-3 mb-3" style="height:16px;border-radius:30px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width:<?php echo $score; ?>%;border-radius:30px;transition:1.5s;"></div>
                        </div>
                        <span class="badge rounded-pill px-4 py-2 fw-bold fs-5" style="background:<?php echo $gradeBg; ?>;color:<?php echo $gradeColor; ?>;border:2px solid <?php echo $gradeColor; ?>;">
                            Grade <?php echo $grade; ?>
                        </span>
                        <p class="mt-3 text-muted">⭐ You earned <strong><?php echo $score; ?> XP</strong> for this analysis!</p>
                    </div>

                    <!-- Stats Grid -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-4 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="feature-item bg-light rounded text-center p-4">
                                <i class="fa fa-file-word fa-3x text-primary mb-3"></i>
                                <h3 class="text-primary"><?php echo $wordCount; ?></h3>
                                <p class="mb-0 fw-bold">Words Written</p>
                                <small class="text-muted"><?php echo $readingTime; ?> min read</small>
                            </div>
                        </div>
                        <div class="col-md-4 wow fadeInUp" data-wow-delay="0.2s">
                            <div class="feature-item bg-light rounded text-center p-4">
                                <i class="fa fa-key fa-3x text-primary mb-3"></i>
                                <h3 class="text-primary"><?php echo $keywordCount; ?></h3>
                                <p class="mb-0 fw-bold">Keyword Uses</p>
                                <small class="text-muted">"<?php echo htmlspecialchars($keyword); ?>"</small>
                            </div>
                        </div>
                        <div class="col-md-4 wow fadeInUp" data-wow-delay="0.3s">
                            <div class="feature-item bg-light rounded text-center p-4">
                                <i class="fa fa-clock fa-3x text-primary mb-3"></i>
                                <h3 class="text-primary"><?php echo $readingTime; ?></h3>
                                <p class="mb-0 fw-bold">Minutes to Read</p>
                                <small class="text-muted">Estimated reading time</small>
                            </div>
                        </div>
                    </div>

                    <!-- SEO Checklist -->
                    <div class="row g-4 mb-4">
                        <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="bg-light rounded p-4 h-100">
                                <h5 class="mb-4"><i class="fa fa-list-alt text-primary me-2"></i>SEO Checklist</h5>
                                <div class="d-flex align-items-center mb-3 p-3 rounded" style="background:<?php echo $titleLengthPass ? '#dcfce7' : '#fee2e2'; ?>">
                                    <i class="fa <?php echo $titleLengthPass ? 'fa-check-circle text-success' : 'fa-times-circle text-danger'; ?> fa-lg me-3"></i>
                                    <div>
                                        <div class="fw-bold">Title Length</div>
                                        <small class="text-muted">Title should be 10+ characters</small>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center mb-3 p-3 rounded" style="background:<?php echo $keywordTitlePass ? '#dcfce7' : '#fee2e2'; ?>">
                                    <i class="fa <?php echo $keywordTitlePass ? 'fa-check-circle text-success' : 'fa-times-circle text-danger'; ?> fa-lg me-3"></i>
                                    <div>
                                        <div class="fw-bold">Keyword in Title</div>
                                        <small class="text-muted">Focus keyword must appear in title</small>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center mb-3 p-3 rounded" style="background:<?php echo $contentLengthPass ? '#dcfce7' : '#fee2e2'; ?>">
                                    <i class="fa <?php echo $contentLengthPass ? 'fa-check-circle text-success' : 'fa-times-circle text-danger'; ?> fa-lg me-3"></i>
                                    <div>
                                        <div class="fw-bold">Content Length</div>
                                        <small class="text-muted">Content should be 300+ words</small>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center p-3 rounded" style="background:<?php echo $keywordUsagePass ? '#dcfce7' : '#fee2e2'; ?>">
                                    <i class="fa <?php echo $keywordUsagePass ? 'fa-check-circle text-success' : 'fa-times-circle text-danger'; ?> fa-lg me-3"></i>
                                    <div>
                                        <div class="fw-bold">Keyword Usage</div>
                                        <small class="text-muted">Keyword used 3+ times in content</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Recommendations -->
                        <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.2s">
                            <div class="bg-light rounded p-4 h-100">
                                <h5 class="mb-4"><i class="fa fa-lightbulb text-primary me-2"></i>Recommendations</h5>
                                <?php
                                $hasRecs = false;
                                if(!$titleLengthPass){ echo '<div class="d-flex mb-3"><i class="fa fa-arrow-right text-secondary me-3 mt-1"></i><p class="mb-0">Your title is too short. Try to make it longer than 10 characters.</p></div>'; $hasRecs = true; }
                                if(!$keywordTitlePass){ echo '<div class="d-flex mb-3"><i class="fa fa-arrow-right text-secondary me-3 mt-1"></i><p class="mb-0">Include your focus keyword <strong>"' . htmlspecialchars($keyword) . '"</strong> in the title.</p></div>'; $hasRecs = true; }
                                if(!$contentLengthPass){ echo '<div class="d-flex mb-3"><i class="fa fa-arrow-right text-secondary me-3 mt-1"></i><p class="mb-0">Your content is too short. It needs to be at least 300 words (currently ' . $wordCount . ').</p></div>'; $hasRecs = true; }
                                if(!$keywordUsagePass){ echo '<div class="d-flex mb-3"><i class="fa fa-arrow-right text-secondary me-3 mt-1"></i><p class="mb-0">Your keyword needs to appear at least 3 times in the content.</p></div>'; $hasRecs = true; }
                                if($score >= 80){ echo '<div class="text-center py-4"><div style="font-size:3rem;">🎉</div><h5 class="text-success mt-2">Good job! Your content looks good.</h5><p class="text-muted">All 4 checks passed. That is the best score you can get.</p></div>'; }
                                ?>
                            </div>
                        </div>
                    </div>

                    <!-- Badges -->
                    <?php if(!empty($badges)): ?>
                    <div class="bg-light rounded p-4 mb-4 wow fadeInUp" data-wow-delay="0.3s">
                        <h5 class="mb-4"><i class="fa fa-award text-primary me-2"></i>Badges You Got</h5>
                        <div class="row g-3">
                            <?php foreach($badges as $badge): ?>
                            <div class="col-md-4 text-center">
                                <div class="p-3 rounded" style="background:#f0e8ff;">
                                    <div style="font-size:2.5rem;"><?php echo $badge['icon']; ?></div>
                                    <div class="fw-bold mt-2"><?php echo $badge['name']; ?></div>
                                    <small class="text-muted"><?php echo $badge['desc']; ?></small>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Action Buttons -->
                    <div class="text-center wow fadeInUp" data-wow-delay="0.4s">
                        <a href="index.php#analyze" class="btn btn-primary py-3 px-5 rounded-pill me-3 mb-3">
                            <i class="fa fa-redo me-2"></i>Analyze Another
                        </a>
                        <a href="dashboard.php" class="btn btn-secondary py-3 px-5 rounded-pill me-3 mb-3">
                            <i class="fa fa-chart-bar me-2"></i>My Dashboard
                        </a>
                        <a href="leaderboard.php" class="btn btn-outline-primary py-3 px-5 rounded-pill mb-3">
                            <i class="fa fa-trophy me-2"></i>Leaderboard
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

<?php
// Footer with JS for counter animation
?>
        <!-- Footer Start -->
        <div class="container-fluid bg-primary text-light footer wow fadeIn" data-wow-delay="0.1s">
            <div class="container py-5 px-lg-5">
                <div class="row g-5">
                    <div class="col-md-6 col-lg-4">
                        <p class="section-title text-white h5 mb-4">SEO Game<span></span></p>
                        <p>Smart Content Optimizer — your free, gamified SEO analysis platform.</p>
                        <p><i class="fa fa-map-marker-alt me-3"></i>Karachi, Pakistan</p>
                        <p><i class="fa fa-envelope me-3"></i>support@seogame.com</p>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <p class="section-title text-white h5 mb-4">Quick Links<span></span></p>
                        <a class="btn btn-link" href="index.php">Home</a>
                        <a class="btn btn-link" href="about.php">About Us</a>
                        <a class="btn btn-link" href="leaderboard.php">Leaderboard</a>
                        <a class="btn btn-link" href="dashboard.php">Dashboard</a>
                    </div>
                    <div class="col-md-6 col-lg-4" id="contact">
                        <p class="section-title text-white h5 mb-4">Contact Us<span></span></p>
                        <p>Have questions or feedback? Reach out to us anytime.</p>
                        <p><i class="fa fa-phone-alt me-3"></i>+92 300 1234567</p>
                    </div>
                </div>
            </div>
            <div class="container px-lg-5">
                <div class="copyright">
                    <div class="row">
                        <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                            &copy; 2026 <a class="border-bottom" href="index.php">SEO Game</a>. All Rights Reserved.
                        </div>
                        <div class="col-md-6 text-center text-md-end">
                            <div class="footer-menu">
                                <a href="index.php">Home</a>
                                <a href="about.php">About</a>
                                <a href="leaderboard.php">Leaderboard</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a href="#" class="btn btn-lg btn-secondary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="js/main.js"></script>
    <script>
        let target = <?php echo $score; ?>;
        let current = 0;
        let counter = setInterval(() => {
            current++;
            document.getElementById('scoreNumber').innerText = current;
            if(current >= target) clearInterval(counter);
        }, 20);
    </script>
</body>
</html>
