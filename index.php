<?php
session_start();

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Paginator.php';
require_once __DIR__ . '/models/BaseModel.php';
require_once __DIR__ . '/models/UserModel.php';
require_once __DIR__ . '/models/DoctorModel.php';
require_once __DIR__ . '/models/SpecializationModel.php';
require_once __DIR__ . '/models/AppointmentModel.php';
require_once __DIR__ . '/models/PrescriptionModel.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'login';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

$public_pages = ['login', 'logout'];

if (!Auth::check() && !in_array($page, $public_pages)) {
    header('Location: index.php?page=login');
    exit;
}

$controller_map = [
    'login' => 'Auth',
    'logout' => 'Auth',
    'dashboard' => 'Dashboard',
    'users' => 'User',        
    'doctors' => 'Doctor',
    'specializations' => 'Specialization',
    'appointments' => 'Appointment',
    'prescriptions' => 'Prescription',  
    'reports' => 'Report'
];

$controller_name = isset($controller_map[$page]) ? $controller_map[$page] : ucfirst($page);

$controller_file = __DIR__ . '/controllers/' . $controller_name . 'Controller.php';

if (file_exists($controller_file)) {
    require_once $controller_file;
    $controller_class = $controller_name . 'Controller';
    
    if (class_exists($controller_class)) {
        $controller = new $controller_class();
        
        if (method_exists($controller, $action)) {
            $controller->$action();
        } else {
            if (method_exists($controller, 'index')) {
                $controller->index();
            } else {
                echo "Method '$action' not found in controller '$controller_class'";
            }
        }
    } else {
        echo "Class '$controller_class' not found in file: $controller_file";
    }
} else {
    echo "Controller file not found: " . $controller_file;
}
?>