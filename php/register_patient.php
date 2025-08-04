<?php
session_start();
include "db.php";

if (isset($_SESSION["doctor_id"])) {
    $doctor_id = $_SESSION["doctor_id"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $blood_pressure = $_POST["blood_pressure"];
    $weight = $_POST["weight"];

    // CDSS Logic
    $bp_values = explode("/", $blood_pressure);
    $systolic = (int)$bp_values[0];
    $diastolic = (int)$bp_values[1];

    $recommendation = "";
    $drug = "";
    $food = "";

    if ($systolic < 120 && $diastolic < 80) {
        $recommendation = "Normal blood pressure. Maintain a healthy lifestyle.";
        $drug = "None";
        $food = "A balanced diet rich in fruits, vegetables, and whole grains.";
    } elseif (($systolic >= 120 && $systolic <= 129) && $diastolic < 80) {
        $recommendation = "Elevated blood pressure. Lifestyle changes are recommended.";
        $drug = "None";
        $food = "Reduce sodium intake, limit alcohol, and increase physical activity.";
    } elseif (($systolic >= 130 && $systolic <= 139) || ($diastolic >= 80 && $diastolic <= 89)) {
        $recommendation = "Hypertension Stage 1. Lifestyle changes and medication may be needed.";
        $drug = "Thiazide diuretics, ACE inhibitors, or ARBs.";
        $food = "DASH diet: fruits, vegetables, low-fat dairy, and reduced saturated and total fat.";
    } elseif ($systolic >= 140 || $diastolic >= 90) {
        $recommendation = "Hypertension Stage 2. Lifestyle changes and medication are recommended.";
        $drug = "Combination of two or more antihypertensive medications.";
        $food = "Strict adherence to the DASH diet and low sodium intake.";
    } elseif ($systolic > 180 || $diastolic > 120) {
        $recommendation = "Hypertensive Crisis. Seek immediate medical attention.";
        $drug = "Intravenous medications.";
        $food = "N/A";
    }

    $next_checkup = date("Y-m-d", strtotime("+3 months"));

    $query = "INSERT INTO patients (name, email, password, doctor_id, blood_pressure, weight, recommendation, drug, food, next_checkup) VALUES ('$name', '$email', '$password', '$doctor_id', '$blood_pressure', '$weight', '$recommendation', '$drug', '$food', '$next_checkup')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $patient_id = mysqli_insert_id($conn);
        $query = "INSERT INTO patient_records (patient_id, blood_pressure, weight, recommendation, drug, food, next_checkup) VALUES ('$patient_id', '$blood_pressure', '$weight', '$recommendation', '$drug', '$food', '$next_checkup')";
        mysqli_query($conn, $query);
        header("Location: ../doctor_dashboard.php");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}
?>
