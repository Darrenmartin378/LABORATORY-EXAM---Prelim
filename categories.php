<?php
$page_title = "Categories - Lab Exam Library System";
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
                $description = $_POST['description'];
                
                $query = "INSERT INTO Book_Categories (Description) VALUES (?)";
                $stmt = $db->prepare($query);
                $stmt->execute([$description]);
                $message = "Category added successfully!";
                break;
                
            case 'update':
                $id = $_POST['id'];
                $description = $_POST['description'];
                
                $query = "UPDATE Book_Categories SET Description=? WHERE Category_ID=?";
                $stmt = $db->prepare($query);
                $stmt->execute([$description, $id]);
                $message = "Category updated successfully!";
                break;
                
            case 'delete':
                $id = $_POST['id'];
                $query = "DELETE FROM Book_Categories WHERE Category_ID=?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                $message = "Category deleted successfully!";
                break;
        }
    }
}

// Get all categories
$query = "SELECT * FROM Book_Categories ORDER BY Description";
$stmt = $db->prepare($query);
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get category for editing
$edit_category = null;
if (isset($_GET['edit'])) {
    $query = "SELECT * FROM Book_Categories WHERE Category_ID=?";
    $stmt = $db->prepare($query);
    $stmt->execute([$_GET['edit']]);
    $edit_category = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div class="container" style="margin-top: 2rem;">
    <h1 style="margin-bottom: 2rem; color: #333;">
        <i class="fas fa-tags"></i> Categories Management
    </h1>

    <?php if (isset($message)): ?>
        <div class="card" style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; margin-bottom: 2rem;">
            <div class="card-body">
                <?php echo $message; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Add/Edit Category Form -->
        <div class="col col-lg-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-tag"></i> <?php echo $edit_category ? 'Edit Category' : 'Add New Category'; ?>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $edit_category ? 'update' : 'create'; ?>">
                        <?php if ($edit_category): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_category['Category_ID']; ?>">
                        <?php endif; ?>
                        
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <input type="text" name="description" class="form-control" 
                                   value="<?php echo $edit_category ? htmlspecialchars($edit_category['Description']) : ''; ?>" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> <?php echo $edit_category ? 'Update Category' : 'Add Category'; ?>
                        </button>
                        
                        <?php if ($edit_category): ?>
                            <a href="categories.php" class="btn btn-warning">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- Categories List -->
        <div class="col col-lg-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-list"></i> Categories List
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td><?php echo $category['Category_ID']; ?></td>
                                        <td><?php echo htmlspecialchars($category['Description']); ?></td>
                                        <td>
                                            <a href="categories.php?edit=<?php echo $category['Category_ID']; ?>" 
                                               class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form method="POST" style="display: inline;" 
                                                  onsubmit="return confirm('Are you sure you want to delete this category?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $category['Category_ID']; ?>">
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
