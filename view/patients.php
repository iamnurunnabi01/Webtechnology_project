<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Patients | MediCare</title>
<link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
<div class="header">
  <a class="brand" href="../index.html">MediCare</a>
  <span class="user">Admin | <a href="authController.php">Log out</a></span>
</div>
<div class="topnav"><a class="nav-link" href="dashboardController.php">Dashboard</a><a class="nav-link nav-active" href="patientController.php">Patients</a><a class="nav-link" href="doctorController.php">Doctors</a><a class="nav-link" href="appointmentController.php">Appointments</a><a class="nav-link" href="reportController.php">Reports</a><a class="nav-link" href="settingsController.php">Settings</a></div>
<div class="page">
  <?php if ($msg) { ?><div class="notice"><?= htmlspecialchars($msg) ?></div><?php } ?>
  <?php if ($error) { ?><div class="error"><?= htmlspecialchars($error) ?></div><?php } ?>
  <div class="page-head">
    <div class="float-left"><h1>Patients</h1><p class="muted" id="summary"></p></div>
    <div class="float-right"><a class="btn btn-primary" href="#form-area" onclick="newPatient()">Add patient</a></div>
  </div>

  <!-- The list -->
  <div class="card">
    <div class="toolbar">
      <div class="tool"><label for="search">Search</label><input type="text" class="tool-input" id="search" placeholder="Name or patient ID" oninput="showPatients()"></div>
      <div class="tool"><label for="filter-gender">Gender</label>
        <select class="tool-input" id="filter-gender" onchange="showPatients()">
          <option value="">All genders</option>
          <option>Male</option>
          <option>Female</option>
          <option>Other</option>
        </select></div>
      <div class="tool"><label for="sort-by">Sort by</label>
        <select class="tool-input" id="sort-by" onchange="showPatients()">
          <option value="newest">Newest first</option>
          <option value="oldest">Oldest first</option>
          <option value="name-asc">Name A to Z</option>
          <option value="name-desc">Name Z to A</option>
        </select></div>
    </div>
    <div class="table-wrap">
      <table class="list-table">
        <thead><tr><th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Phone</th><th>Actions</th></tr></thead>
        <tbody id="patients-body"></tbody>
      </table>
    </div>
  </div>

  <!-- The details of the patient chosen with the View button -->
  <div class="card" id="details-area">
    <div class="card-header"><h2>Patient details</h2></div>
    <div class="card-body" id="details-content"><p class="muted">Click View on a patient to see the details here.</p></div>
  </div>

  <!-- The add / edit form -->
  <div class="card" id="form-area">
    <div class="card-header"><h2 id="form-title">Add patient</h2></div>
    <div class="card-body">
      <!-- Later with PHP: add action="php/save_patient.php" and make savePatient() return true -->
      <form name="patientForm" onsubmit="return savePatient()" method="post" action="patientController.php">
        <input type="hidden" name="editId" value="0">
        <div class="form-row">
          <div class="col-full"><div class="field"><label for="fullName">Full name <span class="required">*</span></label><input type="text" class="input" id="fullName" name="fullName"><span class="error" id="error-fullName" name="error-fullName"></span></div></div>
          <div class="col-half"><div class="field"><label for="age">Age <span class="required">*</span></label><input type="number" class="input" id="age" name="age" min="0" max="120"><span class="error" id="error-age" name="error-age"></span></div></div>
          <div class="col-half"><div class="field"><label for="gender">Gender <span class="required">*</span></label>
            <select class="input" id="gender" name="gender">
              <option value="">Select gender</option>
              <option>Male</option>
              <option>Female</option>
              <option>Other</option>
            </select><span class="error" id="error-gender" name="error-gender"></span></div></div>
          <div class="col-half"><div class="field"><label for="phone">Phone <span class="required">*</span></label><input type="text" class="input" id="phone" name="phone"><span class="error" id="error-phone" name="error-phone"></span></div></div>
          <div class="col-half"><div class="field"><label for="email">Email</label><input type="text" class="input" id="email" name="email"><span class="error" id="error-email" name="error-email"></span></div></div>
          <div class="col-full"><div class="field"><label for="address">Address</label><input type="text" class="input" id="address" name="address"><span class="error" id="error-address" name="error-address"></span></div></div>
        </div>
        <p class="muted small">Demo form: only basic contact details are collected. No medical records.</p>
        <div class="form-buttons">
          <input type="submit" class="btn btn-primary" id="save-button" value="Save patient">
          <button type="button" class="btn" onclick="newPatient()">Clear form</button>
          <a class="btn" href="#top">Back to list</a>
        </div>
      </form>
    </div>
  </div>
</div>
<div class="footer">MediCare frontend prototype. All data is fictional.</div>
<form name="actionForm" method="post" action="patientController.php">
  <input type="hidden" name="action"><input type="hidden" name="id"><input type="hidden" name="status">
</form>
<script src="../js/main.js"></script>
<script src="../js/data.js"></script>
<?= jsData("patients", $patients) ?><?= jsData("doctors", $doctors) ?><?= jsData("appointments", $appointments) ?>
<script src="../js/patients.js"></script>
<script src="../js/php-bridge.js"></script>
<script>sendToPhp("patientForm", "savePatient", "newPatient");</script>
<script>showPatients();</script>
</body>
</html>
