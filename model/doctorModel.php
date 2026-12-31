<?php
require_once __DIR__ . "/db.php";

function getDoctors()
{
    // DEMO QUERY (keep the AS names, the JavaScript uses them)
    $result = mysqli_query(getConnection(), "SELECT id, full_name AS fullName, specialization, phone, email,
        available_days AS availableDays, consultation_fee AS consultationFee, status FROM doctors");
    $doctors = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $row["availableDays"] = explode(",", $row["availableDays"]);
        $doctors[] = $row;
    }
    return $doctors;
}

function findDoctor($id)
{
    $conn = getConnection();
    // DEMO QUERY
    $stmt = mysqli_prepare($conn, "SELECT status, available_days FROM doctors WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function doctorEmailExists($email, $id = 0)
{
    $conn = getConnection();
    // DEMO QUERY
    $stmt = mysqli_prepare($conn, "SELECT id FROM doctors WHERE email = ? AND id <> ?");
    mysqli_stmt_bind_param($stmt, "si", $email, $id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) !== null;
}

function addDoctor($name, $specialization, $phone, $email, $days, $fee, $status)
{
    $conn = getConnection();
    // DEMO QUERY
    $stmt = mysqli_prepare($conn, "INSERT INTO doctors (full_name, specialization, phone, email, available_days, consultation_fee, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssssds", $name, $specialization, $phone, $email, $days, $fee, $status);
    return mysqli_stmt_execute($stmt);
}

function updateDoctor($id, $name, $specialization, $phone, $email, $days, $fee, $status)
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "UPDATE doctors SET full_name = ?, specialization = ?, phone = ?, email = ?, available_days = ?, consultation_fee = ?, status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "sssssdsi", $name, $specialization, $phone, $email, $days, $fee, $status, $id);
    return mysqli_stmt_execute($stmt);
}

function deleteDoctor($id)
{
    $conn = getConnection();
    // Their appointments are deleted first, because they point to this doctor
    foreach (["DELETE FROM appointments WHERE doctor_id = ?", "DELETE FROM doctors WHERE id = ?",
              "DELETE FROM users WHERE role = 'doctor' AND linked_id = ?"] as $sql) {
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    }
}
