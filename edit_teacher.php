<?php

	include('config/db_connect.php');


	$errors = array('school_id' => '', 'name' => '');

	// get all schools for the dropdown
	$result = mysqli_query($conn, 'SELECT id, name FROM schools');
	$schools = mysqli_fetch_all($result, MYSQLI_ASSOC);

	// UPDATE the teacher when the form is submitted
	if(isset($_POST['submit'])){

		// check school
		if(empty($_POST['school_id'])){
			$errors['school_id'] = 'Please choose a school';
		}

		// check names
		if(empty($_POST['name'])){
			$errors['name'] = 'Name is required';
		}
		

		if(!array_filter($errors)){
			// escape sql chars
			$id = mysqli_real_escape_string($conn, $_POST['id']);
			$school_id = mysqli_real_escape_string($conn, $_POST['school_id']);
			$name = mysqli_real_escape_string($conn, $_POST['name']);
			

			$sql = "UPDATE teachers SET school_id = '$school_id', name = '$name' id = '$id'";
		}

		// if there are errors, show what the user typed
		$teacher = $_POST;

	} elseif(isset($_GET['id'])){

		// get the teacher to edit
		$id = mysqli_real_escape_string($conn, $_GET['id']);
		$sql = "SELECT * FROM teachers WHERE id = '$id'";
		$result = mysqli_query($conn, $sql);
		$teacher = mysqli_fetch_assoc($result);
		mysqli_free_result($result);
	}

	mysqli_close($conn);

?>

<!DOCTYPE html>
<html>

	<?php include('templates/header.php'); ?>

	<?php if(!empty($teacher)): ?>
		<div class="card shadow-sm mx-auto" style="max-width: 500px;">
			<div class="card-body">
				<h4 class="text-center mb-3">Edit Teacher</h4>
				<form action="edit_teacher.php" method="POST">
					<input type="hidden" name="id" value="<?php echo $teacher['id']; ?>">
					<div class="mb-3">
						<label class="form-label">School</label>
						<select name="school_id" class="form-select">
							<option value="">-- Choose school --</option>
							<?php foreach($schools as $school): ?>
								<option value="<?php echo $school['id']; ?>" <?php if($teacher['school_id'] == $school['id']) echo 'selected'; ?>>
									<?php echo htmlspecialchars($school['name']); ?>
								</option>
							<?php endforeach; ?>
						</select>
						<div class="text-danger"><?php echo $errors['school_id']; ?></div>
					</div>
					<div class="mb-3">
						<label class="form-label">First Name</label>
						<input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($teacher['name']) ?>">
						<div class="text-danger"><?php echo $errors['name']; ?></div>
					</div>
					<input type="submit" name="submit" value="Update" class="btn btn-primary">
					<a href="teachers.php" class="btn btn-secondary">Cancel</a>
				</form>
			</div>
		</div>
	<?php else: ?>
		<h5 class="text-center">No such teacher exists.</h5>
	<?php endif; ?>

	<?php include('templates/footer.php'); ?>

</html>
