<?php  
include("config/db_connect.php");

if(isset($_POST["delete"])){
    $id_to_delete = mysqli_real_escape_string($conn, $_POST["id_to_delete"]);

    $sql = "DELETE FROM schools WHERE id = '$id_to_delete'";

    if(mysqli_query($conn, $sql)){
        header("Location: schools.php");
        exit();
    }else{ 
        echo "query error: ". mysqli_error($conn);
     }
}


$sql = "SELECT * FROM schools";
$result = mysqli_query($conn, $sql);

$schools = mysqli_fetch_all($result, MYSQLI_ASSOC);

mysqli_free_result($result);
mysqli_close($conn);

?>


<!DOCTYPE html>
<html>
<?php include('template/header.php') ?>





<div class="d-flex justify-content-between align-items-center mb-3">
		<h3>Schools</h3>
		<a href="add_school.php" class="btn btn-primary">+ Add School</a>
	</div>

    <table class="table table-borderded bg-white">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>

        </thead>
        <tbody>
            <?php foreach ($schools as $school): ?>
                <tr>
                    <td><?php echo $school['id']; ?> </td>
                     <td><?php echo htmlspecialchars($school['name']); ?> </td>
                     <td>
                    <a href="edit_school.php?id=<?php echo $school['id'];  ?>" class=" btn btn-sm btn-warning">Edit</a>
                    <form action="schools.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this school?');">
							<input type="hidden" name="id_to_delete" value="<?php echo $school['id']; ?>">
							<input type="submit" name="delete" value="Delete" class="btn btn-sm btn-danger">
					</form>
                </td>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>

    <?php include('template/footer.php') ?>

</html>