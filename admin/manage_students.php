<?php
include('../includes/db_connect.php');
include('../includes/header.php');

// Only admin can access
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

// Fetch all students
$result = mysqli_query($conn, "SELECT * FROM students ORDER BY student_id DESC");
?>

<h2>Manage Students</h2>
<a href="add_student.php" class="btn btn-success mb-3">Add Student</a>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Username</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['student_id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['username'] ?></td>
            <td>
                <a href="edit_student.php?id=<?= $row['student_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                <a href="delete_student.php?id=<?= $row['student_id'] ?>" class="btn btn-danger btn-sm" 
                   onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include('../includes/footer.php'); ?>
