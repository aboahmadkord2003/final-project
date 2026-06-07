<?php
class SpecializationController {
    
    public function index() {
        Auth::requireRole('admin');
        
        $specializationModel = new SpecializationModel();
        $specializations = $specializationModel->getAll();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid security token'];
                header('Location: index.php?page=specializations');
                exit;
            }
            
            $name = trim($_POST['name'] ?? '');
            if (!empty($name)) {
                $specializationModel->create($name);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Specialization added successfully'];
            }
            header('Location: index.php?page=specializations');
            exit;
        }
        
        if (isset($_GET['delete'])) {
            if (!CSRF::validateToken($_GET['csrf_token'] ?? '')) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid security token'];
                header('Location: index.php?page=specializations');
                exit;
            }
            
            $id = $_GET['delete'];
            $specializationModel = new SpecializationModel();
            
            if ($specializationModel->isSafeToDelete($id)) {
                $specializationModel->delete($id);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Specialization deleted successfully'];
            } else {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Cannot delete specialization with associated doctors'];
            }
            header('Location: index.php?page=specializations');
            exit;
        }
        
        require_once __DIR__ . '/../views/specializations/index.php';
    }
}