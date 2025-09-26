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
            // Get single librarian
            $query = "SELECT * FROM Librarian WHERE Lib_ID = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$id]);
            $librarian = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($librarian) {
                echo json_encode($librarian);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Librarian not found']);
            }
        } else {
            // Get all librarians
            $query = "SELECT * FROM Librarian ORDER BY Name";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $librarians = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($librarians);
        }
        break;
        
    case 'POST':
        // Create new librarian
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['name']) && isset($data['email']) && isset($data['type_id'])) {
            $query = "INSERT INTO Librarian (Name, Email, Type_ID) VALUES (?, ?, ?)";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute([$data['name'], $data['email'], $data['type_id']])) {
                $librarian_id = $db->lastInsertId();
                http_response_code(201);
                echo json_encode(['id' => $librarian_id, 'message' => 'Librarian created successfully']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Failed to create librarian']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
        }
        break;
        
    case 'PUT':
        // Update librarian
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Librarian ID required']);
            break;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['name']) && isset($data['email']) && isset($data['type_id'])) {
            $query = "UPDATE Librarian SET Name=?, Email=?, Type_ID=? WHERE Lib_ID=?";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute([$data['name'], $data['email'], $data['type_id'], $id])) {
                echo json_encode(['message' => 'Librarian updated successfully']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Failed to update librarian']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
        }
        break;
        
    case 'DELETE':
        // Delete librarian
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Librarian ID required']);
            break;
        }
        
        $query = "DELETE FROM Librarian WHERE Lib_ID=?";
        $stmt = $db->prepare($query);
        
        if ($stmt->execute([$id])) {
            echo json_encode(['message' => 'Librarian deleted successfully']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to delete librarian']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
?>
