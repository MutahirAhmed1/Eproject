<?php
// debug_login.php - Database debugging file
require_once 'config.php';

// Check admin credentials
$email = 'admin@care.com';
$password = '12345';

echo "<h3>Database Debugging</h3>";

try {
    // Method 1: Direct query without roles table
    echo "<h4>Method 1: Direct Users Table Query</h4>";
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "<strong>User Found!</strong><br>";
        echo "User ID: " . $user['user_id'] . "<br>";
        echo "Name: " . $user['name'] . "<br>";
        echo "Email: " . $user['email'] . "<br>";
        echo "Password in DB: " . $user['password'] . "<br>";
        echo "Role ID: " . $user['role_id'] . "<br>";
        
        // Check password
        if ($user['password'] === $password) {
            echo "<span style='color: green;'>✅ Password Match (Plain text)</span><br>";
        } elseif (password_verify($password, $user['password'])) {
            echo "<span style='color: green;'>✅ Password Match (Hashed)</span><br>";
        } else {
            echo "<span style='color: red;'>❌ Password NOT Match</span><br>";
            echo "Expected: " . $password . "<br>";
            echo "Found in DB: " . $user['password'] . "<br>";
        }
    } else {
        echo "<span style='color: red;'>❌ User NOT Found with email: " . $email . "</span><br>";
    }
    
    echo "<hr>";
    
    // Method 2: Check if roles table exists
    echo "<h4>Method 2: Check Roles Table</h4>";
    $stmt = $pdo->query("SHOW TABLES LIKE 'roles'");
    if ($stmt->rowCount() > 0) {
        echo "<span style='color: green;'>✅ Roles table exists</span><br>";
        
        // Show roles data
        $stmt = $pdo->query("SELECT * FROM roles");
        $roles = $stmt->fetchAll();
        echo "<strong>Roles in database:</strong><br>";
        foreach ($roles as $role) {
            echo "ID: " . $role['id'] . " - Name: " . ($role['role_name'] ?? $role['name'] ?? 'N/A') . "<br>";
        }
    } else {
        echo "<span style='color: red;'>❌ Roles table does NOT exist</span><br>";
    }
    
    echo "<hr>";
    
    // Method 3: Show all users
    echo "<h4>Method 3: All Users in Database</h4>";
    $stmt = $pdo->query("SELECT user_id, name, email, password, role_id FROM users LIMIT 10");
    $all_users = $stmt->fetchAll();
    
    if ($all_users) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Password</th><th>Role ID</th></tr>";
        foreach ($all_users as $u) {
            echo "<tr>";
            echo "<td>" . $u['user_id'] . "</td>";
            echo "<td>" . $u['name'] . "</td>";
            echo "<td>" . $u['email'] . "</td>";
            echo "<td>" . substr($u['password'], 0, 20) . "...</td>";
            echo "<td>" . $u['role_id'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<span style='color: red;'>❌ No users found in database</span>";
    }
    
} catch (PDOException $e) {
    echo "<span style='color: red;'>Database Error: " . $e->getMessage() . "</span>";
}

echo "<hr>";
echo "<h4>Test Different Admin Emails:</h4>";

$test_emails = ['admin@care.com', 'admin@hospital.com', 'super.admin@care.com'];
foreach ($test_emails as $test_email) {
    $stmt = $pdo->prepare("SELECT email, password FROM users WHERE email = ?");
    $stmt->execute([$test_email]);
    $result = $stmt->fetch();
    
    if ($result) {
        echo "<span style='color: green;'>✅ Found: " . $test_email . " - Password: " . $result['password'] . "</span><br>";
    } else {
        echo "<span style='color: red;'>❌ Not found: " . $test_email . "</span><br>";
    }
}
?>