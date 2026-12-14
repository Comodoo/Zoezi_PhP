<head>
	<title>School Management</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
		<div class="container">
			<a href="index.php" class="navbar-brand">School MS</a>
			<ul class="navbar-nav ms-auto flex-row gap-3">
				<<?php # if(isset($_SESSION['user_id'])): ?> 
					<?php #if($_SESSION['role'] == 'admin'): ?>
						<!-- admin menu -->
						<li class="nav-item"><a class="nav-link" href="schools.php">Schools</a></li>
						<li class="nav-item"><a class="nav-link" href="teachers.php">Teachers</a></li>
						<li class="nav-item"><a class="nav-link" href="students.php">Students</a></li>
					<?php # else: ?>
						<!-- teacher menu -->
						<li class="nav-item"><a class="nav-link" href="my_students.php">My Students</a></li>
					<?php # endif; ?>
					<li class="nav-item"><span class="nav-link text-white">Hello <?php echo htmlspecialchars($_SESSION['name']); ?></span></li>
					<li class="nav-item"><a class="btn btn-light btn-sm mt-1" href="logout.php">Logout</a></li>
				<?php # else: ?>
					<li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
					<li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
				<?php # endif; ?>
			</ul>
		</div>
	</nav>
	<div class="container">