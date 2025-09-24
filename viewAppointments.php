<?php
include("php/query.php");
include("components/header.php");

// ✅ Ensure doctor login
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: doctorLogin.php");
    exit;
}

// ✅ Get doctor_id
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT doctor_id FROM doctors WHERE user_id = ?");
$stmt->execute([$user_id]);
$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doctor) {
    echo "Doctor profile not found.";
    exit;
}
$doctor_id = $doctor['doctor_id'];

$today = date('Y-m-d');

// ✅ Search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchClause = $search ? " AND u.name LIKE ? " : "";
$searchParam  = $search ? ["%$search%"] : [];

// ✅ Appointments queries
function getAppointments($pdo, $doctor_id, $dateCond, $searchClause, $params) {
    $sql = "
        SELECT a.appointment_id, u.name AS patient_name, a.appointment_date, a.status, a.fee
        FROM appointments a
        JOIN patients p ON a.patient_id = p.patient_id
        JOIN users u ON p.user_id = u.user_id
        WHERE a.doctor_id = ? {$dateCond} {$searchClause}
        ORDER BY a.appointment_date ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array_merge([$doctor_id], $params));
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$todayAppointments    = getAppointments($pdo, $doctor_id, "AND DATE(a.appointment_date) = ?", $searchClause, [$today, ...$searchParam]);
$upcomingAppointments = getAppointments($pdo, $doctor_id, "AND DATE(a.appointment_date) > ?", $searchClause, [$today, ...$searchParam]);
$pastAppointments     = getAppointments($pdo, $doctor_id, "AND DATE(a.appointment_date) < ?", $searchClause, [$today, ...$searchParam]);

?>
<div class="container mt-5 p-5">
    <h2 class="text-center mb-4">
        <i class="fas fa-calendar-alt me-2"></i>All Appointments Record
    </h2>

    <!-- Search -->
    <form method="GET" class="d-flex mb-4">
        <input type="text" name="search" class="form-control me-2"
               placeholder="Search by Patient Name"
               value="<?= htmlspecialchars($search); ?>">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-search me-1"></i>Search
        </button>
        <?php if ($search): ?>
            <a href="viewAppointments.php" class="btn btn-secondary ms-2">
                <i class="fas fa-times me-1"></i>Clear
            </a>
        <?php endif; ?>
    </form>
    <a href="doctorDashboard.php" class="btn btn-secondary me-2">Back to Dashboard</a>

    <!-- TODAY -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            Today's Appointments (<?= count($todayAppointments); ?>)
        </div>
        <div class="card-body">
            <?php if ($todayAppointments): ?>
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Patient</th>
                            <th>Date & Time</th>
                            <th>Fee</th>
                            <th>Status / Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($todayAppointments as $appt): ?>
                            <tr>
                                <td><?= htmlspecialchars($appt['patient_name']); ?></td>
                                <td><?= date('d M Y h:i A', strtotime($appt['appointment_date'])); ?></td>
                                <td>$<?= number_format($appt['fee'], 2); ?></td>
                                <td>
                                    <?php if ($appt['status'] == 'Pending'): ?>
                                        <a href="updateAppointmentStatus.php?id=<?= $appt['appointment_id']; ?>&status=Confirmed" class="btn btn-success btn-sm">Approve</a>
                                        <a href="updateAppointmentStatus.php?id=<?= $appt['appointment_id']; ?>&status=Cancelled" class="btn btn-danger btn-sm">Cancel</a>
                                    <?php elseif ($appt['status'] == 'Confirmed'): ?>
                                        <a href="updateAppointmentStatus.php?id=<?= $appt['appointment_id']; ?>&status=Completed" class="btn btn-primary btn-sm">Mark Completed</a>
                                        <a href="updateAppointmentStatus.php?id=<?= $appt['appointment_id']; ?>&status=Cancelled" class="btn btn-danger btn-sm">Cancel</a>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= $appt['status']; ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-center text-muted">No appointments for today.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- UPCOMING -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Upcoming Appointments (<?= count($upcomingAppointments); ?>)
        </div>
        <div class="card-body">
            <?php if ($upcomingAppointments): ?>
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Patient</th>
                            <th>Date & Time</th>
                            <th>Fee</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($upcomingAppointments as $appt): ?>
                            <tr>
                                <td><?= htmlspecialchars($appt['patient_name']); ?></td>
                                <td><?= date('d M Y h:i A', strtotime($appt['appointment_date'])); ?></td>
                                <td>$<?= number_format($appt['fee'], 2); ?></td>
                                <td><span class="badge bg-warning"><?= $appt['status']; ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-center text-muted">No upcoming appointments.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- PAST -->
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white">
            Past Appointments (<?= count($pastAppointments); ?>)
        </div>
        <div class="card-body">
            <?php if ($pastAppointments): ?>
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Patient</th>
                            <th>Date & Time</th>
                            <th>Fee</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pastAppointments as $appt): ?>
                            <tr>
                                <td><?= htmlspecialchars($appt['patient_name']); ?></td>
                                <td><?= date('d M Y h:i A', strtotime($appt['appointment_date'])); ?></td>
                                <td>$<?= number_format($appt['fee'], 2); ?></td>
                                <td><span class="badge bg-secondary"><?= $appt['status']; ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-center text-muted">No past appointments.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include("components/footer.php"); ?>