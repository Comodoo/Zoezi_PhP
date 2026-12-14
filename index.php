<?php
include("config/db_connect.php");

$result = mysqli_query($conn, 'SELECT COUNT(*) AS total FROM schools');
$total_school = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn,'SELECT COUNT(*) AS total FROM teachers');
$total_teacher = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn,'SELECT COUNT(*) AS total FROM students');
$total_student = mysqli_fetch_assoc($result)['total'];


mysqli_close($conn);

?>

<!DOCTYPE html>
<html>
    <?php include('template/header.php'); ?>

    <h3 class="mb-4">Dashboard</h3>
    <div class="row">
		<div class="col-md-4 mb-3">
			<div class="card text-bg-primary">
				<div class="card-body">
					<h6>SCHOOLS</h6>
					<h2><?php $total_school; ?></h2>
					<a href="schools.php" class="text-white">View schools</a>
				</div>
			</div>
		</div>
		<div class="col-md-4 mb-3">
			<div class="card text-bg-success">
				<div class="card-body">
					<h6>TEACHERS</h6>
					<h2><?php echo $total_teacher; ?></h2>
					<a href="teachers.php" class="text-white">View teachers</a>
				</div>
			</div>
		</div>
		<div class="col-md-4 mb-3">
			<div class="card text-bg-warning">
				<div class="card-body">
					<h6>STUDENTS</h6>
					<h2><?php echo $total_student; ?></h2>
					<a href="students.php" class="text-dark">View students</a>
				</div>
			</div>
		</div>
	</div>

	<?php include('template/footer.php'); ?>
</html>