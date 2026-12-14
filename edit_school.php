<?php

	include('config/db_connect.php');

	$errors = array('name' => '');

	// UPDATE the school when the form is submitted
	if(isset($_POST['submit'])){

		$id = mysqli_real_escape_string($conn, $_POST['id']);

		// check name
		if(empty($_POST['name'])){
			$errors['name'] = 'School name is required';
		}

		if(!array_filter($errors)){
			// escape sql chars
			$name = mysqli_real_escape_string($conn, $_POST['name']);
			

			$sql = "UPDATE schools SET name = '$name' WHERE id = $id";

			if(mysqli_query($conn, $sql)){
				header('Location: schools.php');
				exit();
			} else {
				echo 'query error: '. mysqli_error($conn);
			}
		}

		// if there are errors, show what the user typed
		$school = $_POST;

	} elseif(isset($_GET['id'])){

		// get the school to edit
		$id = mysqli_real_escape_string($conn, $_GET['id']);
		$sql = "SELECT * FROM schools WHERE id = '$id'";
		$result = mysqli_query($conn, $sql);
		$school = mysqli_fetch_assoc($result);
		mysqli_free_result($result);
	}

	mysqli_close($conn);

?>

<!DOCTYPE html>
<html>

	<?php include('template/header.php'); ?>

	<?php if(!empty($school)): ?>
		<div class="card shadow-sm mx-auto" style="max-width: 500px;">
			<div class="card-body">
				<h4 class="text-center mb-3">Edit School</h4>
				<form action="edit_school.php" method="POST">
					<input type="hidden" name="id" value="<?php echo $school['id']; ?>">
					<div class="mb-3">
						<label class="form-label">School Name</label>
						<input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($school['name']) ?>">
						<div class="text-danger"><?php echo $errors['name']; ?></div>
					</div>
					<input type="submit" name="submit" value="Update" class="btn btn-primary">
					<a href="schools.php" class="btn btn-secondary">Cancel</a>
				</form>
			</div>
		</div>
	<?php else: ?>
		<h5 class="text-center">No such school exists.</h5>
	<?php endif; ?>

	<?php include('template/footer.php'); ?>

</html>
