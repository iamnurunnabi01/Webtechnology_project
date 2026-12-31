<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Appointments | MediCare</title>
<link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
<div class="header">
  <a class="brand" href="../index.html">MediCare</a>
  <span class="user">Admin | <a href="authController.php">Log out</a></span>
</div>
<div class="topnav"><a class="nav-link" href="dashboardController.php">Dashboard</a><a class="nav-link" href="patientController.php">Patients</a><a class="nav-link" href="doctorController.php">Doctors</a><a class="nav-link nav-active" href="appointmentController.php">Appointments</a><a class="nav-link" href="reportController.php">Reports</a><a class="nav-link" href="settingsController.php">Settings</a></div>
<div class="page">
  <?php if ($msg) { ?><div class="notice"><?= htmlspecialchars($msg) ?></div><?php } ?>
  <?php if ($error) { ?><div class="error"><?= htmlspecialchars($error) ?></div><?php } ?>
  <div class="page-head">
    <div class="float-left"><h1>Appointments</h1><p class="muted" id="summary"></p></div>
    <div class="float-right"><a class="btn btn-primary" href="#form-area" onclick="newAppointment()">New appointment</a></div>
  </div>

  <!-- The list -->
  <div class="card">
    <div class="toolbar">
      <div class="tool"><label for="search">Search</label><input type="text" class="tool-input" id="search" placeholder="Patient, doctor, ID or status" oninput="showAppointments()"></div>
      <div class="tool"><label for="filter-status">Status</label>
        <select class="tool-input" id="filter-status" onchange="showAppointments()">
          <option value="">All statuses</option>
          <option>Pending</option>
          <option>Confirmed</option>
          <option>Completed</option>
          <option>Cancelled</option>
        </select></div>
      <div class="tool"><label for="filter-doctor">Doctor</label>
        <select class="tool-input" id="filter-doctor" onchange="showAppointments()">
          <option value="">All doctors</option>
        </select></div>
      <div class="tool"><label for="sort-by">Sort by</label>
        <select class="tool-input" id="sort-by" onchange="showAppointments()">
          <option value="newest">Date, newest first</option>
          <option value="oldest">Date, oldest first</option>
          <option value="patient">Patient name</option>
          <option value="id">Appointment ID</option>
        </select></div>
    </div>
    <div class="table-wrap">
      <table class="list-table">
        <thead><tr><th>ID</th><th>Patient</th><th>Doctor</th><th>Date &amp; time</th><th>Status</th><th>Update status</th><th>Actions</th></tr></thead>
        <tbody id="appointments-body"></tbody>
      </table>
    </div>
  </div>

  <!-- The details of the appointment chosen with the View button -->
  <div class="card" id="details-area">
    <div class="card-header"><h2>Appointment details</h2></div>
    <div class="card-body" id="details-content"><p class="muted">Click View on an appointment to see the details here.</p></div>
  </div>

  <!-- The book / edit form -->
  <div class="card" id="form-area">
    <div class="card-header"><h2 id="form-title">New appointment</h2></div>
    <div class="card-body">
      <form name="appointmentForm" onsubmit="return saveAppointment()" method="post" action="appointmentController.php">
        <input type="hidden" name="editId" value="0">
        <div class="form-row">
          <div class="col-half"><div class="field"><label for="patientId">Patient <span class="required">*</span></label><select class="input" id="patientId" name="patientId"></select><span class="error" id="error-patientId" name="error-patientId"></span></div></div>
          <div class="col-half"><div class="field"><label for="doctorId">Doctor <span class="required">*</span></label><select class="input" id="doctorId" name="doctorId" onchange="showDoctorHint()"></select><div class="muted small" id="doctor-hint" name="doctor-hint"></div><span class="error" id="error-doctorId" name="error-doctorId"></span></div></div>
          <div class="col-half"><div class="field"><label for="date">Date <span class="required">*</span></label><input type="date" class="input" id="date" name="date"><span class="error" id="error-date" name="error-date"></span></div></div>
          <div class="col-half"><div class="field"><label for="time">Time <span class="required">*</span></label>
            <select class="input" id="time" name="time">
              <option value="">Select time</option>
              <option value="09:00">09:00 (9:00 AM)</option>
              <option value="09:30">09:30 (9:30 AM)</option>
              <option value="10:00">10:00 (10:00 AM)</option>
              <option value="10:30">10:30 (10:30 AM)</option>
              <option value="11:00">11:00 (11:00 AM)</option>
              <option value="11:30">11:30 (11:30 AM)</option>
              <option value="12:00">12:00 (12:00 PM)</option>
              <option value="12:30">12:30 (12:30 PM)</option>
              <option value="13:00">13:00 (1:00 PM)</option>
              <option value="13:30">13:30 (1:30 PM)</option>
              <option value="14:00">14:00 (2:00 PM)</option>
              <option value="14:30">14:30 (2:30 PM)</option>
              <option value="15:00">15:00 (3:00 PM)</option>
              <option value="15:30">15:30 (3:30 PM)</option>
              <option value="16:00">16:00 (4:00 PM)</option>
              <option value="16:30">16:30 (4:30 PM)</option>
              <option value="17:00">17:00 (5:00 PM)</option>
              <option value="17:30">17:30 (5:30 PM)</option>
            </select><span class="error" id="error-time" name="error-time"></span></div></div>
          <div class="col-half"><div class="field"><label for="reason">Visit type <span class="required">*</span></label>
            <select class="input" id="reason" name="reason">
              <option>Consultation</option>
              <option>Follow-up visit</option>
              <option>General check-up</option>
            </select><span class="error" id="error-reason" name="error-reason"></span></div></div>
          <div class="col-half"><div class="field"><label for="status">Status <span class="required">*</span></label>
            <select class="input" id="status" name="status">
              <option>Pending</option>
              <option>Confirmed</option>
              <option>Completed</option>
              <option>Cancelled</option>
            </select><span class="error" id="error-status" name="error-status"></span></div></div>
        </div>
        <div class="form-buttons">
          <input type="submit" class="btn btn-primary" id="save-button" value="Save appointment">
          <button type="button" class="btn" onclick="newAppointment()">Clear form</button>
          <a class="btn" href="#top">Back to list</a>
        </div>
      </form>
    </div>
  </div>
</div>
<div class="footer">MediCare frontend prototype. All data is fictional.</div>
<form name="actionForm" method="post" action="appointmentController.php">
  <input type="hidden" name="action"><input type="hidden" name="id"><input type="hidden" name="status">
</form>
<script src="../js/main.js"></script>
<script src="../js/data.js"></script>
<?= jsData("patients", $patients) ?><?= jsData("doctors", $doctors) ?><?= jsData("appointments", $appointments) ?>
<script src="../js/appointments.js"></script>
<script src="../js/php-bridge.js"></script>
<script>sendToPhp("appointmentForm", "saveAppointment", "newAppointment");</script>
<script>startAppointmentsPage();</script>
</body>
</html>
