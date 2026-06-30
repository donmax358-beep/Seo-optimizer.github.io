<?php include("navbar.php"); ?>
<?php
include("config.php");
$message = "";
if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit();
        } else { $message = "Wrong Password!"; }
    } else { $message = "Email Not Found!"; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login — SEO Game</title>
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
                <a href="register.php" class="btn rounded-pill py-2 px-4 ms-3 d-none d-lg-block">Register</a>
            </div>
        </nav>

        <div class="container-xxl bg-primary hero-header" style="min-height:300px;">
            <div class="container px-lg-5">
                <div class="col-12 text-center py-5 mt-4">
                    <h1 class="text-white animated slideInDown">Login to Your Account</h1>
                    <p class="text-white animated slideInDown">Enter your email and password below</p>
                </div>
            </div>
        </div>
    </div>


    <!-- Login Form -->
    <div class="container-xxl py-5">
        <div class="container py-5 px-lg-5">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-8 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="bg-light rounded p-5">
                        <div class="text-center mb-4">
                            <i class="fa fa-user-circle fa-4x text-primary mb-3"></i>
                            <h3>Login</h3>
                        </div>

                        <?php if($message != ""): ?>
                        <div class="alert alert-danger rounded-pill text-center" role="alert">
                            <i class="fa fa-exclamation-circle me-2"></i><?php echo $message; ?>
                        </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email Address</label>
                                <input type="email" name="email" class="form-control form-control-lg border-0 rounded-pill px-4" placeholder="Enter your email" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Password</label>
                                <input type="password" name="password" class="form-control form-control-lg border-0 rounded-pill px-4" placeholder="Enter your password" required>
                            </div>
                            <button type="submit" name="login" class="btn btn-primary w-100 py-3 rounded-pill fw-bold">
                                <i class="fa fa-sign-in-alt me-2"></i>Login
                            </button>
                        </form>

                        <hr class="my-4">
                        <p class="text-center text-muted mb-0">
                            Don't have an account?
                            <a href="register.php" class="text-primary fw-bold">Register Here</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include("footer.php"); ?>
