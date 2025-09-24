<?php
require_once 'adminPanel/hospitalSystem/config.php';
include("components/header.php");

// Check if user is doctor
checkRole('doctor');

// ✅ Initialize defaults
$doctor_info = [
    'doctor_id' => 'N/A',
    'speciality' => 'General Practitioner',
    'specialization' => 'General Practitioner',
    'license_number' => 'N/A',
    'experience' => 0,
    'email' => $_SESSION['email'] ?? 'N/A',
    'name' => $_SESSION['name'] ?? 'Unknown',
    'image' => 'default.png',
    'availability' => 'Not Set',
    'consultation_fee' => 0,
    'education' => 'Not Provided',
    'services' => 'Not Provided',
    'rating' => 0,
    'reviews' => 'No reviews yet'
];

$patient_count = 0;
$today_appointments = [];

try {
    // ✅ Doctor + details fetch
    $stmt = $pdo->prepare("
        SELECT 
            u.name, 
            u.email, 
            d.doctor_id, 
            d.speciality, 
            d.license_number, 
            d.image, 
            dd.specialization, 
            dd.education, 
            dd.services, 
            dd.experience, 
            dd.rating, 
            dd.reviews, 
            dd.consultation_fee, 
            dd.availability
        FROM users u
        INNER JOIN doctors d ON u.user_id = d.user_id
        LEFT JOIN doctor_details dd ON d.doctor_id = dd.doctor_id
        WHERE u.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $doctor_info = array_merge($doctor_info, $result);
    }

    // ✅ Get patient count
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role_id = 3"); 
    // NOTE: role_id = 3 ko apne patient role_id se match karo
    $patient_count = $stmt->fetchColumn();

    // ✅ Get today's appointments
    $today = date('Y-m-d');
    $stmt = $pdo->prepare("
        SELECT a.*, u.name AS patient_name
        FROM appointments a
        INNER JOIN users u ON a.patient_id = u.user_id
        WHERE a.doctor_id = ? AND DATE(a.appointment_datetime) = ?
    ");
    $stmt->execute([$doctor_info['doctor_id'], $today]);
    $today_appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>




<style>
    .navbar {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    }
    .stat-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .profile-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
    }
    .profile-image {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid rgba(255, 255, 255, 0.3);
    }
    .btn-logout {
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
    }
    .btn-logout:hover {
        background: rgba(255, 255, 255, 0.3);
        color: white;
    }
    .action-btn {
        transition: all 0.3s ease;
        border-radius: 10px;
    }
    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container mt-5 p-5">
        <a class="navbar-brand" href="#">
            <i class="fas fa-hospital-alt me-2"></i>Hospital Management System
        </a>
        <div class="navbar-nav ms-auto">
            <span class="navbar-text me-3">
                <i class="fas fa-stethoscope me-1"></i> <?php echo htmlspecialchars($doctor_info['name']); ?>
            </span>
            <a href="adminPanel/hospitalSystem/logout.php" class="btn btn-logout btn-sm">
                <i class="fas fa-sign-out-alt me-1"></i>Logout
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4"><i class="fas fa-stethoscope me-2"></i>Doctor Dashboard</h2>
        </div>
    </div>

    <div class="row">
        <!-- Doctor Profile Card -->
      <div class="col-md-4 mb-4">
    <div class="card profile-card">
        <div class="card-body text-center">
            <div class="mb-3">
                <?php if (!empty($doctor_info['image']) && $doctor_info['image'] != 'default.png'): ?>
                    <img src="uploads/doctors/<?php echo htmlspecialchars($doctor_info['image']); ?>" 
                         alt="Doctor Image" class="profile-image">
                <?php else: ?>
                    <i class="fas fa-user-md" style="font-size: 4rem; opacity: 0.8;"></i>
                <?php endif; ?>
            </div>
            <h4 class="card-title"> <?php echo htmlspecialchars($doctor_info['name']); ?></h4>
            <p class="card-text mb-2">
                <i class="fas fa-stethoscope me-2"></i>
                <?php echo htmlspecialchars($doctor_info['specialization']); ?>
            </p>
            <p class="card-text mb-2">
                <i class="fas fa-certificate me-2"></i>
                License: <?php echo htmlspecialchars($doctor_info['license_number']); ?>
            </p>
            <p class="card-text mb-2">
                <i class="fas fa-calendar me-2"></i>
                Experience: <?php echo (int)$doctor_info['experience']; ?> years
            </p>
            <p class="card-text mb-2">
                <i class="fas fa-money-bill me-2"></i>
                Fee: $<?php echo number_format($doctor_info['consultation_fee'], 2); ?>
            </p>
            <p class="card-text">
                <i class="fas fa-envelope me-2"></i>
                <?php echo htmlspecialchars($doctor_info['email']); ?>
            </p>
        </div>
    </div>
</div>


        <!-- Statistics and Quick Actions -->
        <div class="col-md-8">
            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-users text-info" style="font-size: 2rem;"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0"><?php echo $patient_count; ?></h5>
                                <p class="card-text text-muted">Total Patients</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-3">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-calendar-check text-success" style="font-size: 2rem;"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0"><?php echo count($today_appointments); ?></h5>
                                <p class="card-text text-muted">Today's Appointments</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-clock text-warning" style="font-size: 2rem;"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0"><?php echo htmlspecialchars($doctor_info['availability']); ?></h5>
                                <p class="card-text text-muted">Availability</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Management Actions -->
            <div class="card stat-card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-user-edit me-2"></i>Profile Management</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <a href="updateDoctor.php" class="btn btn-outline-primary w-100 action-btn">
                                <i class="fas fa-user-edit me-2"></i>Update Profile
                            </a>
                        </div>
                        <div class="col-md-4 mb-2">
                            <a href="updateAvailability.php" class="btn btn-outline-info w-100 action-btn">
                                <i class="fas fa-clock me-2"></i>Update Availability
                            </a>
                        </div>
                        <div class="col-md-4 mb-2">
                            <a href="updateConsultationFee.php" class="btn btn-outline-success w-100 action-btn">
                                <i class="fas fa-money-bill me-2"></i>Update Fee
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card stat-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <a href="viewPatients.php" class="btn btn-outline-success w-100 action-btn">
                                <i class="fas fa-users me-2"></i>View Patients
                            </a>
                        </div>
                        <div class="col-md-6 mb-2">
                            <a href="viewAppointments.php" class="btn btn-outline-primary w-100 action-btn">
                                <i class="fas fa-calendar me-2"></i>Manage Appointments
                            </a>
                        </div>
                        <div class="col-md-6 mb-2">
                            <a href="prescriptions.php" class="btn btn-outline-warning w-100 action-btn">
                                <i class="fas fa-prescription-bottle me-2"></i>Prescriptions
                            </a>
                        </div>
                        <div class="col-md-6 mb-2">
                            <a href="medicalRecord.php" class="btn btn-outline-info w-100 action-btn">
                                <i class="fas fa-file-medical me-2"></i>Medical Records
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Schedule -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card stat-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-calendar-day me-2"></i>Today's Schedule</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Patient</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($today_appointments)): ?>
                                    <?php foreach ($today_appointments as $appt): ?>
                                        <tr>
                                            <td>
                                                <i class="fas fa-clock me-2 text-muted"></i>
                                                <?php echo date('h:i A', strtotime($appt['appointment_datetime'])); ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($appt['patient_name']); ?></td>
                                            <td>
                                                <span class="badge bg-info">Consultation</span>
                                            </td>
                                            <td>
                                                <span class="badge 
                                                    <?php 
                                                        if($appt['status'] == 'Confirmed') echo 'bg-success';
                                                        elseif($appt['status'] == 'Pending') echo 'bg-warning text-dark';
                                                        else echo 'bg-danger';
                                                    ?>">
                                                    <?php echo htmlspecialchars($appt['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i> View
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            <i class="fas fa-calendar-times me-2"></i>
                                            No appointments scheduled for today
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<?php include ("components/footer.php"); ?>