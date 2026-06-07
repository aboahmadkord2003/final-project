<?php
class Auth {
    
    public static function login($user) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'avatar' => $user['avatar'] ?? null
        ];
    }
    
    public static function logout() {
        session_unset();
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }
    
    public static function check() {
        return isset($_SESSION['user']) && !empty($_SESSION['user']);
    }
    
    public static function currentUser() {
        return $_SESSION['user'] ?? null;
    }
    
    public static function role() {
        return $_SESSION['user']['role'] ?? '';
    }
    
    public static function userId() {
        return $_SESSION['user']['id'] ?? 0;
    }
    
    public static function requireRole($roles) {
        if (!self::check()) {
            header('Location: index.php?page=login');
            exit;
        }
        
        if (!is_array($roles)) {
            $roles = [$roles];
        }
        
        if (!in_array(self::role(), $roles)) {
            http_response_code(403);
            echo "Access Denied - You don't have permission to access this page.";
            exit;
        }
    }
}