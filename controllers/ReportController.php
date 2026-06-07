<?php
class ReportController {
    
    public function appointments() {
        Auth::requireRole('admin');
        
        $start_date = $_GET['start_date'] ?? '';
        $end_date = $_GET['end_date'] ?? '';
        $doctor_id = $_GET['doctor_id'] ?? '';
        $status = $_GET['status'] ?? '';
        
        $appointments = [];
        
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['generate']) && !empty($start_date) && !empty($end_date)) {
            
            if (strtotime($start_date) > strtotime($end_date)) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Start date must be before end date'];
                header('Location: index.php?page=reports&action=appointments');
                exit;
            }
            
            $filters = [];
            if (!empty($doctor_id)) $filters['doctor_id'] = $doctor_id;
            if (!empty($status)) $filters['status'] = $status;
            if (!empty($start_date)) $filters['start_date'] = $start_date;
            if (!empty($end_date)) $filters['end_date'] = $end_date;
            
            $appointmentModel = new AppointmentModel();
            $appointments = $appointmentModel->getAll(1, 10000, $filters);
            
            if (isset($_GET['export']) && $_GET['export'] == 'csv') {
                $this->exportCSV($appointments);
                exit;
            }
        }
        
        $doctorModel = new DoctorModel();
        $doctors = $doctorModel->getAll();
        
        require_once __DIR__ . '/../views/reports/appointments.php';
    }
    
    private function exportCSV($appointments) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="appointments_report_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($output, ['Patient Name', 'Doctor Name', 'Specialization', 'Date', 'Time', 'Status', 'Reason']);
        
        foreach ($appointments as $appointment) {
            fputcsv($output, [
                $appointment['patient_name'],
                $appointment['doctor_name'],
                $appointment['specialization_name'],
                $appointment['appt_date'],
                $appointment['appt_time'],
                $appointment['status'],
                $appointment['reason'] ?? ''
            ]);
        }
        
        fclose($output);
    }
}
?>