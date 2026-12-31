<?php
require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/../model/patientModel.php";
require_once __DIR__ . "/../model/doctorModel.php";
require_once __DIR__ . "/../model/appointmentModel.php";

checkAdmin();

$patients = getPatients();
$doctors = getDoctors();
$appointments = getAppointments();

require __DIR__ . "/../view/dashboard.php";
