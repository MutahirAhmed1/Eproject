<?php
require_once "hospitalSystem/config.php";
include("components/header.php");

if (isset($_GET['search'])) {
    $keyword = "%{$_GET['search']}%";

    // Search in patients
    $patients = $pdo->prepare("SELECT * FROM users WHERE role='patient' AND name LIKE ?");
    $patients->execute([$keyword]);

    // Search in doctors
    $doctors = $pdo->prepare("SELECT * FROM users WHERE role='doctor' AND name LIKE ?");
    $doctors->execute([$keyword]);

    // Search in appointments
    $appointments = $pdo->prepare("
        SELECT a.*, u.name AS patient_name, d.name AS doctor_name
        FROM appointments a
        JOIN users u ON a.patient_id = u.user_id
        JOIN users d ON a.doctor_id = d.user_id
        WHERE u.name LIKE ? OR d.name LIKE ?
    ");
    $appointments->execute([$keyword, $keyword]);
}


// 1. Total Doctors
$totalDoctors = $pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn();

// 2. Total Patients
$totalPatients = $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn();

// 3. Today’s Appointments
$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE DATE(appointment_date) = ?");
$stmt->execute([$today]);
$todayAppointments = $stmt->fetchColumn();

// 4. Total Earnings / Fees Collected
$totalEarnings = $pdo->query("SELECT SUM(fee) FROM appointments")->fetchColumn();
$totalEarnings = $totalEarnings ? $totalEarnings : 0; // null handle

// 5. New Registrations (last 24h)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM patients WHERE created_at >= NOW() - INTERVAL 1 DAY");
$stmt->execute();
$newRegistrations = $stmt->fetchColumn();
?> 
<div class="container mt-3 p-3">
<div class="d-flex justify-content-between align-items-center mb-4">
  
  <!-- Shortcut Buttons -->
  <div>
    <a href="addDoctor.php" class="btn btn-sm btn-success me-2">
      <i class="bi bi-person-plus"></i> Add Doctor
    </a>
    <a href="addPatient.php" class="btn btn-sm btn-info">
      <i class="bi bi-person-plus-fill"></i> Add Patient
    </a>
  </div>

  <!-- Download Reports -->
  <div>
   <!-- Appointments CSV -->
<a href="export.php?type=appointments&format=csv" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-file-earmark-spreadsheet"></i> Download Appointments CSV
</a>

<!-- Appointments PDF -->
<a href="export.php?type=appointments&format=pdf" class="btn btn-sm btn-outline-danger">
    <i class="bi bi-file-earmark-pdf"></i> Download Appointments PDF
</a>

  </div>
</div>
</div>
 
<div class="container mt-4">
    <h5>Calendar</h5>
    <div class="input-group date" id="calendar" data-target-input="nearest">
        <input type="text" class="form-control datetimepicker-input" data-target="#calendar"/>
        <div class="input-group-append" data-target="#calendar" data-toggle="datetimepicker">
            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
        </div>
    </div>
</div>

   <div class="container mt-5">
  <div class="d-flex justify-content-between gap-3 flex-wrap">

    <!-- Total Doctors -->
    <div class="card shadow-sm text-center p-3 flex-fill">
      <i class="bi bi-person-badge fs-1 text-primary"></i>
      <h5 class="mt-2">Doctors</h5>
      <h3><?php echo $totalDoctors; ?></h3>
    </div>

    <!-- Total Patients -->
    <div class="card shadow-sm text-center p-3 flex-fill">
      <i class="bi bi-people fs-1 text-success"></i>
      <h5 class="mt-2">Patients</h5>
      <h3><?php echo $totalPatients; ?></h3>
    </div>

    <!-- Today's Appointments -->
    <div class="card shadow-sm text-center p-3 flex-fill">
      <i class="bi bi-calendar-check fs-1 text-warning"></i>
      <h5 class="mt-2">Today</h5>
      <h3><?php echo $todayAppointments; ?></h3>
    </div>

    <!-- Total Earnings -->
    <div class="card shadow-sm text-center p-3 flex-fill">
      <i class="bi bi-currency-dollar fs-1 text-danger"></i>
      <h5 class="mt-2">Earnings</h5>
      <h3>PKR <?php echo number_format($totalEarnings); ?></h3>
    </div>

    <!-- New Registrations -->
    <div class="card shadow-sm text-center p-3 flex-fill">
      <i class="bi bi-person-plus fs-1 text-info"></i>
      <h5 class="mt-2">New (24h)</h5>
      <h3><?php echo $newRegistrations; ?></h3>
    </div>

  </div>
</div>

<?php

// Example Queries --- adjust according to your DB structure

// 1. Appointments per Day (last 7 days)
$appointmentsData = $pdo->query("
    SELECT DATE(appointment_date) as day, COUNT(*) as total
    FROM appointments
    WHERE appointment_date >= CURDATE() - INTERVAL 7 DAY
    GROUP BY DATE(appointment_date)
    ORDER BY day ASC
")->fetchAll(PDO::FETCH_ASSOC);

// 2. Patient Growth (last 6 months)
$patientGrowth = $pdo->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total
    FROM patients
    WHERE created_at >= CURDATE() - INTERVAL 6 MONTH
    GROUP BY month
    ORDER BY month ASC
")->fetchAll(PDO::FETCH_ASSOC);

// 3. Doctor Specialization Ratio
$doctorSpec = $pdo->query("
    SELECT speciality, COUNT(*) as total
    FROM doctors
    GROUP BY speciality
")->fetchAll(PDO::FETCH_ASSOC);

// 4. Revenue Trends (last 6 months)
$revenueData = $pdo->query("
    SELECT DATE_FORMAT(appointment_date, '%Y-%m') as month, SUM(dd.consultation_fee) as total
    FROM appointments a
    JOIN doctors d ON a.doctor_id = d.doctor_id
    JOIN doctor_details dd ON d.doctor_id = dd.doctor_id
    WHERE appointment_date >= CURDATE() - INTERVAL 6 MONTH
    GROUP BY month
    ORDER BY month ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<?php
// Dummy Data
$appointmentsData = [
    ["day" => "Mon", "total" => 12],
    ["day" => "Tue", "total" => 19],
    ["day" => "Wed", "total" => 7],
    ["day" => "Thu", "total" => 14],
    ["day" => "Fri", "total" => 20],
    ["day" => "Sat", "total" => 9],
    ["day" => "Sun", "total" => 15],
];

$patientGrowth = [
    ["month" => "Jan", "total" => 30],
    ["month" => "Feb", "total" => 50],
    ["month" => "Mar", "total" => 70],
    ["month" => "Apr", "total" => 90],
    ["month" => "May", "total" => 120],
    ["month" => "Jun", "total" => 150],
];

$doctorSpec = [
    ["speciality" => "Cardiologist", "total" => 10],
    ["speciality" => "Dentist", "total" => 15],
    ["speciality" => "Neurologist", "total" => 8],
    ["speciality" => "Orthopedic", "total" => 7],
];

$revenueData = [
    ["month" => "Week 1", "total" => 500],
    ["month" => "Week 2", "total" => 800],
    ["month" => "Week 3", "total" => 600],
    ["month" => "Week 4", "total" => 1200],
];
?>

<div class="container mt-5">
  <div class="row g-4">

    <div class="col-md-6">
      <div class="card p-3 shadow-sm">
        <h5 class="text-center">Appointments per Day</h5>
        <canvas id="appointmentsChart"></canvas>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card p-3 shadow-sm">
        <h5 class="text-center">Patient Growth</h5>
        <canvas id="patientChart"></canvas>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card p-3 shadow-sm">
        <h5 class="text-center">Doctor Specialization Ratio</h5>
        <canvas id="doctorChart"></canvas>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card p-3 shadow-sm">
        <h5 class="text-center">Revenue Trends</h5>
        <canvas id="revenueChart"></canvas>
      </div>
    </div>

  </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const appointmentsData = <?php echo json_encode($appointmentsData); ?>;
    const patientGrowth = <?php echo json_encode($patientGrowth); ?>;
    const doctorSpec = <?php echo json_encode($doctorSpec); ?>;
    const revenueData = <?php echo json_encode($revenueData); ?>;

    // Appointments (Bar Chart)
    new Chart(document.getElementById('appointmentsChart'), {
        type: 'bar',
        data: {
            labels: appointmentsData.map(r => r.day),
            datasets: [{
                label: 'Appointments',
                data: appointmentsData.map(r => r.total),
                backgroundColor: '#4e73df'
            }]
        }
    });

    // Patient Growth (Line Chart)
    new Chart(document.getElementById('patientChart'), {
        type: 'line',
        data: {
            labels: patientGrowth.map(r => r.month),
            datasets: [{
                label: 'New Patients',
                data: patientGrowth.map(r => r.total),
                borderColor: '#1cc88a',
                fill: false
            }]
        }
    });

    // Doctor Specialization (Pie Chart)
    new Chart(document.getElementById('doctorChart'), {
        type: 'pie',
        data: {
            labels: doctorSpec.map(r => r.speciality),
            datasets: [{
                data: doctorSpec.map(r => r.total),
                backgroundColor: ['#f6c23e','#e74a3b','#36b9cc','#4e73df','#1cc88a']
            }]
        }
    });

    // Revenue Trends (Line Chart)
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: revenueData.map(r => r.month),
            datasets: [{
                label: 'Revenue (PKR)',
                data: revenueData.map(r => r.total),
                borderColor: '#e74a3b',
                fill: false
            }]
        }
    });
});
</script>


