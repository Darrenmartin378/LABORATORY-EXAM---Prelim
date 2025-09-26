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
            // Get single book with author and category
            $query = "SELECT b.*, a.Name as AuthorName, bc.Description as CategoryName 
                      FROM Books b 
                      LEFT JOIN Authors a ON b.Author_ID = a.Author_ID 
                      LEFT JOIN Book_Categories bc ON b.Category_ID = bc.Category_ID 
                      WHERE b.Book_ID = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$id]);
            $book = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($book) {
                echo json_encode($book);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Book not found']);
            }
        } else {
            // Get all books with author and category
            $query = "SELECT b.*, a.Name as AuthorName, bc.Description as CategoryName 
                      FROM Books b 
                      LEFT JOIN Authors a ON b.Author_ID = a.Author_ID 
                      LEFT JOIN Book_Categories bc ON b.Category_ID = bc.Category_ID 
                      ORDER BY b.Title";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($books);
        }
        break;
        
    case 'POST':
        // Create new book
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['title']) && isset($data['author_id']) && isset($data['category_id'])) {
            $query = "INSERT INTO Books (Title, Author_ID, Publisher, Edition, ISBN, Category_ID) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($query);
            
            $publisher = $data['publisher'] ?? null;
            $edition = $data['edition'] ?? null;
            $isbn = $data['isbn'] ?? null;
            
            if ($stmt->execute([$data['title'], $data['author_id'], $publisher, $edition, $isbn, $data['category_id']])) {
                $book_id = $db->lastInsertId();
                http_response_code(201);
                echo json_encode(['id' => $book_id, 'message' => 'Book created successfully']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Failed to create book']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
        }
        break;
        
    case 'PUT':
        // Update book
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Book ID required']);
            break;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['title']) && isset($data['author_id']) && isset($data['category_id'])) {
            $query = "UPDATE Books SET Title=?, Author_ID=?, Publisher=?, Edition=?, ISBN=?, Category_ID=? WHERE Book_ID=?";
            $stmt = $db->prepare($query);
            
            $publisher = $data['publisher'] ?? null;
            $edition = $data['edition'] ?? null;
            $isbn = $data['isbn'] ?? null;
            
            if ($stmt->execute([$data['title'], $data['author_id'], $publisher, $edition, $isbn, $data['category_id'], $id])) {
                echo json_encode(['message' => 'Book updated successfully']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Failed to update book']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
        }
        break;
        
    case 'DELETE':
        // Delete book
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Book ID required']);
            break;
        }
        
        $query = "DELETE FROM Books WHERE Book_ID=?";
        $stmt = $db->prepare($query);
        
        if ($stmt->execute([$id])) {
            echo json_encode(['message' => 'Book deleted successfully']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to delete book']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
?>
