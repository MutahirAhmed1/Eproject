<?php
// config.php - Database configuration for your existing database

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'care'); // Yahan apna actual database name dalein

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Start session
session_start();

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to check user role
function checkRole($required_role) {
    if (!isLoggedIn() || $_SESSION['role'] !== $required_role) {
        header('Location: login.php');
        exit();
    }
}

// Function to redirect based on role
function redirectToDashboard($role) {
    switch($role) {
        case 'admin':
            header('Location: index.php');
            break;
        case 'doctor':
            header('Location: doctorDashboard.php');
            break;
        case 'patient':
            header('Location: patientsDashboard.php');
            break;
        default:
            header('Location: login.php');
    }
    exit();
}

// Function to get dashboard stats (based on your role_id structure)
function getDashboardStats() {
    global $pdo;
    try {
        $stats = [];
        
        // Count users by role_id
        $stmt = $pdo->query("SELECT role_id, COUNT(*) as count FROM users GROUP BY role_id");
        while ($row = $stmt->fetch()) {
            switch($row['role_id']) {
                case 1:
                    $stats['admin'] = $row['count'];
                    break;
                case 2:
                    $stats['doctor'] = $row['count'];
                    break;
                case 3:
                    $stats['patient'] = $row['count'];
                    break;
            }
        }
        
        // Total users
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
        $stats['total'] = $stmt->fetchColumn();
        
        return $stats;
    } catch(PDOException $e) {
        return [];
    }
}

// Function to get recent users
function getRecentUsers($limit = 5) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT u.*, DATE_FORMAT(u.created_at, '%M %d, %Y') as formatted_date,
                              CASE 
                                  WHEN u.role_id = 1 THEN 'admin'
                                  WHEN u.role_id = 2 THEN 'doctor'
                                  WHEN u.role_id = 3 THEN 'patient'
                                  ELSE 'unknown'
                              END as role
                              FROM users u 
                              ORDER BY u.created_at DESC 
                              LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        return [];
    }
}

// Function to get doctor details
function getDoctorDetails($user_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT u.*, d.* 
                              FROM users u 
                              LEFT JOIN doctors d ON u.user_id = d.user_id 
                              WHERE u.user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    } catch(PDOException $e) {
        return false;
    }
}

// Function to get patient details
function getPatientDetails($user_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT u.*, p.* 
                              FROM users u 
                              LEFT JOIN patients p ON u.user_id = p.user_id 
                              WHERE u.user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    } catch(PDOException $e) {
        return false;
    }
}

// Function to create new user for registration
function createUser($data) {
    global $pdo;
    try {
        $pdo->beginTransaction();
        
        // Determine role_id
        $role_id = 3; // Default patient
        switch($data['role']) {
            case 'admin': $role_id = 1; break;
            case 'doctor': $role_id = 2; break;
            case 'patient': $role_id = 3; break;
        }
        
        // Insert into users table
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role_id, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([
            $data['full_name'],
            $data['email'], 
            password_hash($data['password'], PASSWORD_DEFAULT),
            $role_id
        ]);
        
        $user_id = $pdo->lastInsertId();
        
        // Insert role-specific data if tables exist
        if ($data['role'] == 'doctor' && tableExists('doctors')) {
            $stmt = $pdo->prepare("INSERT INTO doctors (user_id, specialization, license_number, experience) VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $user_id,
                $data['specialization'] ?? '',
                $data['license_number'] ?? '',
                $data['experience_years'] ?? 0
            ]);
        } elseif ($data['role'] == 'patient' && tableExists('patients')) {
            $stmt = $pdo->prepare("INSERT INTO patients (user_id, date_of_birth, blood_group, emergency_contact, medical_history) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $user_id,
                $data['date_of_birth'] ?? null,
                $data['blood_group'] ?? '',
                $data['emergency_contact'] ?? '',
                $data['medical_history'] ?? ''
            ]);
        }
        
        $pdo->commit();
        return true;
    } catch(PDOException $e) {
        $pdo->rollback();
        return false;
    }
}

// Helper function to check if table exists
function tableExists($table_name) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$table_name]);
        return $stmt->rowCount() > 0;
    } catch(PDOException $e) {
        return false;
    }
}

/*
ROLE MAPPING FOR YOUR DATABASE:
role_id = 1 → Admin
role_id = 2 → Doctor  
role_id = 3 → Patient

EXISTING LOGIN CREDENTIALS FROM YOUR DATABASE:
- admin@care.com / 12345 (role_id: 1)
- drsara@care.com / 12345 (role_id: 2)  
- ali@care.com / 12356 (role_id: 3)
*/
?>