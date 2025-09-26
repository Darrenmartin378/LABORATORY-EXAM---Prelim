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
            // Get single category
            $query = "SELECT * FROM Book_Categories WHERE Category_ID = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$id]);
            $category = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($category) {
                echo json_encode($category);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Category not found']);
            }
        } else {
            // Get all categories
            $query = "SELECT * FROM Book_Categories ORDER BY Description";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($categories);
        }
        break;
        
    case 'POST':
        // Create new category
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['description'])) {
            $query = "INSERT INTO Book_Categories (Description) VALUES (?)";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute([$data['description']])) {
                $category_id = $db->lastInsertId();
                http_response_code(201);
                echo json_encode(['id' => $category_id, 'message' => 'Category created successfully']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Failed to create category']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
        }
        break;
        
    case 'PUT':
        // Update category
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Category ID required']);
            break;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['description'])) {
            $query = "UPDATE Book_Categories SET Description=? WHERE Category_ID=?";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute([$data['description'], $id])) {
                echo json_encode(['message' => 'Category updated successfully']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Failed to update category']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
        }
        break;
        
    case 'DELETE':
        // Delete category
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Category ID required']);
            break;
        }
        
        $query = "DELETE FROM Book_Categories WHERE Category_ID=?";
        $stmt = $db->prepare($query);
        
        if ($stmt->execute([$id])) {
            echo json_encode(['message' => 'Category deleted successfully']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to delete category']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
?>
