<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abia Poly | Admin Login</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
      
        .header { background-color: #6a1b9a; } 
        .logo { font-size: 1.5em; }
        .container { max-width: 400px; margin-top: 100px; }
        .container > div:first-child {
    display: block
;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">🔒 Admin Portal</div>
        <h1>Records Management Login</h1>
    </div>

    <div class="container">
        <div class="card">
            <h2>Sign In</h2>
            <form id="adminLoginForm">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required placeholder="adminpoly">
                
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="******">
                
                <button type="submit" id="loginBtn">Login</button>
            </form>
        </div>
        <div id="loginResponse" class="status-box"></div>
    </div>

    <script src="admin_script.js"></script>
</body>
</html>