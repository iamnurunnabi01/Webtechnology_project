<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign in | MediCare</title>
<link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
<div class="login-box">
  <h1 class="brand-title">MediCare</h1>
  <h2>Sign in</h2>
  <p class="muted">Use your email and password.</p>

  <?php if ($msg) { ?><div class="notice"><?= htmlspecialchars($msg) ?></div><?php } ?>
  <?php if ($error) { ?><div class="error"><?= htmlspecialchars($error) ?></div><?php } ?>
  <!-- If validateLogin() returns true, the browser opens the page named in action.
       The inputs have no name attribute, so nothing (not even the password) is sent in the address. -->
  <form name="loginForm" method="post" action="authController.php" onsubmit="return validateLogin()">
    <div class="field">
      <label for="email">Email</label>
      <input type="text" class="login-input" id="email" name="email" placeholder="name@example.com" value="<?= htmlspecialchars($_COOKIE["email"] ?? "") ?>">
      <span class="error" id="error-email"></span>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input type="password" class="login-input" id="password" name="password">
      <button type="button" class="btn btn-small" id="toggle-button" onclick="togglePassword()">Show</button><br>
      <span class="error" id="error-password"></span>
    </div>
    <p><input type="checkbox" id="remember"> <label for="remember" class="day-label">Keep me signed in</label> <span class="muted small">(demo only, nothing is saved)</span></p>
    <input type="submit" class="btn btn-primary" id="login-button" value="Sign in">
  </form>
  <p style="margin-top:20px;">Patient or doctor? <a href="registerController.php">Create an account</a></p>
  <p style="margin-top:20px;"><a href="../index.html">Back to home</a></p>
</div>
<script src="../js/main.js"></script>
<script src="../js/login.js"></script>
</body>
</html>
