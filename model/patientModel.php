<?php
require_once __DIR__ . "/db.php";

function getPatients()
{
    // DEMO QUERY (keep the AS names)
    $result = mysqli_query(getConnection(), "SELECT id, full_name AS fullName, age, gender, phone, email, address FROM patients");
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function findPatient($id)
{
    $conn = getConnection();
    // DEMO QUERY
    $stmt = mysqli_prepare($conn, "SELECT id FROM patients WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function patientExists($name, $phone, $id = 0)
{
    $conn = getConnection();
    // DEMO QUERY
    $stmt = mysqli_prepare($conn, "SELECT id FROM patients WHERE full_name = ? AND phone = ? AND id <> ?");
    mysqli_stmt_bind_param($stmt, "ssi", $name, $phone, $id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) !== null;
}

function addPatient($name, $age, $gender, $phone, $email, $address)
{
    $conn = getConnection();
    // DEMO QUERY
    $stmt = mysqli_prepare($conn, "INSERT INTO patients (full_name, age, gender, phone, email, address) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sissss", $name, $age, $gender, $phone, $email, $address);
    return mysqli_stmt_execute($stmt);
}

function updatePatient($id, $name, $age, $gender, $phone, $email, $address)
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "UPDATE patients SET full_name = ?, age = ?, gender = ?, phone = ?, email = ?, address = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "sissssi", $name, $age, $gender, $phone, $email, $address, $id);
    return mysqli_stmt_execute($stmt);
}

function deletePatient($id)
{
    $conn = getConnection();
    // Their appointments are deleted first, because they point to this patient
    foreach (["DELETE FROM appointments WHERE patient_id = ?", "DELETE FROM patients WHERE id = ?",
              "DELETE FROM users WHERE role = 'patient' AND linked_id = ?"] as $sql) {
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    }
}
