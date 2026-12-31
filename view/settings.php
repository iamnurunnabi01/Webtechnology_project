<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Settings | MediCare</title>
<link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
<div class="header">
  <a class="brand" href="../index.html">MediCare</a>
  <span class="user">Admin | <a href="authController.php">Log out</a></span>
</div>
<div class="topnav"><a class="nav-link" href="dashboardController.php">Dashboard</a><a class="nav-link" href="patientController.php">Patients</a><a class="nav-link" href="doctorController.php">Doctors</a><a class="nav-link" href="appointmentController.php">Appointments</a><a class="nav-link" href="reportController.php">Reports</a><a class="nav-link nav-active" href="settingsController.php">Settings</a></div>
<div class="page">
  <?php if ($msg) { ?><div class="notice"><?= htmlspecialchars($msg) ?></div><?php } ?>
  <?php if ($error) { ?><div class="error"><?= htmlspecialchars($error) ?></div><?php } ?>
  <div class="page-head"><h1>Settings</h1><p class="muted">Your account, password and hospital details.</p></div>

  <div class="row">
  <div class="col-2">
  <div class="card">
    <div class="card-header"><h2>My account</h2></div>
    <div class="card-body">
      <form name="profileForm" method="post" action="settingsController.php" onsubmit="return validateProfile()">
        <input type="hidden" name="action" value="profile">
        <div class="field"><label for="name">Name</label><input type="text" class="input" id="name" name="name" value="<?= htmlspecialchars($name) ?>"><span class="error" id="error-name"></span></div>
        <div class="field"><label for="email">Email</label><input type="text" class="input" id="email" name="email" value="<?= htmlspecialchars($email) ?>"><span class="error" id="error-email"></span></div>
        <div class="form-buttons"><input type="submit" class="btn btn-primary" value="Save account"></div>
      </form>
    </div>
  </div>
  <div class="card">
    <div class="card-header"><h2>Change password</h2></div>
    <div class="card-body">
      <form name="passwordForm" method="post" action="settingsController.php" onsubmit="return validatePassword()">
        <input type="hidden" name="action" value="password">
        <div class="field"><label for="currentPassword">Current password</label><input type="password" class="input" id="currentPassword" name="currentPassword"><span class="error" id="error-currentPassword"></span></div>
        <div class="field"><label for="newPassword">New password</label><input type="password" class="input" id="newPassword" name="newPassword"><span class="error" id="error-newPassword"></span></div>
        <div class="field"><label for="confirmPassword">Type the new password again</label><input type="password" class="input" id="confirmPassword" name="confirmPassword"><span class="error" id="error-confirmPassword"></span></div>
        <div class="form-buttons"><input type="submit" class="btn btn-primary" value="Change password"></div>
      </form>
    </div>
  </div>
  </div>
  <div class="col-2">
  <div class="card">
    <div class="card-header"><h2>Hospital details</h2></div>
    <div class="card-body">
      <form name="hospitalForm" method="post" action="settingsController.php" onsubmit="return validateHospital()">
        <input type="hidden" name="action" value="hospital">
        <div class="field"><label for="hospitalName">Hospital name</label><input type="text" class="input" id="hospitalName" name="hospitalName" value="<?= htmlspecialchars($hospitalName) ?>"><span class="error" id="error-hospitalName"></span></div>
        <div class="field"><label for="phone">Phone</label><input type="text" class="input" id="phone" name="phone" value="<?= htmlspecialchars($hospitalPhone) ?>"><span class="error" id="error-phone"></span></div>
        <div class="field"><label for="hospitalEmail">Email</label><input type="text" class="input" id="hospitalEmail" name="hospitalEmail" value="<?= htmlspecialchars($hospitalEmail) ?>"><span class="error" id="error-hospitalEmail"></span></div>
        <div class="field"><label for="address">Address</label><input type="text" class="input" id="address" name="address" value="<?= htmlspecialchars($hospitalAddress) ?>"><span class="error" id="error-address"></span></div>
        <div class="form-buttons"><input type="submit" class="btn btn-primary" value="Save hospital details"></div>
      </form>
    </div>
  </div>
  </div>
  </div>
</div>
<div class="footer">MediCare frontend prototype. All data is fictional.</div>
<script src="../js/main.js"></script>
<script src="../js/settings.js"></script>
</body>
</html>
