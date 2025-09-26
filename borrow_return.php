<?php
$page_title = "Borrow/Return Books - Lab Exam Library System";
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
            case 'borrow':
                $book_id = $_POST['book_id'];
                $student_id = $_POST['student_id'];
                $lib_id = $_POST['lib_id'];
                $date_borrowed = date('Y-m-d');
                
                $query = "INSERT INTO Borrowed_Books (Book_ID, Student_ID, Date_Borrowed, Lib_ID) VALUES (?, ?, ?, ?)";
                $stmt = $db->prepare($query);
                $stmt->execute([$book_id, $student_id, $date_borrowed, $lib_id]);
                $message = "Book borrowed successfully!";
                break;
                
            case 'return':
                $id = $_POST['id'];
                $date_returned = date('Y-m-d');
                
                $query = "UPDATE Borrowed_Books SET Date_Returned=? WHERE ID=?";
                $stmt = $db->prepare($query);
                $stmt->execute([$date_returned, $id]);
                $message = "Book returned successfully!";
                break;
        }
    }
}

// Get all borrowed books with details
$query = "SELECT bb.*, b.Title, s.Name as StudentName, l.Name as LibrarianName 
          FROM Borrowed_Books bb 
          JOIN Books b ON bb.Book_ID = b.Book_ID 
          JOIN Students s ON bb.Student_ID = s.Student_ID 
          LEFT JOIN Librarian l ON bb.Lib_ID = l.Lib_ID 
          ORDER BY bb.Date_Borrowed DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$borrowed_books = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get available books for borrowing
$query = "SELECT b.*, a.Name as AuthorName 
          FROM Books b 
          LEFT JOIN Authors a ON b.Author_ID = a.Author_ID 
          WHERE b.Book_ID NOT IN (
              SELECT Book_ID FROM Borrowed_Books WHERE Date_Returned IS NULL
          )
          ORDER BY b.Title";
$stmt = $db->prepare($query);
$stmt->execute();
$available_books = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get students for dropdown
$query = "SELECT * FROM Students ORDER BY Name";
$stmt = $db->prepare($query);
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get librarians for dropdown
$query = "SELECT * FROM Librarian ORDER BY Name";
$stmt = $db->prepare($query);
$stmt->execute();
$librarians = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container" style="margin-top: 2rem;">
    <h1 style="margin-bottom: 2rem; color: #333;">
        <i class="fas fa-exchange-alt"></i> Borrow/Return Books
    </h1>

    <?php if (isset($message)): ?>
        <div class="card" style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; margin-bottom: 2rem;">
            <div class="card-body">
                <?php echo $message; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Borrow Book Form -->
        <div class="col col-lg-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-book-reader"></i> Borrow Book
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="borrow">
                        
                        <div class="form-group">
                            <label class="form-label">Book</label>
                            <select name="book_id" class="form-control" required>
                                <option value="">Select Book</option>
                                <?php foreach ($available_books as $book): ?>
                                    <option value="<?php echo $book['Book_ID']; ?>">
                                        <?php echo htmlspecialchars($book['Title'] . ' by ' . ($book['AuthorName'] ?? 'Unknown')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Student</label>
                            <select name="student_id" class="form-control" required>
                                <option value="">Select Student</option>
                                <?php foreach ($students as $student): ?>
                                    <option value="<?php echo $student['Student_ID']; ?>">
                                        <?php echo htmlspecialchars($student['Name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Librarian</label>
                            <select name="lib_id" class="form-control" required>
                                <option value="">Select Librarian</option>
                                <?php foreach ($librarians as $librarian): ?>
                                    <option value="<?php echo $librarian['Lib_ID']; ?>">
                                        <?php echo htmlspecialchars($librarian['Name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-book-reader"></i> Borrow Book
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Borrowed Books List -->
        <div class="col col-lg-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-list"></i> Borrowed Books
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Book</th>
                                    <th>Student</th>
                                    <th>Date Borrowed</th>
                                    <th>Date Returned</th>
                                    <th>Librarian</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($borrowed_books as $borrow): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($borrow['Title']); ?></td>
                                        <td><?php echo htmlspecialchars($borrow['StudentName']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($borrow['Date_Borrowed'])); ?></td>
                                        <td>
                                            <?php echo $borrow['Date_Returned'] ? date('M d, Y', strtotime($borrow['Date_Returned'])) : 'Not returned'; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($borrow['LibrarianName'] ?? 'N/A'); ?></td>
                                        <td>
                                            <?php if ($borrow['Date_Returned']): ?>
                                                <span class="btn btn-success btn-sm">Returned</span>
                                            <?php else: ?>
                                                <span class="btn btn-warning btn-sm">Borrowed</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!$borrow['Date_Returned']): ?>
                                                <form method="POST" style="display: inline;" 
                                                      onsubmit="return confirm('Are you sure you want to return this book?');">
                                                    <input type="hidden" name="action" value="return">
                                                    <input type="hidden" name="id" value="<?php echo $borrow['ID']; ?>">
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        <i class="fas fa-undo"></i> Return
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="btn btn-secondary btn-sm">Already Returned</span>
                                            <?php endif; ?>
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
