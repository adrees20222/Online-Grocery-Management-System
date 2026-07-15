<?php
require_once __DIR__ . '/Database.php';

abstract class Person {
    protected $db;
    protected $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    abstract public function login($identifier, $password);
    abstract public function register($data);
}

class Customer extends Person {
    public function login($identifier, $password) {
        try {
            $stmt = $this->conn->prepare("SELECT id, name, password FROM users WHERE email_id = ? OR id = ?");
            if (!$stmt) throw new Exception("Prepare failed: " . $this->conn->error);
            $stmt->bind_param("ss", $identifier, $identifier);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $id = 0; $name = ''; $hashed_password = '';
                $stmt->bind_result($id, $name, $hashed_password);
                if ($stmt->fetch() && password_verify($password, (string)$hashed_password)) {
                    return ['id' => $id, 'name' => $name, 'role' => 'user'];
                }
            }
            return false;
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            throw $e;
        }
    }

    public function register($data) {
        try {
            $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt = $this->conn->prepare("INSERT INTO users (name, cnic, address, password, email_id, phone_number, town, region, postcode_zip, country) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if (!$stmt) throw new Exception("Prepare failed: " . $this->conn->error);
            
            $stmt->bind_param("ssssssssss", 
                $data['name'], $data['cnic'], $data['address'], 
                $hashed_password, $data['email_id'], $data['phone_number'], 
                $data['town'], $data['region'], $data['postcode_zip'], $data['country']
            );
            
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                throw new Exception("Email ID is already registered.");
            }
            throw new Exception("Registration failed: " . $e->getMessage());
        } catch (Exception $e) {
            throw new Exception("Registration error: " . $e->getMessage());
        }
    }
}

class Admin extends Person {
    public function login($identifier, $password) {
        try {
            $stmt = $this->conn->prepare("SELECT id, name, password FROM admin WHERE email_id = ? OR id = ?");
            if (!$stmt) throw new Exception("Prepare failed: " . $this->conn->error);
            $stmt->bind_param("ss", $identifier, $identifier);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $id = 0; $name = ''; $hashed_password = '';
                $stmt->bind_result($id, $name, $hashed_password);
                if ($stmt->fetch() && password_verify($password, (string)$hashed_password)) {
                    return ['id' => $id, 'name' => $name, 'role' => 'admin'];
                }
            }
            return false;
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            throw $e;
        }
    }

    public function register($data) {
        try {
            $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt = $this->conn->prepare("INSERT INTO admin (name, cnic, address, password, email_id, phone_number, town, region, postcode_zip, country) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if (!$stmt) throw new Exception("Prepare failed: " . $this->conn->error);
            
            $stmt->bind_param("ssssssssss", 
                $data['name'], $data['cnic'], $data['address'], 
                $hashed_password, $data['email_id'], $data['phone_number'], 
                $data['town'], $data['region'], $data['postcode_zip'], $data['country']
            );
            
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                throw new Exception("Email ID is already registered.");
            }
            throw new Exception("Registration failed: " . $e->getMessage());
        } catch (Exception $e) {
            throw new Exception("Registration error: " . $e->getMessage());
        }
    }
}
?>
