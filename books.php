<?php
$page_title = "Books - Lab Exam Library System";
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
                $title = $_POST['title'];
                $author_id = $_POST['author_id'];
                $publisher = $_POST['publisher'];
                $edition = $_POST['edition'];
                $isbn = $_POST['isbn'];
                $category_id = $_POST['category_id'];
                
                $query = "INSERT INTO Books (Title, Author_ID, Publisher, Edition, ISBN, Category_ID) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $db->prepare($query);
                $stmt->execute([$title, $author_id, $publisher, $edition, $isbn, $category_id]);
                $message = "Book added successfully!";
                break;
                
            case 'update':
                $id = $_POST['id'];
                $title = $_POST['title'];
                $author_id = $_POST['author_id'];
                $publisher = $_POST['publisher'];
                $edition = $_POST['edition'];
                $isbn = $_POST['isbn'];
                $category_id = $_POST['category_id'];
                
                $query = "UPDATE Books SET Title=?, Author_ID=?, Publisher=?, Edition=?, ISBN=?, Category_ID=? WHERE Book_ID=?";
                $stmt = $db->prepare($query);
                $stmt->execute([$title, $author_id, $publisher, $edition, $isbn, $category_id, $id]);
                $message = "Book updated successfully!";
                break;
                
            case 'delete':
                $id = $_POST['id'];
                $query = "DELETE FROM Books WHERE Book_ID=?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                $message = "Book deleted successfully!";
                break;
        }
    }
}

// Get all books with author and category names
$query = "SELECT b.*, a.Name as AuthorName, bc.Description as CategoryName 
          FROM Books b 
          LEFT JOIN Authors a ON b.Author_ID = a.Author_ID 
          LEFT JOIN Book_Categories bc ON b.Category_ID = bc.Category_ID 
          ORDER BY b.Title";
$stmt = $db->prepare($query);
$stmt->execute();
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get authors for dropdown
$query = "SELECT * FROM Authors ORDER BY Name";
$stmt = $db->prepare($query);
$stmt->execute();
$authors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories for dropdown
$query = "SELECT * FROM Book_Categories ORDER BY Description";
$stmt = $db->prepare($query);
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get book for editing
$edit_book = null;
if (isset($_GET['edit'])) {
    $query = "SELECT * FROM Books WHERE Book_ID=?";
    $stmt = $db->prepare($query);
    $stmt->execute([$_GET['edit']]);
    $edit_book = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div class="container" style="margin-top: 2rem;">
    <h1 style="margin-bottom: 2rem; color: #333;">
        <i class="fas fa-book"></i> Books Management
    </h1>

    <?php if (isset($message)): ?>
        <div class="card" style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; margin-bottom: 2rem;">
            <div class="card-body">
                <?php echo $message; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Add/Edit Book Form -->
        <div class="col col-lg-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-book-medical"></i> <?php echo $edit_book ? 'Edit Book' : 'Add New Book'; ?>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $edit_book ? 'update' : 'create'; ?>">
                        <?php if ($edit_book): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_book['Book_ID']; ?>">
                        <?php endif; ?>
                        
                        <div class="form-group">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" 
                                   value="<?php echo $edit_book ? htmlspecialchars($edit_book['Title']) : ''; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Author</label>
                            <select name="author_id" class="form-control" required>
                                <option value="">Select Author</option>
                                <?php foreach ($authors as $author): ?>
                                    <option value="<?php echo $author['Author_ID']; ?>" 
                                            <?php echo ($edit_book && $edit_book['Author_ID'] == $author['Author_ID']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($author['Name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Publisher</label>
                            <input type="text" name="publisher" class="form-control" 
                                   value="<?php echo $edit_book ? htmlspecialchars($edit_book['Publisher']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Edition</label>
                            <input type="text" name="edition" class="form-control" 
                                   value="<?php echo $edit_book ? htmlspecialchars($edit_book['Edition']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">ISBN</label>
                            <input type="text" name="isbn" class="form-control" 
                                   value="<?php echo $edit_book ? htmlspecialchars($edit_book['ISBN']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['Category_ID']; ?>" 
                                            <?php echo ($edit_book && $edit_book['Category_ID'] == $category['Category_ID']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['Description']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> <?php echo $edit_book ? 'Update Book' : 'Add Book'; ?>
                        </button>
                        
                        <?php if ($edit_book): ?>
                            <a href="books.php" class="btn btn-warning">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- Books List -->
        <div class="col col-lg-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-list"></i> Books List
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Publisher</th>
                                    <th>Category</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($books as $book): ?>
                                    <tr>
                                        <td><?php echo $book['Book_ID']; ?></td>
                                        <td><?php echo htmlspecialchars($book['Title']); ?></td>
                                        <td><?php echo htmlspecialchars($book['AuthorName'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($book['Publisher'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($book['CategoryName'] ?? 'N/A'); ?></td>
                                        <td>
                                            <a href="books.php?edit=<?php echo $book['Book_ID']; ?>" 
                                               class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form method="POST" style="display: inline;" 
                                                  onsubmit="return confirm('Are you sure you want to delete this book?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $book['Book_ID']; ?>">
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
