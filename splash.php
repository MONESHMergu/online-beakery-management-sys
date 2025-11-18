<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Fresh Vegetables</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(45deg, #4CAF50, #45a049);
            font-family: Arial, sans-serif;
        }
        .splash-container {
            text-align: center;
            color: white;
        }
        .logo {
            width: 200px;
            height: 200px;
            animation: pulse 2s infinite;
        }
        h1 {
            font-size: 3em;
            margin: 20px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="splash-container">
        <img src="assets/images/logo.png" alt="Fresh Vegetables Logo" class="logo">
        <h1>Fresh Vegetables</h1>
    </div>

    <script>
        setTimeout(() => {
            window.location.href = 'signup.php';
        }, 3000);
    </script>
</body>
</html> 