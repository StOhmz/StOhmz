<?php
session_start();
include "db.php";

if (isset($_SESSION["doctor_id"]) && isset($_GET["id"])) {
    $patient_id = $_GET["id"];
    $query = "DELETE FROM patients WHERE id = '$patient_id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header("Location: ../doctor_dashboard.php");
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>
