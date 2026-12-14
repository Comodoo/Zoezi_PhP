<?php

	include('config/db_connect.php');
    $name = '';
    $errors = array('name' => '');

    if (isset($_POST['submit'])) {
        if(empty($_POST['name'])) {
            $errors['name'] = 'School Name is required';
        }else {
            $name = $_POST['name'];
        }

        if(!array_filter($errors)) {

        $name = mysqli_real_escape_string($conn, $_POST['name']);

        $sql = "INSERT INTO schools(name) VALUES ('$name')";

        if(mysqli_query($conn, $sql)) {
            header("Location: schools.php");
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
			<h4 class="text-center mb-3">Add a School</h4>
			<form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
				<div class="mb-3">
					<label class="form-label">School Name</label>
					<input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name) ?>">
					<div class="text-danger"><?php echo $errors['name']; ?></div>
				</div>
				
				<input type="submit" name="submit" value="Save" class="btn btn-primary">
				<a href="schools.php" class="btn btn-secondary">Cancel</a>
			</form>
		</div>
	</div>

	<?php include('template/footer.php'); ?>

</html>
