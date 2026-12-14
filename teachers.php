<?php 

include ("config/db_connect.php");

if (isset($_POST["delete"])) {
    $id_to_delete = mysqli_real_escape_string($conn, $_POST["id_to_delete"]);

    $sql = "DELETE FROM teachers WHERE id = $id_to_delete";

    if (mysqli_query($conn, $sql)) {
        header("Locations: teachers.php");
        exit();
    } else {
        echo "query error: ".mysqli_error($conn);
    }
}

$sql = "SELECT teachers.id, teachers.name, schools.name as school_name
FROM teachers
INNER JOIN schools ON schools.id = teachers.school_id";
$result = mysqli_query($conn,$sql);
$teachers = mysqli_fetch_all($result, MYSQLI_ASSOC);

mysqli_free_result($result);
mysqli_close($conn);

?>



<!DOCTYPE html>
<html>
<?php include('template/header.php') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
		<h3>Teachers</h3>
		<a href="add_teacher.php" class="btn btn-primary">+ Teacher</a>
	</div>

    <table class="table table-borderded bg-white">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>School Name</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>

        </thead>
        <tbody>
            <?php foreach ($teachers as $teacher): ?>
                <tr>
                    <td><?php echo $teacher['id']; ?> </td>
                     <td><?php echo htmlspecialchars($teacher['school_name']); ?> </td>
                     <td><?php echo htmlspecialchars($teacher['name']); ?> </td>
                     <td>
                    <a href="edit_teacher.php?id=<?php echo $teacher['id'];  ?>" class=" btn btn-sm btn-warning">Edit</a>
                    <form action="teachers.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this Teacher?');">
							<input type="hidden" name="id_to_delete" value="<?php echo $teacher['id']; ?>">
							<input type="submit" name="delete" value="Delete" class="btn btn-sm btn-danger">
					</form>
                </td>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>

    <?php include('template/footer.php') ?>

</html>