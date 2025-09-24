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

// Fetch current consultation_fee from doctor_details table
$stmt = $pdo->prepare("SELECT consultation_fee FROM doctor_details WHERE doctor_id = ?");
$stmt->execute([$doctorId]);
$consultation_fee = $stmt->fetchColumn();

if (!$consultation_fee) {
    $consultation_fee = '';
}

$error = "";

// Update consultation_fee
if (isset($_POST['updateFee'])) {
    $consultation_fee = trim($_POST['consultation_fee']);
    $isValid = true;

    if (empty($consultation_fee)) {
        $error = "Consultation fee required";
        $isValid = false;
    } elseif (!is_numeric($consultation_fee)) {
        $error = "Fee must be a number";
        $isValid = false;
    }

    if ($isValid) {
        // Check if row exists in doctor_details
        $check = $pdo->prepare("SELECT detail_id FROM doctor_details WHERE doctor_id = ?");
        $check->execute([$doctorId]);

        if ($check->fetch()) {
            // Update existing row
            $stmt = $pdo->prepare("UPDATE doctor_details SET consultation_fee = ? WHERE doctor_id = ?");
            $stmt->execute([$consultation_fee, $doctorId]);
        } else {
            // Insert new row
            $stmt = $pdo->prepare("INSERT INTO doctor_details (doctor_id, consultation_fee) VALUES (?, ?)");
            $stmt->execute([$doctorId, $consultation_fee]);
        }

        echo "<script>alert('Consultation Fee Updated Successfully');location.href='doctorDashboard.php';</script>";
        exit;
    }
}
?>

<div class="container mt-5 p-5">
    <h2 class="text-center mb-4">Update Consultation Fee</h2>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <form method="POST">
                <div class="mb-3">
                    <label>Consultation Fee (PKR):</label>
                    <input type="text" name="consultation_fee" class="form-control"
                           value="<?php echo htmlspecialchars($consultation_fee); ?>">
                    <small class="text-danger"><?php echo $error; ?></small>
                </div>

                <button type="submit" name="updateFee" class="btn btn-primary">Update Fee</button>
                <a href="doctorDashboard.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?php include("components/footer.php"); ?>
