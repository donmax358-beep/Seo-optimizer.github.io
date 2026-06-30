<?php include("navbar.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>About Us — SEO Game</title>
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
                    <a href="about.php" class="nav-item nav-link active">About</a>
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

        <!-- Page Header -->
        <div class="container-xxl bg-primary hero-header" style="min-height: 300px;">
            <div class="container px-lg-5">
                <div class="row">
                    <div class="col-12 text-center py-5 mt-4">
                        <h1 class="text-white animated slideInDown">About SEO Game</h1>
                        <p class="text-white animated slideInDown">What is this project and why I made it</p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- About Content -->
    <div class="container-xxl py-5">
        <div class="container py-5 px-lg-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <p class="section-title text-secondary">About Us<span></span></p>
                    <h1 class="mb-4">A School Project About SEO</h1>
                    <p class="mb-4">I built this as my final year school project. The idea was to make a website where you can paste your content and find out how SEO-friendly it is.</p>
                    <p class="mb-4">It does not use any AI or paid APIs. All the SEO checks are done using simple rules that I coded myself in PHP.</p>
                    <div class="skill mb-4">
                        <div class="d-flex justify-content-between">
                            <p class="mb-2">Keyword Optimization</p><p class="mb-2">90%</p>
                        </div>
                        <div class="progress"><div class="progress-bar bg-primary" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div></div>
                    </div>
                    <div class="skill mb-4">
                        <div class="d-flex justify-content-between">
                            <p class="mb-2">Content Quality Analysis</p><p class="mb-2">85%</p>
                        </div>
                        <div class="progress"><div class="progress-bar bg-secondary" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div></div>
                    </div>
                    <div class="skill mb-4">
                        <div class="d-flex justify-content-between">
                            <p class="mb-2">Gamification & Engagement</p><p class="mb-2">95%</p>
                        </div>
                        <div class="progress"><div class="progress-bar bg-dark" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100"></div></div>
                    </div>
                    <a href="register.php" class="btn btn-primary py-sm-3 px-sm-5 rounded-pill mt-3">Get Started Free</a>
                </div>
                <div class="col-lg-6 wow zoomIn" data-wow-delay="0.5s">
                    <img class="img-fluid" src="img/about.png" alt="About SEO Game">
                </div>
            </div>
        </div>
    </div>


    <!-- Project Goals -->
    <div class="container-xxl bg-primary fact py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5 px-lg-5">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.1s">
                    <i class="fa fa-bullseye fa-3x text-secondary mb-3"></i>
                    <h1 class="text-white mb-2">100%</h1>
                    <p class="text-white mb-0">Free To Use</p>
                </div>
                <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.3s">
                    <i class="fa fa-check-circle fa-3x text-secondary mb-3"></i>
                    <h1 class="text-white mb-2">4</h1>
                    <p class="text-white mb-0">SEO Checks Per Analysis</p>
                </div>
                <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.5s">
                    <i class="fa fa-medal fa-3x text-secondary mb-3"></i>
                    <h1 class="text-white mb-2">5</h1>
                    <p class="text-white mb-0">Rank Levels to Achieve</p>
                </div>
                <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.7s">
                    <i class="fa fa-trophy fa-3x text-secondary mb-3"></i>
                    <h1 class="text-white mb-2">3</h1>
                    <p class="text-white mb-0">Badges to Unlock</p>
                </div>
            </div>
        </div>
    </div>


    <!-- Project Goals Cards -->
    <div class="container-xxl py-5">
        <div class="container py-5 px-lg-5">
            <div class="wow fadeInUp text-center mb-5" data-wow-delay="0.1s">
                <p class="section-title text-secondary justify-content-center"><span></span>About This Project<span></span></p>
                <h1 class="mb-3">Project Goals</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item d-flex flex-column text-center rounded h-100">
                        <div class="service-icon flex-shrink-0">
                            <i class="fa fa-rocket fa-2x"></i>
                        </div>
                        <h5 class="mb-3">Why I Made This</h5>
                        <p class="m-0">My goal was to make something practical that students and beginners can actually use to learn what good SEO content looks like.</p>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item d-flex flex-column text-center rounded h-100">
                        <div class="service-icon flex-shrink-0">
                            <i class="fa fa-eye fa-2x"></i>
                        </div>
                        <h5 class="mb-3">What I Wanted To Add</h5>
                        <p class="m-0">I wanted the project to not just be a boring form. So I added levels, XP, and badges to make it more fun to use.</p>
                    </div>
                </div>
            </div>

            <!-- Tech Stack -->
            <div class="row g-4 mt-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="col-12 text-center mb-3">
                    <h3>Built With</h3>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="feature-item bg-light rounded p-4">
                        <i class="fab fa-php fa-3x text-primary mb-3"></i>
                        <p class="mb-0 fw-bold">PHP</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="feature-item bg-light rounded p-4">
                        <i class="fas fa-database fa-3x text-primary mb-3"></i>
                        <p class="mb-0 fw-bold">MySQL</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="feature-item bg-light rounded p-4">
                        <i class="fab fa-html5 fa-3x text-primary mb-3"></i>
                        <p class="mb-0 fw-bold">HTML & CSS</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="feature-item bg-light rounded p-4">
                        <i class="fab fa-js-square fa-3x text-primary mb-3"></i>
                        <p class="mb-0 fw-bold">JavaScript</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include("footer.php"); ?>
