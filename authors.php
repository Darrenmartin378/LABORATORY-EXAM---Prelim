<?php
$page_title = "Authors - Lab Exam Library System";
include 'includes/header.php';
include 'config/database.php';
include 'includes/auth.php';

// Require authentication
requireAuth();

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Handle form submissions
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $name = $_POST['name'];
                $email = $_POST['email'];
                
                $query = "INSERT INTO Authors (Name, Email) VALUES (?, ?)";
                $stmt = $db->prepare($query);
                $stmt->execute([$name, $email]);
                $message = "Author added successfully!";
                break;
                
            case 'update':
                $id = $_POST['id'];
                $name = $_POST['name'];
                $email = $_POST['email'];
                
                $query = "UPDATE Authors SET Name=?, Email=? WHERE Author_ID=?";
                $stmt = $db->prepare($query);
                $stmt->execute([$name, $email, $id]);
                $message = "Author updated successfully!";
                break;
                
            case 'delete':
                $id = $_POST['id'];
                $query = "DELETE FROM Authors WHERE Author_ID=?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                $message = "Author deleted successfully!";
                break;
        }
    }
}

// Get all authors
$query = "SELECT * FROM Authors ORDER BY Name";
$stmt = $db->prepare($query);
$stmt->execute();
$authors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get author for editing
$edit_author = null;
if (isset($_GET['edit'])) {
    $query = "SELECT * FROM Authors WHERE Author_ID=?";
    $stmt = $db->prepare($query);
    $stmt->execute([$_GET['edit']]);
    $edit_author = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div class="container" style="margin-top: 2rem;">
    <h1 style="margin-bottom: 2rem; color: #333;">
        <i class="fas fa-user-edit"></i> Authors Management
    </h1>

    <?php if (isset($message)): ?>
        <div class="card" style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; margin-bottom: 2rem;">
            <div class="card-body">
                <?php echo $message; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Add/Edit Author Form -->
        <div class="col col-lg-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user-plus"></i> <?php echo $edit_author ? 'Edit Author' : 'Add New Author'; ?>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $edit_author ? 'update' : 'create'; ?>">
                        <?php if ($edit_author): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_author['Author_ID']; ?>">
                        <?php endif; ?>
                        
                        <div class="form-group">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" 
                                   value="<?php echo $edit_author ? htmlspecialchars($edit_author['Name']) : ''; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?php echo $edit_author ? htmlspecialchars($edit_author['Email']) : ''; ?>" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> <?php echo $edit_author ? 'Update Author' : 'Add Author'; ?>
                        </button>
                        
                        <?php if ($edit_author): ?>
                            <a href="authors.php" class="btn btn-warning">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- Authors List -->
        <div class="col col-lg-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-list"></i> Authors List
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($authors as $author): ?>
                                    <tr>
                                        <td><?php echo $author['Author_ID']; ?></td>
                                        <td><?php echo htmlspecialchars($author['Name']); ?></td>
                                        <td><?php echo htmlspecialchars($author['Email']); ?></td>
                                        <td>
                                            <a href="authors.php?edit=<?php echo $author['Author_ID']; ?>" 
                                               class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form method="POST" style="display: inline;" 
                                                  onsubmit="return confirm('Are you sure you want to delete this author?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $author['Author_ID']; ?>">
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
