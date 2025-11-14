<!DOCTYPE html>
<html lang="en"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
<link rel="stylesheet" href="style.css"/>
</head>
<body class="login-page">
  <!-- Login Form -->
  <div class="container" id="login">
    <h2>Login</h2>
    <form id="loginForm" method="POST" action="auth.php">
      <input type="text" name="Username" placeholder="Username" required>
      <input type="password" name="Password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</body></html>