<?php
require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/../model/patientModel.php";
require_once __DIR__ . "/../model/doctorModel.php";
require_once __DIR__ . "/../model/appointmentModel.php";

checkAdmin();

// Cancel button and status drop-down
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "status") {
    $status = $_POST["status"] ?? "";
    if (in_array($status, ["Pending", "Confirmed", "Completed", "Cancelled"])) {
        updateStatus((int) ($_POST["id"] ?? 0), $status);
        $_SESSION["msg"] = "Status updated";
    }
    $back = ($_POST["back"] ?? "") === "dashboard" ? "dashboardController.php" : "appointmentController.php";
    header("Location: " . $back);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $editId = (int) ($_POST["editId"] ?? 0);   // 0 means a new record
    $patientId = trim($_POST["patientId"] ?? "");
    $doctorId = trim($_POST["doctorId"] ?? "");
    $date = trim($_POST["date"] ?? "");
    $time = trim($_POST["time"] ?? "");
    $reason = trim($_POST["reason"] ?? "");
    $status = trim($_POST["status"] ?? "");

    $doctor = findDoctor((int) $doctorId);
    $day = DateTime::createFromFormat("Y-m-d", $date);

    if (!findPatient((int) $patientId)) {
        $error = "Choose a patient";
    } elseif (!$doctor || $doctor["status"] !== "Active") {
        $error = "Choose an active doctor";
    } elseif (!$day || $day->format("Y-m-d") !== $date) {
        $error = "Choose a valid date";
    } elseif (!preg_match('/^(09|1[0-7]):(00|30)$/', $time)) {
        $error = "Choose a valid time";
    } elseif (!in_array($reason, ["Consultation", "Follow-up visit", "General check-up"])) {
        $error = "Choose a visit type";
    } elseif (!in_array($status, ["Pending", "Confirmed", "Completed", "Cancelled"])) {
        $error = "Choose a status";
    } elseif (($status === "Pending" || $status === "Confirmed") && $date < date("Y-m-d")) {
        $error = "Date cannot be in the past";
    } elseif (!in_array($day->format("D"), explode(",", $doctor["available_days"]))) {
        $error = "Doctor does not work on that day";
    } elseif ($status !== "Cancelled" && slotTaken($doctorId, $date, $time, $editId)) {
        $error = "This time is already booked";
    } elseif ($editId > 0 ? updateAppointment($editId, $patientId, $doctorId, $date, $time, $reason, $status) : addAppointment($patientId, $doctorId, $date, $time, $reason, $status)) {
        $_SESSION["msg"] = $editId > 0 ? "Appointment updated" : "Appointment added";
        header("Location: appointmentController.php");
        exit;
    } else {
        $error = "Could not save";
    }
}

$patients = getPatients();
$doctors = getDoctors();
$appointments = getAppointments();

require __DIR__ . "/../view/appointments.php";
