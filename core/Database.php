<?php
class Database {
    private static $instance = null;
    private $conn;
    
    private function __construct() {
        try {
            $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            if ($this->conn->connect_error) {
                throw new RuntimeException('Database connection failed');
            }
            $this->conn->set_charset(DB_CHARSET);
        } catch (Exception $e) {
            die('System error. Please try again later.');
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    public function query($sql, $types = "", $params = []) {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        
        if (strpos(strtoupper($sql), 'SELECT') === 0) {
            $result = $stmt->get_result();
            $stmt->close();
            return $result;
        }
        
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected >= 0;
    }
    
    public function lastInsertId() {
        return $this->conn->insert_id;
    }
    
    public function escape($string) {
        return $this->conn->real_escape_string($string);
    }
}