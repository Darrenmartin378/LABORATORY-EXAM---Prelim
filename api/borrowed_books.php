<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

include '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$request = explode('/', trim($_SERVER['PATH_INFO'], '/'));
$id = isset($request[0]) ? $request[0] : null;

switch ($method) {
    case 'GET':
        if ($id) {
            // Get single borrowed book
            $query = "SELECT bb.*, b.Title, s.Name as StudentName, l.Name as LibrarianName 
                      FROM Borrowed_Books bb 
                      JOIN Books b ON bb.Book_ID = b.Book_ID 
                      JOIN Students s ON bb.Student_ID = s.Student_ID 
                      LEFT JOIN Librarian l ON bb.Lib_ID = l.Lib_ID 
                      WHERE bb.ID = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$id]);
            $borrowed_book = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($borrowed_book) {
                echo json_encode($borrowed_book);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Borrowed book record not found']);
            }
        } else {
            // Get all borrowed books
            $query = "SELECT bb.*, b.Title, s.Name as StudentName, l.Name as LibrarianName 
                      FROM Borrowed_Books bb 
                      JOIN Books b ON bb.Book_ID = b.Book_ID 
                      JOIN Students s ON bb.Student_ID = s.Student_ID 
                      LEFT JOIN Librarian l ON bb.Lib_ID = l.Lib_ID 
                      ORDER BY bb.Date_Borrowed DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $borrowed_books = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($borrowed_books);
        }
        break;
        
    case 'POST':
        // Create new borrowed book record
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['book_id']) && isset($data['student_id']) && isset($data['lib_id'])) {
            $query = "INSERT INTO Borrowed_Books (Book_ID, Student_ID, Date_Borrowed, Lib_ID) VALUES (?, ?, ?, ?)";
            $stmt = $db->prepare($query);
            
            $date_borrowed = $data['date_borrowed'] ?? date('Y-m-d');
            
            if ($stmt->execute([$data['book_id'], $data['student_id'], $date_borrowed, $data['lib_id']])) {
                $borrowed_id = $db->lastInsertId();
                http_response_code(201);
                echo json_encode(['id' => $borrowed_id, 'message' => 'Book borrowed successfully']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Failed to borrow book']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
        }
        break;
        
    case 'PUT':
        // Update borrowed book (return book)
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Borrowed book ID required']);
            break;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['date_returned'])) {
            $query = "UPDATE Borrowed_Books SET Date_Returned=? WHERE ID=?";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute([$data['date_returned'], $id])) {
                echo json_encode(['message' => 'Book returned successfully']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Failed to return book']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
        }
        break;
        
    case 'DELETE':
        // Delete borrowed book record
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Borrowed book ID required']);
            break;
        }
        
        $query = "DELETE FROM Borrowed_Books WHERE ID=?";
        $stmt = $db->prepare($query);
        
        if ($stmt->execute([$id])) {
            echo json_encode(['message' => 'Borrowed book record deleted successfully']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to delete borrowed book record']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
?>
