<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard | MediCare</title>
<link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
<div class="header">
  <a class="brand" href="../index.html">MediCare</a>
  <span class="user">Admin | <a href="authController.php">Log out</a></span>
</div>
<div class="topnav"><a class="nav-link nav-active" href="dashboardController.php">Dashboard</a><a class="nav-link" href="patientController.php">Patients</a><a class="nav-link" href="doctorController.php">Doctors</a><a class="nav-link" href="appointmentController.php">Appointments</a><a class="nav-link" href="reportController.php">Reports</a><a class="nav-link" href="settingsController.php">Settings</a></div>
<div class="page">
  <?php if ($msg) { ?><div class="notice"><?= htmlspecialchars($msg) ?></div><?php } ?>
  <?php if ($error) { ?><div class="error"><?= htmlspecialchars($error) ?></div><?php } ?>
  <div class="page-head">
    <div class="float-left">
      <h1>Welcome, Admin</h1>
      <p class="muted">A quick overview of patients, doctors and appointments.</p>
    </div>
    <div class="float-right">
      <a class="btn btn-primary" href="appointmentController.php">New appointment</a>
      <a class="btn" href="patientController.php">Add patient</a>
      <a class="btn" href="doctorController.php">Add doctor</a>
    </div>
  </div>

  <div class="row">
    <div class="col-4"><div class="card stat-card"><div class="stat-number" id="stat-patients">0</div><div class="muted">Total patients</div></div></div>
    <div class="col-4"><div class="card stat-card"><div class="stat-number" id="stat-doctors">0</div><div class="muted">Total doctors</div></div></div>
    <div class="col-4"><div class="card stat-card"><div class="stat-number" id="stat-confirmed">0</div><div class="muted">Confirmed appointments</div></div></div>
    <div class="col-4"><div class="card stat-card"><div class="stat-number" id="stat-pending">0</div><div class="muted">Pending appointments</div></div></div>
  </div>

  <div class="row">
    <div class="dash-main">
      <div class="card">
        <div class="card-header">
          <h2 class="card-title">Recent appointments</h2>
          <div class="card-tools"><input type="text" class="tool-input" id="search" placeholder="Search patient, doctor, ID, status" oninput="showRecentAppointments()"></div>
        </div>
        <div class="table-wrap">
          <table class="list-table">
            <thead><tr><th>ID</th><th>Patient</th><th>Doctor</th><th>Date &amp; time</th><th>Status</th><th>Update</th></tr></thead>
            <tbody id="appointments-body"></tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="dash-side">
      <div class="card">
        <div class="card-header"><h2>Appointment overview</h2></div>
        <div class="card-body" id="overview"></div>
      </div>
      <div class="card">
        <div class="card-header"><h2>Recent activity</h2></div>
        <div class="card-body">
          <div class="activity-item">Appointment AP-5001 was confirmed<br><span class="muted small">10 min ago (demo)</span></div>
          <div class="activity-item">New patient Ayesha Siddiqua registered<br><span class="muted small">3 days ago (demo)</span></div>
          <div class="activity-item">Dr. Rubina Haque marked as on leave<br><span class="muted small">Yesterday (demo)</span></div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="footer">MediCare frontend prototype. All data is fictional.</div>
<form name="actionForm" method="post" action="appointmentController.php">
  <input type="hidden" name="action"><input type="hidden" name="id"><input type="hidden" name="status"><input type="hidden" name="back" value="dashboard">
</form>
<script src="../js/main.js"></script>
<script src="../js/data.js"></script>
<?= jsData("patients", $patients) ?><?= jsData("doctors", $doctors) ?><?= jsData("appointments", $appointments) ?>
<script src="../js/dashboard.js"></script>
<script src="../js/php-bridge.js"></script>
<script>showDashboard();</script>
</body>
</html>
