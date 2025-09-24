<?php
include('php/query.php');
include('components/header.php');

if(!isset($_SESSION['user_id'])){
    die("You must login first");
}

$user_id = $_SESSION['user_id'];

// DELETE patient record
if(isset($_GET['delete']) && $_GET['delete'] == '1'){
    // Delete from patients table
    $stmt = $pdo->prepare("DELETE FROM patients WHERE user_id = ?");
    $stmt->execute([$user_id]);

    // Delete from user table
    $stmt2 = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt2->execute([$user_id]);

    session_destroy(); // logout after deletion
    header("Location: login.php");
    exit;
}

// UPDATE patient info
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $blood_group = $_POST['blood_group'];
    $emergency_contact = $_POST['emergency_contact'];
    $medical_history = $_POST['medical_history'];
    $city_id = $_POST['city_id'];

    // Update user table
    $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, phone=?, address=? WHERE user_id=?");
    $stmt->execute([$name, $email, $phone, $address, $user_id]);

    // Update patients table
    $stmt2 = $pdo->prepare("UPDATE patients SET gender=?, dob=?, blood_group=?, emergency_contact=?, medical_history=?, city_id=? WHERE user_id=?");
    $stmt2->execute([$gender, $dob, $blood_group, $emergency_contact, $medical_history, $city_id, $user_id]);

    header("Location: patientProfile.php");
    exit;
}

// Fetch user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    die("User not found!");
}

// Fetch patient info
$stmt2 = $pdo->prepare("SELECT * FROM patients WHERE user_id = ?");
$stmt2->execute([$user_id]);
$patient = $stmt2->fetch(PDO::FETCH_ASSOC);
?>



<div class="container mt-5 p-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Patient Profile</h2>
        <div>
            <a href="patientsDashboard.php" class="btn btn-secondary me-2">Back to Dashboard</a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal">Edit Profile</button>
            <a href="patientProfile.php?user_id=<?= $user_id ?>&delete=1" class="btn btn-danger" onclick="return confirm('Are you sure to delete this patient?')">Delete</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($user['name']) ?></h5>
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone']) ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($user['address']) ?></p>
            <p><strong>Role ID:</strong> <?= htmlspecialchars($user['role_id']) ?></p>
            <p><strong>Created At:</strong> <?= htmlspecialchars($user['created_at']) ?></p>

            <hr>

            <?php if($patient): ?>
            <p><strong>Gender:</strong> <?= htmlspecialchars($patient['gender']) ?></p>
            <p><strong>DOB:</strong> <?= htmlspecialchars($patient['dob']) ?></p>
            <p><strong>Blood Group:</strong> <?= htmlspecialchars($patient['blood_group']) ?></p>
            <p><strong>Emergency Contact:</strong> <?= htmlspecialchars($patient['emergency_contact']) ?></p>
            <p><strong>Medical History:</strong> <?= htmlspecialchars($patient['medical_history']) ?></p>
            <p><strong>City ID:</strong> <?= htmlspecialchars($patient['city_id']) ?></p>
            <p><strong>Patient Phone:</strong> <?= htmlspecialchars($patient['phone']) ?></p>
            <p><strong>Patient Address:</strong> <?= htmlspecialchars($patient['address']) ?></p>
            <p><strong>Created At:</strong> <?= htmlspecialchars($patient['created_at']) ?></p>
            <?php else: ?>
            <p>No patient details found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="patientProfile.php?user_id=<?= $user_id ?>">
      <div class="modal-header">
        <h5 class="modal-title">Edit Patient Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <h6>User Info</h6>
        <div class="row mb-3">
            <div class="col">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>
            <div class="col">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone']) ?>">
            </div>
            <div class="col">
                <label>Address</label>
                <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($user['address']) ?>">
            </div>
        </div>

        <hr>
        <h6>Patient Info</h6>
        <div class="row mb-3">
            <div class="col">
                <label>Gender</label>
                <input type="text" name="gender" class="form-control" value="<?= htmlspecialchars($patient['gender'] ?? '') ?>">
            </div>
            <div class="col">
                <label>DOB</label>
                <input type="date" name="dob" class="form-control" value="<?= htmlspecialchars($patient['dob'] ?? '') ?>">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col">
                <label>Blood Group</label>
                <input type="text" name="blood_group" class="form-control" value="<?= htmlspecialchars($patient['blood_group']) ?>">
            </div>
            <div class="col">
                <label>Emergency Contact</label>
                <input type="text" name="emergency_contact" class="form-control" value="<?= htmlspecialchars($patient['emergency_contact']) ?>">
            </div>
        </div>
        <div class="mb-3">
            <label>Medical History</label>
            <textarea name="medical_history" class="form-control"><?= htmlspecialchars($patient['medical_history']) ?></textarea>
        </div>
        <div class="row mb-3">
            <div class="col">
                <label>City ID</label>
                <input type="text" name="city_id" class="form-control" value="<?= htmlspecialchars($patient['city_id']) ?>">
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="update" class="btn btn-success">Update Profile</button>
      </div>
      </form>
    </div>
  </div>
</div>

<?php include("components/footer.php"); ?>

