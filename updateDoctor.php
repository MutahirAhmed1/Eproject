<?php
include("php/query.php");
include("components/header.php");

// ✅ Check if doctor is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: doctorLogin.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch doctor data (join users + doctors + doctor_details)
$sql = "SELECT u.name, u.email, u.phone, u.address,
               d.doctor_id, d.speciality, d.license_number, d.city_id, d.image,
               dd.specialization, dd.services, dd.education, dd.experience, dd.consultation_fee, dd.availability
        FROM users u
        INNER JOIN doctors d ON u.user_id = d.user_id
        LEFT JOIN doctor_details dd ON d.doctor_id = dd.doctor_id
        WHERE u.user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // From users table
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // From doctors table
    $speciality = trim($_POST['speciality']);
    $license_number = trim($_POST['license_number']);
    $city_id = intval($_POST['city_id']);

    // From doctor_details table
    $specialization = trim($_POST['specialization']);
    $education = trim($_POST['education']);
    $services = trim($_POST['services']);
    $experience = intval($_POST['experience']);
    $consultation_fee = floatval($_POST['consultation_fee']);
    $availability = trim($_POST['availability']);

    $imageName = $doctor['image']; // existing image

    // ✅ Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $fileTmp = $_FILES['image']['tmp_name'];
        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $uploadDir = "uploads/doctors/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        if (move_uploaded_file($fileTmp, $uploadDir . $fileName)) {
            if ($doctor['image'] && file_exists($uploadDir . $doctor['image'])) {
                unlink($uploadDir . $doctor['image']); // delete old image
            }
            $imageName = $fileName;
        } else {
            $error = "Image upload failed!";
        }
    }

    if (!$error) {
        try {
            // ✅ Update users table
            $updateUser = "UPDATE users SET name=?, email=?, phone=?, address=? WHERE user_id=?";
            $pdo->prepare($updateUser)->execute([$name, $email, $phone, $address, $user_id]);

            // ✅ Update doctors table
            $updateDoctor = "UPDATE doctors 
                             SET speciality=?, license_number=?, city_id=?, image=? 
                             WHERE user_id=?";
            $pdo->prepare($updateDoctor)->execute([$speciality, $license_number, $city_id, $imageName, $user_id]);

            // ✅ Update or Insert into doctor_details
            $checkDetail = $pdo->prepare("SELECT detail_id FROM doctor_details WHERE doctor_id=?");
            $checkDetail->execute([$doctor['doctor_id']]);
            if ($checkDetail->fetch()) {
                $updateDetail = "UPDATE doctor_details 
                                 SET specialization=?, education=?, services=?, experience=?, consultation_fee=?, availability=? 
                                 WHERE doctor_id=?";
                $pdo->prepare($updateDetail)->execute([$specialization, $education, $services, $experience, $consultation_fee, $availability, $doctor['doctor_id']]);
            } else {
                $insertDetail = "INSERT INTO doctor_details (doctor_id, specialization, education, services, experience, consultation_fee, availability) 
                                 VALUES (?, ?, ?, ?, ?, ?, ?)";
                $pdo->prepare($insertDetail)->execute([$doctor['doctor_id'], $specialization, $education, $services, $experience, $consultation_fee, $availability]);
            }

            $success = "Profile updated successfully!";

            // ✅ Refresh doctor details
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$user_id]);
            $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            $error = "Update failed: " . $e->getMessage();
        }
    }
}
?>

<div class="container my-5 mt-5 p-5">
    <h2 class="mb-4 text-center">Update Profile</h2>
    <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="card p-4">
        <h4>Basic Info</h4>
        <div class="mb-3"><label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($doctor['name']); ?>" class="form-control" required>
        </div>
        <div class="mb-3"><label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($doctor['email']); ?>" class="form-control" required>
        </div>
        <div class="mb-3"><label>Phone</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($doctor['phone']); ?>" class="form-control" required>
        </div>
        <div class="mb-3"><label>Address</label>
            <textarea name="address" class="form-control" required><?= htmlspecialchars($doctor['address']); ?></textarea>
        </div>

        <h4>Doctor Info</h4>
        <div class="mb-3"><label>Speciality</label>
            <input type="text" name="speciality" value="<?= htmlspecialchars($doctor['speciality']); ?>" class="form-control" required>
        </div>
        <div class="mb-3"><label>License Number</label>
            <input type="text" name="license_number" value="<?= htmlspecialchars($doctor['license_number']); ?>" class="form-control">
        </div>
        <div class="mb-3"><label>City</label>
            <select name="city_id" class="form-control" required>
                <?php
                $cityQuery = $pdo->query("SELECT * FROM cities");
                while ($city = $cityQuery->fetch(PDO::FETCH_ASSOC)) {
                    $selected = ($city['city_id'] == $doctor['city_id']) ? "selected" : "";
                    echo "<option value='{$city['city_id']}' $selected>{$city['name']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3"><label>Profile Image</label><br>
            <img src="uploads/doctors/<?= $doctor['image'] ?: 'default.png'; ?>" width="100" class="mb-2"><br>
            <input type="file" name="image" class="form-control">
        </div>

        <h4>Additional Details</h4>
        <div class="mb-3"><label>Specialization</label>
            <input type="text" name="specialization" value="<?= htmlspecialchars($doctor['specialization']); ?>" class="form-control">
        </div>
        <div class="mb-3"><label>Education</label>
            <input type="text" name="education" value="<?= htmlspecialchars($doctor['education']); ?>" class="form-control">
        </div>
        <div class="mb-3"><label>Services</label>
            <textarea name="services" class="form-control"><?= htmlspecialchars($doctor['services']); ?></textarea>
        </div>
        <div class="mb-3"><label>Experience (years)</label>
            <input type="number" name="experience" value="<?= (int)$doctor['experience']; ?>" class="form-control">
        </div>
        <div class="mb-3"><label>Consultation Fee</label>
            <input type="number" step="0.01" name="consultation_fee" value="<?= (float)$doctor['consultation_fee']; ?>" class="form-control">
        </div>
        <div class="mb-3"><label>Availability</label>
            <input type="text" name="availability" value="<?= htmlspecialchars($doctor['availability']); ?>" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="doctorDashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include("components/footer.php"); ?>
