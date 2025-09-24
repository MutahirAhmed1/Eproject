<?php
include("php/query.php");
include("components/header.php");

// Check if doctor is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: doctorLogin.php");
    exit;
}

// Get doctor_id from doctors table using user_id
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT doctor_id FROM doctors WHERE user_id = ?");
$stmt->execute([$user_id]);
$doctor_result = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doctor_result) {
    echo "Doctor profile not found.";
    exit;
}

$doctor_id = $doctor_result['doctor_id'];

// Handle prescription creation
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_prescription'])) {
    $patient_id = $_POST['patient_id'];
    $medications = $_POST['medications'];
    $dosage = $_POST['dosage'];
    $frequency = $_POST['frequency'];
    $duration = $_POST['duration'];
    $instructions = $_POST['instructions'];
    $notes = $_POST['notes'] ?? '';
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO prescriptions (patient_id, doctor_id, medications, dosage, frequency, duration, instructions, notes, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$patient_id, $doctor_id, $medications, $dosage, $frequency, $duration, $instructions, $notes]);
        $success_message = "Prescription created successfully!";
    } catch (PDOException $e) {
        $error_message = "Error creating prescription: " . $e->getMessage();
    }
}

// Get all patients who have appointments with this doctor
$stmt = $pdo->prepare("
    SELECT DISTINCT p.patient_id, u.name as patient_name, u.email, p.phone, p.gender, p.dob, p.blood_group
    FROM patients p
    JOIN users u ON p.user_id = u.user_id
    JOIN appointments a ON p.patient_id = a.patient_id
    WHERE a.doctor_id = ?
    ORDER BY u.name ASC
");
$stmt->execute([$doctor_id]);
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all prescriptions by this doctor
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchClause = ($search !== '') ? " AND u.name LIKE ? " : "";
$searchParam = ($search !== '') ? ["%$search%"] : [];

$stmt = $pdo->prepare("
    SELECT pr.*, u.name as patient_name, p.phone, p.gender, p.blood_group
    FROM prescriptions pr
    JOIN patients p ON pr.patient_id = p.patient_id
    JOIN users u ON p.user_id = u.user_id
    WHERE pr.doctor_id = ? {$searchClause}
    ORDER BY pr.created_at DESC
");
$stmt->execute(array_merge([$doctor_id], $searchParam));
$prescriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    /* .prescription-container {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 20px 0;
    } */
    
    .main-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        border: none;
    }
    
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px 20px 0 0;
        color: white;
        padding: 30px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .page-header::before {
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
        0%, 100% { opacity: 0.5; transform: rotate(0deg); }
        50% { opacity: 0.8; transform: rotate(180deg); }
    }
    
    .header-content {
        position: relative;
        z-index: 2;
    }
    
    .form-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: none;
        margin-bottom: 30px;
    }
    
    .form-card .card-header {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        border-radius: 15px 15px 0 0 !important;
        border: none;
    }
    
    .prescription-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        border: none;
        margin-bottom: 20px;
        transition: all 0.3s ease;
        border-left: 5px solid #667eea;
    }
    
    .prescription-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }
    
    .btn-modern {
        border-radius: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        border: none;
    }
    
    .btn-primary-modern {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .btn-primary-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .btn-success-modern {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
    }
    
    .btn-success-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(40, 167, 69, 0.4);
        color: white;
    }
    
    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .patient-info {
        background: linear-gradient(135deg, #f8f9ff 0%, #e8ecff 100%);
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 20px;
        border-left: 4px solid #667eea;
    }
    
    .medication-item {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 10px;
        margin-bottom: 10px;
        border-left: 3px solid #28a745;
    }
</style>

<div class="prescription-container mt-5 p-5">
    <div class="container">
        <div class="main-card">
            <!-- Page Header -->
            <div class="page-header">
                <div class="header-content">
                    <h1 class="display-5 fw-bold mb-3">
                        <i class="fas fa-prescription-bottle-alt me-3"></i>
                        Prescriptions Management
                    </h1>
                    <p class="lead mb-0">Create and manage patient prescriptions</p>
                </div>
            </div>
            
            <div class="p-4">
                <!-- Success/Error Messages -->
                <?php if ($success_message): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?= $success_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($error_message): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i><?= $error_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Navigation -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <a href="doctorDashboard.php" class="btn btn-secondary btn-modern">
                        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                    </a>
                    <button class="btn btn-success-modern" data-bs-toggle="modal" data-bs-target="#createPrescriptionModal">
                        <i class="fas fa-plus me-2"></i>New Prescription
                    </button>
                </div>
                
                <!-- Search Form -->
                <form method="GET" class="d-flex mb-4">
                    <input type="text" name="search" class="form-control me-2"
                           placeholder="Search by patient name..."
                           value="<?= htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary-modern">
                        <i class="fas fa-search me-1"></i>Search
                    </button>
                    <?php if ($search !== ''): ?>
                        <a href="prescriptions.php" class="btn btn-outline-secondary ms-2">
                            <i class="fas fa-times me-1"></i>Clear
                        </a>
                    <?php endif; ?>
                </form>
                
                <!-- Prescriptions List -->
                <h4 class="mb-4">
                    <i class="fas fa-list me-2 text-primary"></i>
                    Recent Prescriptions (<?= count($prescriptions); ?>)
                </h4>
                
                <?php if (!empty($prescriptions)): ?>
                    <div class="row">
                        <?php foreach ($prescriptions as $prescription): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="prescription-card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h6 class="card-title text-primary fw-bold mb-0">
                                                <i class="fas fa-user-circle me-2"></i>
                                                <?= htmlspecialchars($prescription['patient_name']); ?>
                                            </h6>
                                            <small class="text-muted">
                                                <?= date('M d, Y', strtotime($prescription['created_at'])); ?>
                                            </small>
                                        </div>
                                        
                                        <div class="patient-info">
                                            <div class="row text-sm">
                                                <div class="col-6">
                                                    <small><strong>Gender:</strong> <?= htmlspecialchars($prescription['gender']); ?></small>
                                                </div>
                                                <div class="col-6">
                                                    <small><strong>Blood:</strong> <?= htmlspecialchars($prescription['blood_group'] ?: 'N/A'); ?></small>
                                                </div>
                                                <div class="col-12 mt-1">
                                                    <small><strong>Phone:</strong> <?= htmlspecialchars($prescription['phone']); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="medication-item">
                                            <strong><i class="fas fa-pills me-2 text-success"></i>Medications:</strong>
                                            <p class="mb-2 small"><?= nl2br(htmlspecialchars($prescription['medications'])); ?></p>
                                            
                                            <div class="row">
                                                <div class="col-6">
                                                    <small><strong>Dosage:</strong> <?= htmlspecialchars($prescription['dosage']); ?></small>
                                                </div>
                                                <div class="col-6">
                                                    <small><strong>Frequency:</strong> <?= htmlspecialchars($prescription['frequency']); ?></small>
                                                </div>
                                                <div class="col-12 mt-1">
                                                    <small><strong>Duration:</strong> <?= htmlspecialchars($prescription['duration']); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php if ($prescription['instructions']): ?>
                                            <div class="mt-2">
                                                <small><strong><i class="fas fa-info-circle me-1 text-info"></i>Instructions:</strong></small>
                                                <p class="small text-muted mb-2"><?= nl2br(htmlspecialchars($prescription['instructions'])); ?></p>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($prescription['notes']): ?>
                                            <div class="mt-2">
                                                <small><strong><i class="fas fa-sticky-note me-1 text-warning"></i>Notes:</strong></small>
                                                <p class="small text-muted mb-0"><?= nl2br(htmlspecialchars($prescription['notes'])); ?></p>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="mt-3">
                                            <button class="btn btn-sm btn-outline-primary" onclick="printPrescription(<?= $prescription['prescription_id']; ?>)">
                                                <i class="fas fa-print me-1"></i>Print
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-prescription-bottle-alt fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No prescriptions found</h5>
                        <p class="text-muted">Start by creating a new prescription for your patients.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Create Prescription Modal -->
<div class="modal fade" id="createPrescriptionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i>Create New Prescription
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="patient_id" class="form-label">
                                <i class="fas fa-user me-2"></i>Select Patient *
                            </label>
                            <select name="patient_id" class="form-select" required>
                                <option value="">Choose Patient...</option>
                                <?php foreach ($patients as $patient): ?>
                                    <option value="<?= $patient['patient_id']; ?>">
                                        <?= htmlspecialchars($patient['patient_name']); ?> 
                                        (<?= htmlspecialchars($patient['gender']); ?>, 
                                        <?= $patient['dob'] ? date('Y') - date('Y', strtotime($patient['dob'])) : 'N/A'; ?> years)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="medications" class="form-label">
                                <i class="fas fa-pills me-2"></i>Medications *
                            </label>
                            <textarea name="medications" class="form-control" rows="3" 
                                    placeholder="List all medications (e.g., Paracetamol 500mg, Amoxicillin 250mg)" required></textarea>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="dosage" class="form-label">
                                <i class="fas fa-weight me-2"></i>Dosage *
                            </label>
                            <input type="text" name="dosage" class="form-control" 
                                   placeholder="e.g., 1 tablet" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="frequency" class="form-label">
                                <i class="fas fa-clock me-2"></i>Frequency *
                            </label>
                            <select name="frequency" class="form-select" required>
                                <option value="">Select...</option>
                                <option value="Once daily">Once daily</option>
                                <option value="Twice daily">Twice daily</option>
                                <option value="Three times daily">Three times daily</option>
                                <option value="Four times daily">Four times daily</option>
                                <option value="As needed">As needed</option>
                                <option value="Every 4 hours">Every 4 hours</option>
                                <option value="Every 6 hours">Every 6 hours</option>
                                <option value="Every 8 hours">Every 8 hours</option>
                                <option value="Every 12 hours">Every 12 hours</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="duration" class="form-label">
                                <i class="fas fa-calendar me-2"></i>Duration *
                            </label>
                            <input type="text" name="duration" class="form-control" 
                                   placeholder="e.g., 7 days, 2 weeks" required>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="instructions" class="form-label">
                                <i class="fas fa-info-circle me-2"></i>Instructions *
                            </label>
                            <textarea name="instructions" class="form-control" rows="3" 
                                    placeholder="Special instructions (e.g., Take with food, Take before meals)" required></textarea>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="notes" class="form-label">
                                <i class="fas fa-sticky-note me-2"></i>Additional Notes
                            </label>
                            <textarea name="notes" class="form-control" rows="2" 
                                    placeholder="Any additional notes or warnings..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="create_prescription" class="btn btn-success-modern">
                        <i class="fas fa-save me-2"></i>Create Prescription
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function printPrescription(prescriptionId) {
    // Open print page in new window
    window.open('printPrescription.php?id=' + prescriptionId, '_blank', 'width=800,height=600');
}

// Auto-hide alerts after 5 seconds
setTimeout(function() {
    $('.alert').fadeOut();
}, 5000);
</script>

<?php include("components/footer.php"); ?>