<?php
class SpecializationModel extends BaseModel {
    
    public function getAll() {
        $sql = "SELECT * FROM specializations ORDER BY name";
        $result = $this->execute($sql);
        $specializations = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $specializations[] = $row;
            }
        }
        return $specializations;
    }
    
    public function findById($id) {
        $sql = "SELECT * FROM specializations WHERE id = ?";
        $result = $this->execute($sql, "i", [$id]);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    public function create($name) {
        $sql = "INSERT INTO specializations (name) VALUES (?)";
        return $this->execute($sql, "s", [$name]);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM specializations WHERE id = ?";
        return $this->execute($sql, "i", [$id]);
    }
    
    public function isSafeToDelete($id) {
        $sql = "SELECT COUNT(*) as total FROM doctors WHERE specialization_id = ?";
        $result = $this->execute($sql, "i", [$id]);
        if ($result) {
            $row = $result->fetch_assoc();
            return $row['total'] == 0;
        }
        return true;
    }
}