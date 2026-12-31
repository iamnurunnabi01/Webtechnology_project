/* Sends add, edit, delete and status changes to PHP, so they stay after a refresh.
   The functions below replace the demo ones that only changed the arrays. */

function sendToPhp(formName, saveName, resetName) {
  document.forms[formName].onsubmit = function () {
    this.editId.value = editingId;   // 0 = new record
    var realAlert = window.alert;
    var realReset = window[resetName];
    window.alert = function () {};
    window[resetName] = function () {};
    window[saveName]();            // runs the existing validation
    window.alert = realAlert;
    window[resetName] = realReset;
    return formValid;              // true = submit to PHP
  };
}

// Fills the hidden form and sends it
function sendAction(action, id, status) {
  var form = document.forms["actionForm"];
  form.elements["action"].value = action;
  form.elements["id"].value = id;
  form.elements["status"].value = status;
  form.submit();
}

function deletePatient(id) {
  if (confirm("Delete this patient and their appointments?")) {
    sendAction("delete", id, "");
  }
}

function deleteDoctor(id) {
  if (confirm("Delete this doctor and their appointments?")) {
    sendAction("delete", id, "");
  }
}

// Uses the existing rules first, and saves only if the change was allowed
function saveStatus(id, newStatus) {
  var oldStatus = findById(appointments, id).status;
  setAppointmentStatus(id, newStatus);
  if (findById(appointments, id).status != oldStatus) {
    sendAction("status", id, newStatus);
    return true;
  }
  return false;
}

// Appointments page
function changeAppointmentStatus(id) {
  if (saveStatus(id, document.getElementById("status-" + id).value) == false) {
    showAppointments();
  }
}

function cancelAppointment(id) {
  saveStatus(id, "Cancelled");
}

// Dashboard
function changeStatus(id) {
  if (saveStatus(id, document.getElementById("status-" + id).value) == false) {
    showDashboard();
  }
}
