<?php
class DoctorController {
    
    public function index() {
        Auth::requireRole('admin');
        
        $page = $_GET['p'] ?? 1;
        $perPage = 10;
        
        $doctorModel = new DoctorModel();
        $total = $doctorModel->countAll();
        $doctors = $doctorModel->getAllPaginated($page, $perPage);
        
        $paginator = new Paginator($total, $perPage, $page);
        
        require_once __DIR__ . '/../views/doctors/index.php';
    }
    
    public function edit() {
        Auth::requireRole('admin');
        
        $id = $_GET['id'] ?? 0;
        
        $doctorModel = new DoctorModel();
        $doctor = $doctorModel->findByUserId($id);
        
        if (!$doctor) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Doctor not found'];
            header('Location: index.php?page=doctors');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid security token'];
                header('Location: index.php?page=doctors&action=edit&id=' . $id);
                exit;
            }
            
            $availableDays = $_POST['available_days'] ?? [];
            $availableDaysStr = implode(',', $availableDays);
            
            $doctorModel->update($doctor['id'], [
                'specialization_id' => $_POST['specialization_id'],
                'bio' => $_POST['bio'],
                'consultation_fee' => $_POST['consultation_fee'],
                'available_days' => $availableDaysStr
            ]);
            
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Doctor updated successfully'];
            header('Location: index.php?page=doctors');
            exit;
        }
        
        $specializationModel = new SpecializationModel();
        $specializations = $specializationModel->getAll();
        
        $currentDays = explode(',', $doctor['available_days']);
        
        require_once __DIR__ . '/../views/doctors/edit.php';
    }
}