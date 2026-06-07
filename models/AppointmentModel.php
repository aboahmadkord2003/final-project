<?php
class AppointmentModel extends BaseModel {
    
    public function book($data) {
        $sql = "INSERT INTO appointments (patient_id, doctor_id, appt_date, appt_time, reason) 
                VALUES (?, ?, ?, ?, ?)";
        return $this->execute($sql, "iisss", [
            $data['patient_id'], $data['doctor_id'], 
            $data['appt_date'], $data['appt_time'], $data['reason']
        ]);
    }
    
    public function hasConflict($doctorId, $date, $time) {
        $sql = "SELECT COUNT(*) as total FROM appointments 
                WHERE doctor_id = ? AND appt_date = ? AND appt_time = ?";
        $result = $this->execute($sql, "iss", [$doctorId, $date, $time]);
        if ($result) {
            $row = $result->fetch_assoc();
            return $row['total'] > 0;
        }
        return false;
    }
    
    public function getByPatient($patientId, $page, $perPage = 10, $filters = []) {
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT a.*, u.name as doctor_name, d.consultation_fee, s.name as specialization_name 
                FROM appointments a 
                JOIN doctors d ON a.doctor_id = d.id 
                JOIN users u ON d.user_id = u.id 
                JOIN specializations s ON d.specialization_id = s.id 
                WHERE a.patient_id = ?";
        $params = [$patientId];
        $types = "i";
        
        if (!empty($filters['status'])) {
            $sql .= " AND a.status = ?";
            $params[] = $filters['status'];
            $types .= "s";
        }
        
        $sql .= " ORDER BY a.appt_date DESC, a.appt_time DESC LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        $types .= "ii";
        
        $result = $this->execute($sql, $types, $params);
        $appointments = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $appointments[] = $row;
            }
        }
        return $appointments;
    }
    
    public function getByDoctor($doctorId, $page, $perPage = 10, $filters = []) {
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT a.*, u.name as patient_name, u.phone as patient_phone 
                FROM appointments a 
                JOIN users u ON a.patient_id = u.id 
                WHERE a.doctor_id = ?";
        $params = [$doctorId];
        $types = "i";
        
        if (!empty($filters['status'])) {
            $sql .= " AND a.status = ?";
            $params[] = $filters['status'];
            $types .= "s";
        }
        
        if (!empty($filters['date'])) {
            $sql .= " AND a.appt_date = ?";
            $params[] = $filters['date'];
            $types .= "s";
        }
        
        $sql .= " ORDER BY a.appt_date ASC, a.appt_time ASC LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        $types .= "ii";
        
        $result = $this->execute($sql, $types, $params);
        $appointments = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $appointments[] = $row;
            }
        }
        return $appointments;
    }
    
    public function getTodayByDoctor($doctorId) {
        $sql = "SELECT a.*, u.name as patient_name 
                FROM appointments a 
                JOIN users u ON a.patient_id = u.id 
                WHERE a.doctor_id = ? AND a.appt_date = CURDATE() 
                ORDER BY a.appt_time ASC";
        $result = $this->execute($sql, "i", [$doctorId]);
        $appointments = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $appointments[] = $row;
            }
        }
        return $appointments;
    }
    
    public function getAll($page, $perPage = 10, $filters = []) {
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT a.*, 
                       pat.name as patient_name, 
                       doc.name as doctor_name,
                       s.name as specialization_name
                FROM appointments a 
                JOIN users pat ON a.patient_id = pat.id 
                JOIN doctors d ON a.doctor_id = d.id 
                JOIN users doc ON d.user_id = doc.id 
                JOIN specializations s ON d.specialization_id = s.id 
                WHERE 1=1";
        $params = [];
        $types = "";
        
        if (!empty($filters['doctor_id'])) {
            $sql .= " AND a.doctor_id = ?";
            $params[] = $filters['doctor_id'];
            $types .= "i";
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND a.status = ?";
            $params[] = $filters['status'];
            $types .= "s";
        }
        
        if (!empty($filters['start_date'])) {
            $sql .= " AND a.appt_date >= ?";
            $params[] = $filters['start_date'];
            $types .= "s";
        }
        
        if (!empty($filters['end_date'])) {
            $sql .= " AND a.appt_date <= ?";
            $params[] = $filters['end_date'];
            $types .= "s";
        }
        
        $sql .= " ORDER BY a.appt_date DESC, a.appt_time DESC LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        $types .= "ii";
        
        $result = $this->execute($sql, $types, $params);
        $appointments = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $appointments[] = $row;
            }
        }
        return $appointments;
    }
    
    public function countFiltered($filters = []) {
        $sql = "SELECT COUNT(*) as total FROM appointments a WHERE 1=1";
        $params = [];
        $types = "";
        
        if (!empty($filters['doctor_id'])) {
            $sql .= " AND a.doctor_id = ?";
            $params[] = $filters['doctor_id'];
            $types .= "i";
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND a.status = ?";
            $params[] = $filters['status'];
            $types .= "s";
        }
        
        if (!empty($filters['start_date'])) {
            $sql .= " AND a.appt_date >= ?";
            $params[] = $filters['start_date'];
            $types .= "s";
        }
        
        if (!empty($filters['end_date'])) {
            $sql .= " AND a.appt_date <= ?";
            $params[] = $filters['end_date'];
            $types .= "s";
        }
        
        $result = $this->execute($sql, $types, $params);
        if ($result) {
            $row = $result->fetch_assoc();
            return $row['total'];
        }
        return 0;
    }
    
    public function updateStatus($id, $status, $notes = "") {
        $sql = "UPDATE appointments SET status = ?, doctor_notes = ? WHERE id = ?";
        return $this->execute($sql, "ssi", [$status, $notes, $id]);
    }
    
    public function findById($id) {
        $sql = "SELECT a.*, 
                       pat.name as patient_name, pat.id as patient_id,
                       doc.name as doctor_name, d.user_id as doctor_user_id
                FROM appointments a 
                JOIN users pat ON a.patient_id = pat.id 
                JOIN doctors d ON a.doctor_id = d.id 
                JOIN users doc ON d.user_id = doc.id 
                WHERE a.id = ?";
        $result = $this->execute($sql, "i", [$id]);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    public function getStatsForDoctor($doctorId) {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
                FROM appointments 
                WHERE doctor_id = ? AND MONTH(appt_date) = MONTH(CURDATE())";
        $result = $this->execute($sql, "i", [$doctorId]);
        if ($result) {
            return $result->fetch_assoc();
        }
        return ['total' => 0, 'pending' => 0, 'completed' => 0, 'cancelled' => 0];
    }
    
    public function getNextAppointment($patientId) {
        $sql = "SELECT a.*, u.name as doctor_name 
                FROM appointments a 
                JOIN doctors d ON a.doctor_id = d.id 
                JOIN users u ON d.user_id = u.id 
                WHERE a.patient_id = ? AND a.status IN ('pending', 'confirmed') 
                AND a.appt_date >= CURDATE()
                ORDER BY a.appt_date ASC, a.appt_time ASC 
                LIMIT 1";
        $result = $this->execute($sql, "i", [$patientId]);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    public function getAppointmentsToday() {
        $sql = "SELECT COUNT(*) as total FROM appointments WHERE appt_date = CURDATE()";
        $result = $this->execute($sql);
        if ($result) {
            $row = $result->fetch_assoc();
            return $row['total'];
        }
        return 0;
    }
    
    public function getRecentAppointments($limit = 5) {
        $sql = "SELECT a.*, pat.name as patient_name, doc.name as doctor_name 
                FROM appointments a 
                JOIN users pat ON a.patient_id = pat.id 
                JOIN doctors d ON a.doctor_id = d.id 
                JOIN users doc ON d.user_id = doc.id 
                ORDER BY a.created_at DESC LIMIT ?";
        $result = $this->execute($sql, "i", [$limit]);
        $appointments = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $appointments[] = $row;
            }
        }
        return $appointments;
    }
}