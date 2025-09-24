<?php
include("php/query.php");
include("components/header.php");

// Check if patient is logged in
if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php?redirect=appointment.php");
    exit();
}

$success = $error = "";

// Fetch logged-in patient data
$patient_id = $_SESSION['patient_id'];

// Fetch patient details from DB
$stmt = $pdo->prepare("SELECT name, email, phone FROM patients WHERE patient_id = ?");
$stmt->execute([$patient_id]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch doctors dynamically
$doctors = $pdo->query("SELECT id, name FROM doctors");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $doctor_id = $_POST['doctor'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $notes = $_POST['notes'];

    if (!empty($doctor_id) && !empty($appointment_date) && !empty($appointment_time)) {
        $appointment_datetime = $appointment_date . ' ' . $appointment_time;
        $status = 'Pending'; // Default status

        $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_datetime, notes, status, created_at) 
                VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $pdo->prepare($sql);

        if ($stmt->execute([$patient_id, $doctor_id, $appointment_datetime, $notes, $status])) {
            $success = "✅ Appointment booked successfully!";
        } else {
            $error = "❌ Error: Could not book appointment.";
        }
    } else {
        $error = "⚠ All fields are required!";
    }
}
?>

<main class="main">
    <div class="page-title">
        <div class="heading">
            <div class="container text-center">
                <h1>Book Appointment</h1>
                <p>Welcome, <?php echo htmlspecialchars($patient['name']); ?>! Schedule your appointment below.</p>
            </div>
        </div>
    </div>

    <section class="appointment section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
                    <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

                    <form action="" method="post">
                        <div class="row gy-4">
                            <!-- Patient Details -->
                            <div class="col-md-6">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($patient['name']); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control" value="<?php echo htmlspecialchars($patient['email']); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <input type="tel" class="form-control" value="<?php echo htmlspecialchars($patient['phone']); ?>" readonly>
                            </div>

                            <!-- Appointment Date -->
                            <div class="col-md-6">
                                <label for="appointment_date" class="form-label">Select Date</label>
                                <input type="date" name="appointment_date" id="appointment_date" class="form-control" required>
                            </div>

                            <!-- Appointment Time -->
                            <div class="col-md-6">
                                <label for="appointment_time" class="form-label">Select Time</label>
                                <input type="time" name="appointment_time" id="appointment_time" class="form-control" required>
                            </div>

                            <!-- Doctor Selection -->
                            <div class="col-md-6">
                                <select name="doctor" class="form-select" required>
                                    <option value="">Select Doctor</option>
                                    <?php while ($row = $doctors->fetch(PDO::FETCH_ASSOC)) { ?>
                                        <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <!-- Notes -->
                            <div class="col-12">
                                <textarea name="notes" class="form-control" rows="4" placeholder="Additional notes or symptoms (optional)"></textarea>
                            </div>

                            <!-- Submit -->
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary w-100">Book Appointment</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include("components/footer.php"); ?>

