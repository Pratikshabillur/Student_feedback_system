<?php
session_start();
require_once "../includes/auth.php";

$auth = new Auth();
$auth->checkRole('admin');

$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Handle teacher addition
if(isset($_POST['add_teacher'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject_id = $_POST['subject_id'];
    
    $sql = "INSERT INTO teachers (name, email, subject_id) VALUES (?, ?, ?)";
    
    if($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $subject_id);
        
        if(mysqli_stmt_execute($stmt)) {
            $success = "Teacher added successfully!";
        } else {
            $error = "Error adding teacher";
        }
    }
}

// Handle teacher deletion
if(isset($_GET['delete_teacher'])) {
    $teacher_id = $_GET['delete_teacher'];
    
    $sql = "DELETE FROM teachers WHERE id = ?";
    
    if($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $teacher_id);
        
        if(mysqli_stmt_execute($stmt)) {
            $success = "Teacher deleted successfully!";
        } else {
            $error = "Error deleting teacher";
        }
    }
}

// Get all teachers and subjects
$teachers_query = "SELECT t.*, s.name as subject_name 
                  FROM teachers t 
                  JOIN subjects s ON t.subject_id = s.id 
                  ORDER BY t.name";
$teachers_result = mysqli_query($conn, $teachers_query);

$subjects_query = "SELECT * FROM subjects ORDER BY name";
$subjects_result = mysqli_query($conn, $subjects_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Teachers - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .dashboard-container {
            padding: 20px;
        }
        .manage-card {
            margin-bottom: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Student Feedback System</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-item nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-item nav-link" href="../includes/logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container dashboard-container">
        <div class="row">
            <div class="col-md-6">
                <div class="card manage-card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Add New Teacher</h5>
                    </div>
                    <div class="card-body">
                        <?php if(isset($success)): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Teacher Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <select class="form-select" id="subject" name="subject_id" required>
                                    <option value="">Select a subject</option>
                                    <?php while($subject = mysqli_fetch_assoc($subjects_result)): ?>
                                        <option value="<?php echo $subject['id']; ?>">
                                            <?php echo $subject['name']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <button type="submit" name="add_teacher" class="btn btn-primary">Add Teacher</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card manage-card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Teachers List</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Subject</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($teacher = mysqli_fetch_assoc($teachers_result)): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($teacher['name']); ?></td>
                                            <td><?php echo htmlspecialchars($teacher['email']); ?></td>
                                            <td><?php echo htmlspecialchars($teacher['subject_name']); ?></td>
                                            <td>
                                                <a href="?delete_teacher=<?php echo $teacher['id']; ?>" 
                                                   class="btn btn-danger btn-sm" 
                                                   onclick="return confirm('Are you sure you want to delete this teacher?')">
                                                    Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
