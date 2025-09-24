<?php 
include("php/query.php"); 
include("components/header.php");


// ✅ Sirf patient (role_id = 3) ko access allow hai
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: login.php");
    exit();
}

// Initialize patient data with correct session variables
$patient_info = [
    'name' => 'Patient',
    'email' => 'N/A',
    'phone' => 'N/A',
    'total_appointments' => 0,
    'upcoming_appointments' => 0,
    'completed_appointments' => 0
];

try {
    // ✅ Fixed: Get user details from users table first
    $stmt = $pdo->prepare("SELECT name, email FROM users WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        $patient_info['name'] = $user['name'];
        $patient_info['email'] = $user['email'];
    }
    
    // ✅ Fixed: Get patient details with correct column names
    $stmt = $pdo->prepare("SELECT * FROM patients WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $patient = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($patient) {
        // Merge patient data
        $patient_info = array_merge($patient_info, $patient);
    }
    
    // ✅ Fixed: Get appointment statistics with correct patient_id
    $patient_id = $patient['patient_id'] ?? 0;
    
    if ($patient_id > 0) {
        $stmt = $pdo->prepare("SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'Confirmed' AND appointment_datetime >= NOW() THEN 1 ELSE 0 END) as upcoming,
            SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed
            FROM appointments WHERE patient_id = ?");
        $stmt->execute([$patient_id]);
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($stats) {
            $patient_info['total_appointments'] = $stats['total'] ?? 0;
            $patient_info['upcoming_appointments'] = $stats['upcoming'] ?? 0;
            $patient_info['completed_appointments'] = $stats['completed'] ?? 0;
        }
        
        // Get recent appointments
        $stmt = $pdo->prepare("
            SELECT a.*, d.name as doctor_name, d.specialization 
            FROM appointments a
            LEFT JOIN doctors d ON a.doctor_id = d.doctor_id
            WHERE a.patient_id = ? 
            ORDER BY a.appointment_datetime DESC 
            LIMIT 3
        ");
        $stmt->execute([$patient_id]);
        $recent_appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $recent_appointments = [];
    }
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
    $recent_appointments = [];
}
?>

<style>
    /* body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        font-family: 'Inter', sans-serif;
    } */
    
    .dashboard-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 25px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        margin: 20px 0;
        padding: 40px;
    }
    
    .welcome-section {
        text-align: center;
        margin-bottom: 40px;
        padding: 30px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .welcome-section::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 4s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1) rotate(0deg); opacity: 0.5; }
        50% { transform: scale(1.1) rotate(180deg); opacity: 0.8; }
    }
    
    .welcome-content {
        position: relative;
        z-index: 2;
    }
    
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }
    
    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border: none;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2);
    }
    
    .stat-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }
    
    .action-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }
    
    .action-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        transition: all 0.4s ease;
        border: none;
        position: relative;
        overflow: hidden;
    }
    
    .action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, transparent 0%, rgba(102, 126, 234, 0.05) 100%);
        transition: all 0.3s ease;
    }
    
    .action-card:hover::before {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    }
    
    .action-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    }
    
    .action-icon {
        font-size: 3rem;
        margin-bottom: 20px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* ✅ Fixed Button Styling */
    .btn-modern {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        border: none !important;
        border-radius: 50px !important;
        padding: 12px 30px !important;
        color: white !important;
        font-weight: 600 !important;
        text-transform: uppercase !important;
        letter-spacing: 1px !important;
        transition: all 0.3s ease !important;
        position: relative !important;
        overflow: hidden !important;
        text-decoration: none !important;
        display: inline-block !important;
        cursor: pointer !important;
    }
    
    .btn-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: all 0.5s ease;
    }
    
    .btn-modern:hover::before {
        left: 100%;
    }
    
    .btn-modern:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4) !important;
        color: white !important;
        text-decoration: none !important;
    }
    
    .btn-modern:focus,
    .btn-modern:active,
    .btn-modern:visited {
        color: white !important;
        text-decoration: none !important;
        outline: none !important;
    }
    
    .recent-appointments {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }
    
    .appointment-item {
        background: linear-gradient(135deg, #f8f9ff 0%, #e8ecff 100%);
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 15px;
        border-left: 4px solid #667eea;
        transition: all 0.3s ease;
    }
    
    .appointment-item:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .logout-btn {
        position: fixed;
        top: 20px;
        right: 20px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        border-radius: 50px;
        padding: 10px 20px;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    
    .logout-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        color: white;
        transform: translateY(-2px);
        text-decoration: none;
    }
    
    /* ✅ Debug styles */
    .debug-info {
        background: rgba(255, 0, 0, 0.1);
        padding: 10px;
        margin: 10px 0;
        border-radius: 5px;
        font-size: 12px;
    }
</style>

<!-- ✅ Debug Information (Remove in production) -->
<?php if (isset($_GET['debug'])): ?>
<div class="container">
    <div class="debug-info">
        <strong>Debug Info:</strong><br>
        Session User ID: <?= $_SESSION['user_id'] ?? 'Not Set' ?><br>
        Session Role ID: <?= $_SESSION['role_id'] ?? 'Not Set' ?><br>
        Patient ID: <?= $patient['patient_id'] ?? 'Not Found' ?><br>
        Patient Name: <?= $patient_info['name'] ?? 'Not Found' ?><br>
        Files Check: 
        <a href="searchDoctor.php" target="_blank">searchDoctor.php</a> | 
        <a href="myAppointments.php" target="_blank">myAppointments.php</a> | 
        <a href="patientsprofile.php" target="_blank">patientsprofile.php</a>
    </div>
</div>
<?php endif; ?>

<!-- Logout Button -->
<a href="adminPanel/hospitalSystem/logout.php" class="logout-btn">
    <i class="fas fa-sign-out-alt me-2"></i>Logout
</a>

<div class="container mt-5 p-5">
    <div class="dashboard-container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="welcome-content">
                <h1 class="display-4 fw-bold mb-3">
                    Welcome Back, <?= htmlspecialchars($patient_info['name']); ?> 👋
                </h1>
                <p class="lead">Your health journey starts here. Manage appointments and connect with doctors easily.</p>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="stats-cards">
            <div class="stat-card text-center">
                <i class="fas fa-calendar-alt text-primary mb-3" style="font-size: 2.5rem;"></i>
                <h3 class="fw-bold text-primary"><?= $patient_info['total_appointments']; ?></h3>
                <p class="text-muted mb-0">Total Appointments</p>
            </div>
            <div class="stat-card text-center">
                <i class="fas fa-clock text-warning mb-3" style="font-size: 2.5rem;"></i>
                <h3 class="fw-bold text-warning"><?= $patient_info['upcoming_appointments']; ?></h3>
                <p class="text-muted mb-0">Upcoming</p>
            </div>
            <div class="stat-card text-center">
                <i class="fas fa-check-circle text-success mb-3" style="font-size: 2.5rem;"></i>
                <h3 class="fw-bold text-success"><?= $patient_info['completed_appointments']; ?></h3>
                <p class="text-muted mb-0">Completed</p>
            </div>
        </div>
        
        <!-- Action Cards -->
        <div class="action-cards">
            <div class="action-card text-center">
                <div class="action-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h4 class="fw-bold mb-3">My Profile</h4>
                <p class="text-muted mb-4">View and update your personal information, contact details and medical history.</p>
                <a href="patientsprofile.php" class="btn btn-modern w-100" onclick="handleNavigation('patientsprofile.php')">
                    <i class="fas fa-arrow-right me-2"></i>Manage Profile
                </a>
            </div>
            
            <div class="action-card text-center">
                <div class="action-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h4 class="fw-bold mb-3">Find Doctors</h4>
                <p class="text-muted mb-4">Search for doctors by specialization, location or name to book appointments.</p>
                <a href="searchDoctor.php" class="btn btn-modern w-100"">
                    <i class="fas fa-search me-2"></i>Search Now
                </a>
            </div>
            
            <div class="action-card text-center">
                <div class="action-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h4 class="fw-bold mb-3">My Appointments</h4>
                <p class="text-muted mb-4">View your appointment history, upcoming visits and reschedule if needed.</p>
                <a href="patientsAppointments.php" class="btn btn-modern w-100">
                    <i class="fas fa-calendar me-2"></i>View History
                </a>
            </div>
        </div>
        
        <!-- Recent Appointments -->
        <!-- <?php if (!empty($recent_appointments)): ?>
        <div class="recent-appointments">
            <h4 class="fw-bold mb-4">
                <i class="fas fa-clock me-2 text-primary"></i>Recent Appointments
            </h4>
            <?php foreach ($recent_appointments as $appointment): ?>
            <div class="appointment-item">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h6 class="fw-bold mb-1">Dr. <?= htmlspecialchars($appointment['doctor_name'] ?? 'Unknown'); ?></h6>
                        <small class="text-muted">
                            <i class="fas fa-stethoscope me-1"></i>
                            <?= htmlspecialchars($appointment['specialization'] ?? 'General'); ?>
                        </small>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>
                            <?= date('M d, Y', strtotime($appointment['appointment_datetime'])); ?>
                        </small>
                    </div>
                    <div class="col-md-3 text-end">
                        <span class="badge <?php 
                            echo $appointment['status'] == 'Completed' ? 'bg-success' : 
                                ($appointment['status'] == 'Confirmed' ? 'bg-primary' : 'bg-warning text-dark');
                        ?>">
                            <?= htmlspecialchars($appointment['status']); ?>
                        </span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <div class="text-center mt-3">
                <a href="myAppointments.php" class="btn btn-outline-primary btn-sm">
                    View All Appointments <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
        <?php else: ?>
        <div class="recent-appointments">
            <h4 class="fw-bold mb-4">
                <i class="fas fa-clock me-2 text-primary"></i>Recent Appointments
            </h4>
            <div class="text-center">
                <i class="fas fa-calendar-times text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No appointments found. Book your first appointment!</p>
                <a href="searchDoctor.php" class="btn btn-primary">Find a Doctor</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div> -->
<!-- Fixed Search Now button -->
<!-- <a href="searchDoctor.php" class="btn btn-modern w-100">
    <i class="fas fa-search me-2"></i>Search Now
</a> -->

<script>
document.querySelectorAll('.btn-modern').forEach(button => {
    button.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (!href) return; // no href, do nothing
        e.preventDefault(); // prevent default navigation

        fetch(href, { method: 'HEAD' })
            .then(res => {
                if (!res.ok) throw new Error('File not found');
                window.location.href = href; // navigate only if file exists
            })
            .catch(err => alert('Navigation failed: ' + err));
    });
});
</script>

<?php include("components/footer.php"); ?>