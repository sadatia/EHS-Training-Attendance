<?php
// index.php
// Optional: set a redirect delay in seconds
$redirectDelay = 3;
$target = 'attendance.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Welcome | Training Attendance</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
    body {
        margin: 0;
        font-family: 'Segoe UI', Arial, sans-serif;
        background: linear-gradient(135deg, #4facfe, #00f2fe);
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100vh;
        color: #fff;
    }
    .card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        padding: 30px 40px;
        border-radius: 12px;
        text-align: center;
        max-width: 400px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        animation: fadeIn 0.8s ease-out;
    }
    h1 {
        margin-bottom: 10px;
        font-size: 1.8rem;
    }
    p {
        margin-top: 0;
        font-size: 1rem;
    }
    .btn {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 20px;
        background: #fff;
        color: #333;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        transition: background 0.3s;
    }
    .btn:hover {
        background: #f0f0f0;
    }
    .countdown {
        font-weight: bold;
        margin-top: 10px;
        font-size: 0.9rem;
        opacity: 0.9;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
<script>
    let seconds = <?php echo $redirectDelay; ?>;
    function updateCountdown() {
        document.getElementById('count').textContent = seconds;
        if (seconds <= 0) {
            window.location.href = "<?php echo $target; ?>";
        }
        seconds--;
    }
    window.onload = function() {
        updateCountdown();
        setInterval(updateCountdown, 1000);
    };
</script>
</head>
<body>
    <div class="card">
        <h1>Welcome</h1>
        <p>You’re being redirected to the Training Attendance Form.</p>
        <div class="countdown">Redirecting in <span id="count"></span> seconds...</div>
        <a href="<?php echo $target; ?>" class="btn">Go Now</a>
    </div>
</body>
</html>
