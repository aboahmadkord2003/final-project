<?php
class UserModel extends BaseModel {
    
    public function findById($id) {
        $sql = "SELECT * FROM users WHERE id = ?";
        $result = $this->execute($sql, "i", [$id]);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = ?";
        $result = $this->execute($sql, "s", [$email]);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    public function create($data) {
        $sql = "INSERT INTO users (name, email, password, role, phone) VALUES (?, ?, ?, ?, ?)";
        $this->execute($sql, "sssss", [
            $data['name'], $data['email'], $data['password'], 
            $data['role'], $data['phone'] ?? null
        ]);
        return $this->db->lastInsertId();
    }
    
    public function update($id, $data) {
        $sql = "UPDATE users SET name = ?, phone = ? WHERE id = ?";
        return $this->execute($sql, "ssi", [$data['name'], $data['phone'], $id]);
    }
    
    public function updatePassword($id, $newHash) {
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        return $this->execute($sql, "si", [$newHash, $id]);
    }
    
    public function toggleActive($id) {
        $sql = "UPDATE users SET is_active = NOT is_active WHERE id = ?";
        return $this->execute($sql, "i", [$id]);
    }
    
    public function getAllPaginated($page, $perPage = 10, $role = "") {
        $offset = ($page - 1) * $perPage;
        
        if (!empty($role)) {
            $sql = "SELECT * FROM users WHERE role = ? ORDER BY created_at DESC LIMIT ? OFFSET ?";
            $result = $this->execute($sql, "sii", [$role, $perPage, $offset]);
        } else {
            $sql = "SELECT * FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?";
            $result = $this->execute($sql, "ii", [$perPage, $offset]);
        }
        
        $users = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
        }
        return $users;
    }
    
    public function countAll($role = "") {
        if (!empty($role)) {
            $sql = "SELECT COUNT(*) as total FROM users WHERE role = ?";
            $result = $this->execute($sql, "s", [$role]);
        } else {
            $sql = "SELECT COUNT(*) as total FROM users";
            $result = $this->execute($sql);
        }
        
        if ($result) {
            $row = $result->fetch_assoc();
            return $row['total'];
        }
        return 0;
    }
    
    public function getStatsByRole() {
        $sql = "SELECT role, COUNT(*) as total FROM users GROUP BY role";
        $result = $this->execute($sql);
        $stats = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $stats[$row['role']] = $row['total'];
            }
        }
        return $stats;
    }
}