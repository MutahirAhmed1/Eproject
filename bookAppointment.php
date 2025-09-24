<?php
include("php/query.php");
include("components/header.php");

// Ensure patient is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'patient') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $appointment_datetime = $date . " " . $time . ":00";

    // Check if doctor already has appointment at that time
    $check = $pdo->prepare("SELECT * FROM appointments WHERE doctor_id = ? AND appointment_date = ?");
    $check->execute([$doctor_id, $appointment_datetime]);

    if ($check->rowCount() > 0) {
        // Doctor is busy -> get speciality
        $getSpeciality = $pdo->prepare("
            SELECT speciality 
            FROM doctors 
            WHERE doctor_id = ?
        ");
        $getSpeciality->execute([$doctor_id]);
        $speciality = $getSpeciality->fetchColumn();

        // Find alternative doctor with same speciality & free at that time
        $altDoctor = $pdo->prepare("
            SELECT d.doctor_id, u.name, d.speciality 
            FROM doctors d
            JOIN users u ON d.user_id = u.user_id
            WHERE d.speciality = ?
            AND d.doctor_id NOT IN (
                SELECT doctor_id FROM appointments WHERE appointment_date = ?
            )
            LIMIT 1
        ");
        $altDoctor->execute([$speciality, $appointment_datetime]);

        if ($altDoctor->rowCount() > 0) {
            $alt = $altDoctor->fetch();
            $message = "<div class='alert alert-warning'>
                          Doctor not available. You can book with Dr. <b>{$alt['name']}</b> ({$alt['speciality']}).
                        </div>";
        } else {
            $message = "<div class='alert alert-danger'>No doctor available at this time.</div>";
        }
    } else {
        // Doctor available -> Insert appointment
        $insert = $pdo->prepare("
            INSERT INTO appointments (patient_id, doctor_id, appointment_date, status, created_at, fee)
            VALUES (?, ?, ?, 'pending', NOW(), 1000)
        ");
        $insert->execute([$_SESSION['user_id'], $doctor_id, $appointment_datetime]);

        $message = "<div class='alert alert-success'>Appointment booked successfully!</div>";
    }
}
?>

<!-- HTML Form -->
<div class="container mt-5 p-5">
    <h2>Book Appointment</h2>
    <?php if (isset($message)) echo $message; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Select Doctor</label>
            <select name="doctor_id" class="form-control" required>
                <?php
                $doctors = $pdo->query("
                    SELECT d.doctor_id, u.name, d.speciality 
                    FROM doctors d
                    JOIN users u ON d.user_id = u.user_id
                ")->fetchAll();
                foreach ($doctors as $doc) {
                    echo "<option value='{$doc['doctor_id']}'>{$doc['name']} ({$doc['speciality']})</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Time</label>
            <input type="time" name="time" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Check Availability & Book</button>
        <a href="patientsDashboard.php" class="btn btn-secondary">Back To Dashboard</a>
    </form>
</div>
<?php include("components/footer.php"); ?>