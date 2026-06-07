<?php
class AppointmentController {
    
    public function index() {
        $role = Auth::role();
        
        switch ($role) {
            case 'admin':
                $this->adminIndex();
                break;
            case 'doctor':
                $this->doctorIndex();
                break;
            case 'patient':
                $this->patientIndex();
                break;
        }
    }
    
    private function patientIndex() {
        Auth::requireRole('patient');
        
        $page = $_GET['p'] ?? 1;
        $status = $_GET['status'] ?? '';
        $perPage = 10;
        
        $appointmentModel = new AppointmentModel();
        $appointments = $appointmentModel->getByPatient(Auth::userId(), $page, $perPage, ['status' => $status]);
        
        require_once __DIR__ . '/../views/appointments/patient_index.php';
    }
    
    private function doctorIndex() {
        Auth::requireRole('doctor');
        
        $doctorModel = new DoctorModel();
        $doctor = $doctorModel->findByUserId(Auth::userId());
        
        if (!$doctor) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Doctor profile not found'];
            header('Location: index.php?page=dashboard');
            exit;
        }
        
        $page = $_GET['p'] ?? 1;
        $status = $_GET['status'] ?? '';
        $perPage = 10;
        
        $appointmentModel = new AppointmentModel();
        $appointments = $appointmentModel->getByDoctor($doctor['id'], $page, $perPage, ['status' => $status]);
        $todayAppointments = $appointmentModel->getTodayByDoctor($doctor['id']);
        
        require_once __DIR__ . '/../views/appointments/doctor_index.php';
    }
    
    private function adminIndex() {
        Auth::requireRole('admin');
        
        $page = $_GET['p'] ?? 1;
        $perPage = 10;
        
        $filters = [];
        if (!empty($_GET['doctor_id'])) $filters['doctor_id'] = $_GET['doctor_id'];
        if (!empty($_GET['status'])) $filters['status'] = $_GET['status'];
        if (!empty($_GET['start_date'])) $filters['start_date'] = $_GET['start_date'];
        if (!empty($_GET['end_date'])) $filters['end_date'] = $_GET['end_date'];
        
        $appointmentModel = new AppointmentModel();
        $total = $appointmentModel->countFiltered($filters);
        $appointments = $appointmentModel->getAll($page, $perPage, $filters);
        
        $paginator = new Paginator($total, $perPage, $page);
        
        $doctorModel = new DoctorModel();
        $doctors = $doctorModel->getAll();
        
        require_once __DIR__ . '/../views/appointments/admin_index.php';
    }
    
    public function book() {
        Auth::requireRole('patient');
        
        $doctorModel = new DoctorModel();
        $doctors = $doctorModel->getAll();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid security token'];
                header('Location: index.php?page=appointments&action=book');
                exit;
            }
            
            $doctorId = $_POST['doctor_id'] ?? 0;
            $date = $_POST['appt_date'] ?? '';
            $time = $_POST['appt_time'] ?? '';
            $reason = $_POST['reason'] ?? '';
            
            // Validate date not in past
            if (strtotime($date) < strtotime(date('Y-m-d'))) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Cannot book appointment in the past'];
                header('Location: index.php?page=appointments&action=book');
                exit;
            }
            
            // Check if day is available for doctor
            $availableDays = $doctorModel->getAvailableDays($doctorId);
            $dayOfWeek = date('D', strtotime($date));
            if (!in_array($dayOfWeek, $availableDays)) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Doctor is not available on this day'];
                header('Location: index.php?page=appointments&action=book');
                exit;
            }
            
            $appointmentModel = new AppointmentModel();
            
            if ($appointmentModel->hasConflict($doctorId, $date, $time)) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'This time slot is already booked'];
                header('Location: index.php?page=appointments&action=book');
                exit;
            }
            
            $success = $appointmentModel->book([
                'patient_id' => Auth::userId(),
                'doctor_id' => $doctorId,
                'appt_date' => $date,
                'appt_time' => $time,
                'reason' => $reason
            ]);
            
            if ($success) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Appointment booked successfully'];
                header('Location: index.php?page=appointments');
                exit;
            } else {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Failed to book appointment'];
            }
        }
        
        require_once __DIR__ . '/../views/appointments/book.php';
    }
    
    public function updateStatus() {
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid security token'];
            header('Location: index.php?page=appointments');
            exit;
        }
        
        $id = $_POST['id'] ?? 0;
        $status = $_POST['status'] ?? '';
        $notes = $_POST['notes'] ?? '';
        
        $appointmentModel = new AppointmentModel();
        $appointment = $appointmentModel->findById($id);
        
        if (!$appointment) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Appointment not found'];
            header('Location: index.php?page=appointments');
            exit;
        }
        
        $role = Auth::role();
        $allowed = false;
        
        if ($role == 'admin') {
            $allowed = true;
        } elseif ($role == 'doctor') {
            $doctorModel = new DoctorModel();
            $doctor = $doctorModel->findByUserId(Auth::userId());
            if ($doctor && $appointment['doctor_id'] == $doctor['id']) {
                $allowed = true;
            }
        }
        
        if (!$allowed) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Unauthorized'];
            header('Location: index.php?page=appointments');
            exit;
        }
        
        $appointmentModel->updateStatus($id, $status, $notes);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Appointment status updated to ' . ucfirst($status)];
        header('Location: index.php?page=appointments');
        exit;
    }
}
?>