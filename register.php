<?php include("navbar.php"); ?>
<?php
include("config.php");
$message = "";
$messageType = "";
if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $message = "Email already exists!";
        $messageType = "danger";
    } else {
        mysqli_query($conn, "INSERT INTO users (username,email,password) VALUES ('$username','$email','$password')");
        $message = "Account Created Successfully! You can now login.";
        $messageType = "success";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Register — SEO Game</title>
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
                    <a href="leaderboard.php" class="nav-item nav-link">Leaderboard</a>
                    <a href="quiz.php" class="nav-item nav-link">🎮 Quiz</a>
                    <a href="premium_seo.php" class="nav-item nav-link">⭐ Premium</a>
                    <a href="#contact" class="nav-item nav-link">Contact</a>
                </div>
                <a href="login.php" class="btn rounded-pill py-2 px-4 ms-3 d-none d-lg-block">Login</a>
            </div>
        </nav>

        <div class="container-xxl bg-primary hero-header" style="min-height:300px;">
            <div class="container px-lg-5">
                <div class="col-12 text-center py-5 mt-4">
                    <h1 class="text-white animated slideInDown">Create Your Account</h1>
                    <p class="text-white animated slideInDown">Sign up for free. No credit card needed.</p>
                </div>
            </div>
        </div>
    </div>


    <!-- Register Form -->
    <div class="container-xxl py-5">
        <div class="container py-5 px-lg-5">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-8 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="bg-light rounded p-5">
                        <div class="text-center mb-4">
                            <i class="fa fa-user-plus fa-4x text-primary mb-3"></i>
                            <h3>Create an Account</h3>
                            <p class="text-muted">Just fill in the details below</p>
                        </div>

                        <?php if($message != ""): ?>
                        <div class="alert alert-<?php echo $messageType; ?> rounded-pill text-center" role="alert">
                            <i class="fa fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                            <?php echo $message; ?>
                        </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Username</label>
                                <input type="text" name="username" class="form-control form-control-lg border-0 rounded-pill px-4" placeholder="Choose a username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email Address</label>
                                <input type="email" name="email" class="form-control form-control-lg border-0 rounded-pill px-4" placeholder="Enter your email" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Password</label>
                                <input type="password" name="password" class="form-control form-control-lg border-0 rounded-pill px-4" placeholder="Create a password" required>
                            </div>
                            <button type="submit" name="register" class="btn btn-primary w-100 py-3 rounded-pill fw-bold">
                                <i class="fa fa-user-plus me-2"></i>Create Account
                            </button>
                        </form>

                        <hr class="my-4">
                        <p class="text-center text-muted mb-0">
                            Already have an account?
                            <a href="login.php" class="text-primary fw-bold">Login Here</a>
                        </p>
                    </div>
                </div>

                <!-- Benefits Panel -->
                <div class="col-lg-5 col-md-8 wow fadeInUp d-none d-lg-block" data-wow-delay="0.3s">
                    <div class="p-5">
                        <h4 class="mb-4 text-primary">What You Get After Signing Up</h4>
                        <div class="d-flex mb-4">
                            <i class="fa fa-check-circle text-primary fa-2x me-3 mt-1"></i>
                            <div>
                                <h6 class="mb-1">SEO Score for Your Content</h6>
                                <p class="text-muted mb-0">After you log in, you can paste your content and get a score out of 100.</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <i class="fa fa-check-circle text-primary fa-2x me-3 mt-1"></i>
                            <div>
                                <h6 class="mb-1">XP and Levels</h6>
                                <p class="text-muted mb-0">Every analysis gives you XP. Get enough and your rank goes up.</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <i class="fa fa-check-circle text-primary fa-2x me-3 mt-1"></i>
                            <div>
                                <h6 class="mb-1">3 Badges to Earn</h6>
                                <p class="text-muted mb-0">You can unlock the Keyword Hunter, Content Creator, and Ranking Hero badges.</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <i class="fa fa-check-circle text-primary fa-2x me-3 mt-1"></i>
                            <div>
                                <h6 class="mb-1">100% Free</h6>
                                <p class="text-muted mb-0">The whole thing is free. I made it for a school project.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include("footer.php"); ?>
