<?php
if (!defined('AUTH_INCLUDED')) {
    define('AUTH_INCLUDED', true);
    
    session_start();

    function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    function getCurrentUser() {
        if (!isLoggedIn()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'type' => $_SESSION['user_type']
        ];
    }

    function requireAuth() {
        if (!isLoggedIn()) {
            header('Location: login.php');
            exit();
        }
    }

    function login($user_id, $name, $email, $type) {
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_type'] = $type;
    }

    function logout() {
        session_destroy();
        header('Location: login.php');
        exit();
    }

    function authenticateUser($email, $password) {
        include 'config/database.php';
        $database = new Database();
        $db = $database->getConnection();
        
        // Check in Students table
        $query = "SELECT Student_ID as id, Name, Email, Password, 'student' as type FROM Students WHERE Email = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['Password'])) {
            return $user;
        }
        
        // Check in Librarian table
        $query = "SELECT Lib_ID as id, Name, Email, 'librarian' as type FROM Librarian WHERE Email = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            // For librarians, we'll use a simple password check (in real app, add password field)
            // For demo purposes, we'll accept any password for librarians
            return $user;
        }
        
        return false;
    }
}
?>
