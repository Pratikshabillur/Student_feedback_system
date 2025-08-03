<?php
session_start();
require_once "../includes/auth.php";

$auth = new Auth();
$auth->checkRole('admin');

$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Get all feedback with filtering options
$subject_id = isset($_GET['subject']) ? $_GET['subject'] : 'all';
$teacher_id = isset($_GET['teacher']) ? $_GET['teacher'] : 'all';
$rating = isset($_GET['rating']) ? $_GET['rating'] : 'all';

// Build SQL query based on filters
$sql = "SELECT f.*, s.name as subject_name, t.name as teacher_name, u.username as student_name 
        FROM feedback f 
        JOIN subjects s ON f.subject_id = s.id 
        JOIN teachers t ON f.teacher_id = t.id 
        JOIN users u ON f.student_id = u.id 
        WHERE 1=1";

$params = [];

if($subject_id !== 'all') {
    $sql .= " AND f.subject_id = ?";
    $params[] = $subject_id;
}

if($teacher_id !== 'all') {
    $sql .= " AND f.teacher_id = ?";
    $params[] = $teacher_id;
}

if($rating !== 'all') {
    $sql .= " AND f.rating = ?";
    $params[] = $rating;
}

$sql .= " ORDER BY f.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);

if($stmt) {
    foreach($params as $i => $param) {
        mysqli_stmt_bind_param($stmt, "i", $param);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, $sql);
}

// Get subjects and teachers for filters
$subjects_query = "SELECT * FROM subjects ORDER BY name";
$subjects_result = mysqli_query($conn, $subjects_query);

$teachers_query = "SELECT t.*, s.name as subject_name 
                  FROM teachers t 
                  JOIN subjects s ON t.subject_id = s.id 
                  ORDER BY t.name";
