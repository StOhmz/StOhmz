<?php
session_start();
include "db.php";

if (isset($_POST["email"]) && isset($_POST["password"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $query = "SELECT * FROM doctors WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION["doctor_id"] = $row["id"];
        $_SESSION["doctor_name"] = $row["name"];
        header("Location: ../doctor_dashboard.php");
    } else {
        echo "Invalid email or password";
    }
}
?>
