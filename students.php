<?php 

include ("config/db_connect.php");

if (isset($_POST["delete"])) { 
    $id_to_delete = mysqli_real_escape_string($conn, $_POST["id_to_delete"]);

    $sql = "DELETE FROM students WHERE id = $id_to_delete";

    if(mysqli_query($conn, $sql)) {
        header("locations: students.php");
        exit();
    }else{
        echo "query error: ". mysqli_error($conn);
    }
 }

$sql = "SELECT students.id, students.name, students.gender, schools.name as school_name, teachers.name as teacher_name 
FROM students
INNER JOIN schools ON schools.id = students.school_id
INNER JOIN teachers ON teachers.id = students.teacher_id";
$result = mysqli_query($conn,$sql);
$students = mysqli_fetch_all($result, MYSQLI_ASSOC);

mysqli_free_result($result);
mysqli_close($conn);

?>


<!DOCTYPE html>
<html>
<?php include('template/header.php') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
		<h3>Students</h3>
		<a href="add_student.php" class="btn btn-primary">+ Student</a>
	</div>

    <table class="table table-borderded bg-white">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>School Name</th>
                <th>Teacher Name</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>

        </thead>
        <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?php echo $student['id']; ?> </td>
                    <td><?php echo htmlspecialchars($student['school_name']); ?> </td>
                    <td><?php echo htmlspecialchars($student['teacher_name']); ?> </td>
                     <td><?php echo htmlspecialchars($student['name']); ?> </td>
                     <td>
                    <a href="edit_student.php?id=<?php echo $student['id'];  ?>" class=" btn btn-sm btn-warning">Edit</a>
                    <form action="students.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this Student?');">
							<input type="hidden" name="id_to_delete" value="<?php echo $student['id']; ?>">
							<input type="submit" name="delete" value="Delete" class="btn btn-sm btn-danger">
					</form>
                </td>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>

    <?php include('template/footer.php') ?>

</html>