<?php
class AuthController {
    
    public function index() {
        $this->login();
    }
    
    public function login() {
        if (Auth::check()) {
            $this->redirectToDashboard();
            exit;
        }
        
        require_once __DIR__ . '/../views/auth/login.php';
    }
    
    public function authenticate() {
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid security token'];
            header('Location: index.php?page=login');
            exit;
        }
        
        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Please enter email and password'];
            header('Location: index.php?page=login');
            exit;
        }
        
        $userModel = new UserModel();
        $user = $userModel->findByEmail($email);
        
        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid credentials'];
            header('Location: index.php?page=login');
            exit;
        }
        
        if ($user['is_active'] != 1) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Account suspended. Contact admin.'];
            header('Location: index.php?page=login');
            exit;
        }
        
        Auth::login($user);
        $this->redirectToDashboard();
    }
    
    public function logout() {
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid security token'];
            header('Location: index.php?page=login');
            exit;
        }
        
        Auth::logout();
    }
    
    private function redirectToDashboard() {
        $role = Auth::role();
        header('Location: index.php?page=dashboard');
        exit;
    }
}