<?php
session_start();
$title   = $_POST['title']   ?? '';
$keyword = $_POST['keyword'] ?? '';
$content = $_POST['content'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Analyzing... — SEO Game</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500&family=Jost:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #6222CC, #4a1a9e); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .loading-card { background: white; border-radius: 24px; padding: 60px 50px; text-align: center; max-width: 520px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        .spinner-ring { width: 100px; height: 100px; border: 8px solid #f0e8ff; border-top: 8px solid #6222CC; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto 30px; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .step { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid #f0f0f0; text-align: left; }
        .step:last-child { border-bottom: none; }
        .step-icon { width: 32px; height: 32px; border-radius: 50%; background: #f0e8ff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .step-icon i { color: #6222CC; font-size: 13px; }
        .step.done .step-icon { background: #6222CC; }
        .step.done .step-icon i { color: white; }
    </style>
</head>
<body>
    <div class="loading-card">
        <div class="spinner-ring"></div>
        <h2 class="mb-2" style="color:#6222CC;">Checking Your SEO...</h2>
        <p class="text-muted mb-4">Please wait while the tool checks your content.</p>

        <div class="mb-4" id="steps">
            <div class="step" id="s1"><div class="step-icon"><i class="fa fa-check"></i></div><span class="text-muted">Checking your title length</span></div>
            <div class="step" id="s2"><div class="step-icon"><i class="fa fa-check"></i></div><span class="text-muted">Looking for your keyword in the content</span></div>
            <div class="step" id="s3"><div class="step-icon"><i class="fa fa-check"></i></div><span class="text-muted">Counting the words</span></div>
            <div class="step" id="s4"><div class="step-icon"><i class="fa fa-check"></i></div><span class="text-muted">Working out your final score</span></div>
        </div>

        <p class="text-muted small">Taking you to your results now...</p>
    </div>

    <form id="hiddenForm" action="analyze.php" method="POST">
        <input type="hidden" name="title"   value="<?php echo htmlspecialchars($title); ?>">
        <input type="hidden" name="keyword" value="<?php echo htmlspecialchars($keyword); ?>">
        <input type="hidden" name="content" value="<?php echo htmlspecialchars($content); ?>">
    </form>

    <script>
        const steps = ['s1','s2','s3','s4'];
        let i = 0;
        const interval = setInterval(() => {
            if(i < steps.length){
                document.getElementById(steps[i]).classList.add('done');
                i++;
            } else {
                clearInterval(interval);
                document.getElementById('hiddenForm').submit();
            }
        }, 700);
    </script>
</body>
</html>
