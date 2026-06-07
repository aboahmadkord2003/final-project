<?php
class PrescriptionModel extends BaseModel {
    
    public function findByAppointmentId($appointmentId) {
        $sql = "SELECT * FROM prescriptions WHERE appointment_id = ?";
        $result = $this->execute($sql, "i", [$appointmentId]);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    public function create($data) {
        $sql = "INSERT INTO prescriptions (appointment_id, diagnosis, medications, notes, file_path) 
                VALUES (?, ?, ?, ?, ?)";
        return $this->execute($sql, "issss", [
            $data['appointment_id'], 
            $data['diagnosis'], 
            $data['medications'], 
            $data['notes'] ?? '', 
            $data['file_path'] ?? null
        ]);
    }
    
    public function getByPatient($patientId) {
        $sql = "SELECT p.*, a.appt_date, u.name as doctor_name, d.id as doctor_id
                FROM prescriptions p 
                JOIN appointments a ON p.appointment_id = a.id 
                JOIN doctors d ON a.doctor_id = d.id 
                JOIN users u ON d.user_id = u.id 
                WHERE a.patient_id = ? 
                ORDER BY a.appt_date DESC";
        $result = $this->execute($sql, "i", [$patientId]);
        $prescriptions = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $prescriptions[] = $row;
            }
        }
        return $prescriptions;
    }
    
    public function getAllAdmin($limit, $offset) {
        $sql = "SELECT p.*, a.appt_date, 
                       pat.name as patient_name, pat.id as patient_id,
                       doc.name as doctor_name
                FROM prescriptions p 
                JOIN appointments a ON p.appointment_id = a.id 
                JOIN users pat ON a.patient_id = pat.id 
                JOIN doctors d ON a.doctor_id = d.id 
                JOIN users doc ON d.user_id = doc.id 
                ORDER BY a.appt_date DESC LIMIT ? OFFSET ?";
        $result = $this->execute($sql, "ii", [$limit, $offset]);
        $prescriptions = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $prescriptions[] = $row;
            }
        }
        return $prescriptions;
    }
    
    public function countAll() {
        $sql = "SELECT COUNT(*) as total FROM prescriptions";
        $result = $this->execute($sql);
        if ($result) {
            $row = $result->fetch_assoc();
            return $row['total'];
        }
        return 0;
    }
}
?>