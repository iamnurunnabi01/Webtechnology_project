/* reports.js - totals counted from the appointments between two dates */

var VISIT_TYPES = ["Consultation", "Follow-up visit", "General check-up"];
var GENDERS = ["Male", "Female", "Other"];

// The appointments inside the chosen dates. An empty box means "no limit".
// Dates are written as YYYY-MM-DD, so comparing them as text gives the right order.
function appointmentsInRange() {
  var from = document.getElementById("from-date").value;
  var to = document.getElementById("to-date").value;
  var result = [];

  for (var i = 0; i < appointments.length; i++) {
    var date = appointments[i].date;
    if ((from == "" || date >= from) && (to == "" || date <= to)) {
      result.push(appointments[i]);
    }
  }
  return result;
}

// How many records have this value? Example: countWhere(list, "status", "Pending")
function countWhere(list, key, value) {
  var count = 0;
  for (var i = 0; i < list.length; i++) {
    if (list[i][key] == value) {
      count++;
    }
  }
  return count;
}

// Table rows with a name and a number
function countRows(names, list, key) {
  var html = "";
  for (var i = 0; i < names.length; i++) {
    html += "<tr><td>" + names[i] + "</td><td>" + countWhere(list, key, names[i]) + "</td></tr>";
  }
  return html;
}

// One row for each doctor. Returns the rows and the total income.
// Income uses the doctor's current fee and counts only completed appointments.
function showDoctorReport(list) {
  var html = "";
  var totalIncome = 0;

  for (var i = 0; i < doctors.length; i++) {
    var total = 0;
    var completed = 0;

    for (var j = 0; j < list.length; j++) {
      if (list[j].doctorId == doctors[i].id) {
        total++;
        if (list[j].status == "Completed") {
          completed++;
        }
      }
    }

    var income = completed * doctors[i].consultationFee;
    totalIncome = totalIncome + income;

    html += "<tr><td>" + doctors[i].fullName + "</td><td>" + doctors[i].specialization + "</td>";
    html += "<td>" + total + "</td><td>" + completed + "</td><td>" + income + "</td></tr>";
  }

  if (doctors.length == 0) {
    html = '<tr><td colspan="5" class="empty">No doctors yet.</td></tr>';
  }
  document.getElementById("doctor-body").innerHTML = html;
  return totalIncome;
}

function showReports() {
  var list = appointmentsInRange();

  document.getElementById("summary").innerHTML = "Showing " + list.length + " of " + appointments.length + " appointments.";
  document.getElementById("stat-total").innerHTML = list.length;
  document.getElementById("stat-completed").innerHTML = countWhere(list, "status", "Completed");
  document.getElementById("stat-cancelled").innerHTML = countWhere(list, "status", "Cancelled");
  document.getElementById("stat-income").innerHTML = showDoctorReport(list);

  document.getElementById("status-body").innerHTML = countRows(APPOINTMENT_STATUSES, list, "status");
  document.getElementById("reason-body").innerHTML = countRows(VISIT_TYPES, list, "reason");
  document.getElementById("gender-body").innerHTML = countRows(GENDERS, patients, "gender");
}

function clearDates() {
  document.getElementById("from-date").value = "";
  document.getElementById("to-date").value = "";
  showReports();
}
