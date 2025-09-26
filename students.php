<?php
$page_title = "Students - Lab Exam Library System";
include 'includes/header.php';
include 'config/database.php';
include 'includes/auth.php';

requireAuth();

$database = new Database();
$db = $database->getConnection();

if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $name = $_POST['name'];
                $email = $_POST['email'];
                $username = $_POST['username'];
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                
                // Check if email already exists
                $check_query = "SELECT COUNT(*) FROM Students WHERE Email = ?";
                $check_stmt = $db->prepare($check_query);
                $check_stmt->execute([$email]);
                $email_exists = $check_stmt->fetchColumn();
                
                if ($email_exists > 0) {
                    $error = "Email already exists! Please use a different email address.";
                } else {
                    $query = "INSERT INTO Students (Name, Email, Username, Password) VALUES (?, ?, ?, ?)";
                    $stmt = $db->prepare($query);
                    $stmt->execute([$name, $email, $username, $password]);
                    $message = "Student added successfully!";
                }
                break;
                
            case 'update':
                $id = $_POST['id'];
                $name = $_POST['name'];
                $email = $_POST['email'];
                $username = $_POST['username'];
                
                // Check if email already exists for other students
                $check_query = "SELECT COUNT(*) FROM Students WHERE Email = ? AND Student_ID != ?";
                $check_stmt = $db->prepare($check_query);
                $check_stmt->execute([$email, $id]);
                $email_exists = $check_stmt->fetchColumn();
                
                if ($email_exists > 0) {
                    $error = "Email already exists! Please use a different email address.";
                } else {
                    $query = "UPDATE Students SET Name=?, Email=?, Username=? WHERE Student_ID=?";
                    $stmt = $db->prepare($query);
                    $stmt->execute([$name, $email, $username, $id]);
                    $message = "Student updated successfully!";
                }
                break;
                
            case 'delete':
                $id = $_POST['id'];
                $query = "DELETE FROM Students WHERE Student_ID=?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                $message = "Student deleted successfully!";
                break;
        }
    }
}

// Get all students
$query = "SELECT * FROM Students ORDER BY Name";
$stmt = $db->prepare($query);
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get student for editing
$edit_student = null;
if (isset($_GET['edit'])) {
    $query = "SELECT * FROM Students WHERE Student_ID=?";
    $stmt = $db->prepare($query);
    $stmt->execute([$_GET['edit']]);
    $edit_student = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div class="container" style="margin-top: 2rem;">
    <h1 style="margin-bottom: 2rem; color: #333;">
        <i class="fas fa-users"></i> Students Management
    </h1>

    <?php if (isset($message)): ?>
        <div class="card" style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; margin-bottom: 2rem;">
            <div class="card-body">
                <?php echo $message; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="card" style="background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; margin-bottom: 2rem;">
            <div class="card-body">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Add/Edit Student Form -->
        <div class="col col-lg-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user-plus"></i> <?php echo $edit_student ? 'Edit Student' : 'Add New Student'; ?>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $edit_student ? 'update' : 'create'; ?>">
                        <?php if ($edit_student): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_student['Student_ID']; ?>">
                        <?php endif; ?>
                        
                        <div class="form-group">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" 
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['Name']) : ''; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['Email']) : ''; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" 
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['Username']) : ''; ?>" required>
                        </div>
                        
                        <?php if (!$edit_student): ?>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <?php endif; ?>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> <?php echo $edit_student ? 'Update Student' : 'Add Student'; ?>
                        </button>
                        
                        <?php if ($edit_student): ?>
                            <a href="students.php" class="btn btn-warning">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- Students List -->
        <div class="col col-lg-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-list"></i> Students List
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Username</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td><?php echo $student['Student_ID']; ?></td>
                                        <td><?php echo htmlspecialchars($student['Name']); ?></td>
                                        <td><?php echo htmlspecialchars($student['Email']); ?></td>
                                        <td><?php echo htmlspecialchars($student['Username']); ?></td>
                                        <td>
                                            <a href="students.php?edit=<?php echo $student['Student_ID']; ?>" 
                                               class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form method="POST" style="display: inline;" 
                                                  onsubmit="return confirm('Are you sure you want to delete this student?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $student['Student_ID']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
