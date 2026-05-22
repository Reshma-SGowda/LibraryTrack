<?php
// admin/add_student.php

// Start session safely (avoid duplicate session_start warnings)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database and header
include('../includes/db_connect.php');
include('../includes/header.php');

// Ensure admin is logged in (optional — remove if you don’t want redirection)
if (!isset($_SESSION['admin_id'])) {
    // Comment out this line if you don't want to redirect
    // header("Location: ../index.php");
    // exit();
}

$message = "";

// Handle form submission
if (isset($_POST['add_student'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $reg_no = mysqli_real_escape_string($conn, $_POST['reg_no']);

    // Check if username already exists
    $check = mysqli_query($conn, "SELECT * FROM students WHERE username='$username'");
    
    if ($check && mysqli_num_rows($check) > 0) {
        $message = "<div class='alert alert-warning'>Username already exists!</div>";
    } else {
        // Insert new student
        $query = "INSERT INTO students (name, username, password, department, reg_no) 
                  VALUES ('$name', '$username', '$password', '$department', '$reg_no')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            $message = "<div class='alert alert-success'>✅ Student added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>❌ Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<div class="container mt-4">
    <h3 class="mb-4 text-center">Add New Student</h3>
    <?php echo $message; ?>

    <form method="POST" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Student Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Department</label>
            <input type="text" name="department" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Register Number</label>
            <input type="text" name="reg_no" class="form-control" required>
        </div>

        <button type="submit" name="add_student" class="btn btn-primary">Add Student</button>
        <a href="manage_student.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
