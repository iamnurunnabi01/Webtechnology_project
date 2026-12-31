<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Doctors | MediCare</title>
<link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
<div class="header">
  <a class="brand" href="../index.html">MediCare</a>
  <span class="user">Admin | <a href="authController.php">Log out</a></span>
</div>
<div class="topnav"><a class="nav-link" href="dashboardController.php">Dashboard</a><a class="nav-link" href="patientController.php">Patients</a><a class="nav-link nav-active" href="doctorController.php">Doctors</a><a class="nav-link" href="appointmentController.php">Appointments</a><a class="nav-link" href="reportController.php">Reports</a><a class="nav-link" href="settingsController.php">Settings</a></div>
<div class="page">
  <?php if ($msg) { ?><div class="notice"><?= htmlspecialchars($msg) ?></div><?php } ?>
  <?php if ($error) { ?><div class="error"><?= htmlspecialchars($error) ?></div><?php } ?>
  <div class="page-head">
    <div class="float-left"><h1>Doctors</h1><p class="muted" id="summary"></p></div>
    <div class="float-right"><a class="btn btn-primary" href="#form-area" onclick="newDoctor()">Add doctor</a></div>
  </div>

  <!-- The directory -->
  <div class="card">
    <div class="toolbar">
      <div class="tool"><label for="search">Search</label><input type="text" class="tool-input" id="search" placeholder="Name, specialization or ID" oninput="showDoctors()"></div>
      <div class="tool"><label for="filter-specialization">Specialization</label>
        <select class="tool-input" id="filter-specialization" onchange="showDoctors()">
          <option value="">All specializations</option>
          <option>Cardiology</option>
          <option>Dermatology</option>
          <option>ENT</option>
          <option>General Medicine</option>
          <option>Gynecology</option>
          <option>Neurology</option>
          <option>Orthopedics</option>
          <option>Pediatrics</option>
        </select></div>
      <div class="tool"><label for="filter-status">Status</label>
        <select class="tool-input" id="filter-status" onchange="showDoctors()">
          <option value="">All statuses</option>
          <option>Active</option>
          <option>On leave</option>
          <option>Inactive</option>
        </select></div>
      <div class="tool"><label for="filter-day">Available on</label>
        <select class="tool-input" id="filter-day" onchange="showDoctors()">
          <option value="">Any day</option>
          <option>Sun</option>
          <option>Mon</option>
          <option>Tue</option>
          <option>Wed</option>
          <option>Thu</option>
          <option>Fri</option>
          <option>Sat</option>
        </select></div>
      <div class="tool"><label for="sort-by">Sort by</label>
        <select class="tool-input" id="sort-by" onchange="showDoctors()">
          <option value="name-asc">Name A to Z</option>
          <option value="fee-asc">Fee, low to high</option>
          <option value="fee-desc">Fee, high to low</option>
          <option value="id">Doctor ID</option>
        </select></div>
    </div>
    <div class="card-body"><div class="row" id="doctor-list"></div></div>
  </div>

  <!-- The details of the doctor chosen with the View button -->
  <div class="card" id="details-area">
    <div class="card-header"><h2>Doctor details</h2></div>
    <div class="card-body" id="details-content"><p class="muted">Click View on a doctor to see the details here.</p></div>
  </div>

  <!-- The add / edit form -->
  <div class="card" id="form-area">
    <div class="card-header"><h2 id="form-title">Add doctor</h2></div>
    <div class="card-body">
      <form name="doctorForm" onsubmit="return saveDoctor()" method="post" action="doctorController.php">
        <input type="hidden" name="editId" value="0">
        <div class="form-row">
          <div class="col-full"><div class="field"><label for="fullName">Full name <span class="required">*</span></label><input type="text" class="input" id="fullName" name="fullName"><span class="error" id="error-fullName" name="error-fullName"></span></div></div>
          <div class="col-half"><div class="field"><label for="specialization">Specialization <span class="required">*</span></label>
            <select class="input" id="specialization" name="specialization">
              <option value="">Select specialization</option>
              <option>Cardiology</option>
              <option>Dermatology</option>
              <option>ENT</option>
              <option>General Medicine</option>
              <option>Gynecology</option>
              <option>Neurology</option>
              <option>Orthopedics</option>
              <option>Pediatrics</option>
            </select><span class="error" id="error-specialization" name="error-specialization"></span></div></div>
          <div class="col-half"><div class="field"><label for="status">Status <span class="required">*</span></label>
            <select class="input" id="status" name="status">
              <option>Active</option>
              <option>On leave</option>
              <option>Inactive</option>
            </select><span class="error" id="error-status" name="error-status"></span></div></div>
          <div class="col-half"><div class="field"><label for="phone">Phone <span class="required">*</span></label><input type="text" class="input" id="phone" name="phone"><span class="error" id="error-phone" name="error-phone"></span></div></div>
          <div class="col-half"><div class="field"><label for="email">Email <span class="required">*</span></label><input type="text" class="input" id="email" name="email"><span class="error" id="error-email" name="error-email"></span></div></div>
          <div class="col-full"><div class="field"><label for="consultationFee">Consultation fee (BDT) <span class="required">*</span></label><input type="number" class="input" id="consultationFee" name="consultationFee" min="0"><span class="error" id="error-consultationFee" name="error-consultationFee"></span></div></div>
          <div class="col-full"><div class="field">
            <label>Available days <span class="required">*</span></label>
            <span class="day-option"><input type="checkbox" id="day-Sun" name="day_Sun"> <label class="day-label" for="day-Sun">Sun</label></span>
              <span class="day-option"><input type="checkbox" id="day-Mon" name="day_Mon"> <label class="day-label" for="day-Mon">Mon</label></span>
              <span class="day-option"><input type="checkbox" id="day-Tue" name="day_Tue"> <label class="day-label" for="day-Tue">Tue</label></span>
              <span class="day-option"><input type="checkbox" id="day-Wed" name="day_Wed"> <label class="day-label" for="day-Wed">Wed</label></span>
              <span class="day-option"><input type="checkbox" id="day-Thu" name="day_Thu"> <label class="day-label" for="day-Thu">Thu</label></span>
              <span class="day-option"><input type="checkbox" id="day-Fri" name="day_Fri"> <label class="day-label" for="day-Fri">Fri</label></span>
              <span class="day-option"><input type="checkbox" id="day-Sat" name="day_Sat"> <label class="day-label" for="day-Sat">Sat</label></span>
              <br><span class="error" id="error-availableDays" name="error-availableDays"></span>
          </div></div>
        </div>
        <div class="form-buttons">
          <input type="submit" class="btn btn-primary" id="save-button" value="Save doctor">
          <button type="button" class="btn" onclick="newDoctor()">Clear form</button>
          <a class="btn" href="#top">Back to list</a>
        </div>
      </form>
    </div>
  </div>
</div>
<div class="footer">MediCare frontend prototype. All data is fictional.</div>
<form name="actionForm" method="post" action="doctorController.php">
  <input type="hidden" name="action"><input type="hidden" name="id"><input type="hidden" name="status">
</form>
<script src="../js/main.js"></script>
<script src="../js/data.js"></script>
<?= jsData("patients", $patients) ?><?= jsData("doctors", $doctors) ?><?= jsData("appointments", $appointments) ?>
<script src="../js/doctors.js"></script>
<script src="../js/php-bridge.js"></script>
<script>sendToPhp("doctorForm", "saveDoctor", "newDoctor");</script>
<script>showDoctors();</script>
</body>
</html>
