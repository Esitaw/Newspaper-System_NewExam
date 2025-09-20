<?php
require_once "Database.php";

class User extends Database {
    public function register($username, $password, $role) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $this->query("INSERT INTO users (username, password, role) VALUES (?, ?, ?)", 
                     [$username, $hash, $role]);
    }

    public function login($username, $password) {
        $stmt = $this->query("SELECT * FROM users WHERE username = ?", [$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            return true;
        }
        return false;
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function logout() {
        session_destroy();
    }
}
