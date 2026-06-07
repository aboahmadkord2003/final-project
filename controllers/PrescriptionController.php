<?php
class PrescriptionController {
    
    public function index() {
        $role = Auth::role();
        
        if ($role == 'admin') {
            $this->adminIndex();
        } elseif ($role == 'patient') {
            $this->patientIndex();
        } elseif ($role == 'doctor') {
            $this->doctorIndex();
        } else {
            header('Location: index.php?page=dashboard');
            exit;
        }
    }
    
    private function adminIndex() {
        Auth::requireRole('admin');
        
        $page = $_GET['p'] ?? 1;
        $perPage = 20;
        
        $prescriptionModel = new PrescriptionModel();
        $total = $prescriptionModel->countAll();
        $prescriptions = $prescriptionModel->getAllAdmin($perPage, ($page - 1) * $perPage);
        
        $paginator = new Paginator($total, $perPage, $page);
        
        require_once __DIR__ . '/../views/prescriptions/admin_index.php';
    }
    
    private function patientIndex() {
        Auth::requireRole('patient');
        
        $prescriptionModel = new PrescriptionModel();
        $prescriptions = $prescriptionModel->getByPatient(Auth::userId());
        
        require_once __DIR__ . '/../views/prescriptions/patient_index.php';
    }
    
    private function doctorIndex() {
        Auth::requireRole('doctor');
        
        $doctorModel = new DoctorModel();
        $doctor = $doctorModel->findByUserId(Auth::userId());
        
        $db = Database::getInstance();
        $sql = "SELECT p.*, a.appt_date, u.name as patient_name
                FROM prescriptions p 
                JOIN appointments a ON p.appointment_id = a.id 
                JOIN users u ON a.patient_id = u.id 
                WHERE a.doctor_id = ? 
                ORDER BY a.appt_date DESC";
        
        $result = $db->query($sql, "i", [$doctor['id']]);
        
        $prescriptions = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $prescriptions[] = $row;
            }
        }
        
        require_once __DIR__ . '/../views/prescriptions/doctor_index.php';
    }
    
    public function add() {
        Auth::requireRole('doctor');
        
        $appointmentId = $_GET['appointment_id'] ?? 0;
        
        if (!$appointmentId) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid appointment ID'];
            header('Location: index.php?page=appointments');
            exit;
        }
        
        $appointmentModel = new AppointmentModel();
        $appointment = $appointmentModel->findById($appointmentId);
        
        if (!$appointment) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Appointment not found'];
            header('Location: index.php?page=appointments');
            exit;
        }
        
        // Verify doctor owns this appointment
        $doctorModel = new DoctorModel();
        $doctor = $doctorModel->findByUserId(Auth::userId());
        
        if (!$doctor || $appointment['doctor_id'] != $doctor['id']) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'You are not authorized to add prescription for this appointment'];
            header('Location: index.php?page=appointments');
            exit;
        }
        
        // Check if appointment is completed
        if ($appointment['status'] != 'completed') {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Prescription can only be added for completed appointments. Current status: ' . $appointment['status']];
            header('Location: index.php?page=appointments');
            exit;
        }
        
        $prescriptionModel = new PrescriptionModel();
        $existing = $prescriptionModel->findByAppointmentId($appointmentId);
        
        if ($existing) {
            $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Prescription already exists for this appointment'];
            header('Location: index.php?page=appointments');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid security token'];
                header('Location: index.php?page=prescriptions&action=add&appointment_id=' . $appointmentId);
                exit;
            }
            
            $diagnosis = $_POST['diagnosis'] ?? '';
            $medications = $_POST['medications'] ?? '';
            $notes = $_POST['notes'] ?? '';
            $filePath = null;
            
            if (empty($diagnosis) || empty($medications)) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Diagnosis and Medications are required'];
                header('Location: index.php?page=prescriptions&action=add&appointment_id=' . $appointmentId);
                exit;
            }
            
            // Handle file upload
            if (isset($_FILES['prescription_file']) && $_FILES['prescription_file']['error'] == 0) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = finfo_file($finfo, $_FILES['prescription_file']['tmp_name']);
                finfo_close($finfo);
                
                if ($mimeType != 'application/pdf') {
                    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Only PDF files are allowed'];
                    header('Location: index.php?page=prescriptions&action=add&appointment_id=' . $appointmentId);
                    exit;
                }
                
                if ($_FILES['prescription_file']['size'] > 3145728) { // 3MB
                    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'File size must be less than 3MB'];
                    header('Location: index.php?page=prescriptions&action=add&appointment_id=' . $appointmentId);
                    exit;
                }
                
                // Create uploads directory if not exists
                $uploadDir = UPLOAD_PATH . 'prescriptions/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $filename = 'prescription_' . $appointmentId . '_' . time() . '.pdf';
                $uploadPath = $uploadDir . $filename;
                
                if (move_uploaded_file($_FILES['prescription_file']['tmp_name'], $uploadPath)) {
                    $filePath = $filename;
                }
            }
            
            $result = $prescriptionModel->create([
                'appointment_id' => $appointmentId,
                'diagnosis' => $diagnosis,
                'medications' => $medications,
                'notes' => $notes,
                'file_path' => $filePath
            ]);
            
            if ($result) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Prescription added successfully!'];
            } else {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Failed to add prescription'];
            }
            header('Location: index.php?page=appointments');
            exit;
        }
        
        require_once __DIR__ . '/../views/prescriptions/add.php';
    }
    
    public function download() {
        $id = $_GET['id'] ?? 0;
        
        $prescriptionModel = new PrescriptionModel();
        $prescription = $prescriptionModel->findByAppointmentId($id);
        
        if (!$prescription || !$prescription['file_path']) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'File not found'];
            header('Location: index.php?page=dashboard');
            exit;
        }
        
        $appointmentModel = new AppointmentModel();
        $appointment = $appointmentModel->findById($prescription['appointment_id']);
        
        if (!$appointment) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Appointment not found'];
            header('Location: index.php?page=dashboard');
            exit;
        }
        
        $role = Auth::role();
        $allowed = false;
        
        if ($role == 'admin') {
            $allowed = true;
        } elseif ($role == 'patient' && $appointment['patient_id'] == Auth::userId()) {
            $allowed = true;
        } elseif ($role == 'doctor') {
            $doctorModel = new DoctorModel();
            $doctor = $doctorModel->findByUserId(Auth::userId());
            if ($doctor && $appointment['doctor_id'] == $doctor['id']) {
                $allowed = true;
            }
        }
        
        if (!$allowed) {
            http_response_code(403);
            echo "Access denied";
            exit;
        }
        
        $filePath = UPLOAD_PATH . 'prescriptions/' . $prescription['file_path'];
        
        if (!file_exists($filePath)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'File not found on server'];
            header('Location: index.php?page=dashboard');
            exit;
        }
        
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="prescription_' . $prescription['appointment_id'] . '.pdf"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }
}
?>