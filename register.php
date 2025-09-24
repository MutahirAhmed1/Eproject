<?php
require_once 'adminPanel/hospitalSystem/config.php';
// include("components/header.php");

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name        = trim($_POST['full_name']);
    $email            = trim($_POST['email']);
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role             = $_POST['role']; 
    $phone            = trim($_POST['phone']);
    $address          = trim($_POST['address']);

    // Role ko role_id me convert karo
    $role_id = null;
    if ($role === 'admin') {
        $role_id = 1;
    } elseif ($role === 'doctor') {
        $role_id = 2;
    } elseif ($role === 'patient') {
        $role_id = 3;
    } else {
        $error = 'Invalid role selected';
    }

    // Validation
    if (empty($full_name) || empty($email) || empty($password) || empty($role)) {
        $error = 'Please fill in all required fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif (empty($error)) {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                $error = 'Email already exists';
            } else {
                // Insert new user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $pdo->beginTransaction();

                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role_id, phone, address, created_at) 
                                       VALUES (?, ?, ?, ?, ?, ?, NOW())");
                $stmt->execute([$full_name, $email, $hashed_password, $role_id, $phone, $address]);

                $user_id = $pdo->lastInsertId();

                // ============ Doctor Role ===============
                if ($role === 'doctor') {
                    $specialization   = trim($_POST['specialization']);
                    $license_number   = trim($_POST['license_number']);
                    $experience_years = intval($_POST['experience']);

                    // ✅ Handle image upload
                    $image = null;
                    if (!empty($_FILES['image']['name'])) {
                        $target_dir = "uploads/doctors/";
                        if (!is_dir($target_dir)) {
                            mkdir($target_dir, 0777, true);
                        }

                        $image_name  = time() . "_" . basename($_FILES['image']['name']);
                        $target_file = $target_dir . $image_name;

                        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                            $image = $image_name;
                        }
                    }

                    // ✅ 1st insert doctors
                    $stmt = $pdo->prepare("INSERT INTO doctors (user_id, speciality, license_number, image) 
                                           VALUES (?, ?, ?, ?)");
                    $stmt->execute([$user_id, $specialization, $license_number, $image]);

                    $doctor_id = $pdo->lastInsertId();

                    // ✅ Collect doctor_details safely
                    $qualification    = trim($_POST['education'] ?? '');
                    $consultation_fee = intval($_POST['consultation'] ?? 0);
                    $availability     = trim($_POST['availability'] ?? '');
                    $services         = trim($_POST['services'] ?? '');
                    $rating           = 0;  // default
                    $reviews          = ''; // default

                    // ✅ 2nd insert doctor_details
                    $stmt = $pdo->prepare("INSERT INTO doctor_details 
                        (doctor_id, specialization, services, experience, education, rating, reviews, consultation_fee, availability) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        
                    $stmt->execute([
                        $doctor_id, 
                        $specialization, 
                        $services, 
                        $experience_years, 
                        $qualification, 
                        $rating, 
                        $reviews, 
                        $consultation_fee, 
                        $availability
                    ]);
                } 
                // ============ Patient Role ===============
                elseif ($role === 'patient') {
                    $date_of_birth     = $_POST['date_of_birth'];
                    $blood_group       = trim($_POST['blood_group']);
                    $emergency_contact = trim($_POST['emergency_contact']);
                    $medical_history   = trim($_POST['medical_history']);

                    $stmt = $pdo->prepare("INSERT INTO patients (user_id, dob, blood_group, emergency_contact, medical_history, created_at) 
                                           VALUES (?, ?, ?, ?, ?, NOW())");
                    $stmt->execute([$user_id, $date_of_birth, $blood_group, $emergency_contact, $medical_history]);
                }

                $pdo->commit();
                $success = 'Registration successful! You can now login.';
            }
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = 'Database error occurred: ' . $e->getMessage();
        }
    }
}
?>


    <style>
        /* body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        } */
        
        .register-container {
            max-width: 600px;
            margin: 0 auto;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px 15px 0 0 !important;
            padding: 2rem;
            text-align: center;
        }
        
        .card-header h3 {
            color: white;
            margin-bottom: 0;
            font-weight: 300;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #eee;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .alert {
            border-radius: 10px;
        }
        
        .login-link {
            text-align: center;
            margin-top: 1rem;
        }
        
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .role-specific {
            display: none;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 2px solid #eee;
        }
        
        .required {
            color: red;
        }
    </style>

    <div class="container p-5 mt-5">
        <div class="register-container">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-user-plus me-2"></i>Register New Account</h3>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" id="registerForm" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name <span class="required">*</span></label>
                                <input type="text" class="form-control" name="full_name" value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="required">*</span></label>
                                <input type="email" class="form-control" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password <span class="required">*</span></label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm Password <span class="required">*</span></label>
                                <input type="password" class="form-control" name="confirm_password" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Role <span class="required">*</span></label>
                                <select class="form-select" name="role" id="roleSelect" required>
                                    <option value="">Select Role</option>
                                    <option value="patient" <?php echo (isset($_POST['role']) && $_POST['role'] == 'patient') ? 'selected' : ''; ?>>Patient</option>
                                    <option value="doctor" <?php echo (isset($_POST['role']) && $_POST['role'] == 'doctor') ? 'selected' : ''; ?>>Doctor</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="tel" class="form-control" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="2"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                        </div>
                        
                        <!-- Doctor specific fields -->
                        <div id="doctorFields" class="role-specific">
                            <h5><i class="fas fa-stethoscope me-2"></i>Doctor Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Specialization</label>
                                    <input type="text" class="form-control" name="specialization" placeholder="e.g., Cardiology">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">License Number</label>
                                    <input type="text" class="form-control" name="license_number">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Years of Experience</label>
                                <input type="number" class="form-control" name="experience" min="0" max="50">
                            </div>
                             <div class="mb-3">
                                <label class="form-label">Education</label>
                                <input type="text" class="form-control" name="education" placeholder="e.g., MD, MBBS">
                            </div>
                             <div class="mb-3">
                                <label class="form-label">Consultation Fee</label>
                                <input type="number" class="form-control" name="consultation" placeholder="e.g., Rs100">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Availability</label>
                                <input type="text" class="form-control" name="availability" placeholder="e.g., Mon-Fri, 9am-5pm">
                            </div>
                              <div class="mb-3">
                                <label class="form-label">Services</label>
                                <input type="text" class="form-control" name="services" placeholder="e.g., General Checkup">
                            </div>
                            <div class="mb-3">
    <label class="form-label">Profile Image</label>
    <input type="file" class="form-control" name="image" accept="image/*">
