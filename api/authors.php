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
            // Get single author
            $query = "SELECT * FROM Authors WHERE Author_ID = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$id]);
            $author = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($author) {
                echo json_encode($author);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Author not found']);
            }
        } else {
            // Get all authors
            $query = "SELECT * FROM Authors ORDER BY Name";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $authors = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($authors);
        }
        break;
        
    case 'POST':
        // Create new author
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['name']) && isset($data['email'])) {
            $query = "INSERT INTO Authors (Name, Email) VALUES (?, ?)";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute([$data['name'], $data['email']])) {
                $author_id = $db->lastInsertId();
                http_response_code(201);
                echo json_encode(['id' => $author_id, 'message' => 'Author created successfully']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Failed to create author']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
        }
        break;
        
    case 'PUT':
        // Update author
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Author ID required']);
            break;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['name']) && isset($data['email'])) {
            $query = "UPDATE Authors SET Name=?, Email=? WHERE Author_ID=?";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute([$data['name'], $data['email'], $id])) {
                echo json_encode(['message' => 'Author updated successfully']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Failed to update author']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
        }
        break;
        
    case 'DELETE':
        // Delete author
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Author ID required']);
            break;
        }
        
        $query = "DELETE FROM Authors WHERE Author_ID=?";
        $stmt = $db->prepare($query);
        
        if ($stmt->execute([$id])) {
            echo json_encode(['message' => 'Author deleted successfully']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to delete author']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
?>
