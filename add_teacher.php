<?php

	include('config/db_connect.php');
    $school_id = $name = '';
    $errors = array('school_id' => '', 'name' => '');

    $sql = 'SELECT id, name FROM schools';
    $result = mysqli_query($conn, $sql);
    $schools = mysqli_fetch_all($result, MYSQLI_ASSOC);

    if (isset($_POST['submit'])) {
        if(empty($_POST['school_id'])) {
            $errors['school_id'] = 'Select School name';
        }else{
            $school_id = $_POST['school_id'];
        }

        if(empty($_POST['name'])) {
            $errors['name'] = 'Teacher Name is required';
        }else {
            $name = $_POST['name'];
        }
        

        if(!array_filter($errors)) {
        
        $school_id = mysqli_real_escape_string($conn, $school_id);
        $name = mysqli_real_escape_string($conn, $name);

        $sql = "INSERT INTO teachers(school_id, name) VALUES ('$school_id', '$name')";

        if(mysqli_query($conn, $sql)) {
            header("Location: teachers.php");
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
					<label class="form-label">Teacher Name</label>
					<input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name) ?>">
					<div class="text-danger"><?php echo $errors['name']; ?></div>
				</div>
				
				<input type="submit" name="submit" value="Save" class="btn btn-primary">
				<a href="teachers.php" class="btn btn-secondary">Cancel</a>
			</form>
		</div>
	</div>

	<?php include('template/footer.php'); ?>

</html>
