<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Futuristic Oil & Gas Telemetry - ONGC Well Data Analytics Login Platform">
    <title>ONGC - Cyber Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
    <div class="card login-box">
        <img src="image.ongc/ongc_logo.jpg.png" alt="ONGC Logo" style="width: 80px; height: 80px; margin-bottom: 20px; border-radius: 50%; border: 2px solid var(--primary); box-shadow: 0 0 15px var(--primary-glow); object-fit: contain; background: #fff; padding: 6px;">
        <h2>Login</h2>
        <form action="login_action.php" method="POST">
            <input type="text" name="username" placeholder="Username" required style="margin-bottom: 20px;">
            <input type="password" name="password" placeholder="Password" required style="margin-bottom: 20px;">
            <button type="submit">Access Terminal</button>
        </form>
    </div>
</div>

</body>
</html>
