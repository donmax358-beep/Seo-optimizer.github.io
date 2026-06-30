<?php include("navbar.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>SEO Game - Content Analyzer</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500&family=Jost:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<div class="container-xxl bg-white p-0">

    <!-- Spinner -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" style="width:3rem;height:3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>

    <!-- Navbar & Hero -->
    <div class="container-xxl position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
            <a href="index.php" class="navbar-brand p-0">
                <h1 class="m-0">SEO Game</h1>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav mx-auto py-0">
                    <a href="index.php" class="nav-item nav-link active">Home</a>
                    <a href="about.php" class="nav-item nav-link">About</a>
                    <a href="leaderboard.php" class="nav-item nav-link">Leaderboard</a>
                    <a href="quiz.php" class="nav-item nav-link">🎮 Quiz</a>
                    <a href="premium_seo.php" class="nav-item nav-link">⭐ Premium</a>
                    <a href="#contact" class="nav-item nav-link">Contact</a>
                </div>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn rounded-pill py-2 px-4 ms-3 d-none d-lg-block">Dashboard</a>
                <?php else: ?>
                    <a href="login.php" class="btn rounded-pill py-2 px-4 ms-3 d-none d-lg-block">Get Started</a>
                <?php endif; ?>
            </div>
        </nav>

        <div class="container-xxl bg-primary hero-header">
            <div class="container px-lg-5">
                <div class="row g-5 align-items-end">
                    <div class="col-lg-6 text-center text-lg-start">
                        <h1 class="text-white mb-4 animated slideInDown">Check Your SEO Score and Improve Your Content</h1>
                        <p class="text-white pb-3 animated slideInDown">I made this tool to check how good your content is for SEO. Paste your content, get a score, earn XP and see where you rank.</p>
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <a href="index.php#analyze" class="btn btn-secondary py-sm-3 px-sm-5 rounded-pill me-3 animated slideInLeft">Analyze Now</a>
                            <a href="dashboard.php" class="btn btn-light py-sm-3 px-sm-5 rounded-pill animated slideInRight">My Dashboard</a>
                        <?php else: ?>
                            <a href="register.php" class="btn btn-secondary py-sm-3 px-sm-5 rounded-pill me-3 animated slideInLeft">Sign Up Free</a>
                            <a href="login.php" class="btn btn-light py-sm-3 px-sm-5 rounded-pill animated slideInRight">Login</a>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-6 text-center">
                        <img class="img-fluid animated zoomIn" src="img/hero.png" alt="SEO Optimization">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->


    <!-- Feature Start -->
    <div class="container-xxl py-5">
        <div class="container py-5 px-lg-5">
            <div class="row g-4">
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="feature-item bg-light rounded text-center p-4">
                        <i class="fa fa-3x fa-search text-primary mb-4"></i>
                        <h5 class="mb-3">SEO Analysis</h5>
                        <p class="m-0">You paste your content and the tool checks things like keyword usage, title length, and word count, then gives you a score out of 100.</p>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="feature-item bg-light rounded text-center p-4">
                        <i class="fa fa-3x fa-trophy text-primary mb-4"></i>
                        <h5 class="mb-3">Earn XP & Badges</h5>
                        <p class="m-0">Each time you analyze content you get XP. Collect enough and you unlock badges like Keyword Hunter and Ranking Hero.</p>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="feature-item bg-light rounded text-center p-4">
                        <i class="fa fa-3x fa-chart-line text-primary mb-4"></i>
                        <h5 class="mb-3">Climb the Leaderboard</h5>
                        <p class="m-0">See how you compare with other users. Start as an SEO Rookie and work your way up to SEO Legend.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Feature End -->


    <!-- SEO Analyzer Form -->
    <div class="container-xxl py-5" id="analyze">
        <div class="container py-5 px-lg-5">
            <div class="wow fadeInUp text-center mb-5" data-wow-delay="0.1s">
                <p class="section-title text-secondary justify-content-center"><span></span>SEO Analyzer<span></span></p>
                <h1 class="mb-3">Try the SEO Analyzer</h1>
                <p class="text-muted">Enter your page title, keyword and content below. The tool will check your SEO and give you a score.</p>
            </div>

            <?php if(!isset($_SESSION['user_id'])): ?>
            <!-- Not logged in — show CTA -->
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="bg-light rounded p-5 text-center wow fadeInUp" data-wow-delay="0.2s">
                        <i class="fa fa-lock fa-3x text-primary mb-4"></i>
                        <h4 class="mb-3">You need to log in first</h4>
                        <p class="text-muted mb-4">Register for free to use the analyzer. It only takes a few seconds.</p>
                        <a href="register.php" class="btn btn-primary py-sm-3 px-sm-5 rounded-pill me-3">Register Free</a>
                        <a href="login.php" class="btn btn-outline-primary py-sm-3 px-sm-5 rounded-pill">Login</a>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <!-- Logged in — show form -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="bg-light rounded p-5 wow fadeInUp" data-wow-delay="0.2s">
                        <form action="loading.php" method="POST">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Page Title</label>
                                <input type="text" name="title" class="form-control form-control-lg border-0 rounded-pill px-4" placeholder="Enter your page title..." required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Focus Keyword</label>
                                <input type="text" name="keyword" class="form-control form-control-lg border-0 rounded-pill px-4" placeholder="Enter your focus keyword..." required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Your Content</label>
                                <textarea name="content" rows="10" class="form-control border-0 rounded-4 px-4 py-3" placeholder="Paste your content here..." required></textarea>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary py-3 px-5 rounded-pill">
                                    <i class="fa fa-search me-2"></i>Analyze SEO
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <!-- SEO Form End -->


    <!-- How It Works / Facts -->
    <div class="container-xxl bg-primary fact py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5 px-lg-5">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.1s">
                    <i class="fa fa-search fa-3x text-secondary mb-3"></i>
                    <h1 class="text-white mb-2">1</h1>
                    <p class="text-white mb-0">Paste Your Content</p>
                </div>
                <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.3s">
                    <i class="fa fa-chart-bar fa-3x text-secondary mb-3"></i>
                    <h1 class="text-white mb-2">2</h1>
                    <p class="text-white mb-0">Get Your SEO Score</p>
                </div>
                <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.5s">
                    <i class="fa fa-medal fa-3x text-secondary mb-3"></i>
                    <h1 class="text-white mb-2">3</h1>
                    <p class="text-white mb-0">Earn XP & Badges</p>
                </div>
                <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.7s">
                    <i class="fa fa-trophy fa-3x text-secondary mb-3"></i>
                    <h1 class="text-white mb-2">4</h1>
                    <p class="text-white mb-0">Climb the Leaderboard</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Facts End -->


    <!-- Rank Levels Section -->

    <!-- New Features Strip -->
    <div class="container-xxl py-3" style="background: linear-gradient(135deg, #1e1b4b, #312e81);">
        <div class="container px-lg-5">
            <div class="row g-3 align-items-center justify-content-center text-center">
                <div class="col-auto">
                    <span class="text-white fw-bold" style="font-size:13px;letter-spacing:1px;">✨ NEW FEATURES:</span>
                </div>
                <div class="col-auto">
                    <a href="quiz.php" class="btn rounded-pill py-2 px-4" style="background:#f59e0b;color:#000;font-weight:700;">
                        🎮 SEO Quiz Game — Earn +50 XP per round!
                    </a>
                </div>
                <div class="col-auto">
                    <a href="premium_seo.php" class="btn rounded-pill py-2 px-4" style="background:rgba(255,255,255,.15);color:white;border:1px solid rgba(255,255,255,.3);">
                        ⭐ Premium SEO — Unlocks at 200 XP
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xxl py-5">
        <div class="container py-5 px-lg-5">
            <div class="wow fadeInUp" data-wow-delay="0.1s">
                <p class="section-title text-secondary justify-content-center"><span></span>Rank System<span></span></p>
                <h1 class="text-center mb-5">The 5 Rank Levels</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item d-flex flex-column text-center rounded">
                        <div class="service-icon flex-shrink-0">
                            <i class="fa fa-star fa-2x"></i>
                        </div>
                        <h5 class="mb-3">SEO Rookie</h5>
                        <p class="m-0">0 to 99 XP. This is where everyone starts. Just do your first analysis and you are already on the board.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="service-item d-flex flex-column text-center rounded">
                        <div class="service-icon flex-shrink-0">
                            <i class="fa fa-user-graduate fa-2x"></i>
                        </div>
                        <h5 class="mb-3">SEO Apprentice</h5>
                        <p class="m-0">100 to 299 XP. You know the basics now. Keep going and you will rank up soon.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item d-flex flex-column text-center rounded">
                        <div class="service-icon flex-shrink-0">
                            <i class="fa fa-shield-alt fa-2x"></i>
                        </div>
                        <h5 class="mb-3">SEO Warrior</h5>
                        <p class="m-0">300 to 599 XP. You are doing well. Your content scores are improving and it shows.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                    <div class="service-item d-flex flex-column text-center rounded">
                        <div class="service-icon flex-shrink-0">
                            <i class="fa fa-crown fa-2x"></i>
                        </div>
                        <h5 class="mb-3">SEO Master</h5>
                        <p class="m-0">600 to 999 XP. You really know what you are doing at this point. Keep it up.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item d-flex flex-column text-center rounded">
                        <div class="service-icon flex-shrink-0">
                            <i class="fa fa-bolt fa-2x"></i>
                        </div>
                        <h5 class="mb-3">SEO Legend</h5>
                        <p class="m-0">1000 XP or more. The top rank in the game. Very few people get here.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.6s">
                    <div class="service-item d-flex flex-column text-center rounded">
                        <div class="service-icon flex-shrink-0">
                            <i class="fa fa-gamepad fa-2x"></i>
                        </div>
                        <h5 class="mb-3">Unlock Badges</h5>
                        <p class="m-0">You can earn 3 badges: 🎯 Keyword Hunter, 📚 Content Creator, and 🚀 Ranking Hero. Each one has a different condition.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Ranks End -->

<?php include("footer.php"); ?>
