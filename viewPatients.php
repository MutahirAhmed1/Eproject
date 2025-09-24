<?php
include("php/query.php");
include("components/header.php");

// Doctor login check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Doctor ID nikalna doctors table se
$stmt = $pdo->prepare("SELECT doctor_id FROM doctors WHERE user_id = ?");
$stmt->execute([$userId]);
$doctorId = $stmt->fetchColumn();

if (!$doctorId) {
    die("Doctor not found!");
}

// Patients fetch karna jinhon ne appointment book ki hai is doctor ke sath
$stmt = $pdo->prepare("
    SELECT DISTINCT p.patient_id, u.name, u.email, p.phone, p.address, 
           p.gender, p.dob, p.blood_group, p.emergency_contact, a.appointment_date, a.status
    FROM appointments a
    INNER JOIN patients p ON a.patient_id = p.patient_id
    INNER JOIN users u ON p.user_id = u.user_id
    WHERE a.doctor_id = ?
    ORDER BY a.appointment_date DESC
");
$stmt->execute([$doctorId]);
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5 p-5">
    <h2 class="text-center mb-4">My Patients</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Patient Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Gender</th>
                    <th>DOB</th>
                    <th>Blood Group</th>
                    <th>Emergency Contact</th>
                    <th>Last Appointment</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($patients)): ?>
                    <?php foreach ($patients as $index => $patient): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo htmlspecialchars($patient['name']); ?></td>
                            <td><?php echo htmlspecialchars($patient['email']); ?></td>
                            <td><?php echo htmlspecialchars($patient['phone']); ?></td>
                            <td><?php echo htmlspecialchars($patient['address']); ?></td>
                            <td><?php echo htmlspecialchars($patient['gender']); ?></td>
                            <td><?php echo htmlspecialchars($patient['dob']); ?></td>
                            <td><?php echo htmlspecialchars($patient['blood_group']); ?></td>
                            <td><?php echo htmlspecialchars($patient['emergency_contact']); ?></td>
                            <td><?php echo htmlspecialchars($patient['appointment_date']); ?></td>
                            <td><?php echo htmlspecialchars($patient['status']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11" class="text-center">No patients found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <a href="doctorDashboard.php" class="btn btn-secondary me-2">Back to Dashboard</a>
    </div>
</div>

<?php include("components/footer.php"); ?>
