<?php
class DoctorModel extends BaseModel {
    
    public function findByUserId($userId) {
        $sql = "SELECT d.*, u.name, u.email, u.phone, u.avatar, s.name as specialization_name 
                FROM doctors d 
                JOIN users u ON d.user_id = u.id 
                JOIN specializations s ON d.specialization_id = s.id 
                WHERE d.user_id = ?";
        $result = $this->execute($sql, "i", [$userId]);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    public function getAll() {
        $sql = "SELECT d.*, u.name as doctor_name, s.name as specialization_name 
                FROM doctors d 
                JOIN users u ON d.user_id = u.id 
                JOIN specializations s ON d.specialization_id = s.id 
                WHERE u.is_active = 1";
        $result = $this->execute($sql);
        $doctors = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $doctors[] = $row;
            }
        }
        return $doctors;
    }
    
    public function getAllPaginated($page, $perPage = 10) {
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT d.*, u.name as doctor_name, u.email, u.is_active, s.name as specialization_name 
                FROM doctors d 
                JOIN users u ON d.user_id = u.id 
                JOIN specializations s ON d.specialization_id = s.id 
                ORDER BY u.name LIMIT ? OFFSET ?";
        $result = $this->execute($sql, "ii", [$perPage, $offset]);
        
        $doctors = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $doctors[] = $row;
            }
        }
        return $doctors;
    }
    
    public function countAll() {
        $sql = "SELECT COUNT(*) as total FROM doctors";
        $result = $this->execute($sql);
        if ($result) {
            $row = $result->fetch_assoc();
            return $row['total'];
        }
        return 0;
    }
    
    public function create($data) {
        $sql = "INSERT INTO doctors (user_id, specialization_id, bio, consultation_fee, available_days) 
                VALUES (?, ?, ?, ?, ?)";
        return $this->execute($sql, "iisds", [
            $data['user_id'], $data['specialization_id'], $data['bio'],
            $data['consultation_fee'], $data['available_days']
        ]);
    }
    
    public function update($doctorId, $data) {
        $sql = "UPDATE doctors SET specialization_id = ?, bio = ?, consultation_fee = ?, available_days = ? 
                WHERE id = ?";
        return $this->execute($sql, "isdsi", [
            $data['specialization_id'], $data['bio'], 
            $data['consultation_fee'], $data['available_days'], $doctorId
        ]);
    }
    
    public function getAvailableDays($doctorId) {
        $sql = "SELECT available_days FROM doctors WHERE id = ?";
        $result = $this->execute($sql, "i", [$doctorId]);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return explode(',', $row['available_days']);
        }
        return [];
    }
}