</div>
                        </div>
                        
                        <!-- Patient specific fields -->
                        <div id="patientFields" class="role-specific">
                            <h5><i class="fas fa-user-injured me-2"></i>Patient Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" name="date_of_birth">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Blood Group</label>
                                    <select class="form-select" name="blood_group">
                                        <option value="">Select Blood Group</option>
                                        <option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Emergency Contact</label>
                                <input type="tel" class="form-control" name="emergency_contact">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Medical History</label>
                                <textarea class="form-control" name="medical_history" rows="3" placeholder="Any existing medical conditions, allergies, etc."></textarea>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-register w-100">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </button>
                    </form>
                    
                    <div class="login-link">
                        <p class="mb-0">Already have an account? <a href="login.php">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('roleSelect').addEventListener('change', function() {
            const doctorFields = document.getElementById('doctorFields');
            const patientFields = document.getElementById('patientFields');
            
            // Hide all role-specific fields
            doctorFields.style.display = 'none';
            patientFields.style.display = 'none';
            
            // Show relevant fields based on selected role
            if (this.value === 'doctor') {
                doctorFields.style.display = 'block';
            } else if (this.value === 'patient') {
                patientFields.style.display = 'block';
            }
        });
        
        // Trigger change event on page load if role is already selected
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('roleSelect');
            if (roleSelect.value) {
                roleSelect.dispatchEvent(new Event('change'));
            }
        });
    </script>
<!-- <?php include ("components/footer.php"); ?> -->