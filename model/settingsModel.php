<?php
require_once __DIR__ . "/db.php";

// The settings table has only one row (id 1)
function getSettings()
{
    // DEMO QUERY
    $result = mysqli_query(getConnection(), "SELECT hospital_name, phone, email, address FROM settings WHERE id = 1");
    return mysqli_fetch_assoc($result);
}

function saveSettings($name, $phone, $email, $address)
{
    $conn = getConnection();
    // DEMO QUERY (adds the row the first time, changes it after that)
    $stmt = mysqli_prepare($conn, "REPLACE INTO settings (id, hospital_name, phone, email, address) VALUES (1, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $name, $phone, $email, $address);
    return mysqli_stmt_execute($stmt);
}
