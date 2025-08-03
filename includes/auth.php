<?php
session_start();
require_once "../config/database.php";

class Auth {
    private $conn;
    
    public function __construct() {
        $this->conn = $conn;
    }
    
    public function register($username, $password, $role, $email) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, password, role, email) VALUES (?, ?, ?, ?)";
        
        if($stmt = mysqli_prepare($this->conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssss", $username, $hashed_password, $role, $email);
            
            if(mysqli_stmt_execute($stmt)) {
                return true;
            } else {
                return false;
            }
        }
        return false;
    }
    
    public function login($username, $password) {
        $sql = "SELECT id, username, password, role FROM users WHERE username = ?";
        
        if($stmt = mysqli_prepare($this->conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $username);
            
            if(mysqli_stmt_execute($stmt)) {
                $result = mysqli_stmt_get_result($stmt);
                
                if(mysqli_num_rows($result) == 1) {
                    $user = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    
                    if(password_verify($password, $user['password'])) {
                        $_SESSION['loggedin'] = true;
                        $_SESSION['id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['role'] = $user['role'];
                        
                        // Redirect based on role
                        switch($user['role']) {
                            case 'student':
                                header("location: student/dashboard.php");
                                break;
                            case 'teacher':
                                header("location: teacher/dashboard.php");
                                break;
                            case 'admin':
                                header("location: admin/dashboard.php");
                                break;
                        }
                        exit();
                    }
                }
            }
        }
        return false;
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
    }
    
    public function logout() {
        session_destroy();
        header("location: index.php");
        exit();
    }
    
    public function checkRole($requiredRole) {
        if(!$this->isLoggedIn()) {
            header("location: index.php");
            exit();
        }
        if($_SESSION['role'] !== $requiredRole) {
            header("location: index.php");
            exit();
        }
    }
}
?>
