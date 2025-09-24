<?php
include("php/query.php");
include("components/header.php");

// Doctor login check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Get doctor_id from doctors table using user_id
$stmt = $pdo->prepare("SELECT doctor_id FROM doctors WHERE user_id = ?");
$stmt->execute([$userId]);
$doctorId = $stmt->fetchColumn();

if (!$doctorId) {
    die("Doctor not found!");
}

// Fetch current availability from doctor_details table
$stmt = $pdo->prepare("SELECT availability FROM doctor_details WHERE doctor_id = ?");
$stmt->execute([$doctorId]);
$availability = $stmt->fetchColumn();

$start_time = '';
$end_time = '';
$days = 'Mon-Fri'; // default days

if (!empty($availability)) {
    // Expected format: Mon-Fri 09:00-17:00
    if (preg_match('/^([A-Za-z\-]+)\s+(\d{2}:\d{2})-(\d{2}:\d{2})$/', $availability, $matches)) {
        $days = $matches[1];
        $start_time = $matches[2];
        $end_time = $matches[3];
    }
}

$errors = ['start_time' => '', 'end_time' => ''];

// Update availability
if (isset($_POST['updateAvailability'])) {
    $start_time = trim($_POST['start_time']);
    $end_time = trim($_POST['end_time']);
    $isValid = true;

    if (empty($start_time)) {
        $errors['start_time'] = "Start time required";
        $isValid = false;
    }
    if (empty($end_time)) {
        $errors['end_time'] = "End time required";
        $isValid = false;
    }

    if ($isValid) {
        // Preserve days and update only times
        $availabilityValue = $days . " " . $start_time . '-' . $end_time;

        // Check if row exists in doctor_details
        $check = $pdo->prepare("SELECT detail_id FROM doctor_details WHERE doctor_id = ?");
        $check->execute([$doctorId]);

        if ($check->fetch()) {
            // Update existing row
            $stmt = $pdo->prepare("UPDATE doctor_details SET availability = ? WHERE doctor_id = ?");
            $stmt->execute([$availabilityValue, $doctorId]);
        } else {
            // Insert new row
            $stmt = $pdo->prepare("INSERT INTO doctor_details (doctor_id, availability) VALUES (?, ?)");
            $stmt->execute([$doctorId, $availabilityValue]);
        }

        echo "<script>alert('Availability Updated Successfully');location.href='doctorDashboard.php';</script>";
        exit;
    }
}
?>

<div class="container mt-5 p-5">
    <h2 class="text-center mb-4">Update Availability</h2>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <form method="POST">
                <div class="mb-3">
                    <label>Start Time:</label>
                    <input type="time" name="start_time" class="form-control" 
                           value="<?php echo htmlspecialchars($start_time); ?>">
                    <small class="text-danger"><?php echo $errors['start_time']; ?></small>
                </div>

                <div class="mb-3">
                    <label>End Time:</label>
                    <input type="time" name="end_time" class="form-control" 
                           value="<?php echo htmlspecialchars($end_time); ?>">
                    <small class="text-danger"><?php echo $errors['end_time']; ?></small>
                </div>

                <button type="submit" name="updateAvailability" class="btn btn-primary">Update Availability</button>
                <a href="doctorDashboard.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?php include("components/footer.php"); ?>