<?php 
$notifications = $pdo->query("
    SELECT * FROM notifications 
    ORDER BY created_at DESC 
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);

?>
 
<div class="container mt-5 p-5">
  <div class="row g-4"> <!-- Row Start -->

    <!-- Notifications (Left Side) -->
    <div class="col-md-6 col-xl-6">
      <div class="card shadow-sm h-100">
        <div class="card-header bg-primary text-white">
          <i class="bi bi-bell"></i> Notifications
        </div>
        <div class="card-body" style="max-height: 300px; overflow-y: auto;">
          <ul class="list-group list-group-flush">
            <li class="list-group-item">🔔 New patient registered: <strong>Ali Khan</strong></li>
            <li class="list-group-item">🔔 Appointment pending approval with <strong>Dr. Ahmed</strong></li>
            <li class="list-group-item">🔔 Low stock of medicines: <strong>Paracetamol</strong></li>
            <li class="list-group-item">🔔 Doctor <strong>Dr. Sara</strong> is on leave</li>
          </ul>
        </div>
        <div class="card-footer text-center">
          <a href="allNotifications.php" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
      </div>
    </div>

    <!-- Calendar (Right Side) -->
    <div class="col-sm-12 col-md-6 col-xl-6">
                        <div class="h-100 bg-light rounded p-4">
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <h6 class="mb-0">Calender</h6>
                                <a href="">Show All</a>
                            </div>
                            <div id="calender"></div>
                        </div>
                    </div>

  </div> <!-- Row End -->
