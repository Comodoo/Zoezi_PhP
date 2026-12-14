<?php

	include('config/db_connect.php');

	$errors = array('school_id' => '',  'name' => '', 'gender' => '', 'teahcer_id' => '');

	// get schools and teachers for the dropdowns
	$result = mysqli_query($conn, 'SELECT id, name FROM schools ');
	$schools = mysqli_fetch_all($result, MYSQLI_ASSOC);

	$result = mysqli_query($conn, 'SELECT teachers.id, teachers.name, schools.name AS school_name
								   FROM teachers JOIN schools ON schools.id = teachers.school_id
								   ');
	$teachers = mysqli_fetch_all($result, MYSQLI_ASSOC);

	// UPDATE the student when the form is submitted
	if(isset($_POST['submit'])){

		$id = mysqli_real_escape_string($conn, $_POST['id']);

		// check school
		if(empty($_POST['school_id'])){
			$errors['school_id'] = 'Please choose a school';
		}

        if(empty($_POST['teacher_id'])){
            $errors['teacher_id'] = 'Please choose a teacher';
        }

		// check names
		if(empty($_POST['name'])){
			$errors['name'] = 'First name is required';
		}
		if(empty($_POST['last_name'])){
			$errors['last_name'] = 'Last name is required';
		}

		// check gender
		if(!isset($_POST['gender']) || ($_POST['gender'] != 'Male' && $_POST['gender'] != 'Female')){
			$errors['gender'] = 'Please choose gender';
		}

		if(!array_filter($errors)){
			// escape sql chars
			$school_id = mysqli_real_escape_string($conn, $_POST['school_id']);
            $teacher_id = mysqli_real_escape_string($conn, $_POST['teacher_id']);
			$name = mysqli_real_escape_string($conn, $_POST['name']);
			$gender = mysqli_real_escape_string($conn, $_POST['gender']);
			

			$sql = "UPDATE students SET school_id = '$school_id', teacher_id = $teacher_id,
					name = '$name', gender = '$gender' WHERE id = '$id'";
				
					

			if(mysqli_query($conn, $sql)){
				header('Location: students.php');
				exit();
			} else {
				echo 'query error: '. mysqli_error($conn);
			}
		}

		// if there are errors, show what the user typed
		$student = $_POST;
		if(!isset($student['gender'])) $student['gender'] = '';

	} elseif(isset($_GET['id'])){

		// get the student to edit
		$id = mysqli_real_escape_string($conn, $_GET['id']);
		$sql = "SELECT * FROM students WHERE id = '$id'";
		$result = mysqli_query($conn, $sql);
		$student = mysqli_fetch_assoc($result);
		mysqli_free_result($result);
	}

	mysqli_close($conn);

?>

<!DOCTYPE html>
<html>

	<?php include('template/header.php'); ?>

	<?php if(!empty($student)): ?>
		<div class="card shadow-sm mx-auto" style="max-width: 600px;">
			<div class="card-body">
				<h4 class="text-center mb-3">Edit Student</h4>
				<form action="edit_student.php" method="POST">
					<input type="hidden" name="id" value="<?php echo $student['id']; ?>">
					
					<div class="row">
						<div class="col-md-6 mb-3">
							<label class="form-label"> Name</label>
							<input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($student['name']) ?>">
							<div class="text-danger"><?php echo $errors['name']; ?></div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 mb-3">
							<label class="form-label">Gender</label>
							<select name="gender" class="form-select">
								<option value="">-- Choose --</option>
								<option value="Male" <?php if($student['gender'] == 'Male') echo 'selected'; ?>>Male</option>
								<option value="Female" <?php if($student['gender'] == 'Female') echo 'selected'; ?>>Female</option>
							</select>
							<div class="text-danger"><?php echo $errors['gender']; ?></div>
						</div>
						
					</div>
					<div class="mb-3">
						<label class="form-label">School</label>
						<select name="school_id" class="form-select">
							<option value="">-- Choose school --</option>
							<?php foreach($schools as $school): ?>
								<option value="<?php echo $school['id']; ?>" <?php if($student['school_id'] == $school['id']) echo 'selected'; ?>>
									<?php echo htmlspecialchars($school['name']); ?>
								</option>
							<?php endforeach; ?>
						</select>
						<div class="text-danger"><?php echo $errors['school_id']; ?></div>
					</div>
					
					<input type="submit" name="submit" value="Update" class="btn btn-primary">
					<a href="students.php" class="btn btn-secondary">Cancel</a>
				</form>
			</div>
		</div>
	<?php else: ?>
		<h5 class="text-center">No such student exists.</h5>
	<?php endif; ?>

	<?php include('template/footer.php'); ?>

</html>
