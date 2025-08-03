<?php
session_start();
require_once "../includes/auth.php";

$auth = new Auth();
$auth->checkRole('admin');

$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Handle concern resolution
if(isset($_POST['resolve_concern'])) {
    $concern_id = $_POST['concern_id'];
    $resolution = $_POST['resolution'];
    
    $sql = "UPDATE concerns SET status = 'resolved', resolution = ? WHERE id = ?";
    
    if($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "si", $resolution, $concern_id);
        
        if(mysqli_stmt_execute($stmt)) {
            $success = "Concern resolved successfully!";
        } else {
            $error = "Error resolving concern";
        }
    }
}

// Get all concerns with filtering options
$status = isset($_GET['status']) ? $_GET['status'] : 'all';

$sql = "SELECT c.*, u.username as student_name 
        FROM concerns c 
        JOIN users u ON c.student_id = u.id 
        WHERE 1=1";

if($status !== 'all') {
    $sql .= " AND c.status = ?";
}

$sql .= " ORDER BY c.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);

if($stmt) {
    if($status !== 'all') {
        mysqli_stmt_bind_param($stmt, "s", $status);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Concerns - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .dashboard-container {
            padding: 20px;
        }
        .concern-card {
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
        <div class="card concern-card">
            <div class="card-header">
                <h5 class="card-title mb-0">View Concerns</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="mb-4">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="all" <?php echo $status === 'all' ? 'selected' : ''; ?>>All Status</option>
                                <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="resolved" <?php echo $status === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                            </select>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Concern</th>
                                <th>Status</th>
                                <th>Resolution</th>
                                <th>Actions</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($concern = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($concern['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($concern['concern_text']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $concern['status'] === 'resolved' ? 'success' : 'warning';
                                        ?>">
                                            <?php echo ucfirst($concern['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if($concern['resolution']): ?>
                                            <?php echo htmlspecialchars($concern['resolution']); ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($concern['status'] === 'pending'): ?>
                                            <button type="button" class="btn btn-primary btn-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#resolveModal<?php echo $concern['id']; ?>">
                                                Resolve
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($concern['created_at'])); ?></td>
                                </tr>

                                <!-- Resolve Modal -->
                                <div class="modal fade" id="resolveModal<?php echo $concern['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Resolve Concern</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST" action="">
                                                <div class="modal-body">
                                                    <input type="hidden" name="concern_id" value="<?php echo $concern['id']; ?>">
                                                    <div class="mb-3">
                                                        <label for="resolution" class="form-label">Resolution</label>
                                                        <textarea class="form-control" id="resolution" name="resolution" rows="3" required></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" name="resolve_concern" class="btn btn-primary">Resolve</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