</div>




<?php

// Recent Patients (last 5)
$recentPatients = $pdo->query("
    SELECT user_id, name, created_at 
    FROM users 
    WHERE role_id = 'patient' 
    ORDER BY created_at DESC 
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// Recent Doctors (last 5)
$recentDoctors = $pdo->query("
    SELECT user_id, name, created_at 
    FROM users 
    WHERE role_id = 'doctor' 
    ORDER BY created_at DESC 
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// Recent Appointments (last 5)
$recentAppointments = $pdo->query("
    SELECT a.appointment_id, a.status, a.appointment_date, 
           u.name AS patient_name, d.name AS doctor_name
    FROM appointments a
    JOIN users u ON a.patient_id = u.user_id
    JOIN users d ON a.doctor_id = d.user_id
    ORDER BY a.appointment_date DESC 
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

?>


<div class="row">
  <!-- Recent Patients -->
  <div class="col-md-4">
    <div class="card shadow-sm mb-3">
      <div class="card-header bg-success text-white">
        <i class="bi bi-person-plus"></i> Recent Patients
      </div>
      <ul class="list-group list-group-flush">
        <?php foreach ($recentPatients as $p) { ?>
          <li class="list-group-item">
            🧑 <?php echo $p['name']; ?> 
            <br><small class="text-muted"><?php echo $p['created_at']; ?></small>
          </li>
        <?php } ?>
      </ul>
    </div>
  </div>

  <!-- Recent Doctors -->
  <div class="col-md-4">
    <div class="card shadow-sm mb-3">
      <div class="card-header bg-primary text-white">
        <i class="bi bi-person-badge"></i> Recent Doctors
      </div>
      <ul class="list-group list-group-flush">
        <?php foreach ($recentDoctors as $d) { ?>
          <li class="list-group-item">
            👨‍⚕️ <?php echo $d['name']; ?> 
            <br><small class="text-muted"><?php echo $d['created_at']; ?></small>
          </li>
        <?php } ?>
      </ul>
    </div>
  </div>

  <!-- Recent Appointments -->
  <div class="col-md-4">
    <div class="card shadow-sm mb-3">
      <div class="card-header bg-warning text-dark">
        <i class="bi bi-calendar-check"></i> Recent Appointments
      </div>
      <ul class="list-group list-group-flush">
        <?php foreach ($recentAppointments as $a) { ?>
          <li class="list-group-item">
            📅 <?php echo $a['appointment_date']; ?> <br>
            Patient: <strong><?php echo $a['patient_name']; ?></strong><br>
            Doctor: <strong><?php echo $a['doctor_name']; ?></strong><br>
            Status: 
            <?php if ($a['status'] == 'confirmed') { ?>
              <span class="badge bg-success">Confirmed</span>
            <?php } elseif ($a['status'] == 'pending') { ?>
              <span class="badge bg-warning text-dark">Pending</span>
            <?php } else { ?>
              <span class="badge bg-danger">Cancelled</span>
            <?php } ?>
          </li>
        <?php } ?>
      </ul>
    </div>
  </div>
</div>

<?php 
$medicalNews = $pdo->query("
    SELECT * FROM medical_news 
    ORDER BY date DESC 
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

$healthTips = [
    "Drink at least 8 glasses of water daily",
    "Exercise 30 minutes every day",
    "Eat more fruits and vegetables",
    "Take regular breaks from screen",
    "Get 7-8 hours of sleep"
];

?>

<div class="row mt-4">

  <!-- Medical News -->
  <div class="col-md-6">
    <div class="card shadow-sm mb-3">
      <div class="card-header bg-info text-white">
        <i class="bi bi-newspaper"></i> Latest Medical News
      </div>
      <div class="card-body" style="max-height: 300px; overflow-y: auto;">
        <?php if (!empty($medicalNews)) { ?>
          <ul class="list-group list-group-flush">
            <?php foreach ($medicalNews as $news) { ?>
              <li class="list-group-item">
                <strong><?php echo htmlspecialchars($news['title']); ?></strong> <br>
                <?php echo htmlspecialchars($news['content']); ?> <br>
                <small class="text-muted">
                    Source: <?php echo $news['source']; ?> | Date: <?php echo $news['date']; ?>
                </small>
              </li>
            <?php } ?>
          </ul>
        <?php } else { ?>
          <p>No news available.</p>
        <?php } ?>
      </div>
    </div>
  </div>

  <!-- Health Tips -->
  <div class="col-md-6">
    <div class="card shadow-sm mb-3">
      <div class="card-header bg-success text-white">
        <i class="bi bi-heart-pulse"></i> Health Tips of the Day
      </div>
      <div class="card-body" style="max-height: 300px; overflow-y: auto;">
        <ul class="list-group list-group-flush">
          <?php foreach ($healthTips as $tip) { ?>
            <li class="list-group-item">💡 <?php echo $tip; ?></li>
          <?php } ?>
        </ul>
      </div>
    </div>
  </div>

</div>
 
<script type="text/javascript">
$(function () {
    $('#calendar').datetimepicker({
        inline: true,     // Calendar hamesha show hoga
        sideBySide: true, // Month aur time ek sath
        format: 'L'       // Date format
    });
});
</script>






<?php include("components/footer.php");?>