$teachers_result = mysqli_query($conn, $teachers_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Feedback - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="../../assets/css/styles.css" rel="stylesheet">
    <link href="../../assets/css/admin.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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

    <div class="admin-dashboard">
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3 class="mb-0">Admin Dashboard</h3>
            </div>
            <div class="sidebar-nav">
                <a href="dashboard.php" class="sidebar-item">
                    <i class="fas fa-home me-2"></i>Dashboard
                </a>
                <a href="view_feedback.php" class="sidebar-item active">
                    <i class="fas fa-comments me-2"></i>View Feedback
                </a>
                <a href="view_concerns.php" class="sidebar-item">
                    <i class="fas fa-exclamation-circle me-2"></i>View Concerns
                </a>
                <a href="manage_subjects.php" class="sidebar-item">
                    <i class="fas fa-book me-2"></i>Manage Subjects
                </a>
            </div>
        </nav>

        <main class="main-content">
            <div class="container">
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h2 class="mb-0">Feedback Management</h2>
                            <button class="btn btn-primary" id="toggleSidebar">
                                <i class="fas fa-bars"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <div class="filter-group animate-fade-in">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <select class="form-select" id="subjectFilter">
                                        <option value="all">All Subjects</option>
                                        <?php while($subject = mysqli_fetch_assoc($subjects_result)): ?>
                                            <option value="<?php echo $subject['id']; ?>"><?php echo $subject['name']; ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <select class="form-select" id="teacherFilter">
                                        <option value="all">All Teachers</option>
                                        <?php while($teacher = mysqli_fetch_assoc($teachers_result)): ?>
                                            <option value="<?php echo $teacher['id']; ?>"><?php echo $teacher['name']; ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <select class="form-select" id="ratingFilter">
                                        <option value="all">All Ratings</option>
                                        <option value="1">1 Star</option>
                                        <option value="2">2 Stars</option>
                                        <option value="3">3 Stars</option>
                                        <option value="4">4 Stars</option>
                                        <option value="5">5 Stars</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="feedback-table animate-fade-in">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Student</th>
                                            <th>Subject</th>
                                            <th>Teacher</th>
                                            <th>Rating</th>
                                            <th>Feedback</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($feedback = mysqli_fetch_assoc($result)): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($feedback['student_name']); ?></td>
                                                <td><?php echo htmlspecialchars($feedback['subject_name']); ?></td>
                                                <td><?php echo htmlspecialchars($feedback['teacher_name']); ?></td>
                                                <td>
                                                    <div class="rating-container">
                                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                                            <i class="fas fa-star <?php echo $i <= $feedback['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                                        <?php endfor; ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <button class="btn btn-link p-0" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#feedbackModal"
                                                            onclick="showFeedback('<?php echo addslashes($feedback['feedback']); ?>')">
                                                        View Feedback
                                                    </button>
                                                </td>
                                                <td><?php echo date('M d, Y', strtotime($feedback['created_at'])); ?></td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button class="btn btn-sm btn-outline-primary" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#editModal"
                                                                onclick="prepareEdit(<?php echo $feedback['id']; ?>)">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-danger" 
                                                                onclick="confirmDelete(<?php echo $feedback['id']; ?>)">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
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
        </main>
    </div>
                <form method="GET" class="mb-4">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="subject" class="form-label">Subject</label>
                            <select class="form-select" id="subject" name="subject">
                                <option value="all" <?php echo $subject_id === 'all' ? 'selected' : ''; ?>>All Subjects</option>
                                <?php while($subject = mysqli_fetch_assoc($subjects_result)): ?>
                                    <option value="<?php echo $subject['id']; ?>" 
                                            <?php echo $subject_id == $subject['id'] ? 'selected' : ''; ?>>
                                        <?php echo $subject['name']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="teacher" class="form-label">Teacher</label>
                            <select class="form-select" id="teacher" name="teacher">
                                <option value="all" <?php echo $teacher_id === 'all' ? 'selected' : ''; ?>>All Teachers</option>
                                <?php while($teacher = mysqli_fetch_assoc($teachers_result)): ?>
                                    <option value="<?php echo $teacher['id']; ?>" 
                                            <?php echo $teacher_id == $teacher['id'] ? 'selected' : ''; ?>>
                                        <?php echo $teacher['name']; ?> (<?php echo $teacher['subject_name']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="rating" class="form-label">Rating</label>
                            <select class="form-select" id="rating" name="rating">
                                <option value="all" <?php echo $rating === 'all' ? 'selected' : ''; ?>>All Ratings</option>
                                <option value="1" <?php echo $rating == '1' ? 'selected' : ''; ?>>1 - Poor</option>
                                <option value="2" <?php echo $rating == '2' ? 'selected' : ''; ?>>2 - Fair</option>
                                <option value="3" <?php echo $rating == '3' ? 'selected' : ''; ?>>3 - Good</option>
                                <option value="4" <?php echo $rating == '4' ? 'selected' : ''; ?>>4 - Very Good</option>
                                <option value="5" <?php echo $rating == '5' ? 'selected' : ''; ?>>5 - Excellent</option>
                            </select>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Subject</th>
                                <th>Teacher</th>
                                <th>Rating</th>
                                <th>Feedback</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($feedback = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($feedback['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($feedback['subject_name']); ?></td>
                                    <td><?php echo htmlspecialchars($feedback['teacher_name']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $feedback['rating'] >= 4 ? 'success' : 
                                            ($feedback['rating'] >= 3 ? 'warning' : 'danger');
                                        ?>">
                                            <?php echo $feedback['rating']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($feedback['feedback_text']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($feedback['created_at'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://kit.fontawesome.com/your-code.js" crossorigin="anonymous"></script>
    <script>
        // Sidebar toggle functionality
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('collapsed');
        });

        // Initialize Select2
        $(document).ready(function() {
            $('#subjectFilter, #teacherFilter, #ratingFilter').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });

            // Apply filters
            $('#subjectFilter, #teacherFilter, #ratingFilter').change(function() {
                const subject = $('#subjectFilter').val();
                const teacher = $('#teacherFilter').val();
                const rating = $('#ratingFilter').val();
                
                window.location.href = 'view_feedback.php?subject=' + subject + 
                                     '&teacher=' + teacher + 
                                     '&rating=' + rating;
            });
        });

        // Feedback modal functionality
        function showFeedback(feedback) {
            const modal = new bootstrap.Modal(document.getElementById('feedbackModal'));
            document.getElementById('feedbackContent').innerHTML = feedback;
            modal.show();
        }

        // Edit functionality
        function prepareEdit(id) {
            const modal = new bootstrap.Modal(document.getElementById('editModal'));
            // Add edit form initialization here
            modal.show();
        }

        // Delete confirmation
        function confirmDelete(id) {
            if (confirm('Are you sure you want to delete this feedback?')) {
                // Add delete functionality here
            }
        }
    </script>
        $(document).ready(function() {
            $('#subject, #teacher, #rating').select2();
        });
    </script>
</body>
</html>
