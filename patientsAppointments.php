<?php
ob_start();
include("php/query.php");
include("components/header.php");

// Cancel appointment request
if (isset($_GET['cancel_id'])) {
    $cancel_id = intval($_GET['cancel_id']);
    $update = $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE appointment_id = ? AND patient_id = ?");
    $update->execute([$cancel_id, $patient_id]);
    header("Location: patientsAppointments.php"); // refresh
    exit();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'patient') {
    header("Location: login.php");
    exit();
}

$patient_id = $_SESSION['user_id']; // ✅ user_id use karna chahiye patient ke liye

// Fetch appointments
$sql = "SELECT a.*, u.name AS doctor_name, d.speciality, c.name AS city_name
        FROM appointments a
        JOIN doctors d ON a.doctor_id = d.doctor_id
        JOIN users u ON d.user_id = u.user_id
        JOIN cities c ON d.city_id = c.city_id
        WHERE a.patient_id = ?
        ORDER BY a.appointment_date DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$patient_id]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Function to determine display status
function getAppointmentStatus($appointment){
    $now = new DateTime();
    $app_date = new DateTime($appointment['appointment_date']);

    if ($appointment['status'] == 'pending') {
        return "Pending";
    } elseif ($appointment['status'] == 'cancelled') {
        return "Cancelled";
    } elseif ($appointment['status'] == 'confirmed') {
        if ($app_date > $now) {
            return "Upcoming";
        } else {
            return "Completed";
        }
    }
    return ucfirst($appointment['status']);
}
?>

<div class="container mt-5 p-5">
    <div class="card p-4 shadow-lg">
        <h3 class="text-center mb-4">My Appointments</h3>

        <?php if(!empty($appointments)): ?>
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Doctor Name</th>
                    <th>Specialty</th>
                    <th>City</th>
                    <th>Date & Time</th>
                    <th>Fee</th>
                    <th>Status</th>
                    <th>Action</th> <!-- ✅ New Column -->
                </tr>
            </thead>
            <tbody>
                <?php foreach($appointments as $index => $app): ?>
                    <?php $status = getAppointmentStatus($app); ?>
                    <tr>
                        <td><?= $index + 1; ?></td>
                        <td><?= htmlspecialchars($app['doctor_name']); ?></td>
                        <td><?= htmlspecialchars($app['speciality']); ?></td>
                        <td><?= htmlspecialchars($app['city_name']); ?></td>
                        <td><?= date("d M Y, h:i A", strtotime($app['appointment_date'])); ?></td>
                        <td>$<?= number_format($app['fee'], 2); ?></td>
                        <td>
                            <span class="badge 
                                <?php
                                    echo ($status == 'Pending') ? 'bg-warning' : 
                                         (($status == 'Upcoming') ? 'bg-info' : 
                                         (($status == 'Completed') ? 'bg-success' : 'bg-danger'));
                                ?>">
                                <?= $status; ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($status == 'Pending' || $status == 'Upcoming'): ?>
                                <a href="patientsAppointments.php?cancel_id=<?= $app['appointment_id']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to cancel this appointment?');">
                                   Cancel
                                </a>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="alert alert-info text-center">No appointments found.</div>
        <?php endif; ?>

        <div class="text-center mt-3">
            <a href="patientsDashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>

<?php 
include("components/footer.php"); 
ob_end_flush();
?>
