<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Reports | MediCare</title>
<link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
<div class="header">
  <a class="brand" href="../index.html">MediCare</a>
  <span class="user">Admin | <a href="authController.php">Log out</a></span>
</div>
<div class="topnav"><a class="nav-link" href="dashboardController.php">Dashboard</a><a class="nav-link" href="patientController.php">Patients</a><a class="nav-link" href="doctorController.php">Doctors</a><a class="nav-link" href="appointmentController.php">Appointments</a><a class="nav-link nav-active" href="reportController.php">Reports</a><a class="nav-link" href="settingsController.php">Settings</a></div>
<div class="page">
  <?php if ($msg) { ?><div class="notice"><?= htmlspecialchars($msg) ?></div><?php } ?>
  <?php if ($error) { ?><div class="error"><?= htmlspecialchars($error) ?></div><?php } ?>
  <div class="page-head"><h1>Reports</h1><p class="muted" id="summary"></p></div>

  <!-- The date range -->
  <div class="card">
    <div class="toolbar">
      <div class="tool"><label for="from-date">From date</label><input type="date" class="tool-input" id="from-date" onchange="showReports()"></div>
      <div class="tool"><label for="to-date">To date</label><input type="date" class="tool-input" id="to-date" onchange="showReports()"></div>
      <div class="tool"><label>&nbsp;</label><button type="button" class="btn" onclick="clearDates()">Show all dates</button></div>
    </div>
  </div>

  <div class="row">
    <div class="col-4"><div class="card stat-card"><div class="stat-number" id="stat-total">0</div><div class="muted">Appointments</div></div></div>
    <div class="col-4"><div class="card stat-card"><div class="stat-number" id="stat-completed">0</div><div class="muted">Completed</div></div></div>
    <div class="col-4"><div class="card stat-card"><div class="stat-number" id="stat-cancelled">0</div><div class="muted">Cancelled</div></div></div>
    <div class="col-4"><div class="card stat-card"><div class="stat-number" id="stat-income">0</div><div class="muted">Income from completed visits (BDT)</div></div></div>
  </div>

  <div class="card">
    <div class="card-header"><h2>Appointments by status</h2></div>
    <div class="table-wrap">
      <table class="list-table">
        <thead><tr><th>Status</th><th>Appointments</th></tr></thead>
        <tbody id="status-body"></tbody>
      </table>
    </div>
  </div>
  <div class="card">
    <div class="card-header"><h2>Appointments by doctor</h2></div>
    <div class="table-wrap">
      <table class="list-table">
        <thead><tr><th>Doctor</th><th>Specialization</th><th>Appointments</th><th>Completed</th><th>Income (BDT)</th></tr></thead>
        <tbody id="doctor-body"></tbody>
      </table>
    </div>
  </div>
  <div class="card">
    <div class="card-header"><h2>Appointments by visit type</h2></div>
    <div class="table-wrap">
      <table class="list-table">
        <thead><tr><th>Visit type</th><th>Appointments</th></tr></thead>
        <tbody id="reason-body"></tbody>
      </table>
    </div>
  </div>
  <div class="card">
    <div class="card-header"><h2>All patients by gender (not changed by the dates)</h2></div>
    <div class="table-wrap">
      <table class="list-table">
        <thead><tr><th>Gender</th><th>Patients</th></tr></thead>
        <tbody id="gender-body"></tbody>
      </table>
    </div>
  </div>
</div>
<div class="footer">MediCare frontend prototype. All data is fictional.</div>
<script src="../js/main.js"></script>
<script src="../js/data.js"></script>
<?= jsData("patients", $patients) ?><?= jsData("doctors", $doctors) ?><?= jsData("appointments", $appointments) ?>
<script src="../js/reports.js"></script>
<script>showReports();</script>
</body>
</html>
