<?php
session_start();
require_once "../includes/auth.php";

$auth = new Auth();
$auth->checkRole('admin');

$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Handle subject addition
if(isset($_POST['add_subject'])) {
    $name = $_POST['name'];
    
    $sql = "INSERT INTO subjects (name) VALUES (?)";
    
    if($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $name);
        
        if(mysqli_stmt_execute($stmt)) {
            $success = "Subject added successfully!";
        } else {
            $error = "Error adding subject";
        }
    }
}

// Handle subject deletion
if(isset($_GET['delete_subject'])) {
    $subject_id = $_GET['delete_subject'];
    
    // First check if subject is being taught by any teacher
    $check_query = "SELECT COUNT(*) as count FROM teachers WHERE subject_id = ?";
    $stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt, "i", $subject_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $count = mysqli_fetch_assoc($result)['count'];
    
    if($count > 0) {
        $error = "Cannot delete subject as it is being taught by teachers";
    } else {
        $sql = "DELETE FROM subjects WHERE id = ?";
        
        if($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "i", $subject_id);
            
            if(mysqli_stmt_execute($stmt)) {
                $success = "Subject deleted successfully!";
            } else {
                $error = "Error deleting subject";
            }
        }
    }
}

// Get all subjects
$subjects_query = "SELECT * FROM subjects ORDER BY name";
$subjects_result = mysqli_query($conn, $subjects_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Subjects - Admin Dashboard</title>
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
                        <h5 class="card-title mb-0">Add New Subject</h5>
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
                                <label for="name" class="form-label">Subject Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <button type="submit" name="add_subject" class="btn btn-primary">Add Subject</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card manage-card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Subjects List</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($subject = mysqli_fetch_assoc($subjects_result)): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($subject['name']); ?></td>
                                            <td>
                                                <a href="?delete_subject=<?php echo $subject['id']; ?>" 
                                                   class="btn btn-danger btn-sm" 
                                                   onclick="return confirm('Are you sure you want to delete this subject?')">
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
