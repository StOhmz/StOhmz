<?php
session_start();
if (!isset($_SESSION["doctor_id"])) {
    header("Location: index.php");
}
include "php/db.php";
$doctor_id = $_SESSION["doctor_id"];

$query = "SELECT * FROM patients WHERE doctor_id = '$doctor_id'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctor Dashboard</title>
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
                <h2>Welcome, Dr. <?php echo $_SESSION["doctor_name"]; ?></h2>
                <h3>Your Patients</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><?php echo $row["name"]; ?></td>
                                <td><?php echo $row["email"]; ?></td>
                                <td>
                                    <a href="patient_details.php?id=<?php echo $row["id"]; ?>">View</a>
                                    <a href="php/delete_patient.php?id=<?php echo $row["id"]; ?>">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <hr>
                <h3>Register New Patient</h3>
                <form action="php/register_patient.php" method="post">
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" name="name" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" name="email" id="email" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" name="password" id="password" required>
                    </div>
                    <div class="form-group">
                        <label for="blood_pressure">Blood Pressure (mmHg, mg/dL):</label>
                        <input type="text" name="blood_pressure" id="blood_pressure" required>
                    </div>
                    <div class="form-group">
                        <label for="weight">Weight (kg, bpm):</label>
                        <input type="text" name="weight" id="weight" required>
                    </div>
                    <div class="form-group">
                        <button type="submit">Register</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
    <footer>
        <p>&copy; 2023 Hypertension Management System</p>
    </footer>
</body>
</html>
