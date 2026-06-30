<?php include("navbar.php"); ?>
<?php
include('config.php');
$r = mysqli_query($conn, "SELECT username, xp FROM users ORDER BY xp DESC LIMIT 10");
$rank_num = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Leaderboard — SEO Game</title>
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
                    <a href="about.php" class="nav-item nav-link">About</a>
                    <a href="leaderboard.php" class="nav-item nav-link active">Leaderboard</a>
                    <a href="#contact" class="nav-item nav-link">Contact</a>
                </div>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn rounded-pill py-2 px-4 ms-3 d-none d-lg-block">Dashboard</a>
                <?php else: ?>
                    <a href="login.php" class="btn rounded-pill py-2 px-4 ms-3 d-none d-lg-block">Get Started</a>
                <?php endif; ?>
            </div>
        </nav>

        <div class="container-xxl bg-primary hero-header" style="min-height:300px;">
            <div class="container px-lg-5">
                <div class="col-12 text-center py-5 mt-4">
                    <h1 class="text-white animated slideInDown">🏆 Leaderboard</h1>
                    <p class="text-white animated slideInDown">See who has the most XP. Analyze more content to climb up.</p>
                </div>
            </div>
        </div>
    </div>


    <!-- Leaderboard Table -->
    <div class="container-xxl py-5">
        <div class="container py-5 px-lg-5">
            <div class="wow fadeInUp" data-wow-delay="0.1s">
                <p class="section-title text-secondary justify-content-center"><span></span>Top Players<span></span></p>
                <h1 class="text-center mb-5">Top 10 Users by XP</h1>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="bg-light rounded overflow-hidden">
                        <table class="table table-hover mb-0">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th class="py-3 px-4" style="width:60px;">#</th>
                                    <th class="py-3 px-4">Player</th>
                                    <th class="py-3 px-4">Rank</th>
                                    <th class="py-3 px-4 text-end">XP</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $rank_num = 0;
                            while($u = mysqli_fetch_assoc($r)){
                                $rank_num++;
                                $xp = (int)$u['xp'];
                                $rankTitle = $xp < 100 ? 'SEO Rookie' : ($xp < 300 ? 'SEO Apprentice' : ($xp < 600 ? 'SEO Warrior' : ($xp < 1000 ? 'SEO Master' : 'SEO Legend')));
                                $medal = $rank_num == 1 ? '🥇' : ($rank_num == 2 ? '🥈' : ($rank_num == 3 ? '🥉' : $rank_num));
                                $rowClass = $rank_num <= 3 ? 'table-warning' : '';
                                echo "<tr class='$rowClass'>
                                    <td class='py-3 px-4 fw-bold fs-5'>$medal</td>
                                    <td class='py-3 px-4 fw-bold'>" . htmlspecialchars($u['username']) . "</td>
                                    <td class='py-3 px-4'><span class='badge bg-primary rounded-pill px-3 py-2'>$rankTitle</span></td>
                                    <td class='py-3 px-4 text-end fw-bold text-primary'>$xp XP</td>
                                </tr>";
                            }
                            if($rank_num == 0){
                                echo "<tr><td colspan='4' class='text-center py-5 text-muted'>No players yet. <a href='register.php'>Be the first!</a></td></tr>";
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="text-center mt-4">
                        <a href="register.php" class="btn btn-primary py-3 px-5 rounded-pill me-3">
                            <i class="fa fa-user-plus me-2"></i>Make an Account
                        </a>
                        <a href="index.php#analyze" class="btn btn-secondary py-3 px-5 rounded-pill">
                            <i class="fa fa-search me-2"></i>Start Analyzing
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include("footer.php"); ?>
