<?php
function getConnection()
{
    static $conn = null;   // connect only once

    if ($conn === null) {
        try {
            // XAMPP defaults: server, username, password, database name
            $conn = mysqli_connect("localhost", "root", "", "medicare");
        } catch (mysqli_sql_exception $e) {
            die("Connection failed");
        }
    }
    return $conn;
}
