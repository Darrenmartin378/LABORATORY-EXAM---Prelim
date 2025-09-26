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
            // Get single student
            $query = "SELECT * FROM Students WHERE Student_ID = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$id]);
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($student) {
                echo json_encode($student);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Student not found']);
            }
        } else {
            // Get all students
            $query = "SELECT * FROM Students ORDER BY Name";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($students);
        }
        break;
        
    case 'POST':
        // Create new student
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['name']) && isset($data['email']) && isset($data['username']) && isset($data['password'])) {
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            
            $query = "INSERT INTO Students (Name, Email, Username, Password) VALUES (?, ?, ?, ?)";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute([$data['name'], $data['email'], $data['username'], $password])) {
                $student_id = $db->lastInsertId();
                http_response_code(201);
                echo json_encode(['id' => $student_id, 'message' => 'Student created successfully']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Failed to create student']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
        }
        break;
        
    case 'PUT':
        // Update student
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Student ID required']);
            break;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['name']) && isset($data['email']) && isset($data['username'])) {
            $query = "UPDATE Students SET Name=?, Email=?, Username=? WHERE Student_ID=?";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute([$data['name'], $data['email'], $data['username'], $id])) {
                echo json_encode(['message' => 'Student updated successfully']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Failed to update student']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
        }
        break;
        
    case 'DELETE':
        // Delete student
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Student ID required']);
            break;
        }
        
        $query = "DELETE FROM Students WHERE Student_ID=?";
        $stmt = $db->prepare($query);
        
        if ($stmt->execute([$id])) {
            echo json_encode(['message' => 'Student deleted successfully']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to delete student']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
?>
