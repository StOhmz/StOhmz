<!DOCTYPE html>
<html>
<head>
	<title>Hypertension Management System</title>
	<link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
	<header>
		<h1>Hypertension Management System</h1>
	</header>
	<main>
		<div class="container">
			<div class="login-box">
				<h2>Doctor Login</h2>
				<form action="php/doctor_login.php" method="post">
					<div class="form-group">
						<label for="email">Email:</label>
						<input type="email" name="email" id="email" required>
					</div>
					<div class="form-group">
						<label for="password">Password:</label>
						<input type="password" name="password" id="password" required>
					</div>
					<div class="form-group">
						<button type="submit">Login</button>
					</div>
				</form>
			</div>
			<div class="login-box">
				<h2>Patient Login</h2>
				<form action="php/patient_login.php" method="post">
					<div class="form-group">
						<label for="email">Email:</label>
						<input type="email" name="email" id="email" required>
					</div>
					<div class="form-group">
						<label for="password">Password:</label>
						<input type="password" name="password" id="password" required>
					</div>
					<div class="form-group">
						<button type="submit">Login</button>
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
