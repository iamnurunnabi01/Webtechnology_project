<?php
require_once __DIR__ . "/db.php";

function getAppointments()
{
    // DEMO QUERY (keep the AS names)
    $result = mysqli_query(getConnection(), "SELECT id, patient_id AS patientId, doctor_id AS doctorId, appointment_date AS date,
        TIME_FORMAT(appointment_time, '%H:%i') AS time, status, reason FROM appointments");
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function slotTaken($doctorId, $date, $time, $id = 0)
{
    $conn = getConnection();
    // DEMO QUERY
    $stmt = mysqli_prepare($conn, "SELECT id FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? AND status <> 'Cancelled' AND id <> ?");
    mysqli_stmt_bind_param($stmt, "issi", $doctorId, $date, $time, $id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) !== null;
}

function addAppointment($patientId, $doctorId, $date, $time, $reason, $status)
{
    $conn = getConnection();
    // DEMO QUERY
    $stmt = mysqli_prepare($conn, "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason, status) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iissss", $patientId, $doctorId, $date, $time, $reason, $status);
    return mysqli_stmt_execute($stmt);
}

function updateAppointment($id, $patientId, $doctorId, $date, $time, $reason, $status)
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "UPDATE appointments SET patient_id = ?, doctor_id = ?, appointment_date = ?, appointment_time = ?, reason = ?, status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "iissssi", $patientId, $doctorId, $date, $time, $reason, $status, $id);
    return mysqli_stmt_execute($stmt);
}

function updateStatus($id, $status)
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "UPDATE appointments SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    return mysqli_stmt_execute($stmt);
}

// Only the appointments of one patient or one doctor
function getMyAppointments($role, $id)
{
    $conn = getConnection();
    $column = $role === "doctor" ? "a.doctor_id" : "a.patient_id";
    $stmt = mysqli_prepare($conn, "SELECT a.id, p.full_name AS patient, d.full_name AS doctor, a.appointment_date AS date,
        TIME_FORMAT(a.appointment_time, '%H:%i') AS time, a.reason, a.status
        FROM appointments a
        JOIN patients p ON p.id = a.patient_id
        JOIN doctors d ON d.id = a.doctor_id
        WHERE $column = ?
        ORDER BY a.appointment_date DESC, a.appointment_time DESC");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}
