<?php
$page_title = "Librarian - Lab Exam Library System";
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
                $type_id = $_POST['type_id'];
                
                $query = "INSERT INTO Librarian (Name, Email, Type_ID) VALUES (?, ?, ?)";
                $stmt = $db->prepare($query);
                $stmt->execute([$name, $email, $type_id]);
                $message = "Librarian added successfully!";
                break;
                
            case 'update':
                $id = $_POST['id'];
                $name = $_POST['name'];
                $email = $_POST['email'];
                $type_id = $_POST['type_id'];
                
                $query = "UPDATE Librarian SET Name=?, Email=?, Type_ID=? WHERE Lib_ID=?";
                $stmt = $db->prepare($query);
                $stmt->execute([$name, $email, $type_id, $id]);
                $message = "Librarian updated successfully!";
                break;
                
            case 'delete':
                $id = $_POST['id'];
                $query = "DELETE FROM Librarian WHERE Lib_ID=?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                $message = "Librarian deleted successfully!";
                break;
        }
    }
}

// Get all librarians
$query = "SELECT * FROM Librarian ORDER BY Name";
$stmt = $db->prepare($query);
$stmt->execute();
$librarians = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get librarian for editing
$edit_librarian = null;
if (isset($_GET['edit'])) {
    $query = "SELECT * FROM Librarian WHERE Lib_ID=?";
    $stmt = $db->prepare($query);
    $stmt->execute([$_GET['edit']]);
    $edit_librarian = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Librarian types
$librarian_types = [
    1 => 'Head Librarian',
    2 => 'Assistant Librarian',
    3 => 'Library Staff'
];
?>

<div class="container" style="margin-top: 2rem;">
    <h1 style="margin-bottom: 2rem; color: #333;">
        <i class="fas fa-user-tie"></i> Librarian Management
    </h1>

    <?php if (isset($message)): ?>
        <div class="card" style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; margin-bottom: 2rem;">
            <div class="card-body">
                <?php echo $message; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Add/Edit Librarian Form -->
        <div class="col col-lg-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user-plus"></i> <?php echo $edit_librarian ? 'Edit Librarian' : 'Add New Librarian'; ?>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $edit_librarian ? 'update' : 'create'; ?>">
                        <?php if ($edit_librarian): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_librarian['Lib_ID']; ?>">
                        <?php endif; ?>
                        
                        <div class="form-group">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" 
                                   value="<?php echo $edit_librarian ? htmlspecialchars($edit_librarian['Name']) : ''; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?php echo $edit_librarian ? htmlspecialchars($edit_librarian['Email']) : ''; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Type</label>
                            <select name="type_id" class="form-control" required>
                                <option value="">Select Type</option>
                                <?php foreach ($librarian_types as $id => $type): ?>
                                    <option value="<?php echo $id; ?>" 
                                            <?php echo ($edit_librarian && $edit_librarian['Type_ID'] == $id) ? 'selected' : ''; ?>>
                                        <?php echo $type; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> <?php echo $edit_librarian ? 'Update Librarian' : 'Add Librarian'; ?>
                        </button>
                        
                        <?php if ($edit_librarian): ?>
                            <a href="librarian.php" class="btn btn-warning">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- Librarians List -->
        <div class="col col-lg-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-list"></i> Librarians List
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Type</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($librarians as $librarian): ?>
                                    <tr>
                                        <td><?php echo $librarian['Lib_ID']; ?></td>
                                        <td><?php echo htmlspecialchars($librarian['Name']); ?></td>
                                        <td><?php echo htmlspecialchars($librarian['Email']); ?></td>
                                        <td>
                                            <span class="btn btn-info btn-sm">
                                                <?php echo $librarian_types[$librarian['Type_ID']] ?? 'Unknown'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="librarian.php?edit=<?php echo $librarian['Lib_ID']; ?>" 
                                               class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form method="POST" style="display: inline;" 
                                                  onsubmit="return confirm('Are you sure you want to delete this librarian?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $librarian['Lib_ID']; ?>">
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
