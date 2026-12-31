/* settings.js - checks the three forms of the settings page before they are sent to PHP */

function validateProfile() {
  var name = document.getElementById("name").value.trim();
  var email = document.getElementById("email").value.trim();

  startValidation(["name", "email"]);

  if (name.length < 2) {
    addError("name", "Enter at least 2 characters.");
  }
  if (isValidEmail(email) == false) {
    addError("email", "Enter a valid email, like name@example.com.");
  }
  return formValid;
}

function validatePassword() {
  var current = document.getElementById("currentPassword").value;
  var newPassword = document.getElementById("newPassword").value;
  var confirmPassword = document.getElementById("confirmPassword").value;

  startValidation(["currentPassword", "newPassword", "confirmPassword"]);

  if (current == "") {
    addError("currentPassword", "Enter your current password.");
  }
  if (newPassword.length < 6) {
    addError("newPassword", "Use at least 6 characters.");
  }
  if (confirmPassword != newPassword) {
    addError("confirmPassword", "The new passwords do not match.");
  }
  return formValid;
}

function validateHospital() {
  var name = document.getElementById("hospitalName").value.trim();
  var phone = document.getElementById("phone").value.trim();
  var email = document.getElementById("hospitalEmail").value.trim();

  startValidation(["hospitalName", "phone", "hospitalEmail", "address"]);

  if (name.length < 2) {
    addError("hospitalName", "Enter the hospital name.");
  }
  if (isValidPhone(phone) == false) {
    addError("phone", "Enter a valid phone number.");
  }
  if (isValidEmail(email) == false) {
    addError("hospitalEmail", "Enter a valid email.");
  }
  return formValid;
}
