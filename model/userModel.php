<?php
require_once __DIR__ . "/db.php";

function findUser($email)
{
    $conn = getConnection();
    // DEMO QUERY
    $stmt = mysqli_prepare($conn, "SELECT id, name, password, role FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function getUser($id)
{
    $conn = getConnection();
    // DEMO QUERY
    $stmt = mysqli_prepare($conn, "SELECT name, email, password, role, linked_id FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function userEmailUsed($email, $id)
{
    $conn = getConnection();
    // DEMO QUERY (another user with the same email)
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? AND id <> ?");
    mysqli_stmt_bind_param($stmt, "si", $email, $id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) !== null;
}

function updateUser($id, $name, $email)
{
    $conn = getConnection();
    // DEMO QUERY
    $stmt = mysqli_prepare($conn, "UPDATE users SET name = ?, email = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $id);
    return mysqli_stmt_execute($stmt);
}

function updatePassword($id, $hash)
{
    $conn = getConnection();
    // DEMO QUERY
    $stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $hash, $id);
    return mysqli_stmt_execute($stmt);
}

// The patient or doctor that the admin has already added with this email and phone
function findPerson($role, $email, $phone)
{
    $conn = getConnection();
    $table = $role === "doctor" ? "doctors" : "patients";
    $stmt = mysqli_prepare($conn, "SELECT id, full_name FROM $table WHERE email = ? AND phone = ?");
    mysqli_stmt_bind_param($stmt, "ss", $email, $phone);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function hasAccount($role, $linkedId)
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE role = ? AND linked_id = ?");
    mysqli_stmt_bind_param($stmt, "si", $role, $linkedId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) !== null;
}

function addUser($name, $email, $hash, $role, $linkedId)
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, role, linked_id) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssi", $name, $email, $hash, $role, $linkedId);
    return mysqli_stmt_execute($stmt);
}
