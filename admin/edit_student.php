<?php
include('../includes/db_connect.php');
include('../includes/header.php');

// Only admin can access
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

// Check if 'id' is passed
if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_students.php");
    exit();
}

$student_id = (int)$_GET['id'];

// Fetch student data
$query = mysqli_query($conn, "SELECT * FROM students WHERE student_id='$student_id'");
if(mysqli_num_rows($query) == 0) {
    echo "<div class='alert alert-danger'>Student not found!</div>";
    exit();
}
$student = mysqli_fetch_assoc($query);

// Handle form submission
$message = "";
if(isset($_POST['update_student'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $reg_no = mysqli_real_escape_string($conn, $_POST['reg_no']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); // optional

    // Optional: hash password if entered
    $password_sql = "";
    if(!empty($password)) {
        $password_sql = ", password='".mysqli_real_escape_string($conn, $password)."'";
    }

    $update = "UPDATE students SET 
                name='$name', 
                username='$username',
                department='$department',
                reg_no='$reg_no'
                $password_sql
               WHERE student_id='$student_id'";

    if(mysqli_query($conn, $update)) {
        $message = "<div class='alert alert-success'>✅ Student updated successfully!</div>";
        // Refresh student data
        $query = mysqli_query($conn, "SELECT * FROM students WHERE student_id='$student_id'");
        $student = mysqli_fetch_assoc($query);
    } else {
        $message = "<div class='alert alert-danger'>❌ Error updating student: ".mysqli_error($conn)."</div>";
    }
}
?>

<div class="container mt-4">
    <h3>Edit Student</h3>
    <?= $message ?>
    <form method="POST" class="card p-4 shadow-sm col-md-6 mx-auto">
        <div class="mb-3">
            <label class="form-label fw-bold">Full Name</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($student['name']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Username</label>
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($student['username']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Department</label>
            <input type="text" name="department" class="form-control" value="<?= htmlspecialchars($student['department']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Register Number</label>
            <input type="text" name="reg_no" class="form-control" value="<?= htmlspecialchars($student['reg_no']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Password (Leave blank if not changing)</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="d-flex justify-content-between">
            <a href="manage_students.php" class="btn btn-secondary px-4">Back</a>
            <button type="submit" name="update_student" class="btn btn-primary px-4">Update</button>
        </div>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
