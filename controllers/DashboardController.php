<?php
class DashboardController {
    
    public function index() {
        $role = Auth::role();
        
        switch ($role) {
            case 'admin':
                $this->adminDashboard();
                break;
            case 'doctor':
                $this->doctorDashboard();
                break;
            case 'patient':
                $this->patientDashboard();
                break;
            default:
                Auth::logout();
        }
    }
    
    private function adminDashboard() {
        Auth::requireRole('admin');
        
        $userModel = new UserModel();
        $appointmentModel = new AppointmentModel();
        
        $userStats = $userModel->getStatsByRole();
        $appointmentsToday = $appointmentModel->getAppointmentsToday();
        $recentAppointments = $appointmentModel->getRecentAppointments(5);
        
        require_once __DIR__ . '/../views/dashboard/admin.php';
    }
    
    private function doctorDashboard() {
        Auth::requireRole('doctor');
        
        $doctorModel = new DoctorModel();
        $appointmentModel = new AppointmentModel();
        
        $doctor = $doctorModel->findByUserId(Auth::userId());
        if (!$doctor) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Doctor profile not found'];
            header('Location: index.php?page=dashboard');
            exit;
        }
        
        $todayAppointments = $appointmentModel->getTodayByDoctor($doctor['id']);
        $stats = $appointmentModel->getStatsForDoctor($doctor['id']);
        
        require_once __DIR__ . '/../views/dashboard/doctor.php';
    }
    
    private function patientDashboard() {
        Auth::requireRole('patient');
        
        $appointmentModel = new AppointmentModel();
        
        $nextAppointment = $appointmentModel->getNextAppointment(Auth::userId());
        
        $prescriptionModel = new PrescriptionModel();
        $prescriptions = $prescriptionModel->getByPatient(Auth::userId());
        
        require_once __DIR__ . '/../views/dashboard/patient.php';
    }
}