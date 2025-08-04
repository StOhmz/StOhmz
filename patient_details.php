<?php
session_start();
if (!isset($_SESSION["doctor_id"])) {
    header("Location: index.php");
}
include "php/db.php";
$patient_id = $_GET["id"];

$query = "SELECT * FROM patients WHERE id = '$patient_id'";
$result = mysqli_query($conn, $query);
$patient = mysqli_fetch_assoc($result);

$query = "SELECT * FROM patient_records WHERE patient_id = '$patient_id' ORDER BY created_at DESC";
$records_result = mysqli_query($conn, $query);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

    $query = "INSERT INTO patient_records (patient_id, blood_pressure, weight, recommendation, drug, food, next_checkup) VALUES ('$patient_id', '$blood_pressure', '$weight', '$recommendation', '$drug', '$food', '$next_checkup')";
    mysqli_query($conn, $query);

    $query = "UPDATE patients SET blood_pressure = '$blood_pressure', weight = '$weight', recommendation = '$recommendation', drug = '$drug', food = '$food', next_checkup = '$next_checkup' WHERE id = '$patient_id'";
    mysqli_query($conn, $query);

    header("Location: patient_details.php?id=$patient_id");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Details</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
    <header>
        <h1>Hypertension Management System</h1>
        <div style="text-align:right; margin-top:-40px;">
            <a href="doctor_dashboard.php" style="color:white; text-decoration:none;">Back to Dashboard</a>
        </div>
    </header>
    <main>
        <div class="container">
            <div class="dashboard-box" style="width:100%">
                <h2>Patient: <?php echo $patient["name"]; ?></h2>
                <h3>Add New Record</h3>
                <form action="patient_details.php?id=<?php echo $patient_id; ?>" method="post">
                    <div class="form-group">
                        <label for="blood_pressure">Blood Pressure (mmHg, mg/dL):</label>
                        <input type="text" name="blood_pressure" id="blood_pressure" required>
                    </div>
                    <div class="form-group">
                        <label for="weight">Weight (kg, bpm):</label>
                        <input type="text" name="weight" id="weight" required>
                    </div>
                    <div class="form-group">
                        <button type="submit">Add Record</button>
                    </div>
                </form>
                <hr>
                <h3>Patient History</h3>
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
