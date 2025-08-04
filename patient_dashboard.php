<?php
session_start();
if (!isset($_SESSION["patient_id"])) {
    header("Location: index.php");
}
include "php/db.php";
$patient_id = $_SESSION["patient_id"];

$query = "SELECT * FROM patients WHERE id = '$patient_id'";
$result = mysqli_query($conn, $query);
$patient = mysqli_fetch_assoc($result);

$query = "SELECT * FROM patient_records WHERE patient_id = '$patient_id' ORDER BY created_at DESC";
$records_result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Dashboard</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
    <header>
        <h1>Hypertension Management System</h1>
        <div style="text-align:right; margin-top:-40px;">
            <a href="php/logout.php" style="color:white; text-decoration:none;">Logout</a>
        </div>
    </header>
    <main>
        <div class="container">
            <div class="dashboard-box" style="width:100%">
                <h2>Welcome, <?php echo $_SESSION["patient_name"]; ?></h2>
                <h3>Your Medical Records</h3>
                <?php while ($row = mysqli_fetch_assoc($records_result)) { ?>
                <div class="record-box">
                    <h4>Record from <?php echo $row["created_at"]; ?></h4>
                    <p><strong>Blood Pressure:</strong> <?php echo $row["blood_pressure"]; ?></p>
                    <p><strong>Weight:</strong> <?php echo $row["weight"]; ?></p>
                    <p><strong>Recommendation:</strong> <?php echo $row["recommendation"]; ?></p>
                    <p><strong>Prescribed Drug:</strong> <?php echo $row["drug"]; ?></p>
                    <p><strong>Prescribed Food:</strong> <?php echo $row["food"]; ?></p>
                    <p><strong>Next Check-up:</strong> <?php echo $row["next_checkup"]; ?></p>
                </div>
                <?php } ?>
            </div>
        </div>
    </main>
    <footer>
        <p>&copy; 2023 Hypertension Management System</p>
    </footer>
</body>
</html>
