<?php

	include('config/db_connect.php');
    $school_id = $name = $gender =  $teacher_id ='';
    $errors = array('school_id' => '', 'name' => '', 'gender' => '', 'teacher_id' => '');

    $sql = 'SELECT id, name FROM schools';
    $result = mysqli_query($conn, $sql);
    $schools = mysqli_fetch_all($result, MYSQLI_ASSOC);


    $sql = 'SELECT id, name FROM teachers';
    $result = mysqli_query($conn, $sql);
    $teachers = mysqli_fetch_all($result, MYSQLI_ASSOC);

    if (isset($_POST['submit'])) {
        if(empty($_POST['school_id'])) {
            $errors['school_id'] = 'Select School name';
        }else{
            $school_id = $_POST['school_id'];
        }
        if(empty($_POST['teacher_id'])) {
            $errors['teacher_id'] = 'Select Teacher name';
        }else{
            $teacher_id = $_POST['teacher_id'];
        }
        if(empty($_POST['name'])) {
            $errors['name'] = 'Teacher Name is required';
        }else {
            $name = $_POST['name'];
        }
        if(empty($_POST['gender'])) {
            $errors['gender'] = 'Select gender';
        }else {
            $gender = $_POST['gender'];
        }
        

        if(!array_filter($errors)) {
        
        $school_id = mysqli_real_escape_string($conn, $school_id);
        $teacher_id = mysqli_real_escape_string($conn, $teacher_id);
        $name = mysqli_real_escape_string($conn, $name);
        $gender = mysqli_real_escape_string($conn, $gender);

        $sql = "INSERT INTO students(school_id, name, gender, teacher_id) VALUES ('$school_id', '$name', '$gender', '$teacher_id')";

        if(mysqli_query($conn, $sql)) {
            header("Location: students.php");
            exit();
        }else {
            echo "query error: " . mysqli_error($conn);
        }
    }
	
    }
?>

<!DOCTYPE html>
<html>

	<?php include('template/header.php'); ?>

	<div class="card shadow-sm mx-auto" style="max-width: 500px;">
		<div class="card-body">
			<h4 class="text-center mb-3">Add a Teacher</h4>
			<form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
                <div class="mb-3">
					<label class="form-label">School</label>
					<select name="school_id" class="form-select">
						<option value="">-- Choose school --</option>
						<?php foreach($schools as $school): ?>
							<option value="<?php echo $school['id']; ?>" <?php if($school_id == $school['id']) echo 'selected'; ?>>
								<?php echo htmlspecialchars($school['name']); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<div class="text-danger"><?php echo $errors['school_id']; ?></div>
				</div>
                <div class="mb-3">
					<label class="form-label">Teacher</label>
					<select name="teacher_id" class="form-select">
						<option value="">-- Choose teacher --</option>
						<?php foreach($teachers as $teacher): ?>
							<option value="<?php echo $teacher['id']; ?>" <?php if($teacher_id == $teacher['id']) echo 'selected'; ?>>
								<?php echo htmlspecialchars($teacher['name']); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<div class="text-danger"><?php echo $errors['teacher_id']; ?></div>
				</div>
                <div class="mb-3">
					<label class="form-label">student Name</label>
					<input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name) ?>">
					<div class="text-danger"><?php echo $errors['name']; ?></div>
				</div>
				
                <div class="col-md-4 mb-3">
						<label class="form-label">Gender</label>
						<select name="gender" class="form-select">
							<option value="">-- Choose --</option>
							<option value="Male" <?php if($gender == 'Male') echo 'selected'; ?>>Male</option>
							<option value="Female" <?php if($gender == 'Female') echo 'selected'; ?>>Female</option>
						</select>
						<div class="text-danger"><?php echo $errors['gender']; ?></div>
					</div>
				
				<input type="submit" name="submit" value="Save" class="btn btn-primary">
				<a href="students.php" class="btn btn-secondary">Cancel</a>
			</form>
		</div>
	</div>

	<?php include('template/footer.php'); ?>

</html>
