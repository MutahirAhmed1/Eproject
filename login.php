<?php

require_once 'adminPanel/hospitalSystem/config.php';
// include ("components/header.php");

$error = '';
$success = '';

// Check if user is already logged in
if (isLoggedIn()) {
    redirectToDashboard($_SESSION['role']);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        try {
            // Simple query without roles join (since roles table might not exist or have different structure)
            $stmt = $pdo->prepare("SELECT user_id, name, email, password, role_id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user) {
                // Debug output (remove this after fixing)
                // echo "Found user: " . $user['email'] . " with password: " . $user['password'] . "<br>";
                
                $password_valid = false;
                
                // Check password - handle both plain text and hashed passwords
                if (substr($user['password'], 0, 4) === '$2y$') {
                    // Hashed password
                    $password_valid = password_verify($password, $user['password']);
                } else {
                    // Plain text password (direct comparison)
                    $password_valid = ($password === $user['password']);
                    
                    // Update to hashed password for security
                    if ($password_valid) {
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                        $update_stmt = $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?");
                        $update_stmt->execute([$hashed_password, $user['user_id']]);
                    }
                }
                
                if ($password_valid) {
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['full_name'] = $user['name'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role_id'] = $user['role_id'];
                    
                    // Map role_id to role name for dashboard redirection
                    $role_mapping = [
                        1 => 'admin',
                        2 => 'doctor', 
                        3 => 'patient'
                    ];
                    
                    $_SESSION['role'] = $role_mapping[$user['role_id']] ?? 'patient';
                    
                    // Redirect based on role
                    switch ($_SESSION['role']) {
                        case 'admin':
                            header('Location: adminPanel/index.php');
                            break;
                        case 'doctor':
                            header('Location:doctorDashboard.php');
                            break;
                        case 'patient':
                            header('Location: patientsDashboard.php');
                            break;
                        default:
                            header('Location: login.php');
                    }
                    exit();
                } else {
                    $error = 'Invalid email or password. Email: ' . $email . ', Password entered: ' . $password;
                }
            } else {
                $error = 'No user found with email: ' . $email;
                
                // Debug: Show what emails exist in database
                $debug_stmt = $pdo->query("SELECT email FROM users LIMIT 5");
                $existing_emails = $debug_stmt->fetchAll(PDO::FETCH_COLUMN);
                $error .= '<br>Existing emails: ' . implode(', ', $existing_emails);
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<style>
    /* Same styling as before */
    /* body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        min-height: 100vh !important;
    } */
    
    .login-section {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 0;
    }
    
    .login-container {
        max-width: 450px;
        width: 100%;
        margin: 0 auto;
    }
    
    .login-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.95);
        overflow: hidden;
    }
    
    .login-card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 2.5rem 2rem;
        text-align: center;
        border: none;
    }
    
    .login-card-header h3 {
        color: white;
        margin-bottom: 0;
        font-weight: 300;
        font-size: 1.5rem;
    }
    
    .login-card-body {
        padding: 2.5rem;
        background: white;
    }
    
    .login-form-control {
        border-radius: 12px;
        border: 2px solid #e8ecef;
        padding: 14px 18px;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }
    
    .login-form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
        outline: none;
    }
    
    .login-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 12px;
        padding: 14px 20px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        width: 100%;
        color: white;
    }
    
    .login-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .login-input-group-text {
        background: #f8f9fa;
        border: 2px solid #e8ecef;
        border-right: none;
        border-radius: 12px 0 0 12px;
        padding: 14px 15px;
    }
    
    .login-form-control.with-icon {
        border-left: none;
        border-radius: 0 12px 12px 0;
    }
    
    .login-alert {
        border-radius: 12px;
        border: none;
        padding: 1rem 1.25rem;
    }
    
    .login-register-link {
        text-align: center;
        margin-top: 1.5rem;
    }
    
    .login-register-link a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .login-register-link a:hover {
        color: #764ba2;
        text-decoration: underline;
    }
    
    .login-demo-accounts {
        background: rgba(102, 126, 234, 0.08);
        border-radius: 10px;
        padding: 1rem;
        margin-top: 1rem;
    }
    
    .login-demo-accounts small {
        color: #495057;
        line-height: 1.5;
    }
</style>
    <div class="container p-5 mt-5">
        <section class="login-section">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="login-container">
                    <div class="card login-card">
                        <div class="card-header login-card-header">
                            <h3>
                                <i class="fas fa-hospital-alt me-2"></i>
                                Hospital Management System
                            </h3>
                            <p class="mb-0 mt-2" style="color: rgba(255,255,255,0.8); font-size: 0.9rem;">
                                Please sign in to your account
                            </p>
                        </div>
                        <div class="card-body login-card-body">
                            <?php if ($error): ?>
                                <div class="alert alert-danger login-alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($success): ?>
                                <div class="alert alert-success login-alert">
                                    <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-muted mb-2">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text login-input-group-text">
                                            <i class="fas fa-envelope text-muted"></i>
                                        </span>
                                        <input type="email" 
                                               class="form-control login-form-control with-icon" 
                                               name="email" 
                                               placeholder="Enter your email address" 
                                               value="admin@care.com"
                                               required>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-muted mb-2">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text login-input-group-text">
                                            <i class="fas fa-lock text-muted"></i>
                                        </span>
                                        <input type="password" 
                                               class="form-control login-form-control with-icon" 
                                               name="password" 
                                               placeholder="Enter your password" 
                                               value="123456"
                                               required>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn login-btn">
                                    <i class="fas fa-sign-in-alt me-2"></i>Sign In
                                </button>
                            </form>
                            
                            <div class="login-register-link">
                                <p class="mb-0">Don't have an account? <a href="register.php">Register here</a></p>
                            </div>
                            
                            <div class="login-demo-accounts">
                                <div class="text-center">
                                    <small>
                                        <strong><i class="fas fa-info-circle me-1"></i>Available Accounts:</strong><br>
                                        <span class="d-block mt-1">
                                            <strong>Admin:</strong> admin@care.com / 123456
                                        </span>
                                        <span class="d-block">
                                            <strong>Doctor:</strong> drsara@care.com / 12345
                                        </span>
                                        <span class="d-block">
                                            <strong>Patient:</strong> ali@care.com / 12356
                                        </span>
                                    </small>
                                </div>
                            </div>
                            
                            <!-- Debug Link -->
                            <div class="text-center mt-3">
                                <a href="adminPanel/hospitalSystem/debug_login.php" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-bug me-1"></i>Debug Database
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </section>
    </div>
<!-- <?php include("components/footer.php"); ?> -->