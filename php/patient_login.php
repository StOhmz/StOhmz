<?php
session_start();
include "db.php";

if (isset($_POST["email"]) && isset($_POST["password"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $query = "SELECT * FROM patients WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION["patient_id"] = $row["id"];
        $_SESSION["patient_name"] = $row["name"];
        header("Location: ../patient_dashboard.php");
    } else {
        echo "Invalid email or password";
    }
}
?>
