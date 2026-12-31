<?php
session_start();

$msg = $_SESSION["msg"] ?? "";
unset($_SESSION["msg"]);
$error = "";

function checkLogin()
{
    if (empty($_SESSION["user"])) {
        header("Location: authController.php");
        exit;
    }
}

// Admin pages: a patient or doctor is sent to their own appointments
function checkAdmin()
{
    checkLogin();
    if (($_SESSION["role"] ?? "") !== "admin") {
        header("Location: myController.php");
        exit;
    }
}

// Sends database records to the existing JavaScript arrays
function jsData($name, $rows)
{
    foreach ($rows as &$row) {
        foreach ($row as &$value) {
            if (is_string($value)) {
                $value = htmlspecialchars($value, ENT_NOQUOTES);
            }
        }
    }
    // the JavaScript needs ids and fees as numbers
    return "<script>$name = " . json_encode($rows, JSON_NUMERIC_CHECK | JSON_HEX_TAG) . ";</script>\n";
}
