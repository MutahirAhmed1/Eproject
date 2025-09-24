<?php
include("php/query.php");
include("components/header.php");

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invalid patient ID");
}

// Fetch patient data
$stmt = $pdo->prepare("SELECT p.* , u.name , u.email , u.password FROM patients p join users u ON p.user_id = u.user_id WHERE patient_id = ?");
$stmt->execute([$id]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    die("Patient not found");
}

// Fetch cities
$cities = $pdo->query("SELECT city_id, name FROM cities")->fetchAll(PDO::FETCH_ASSOC);

// Update Logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $city_id = $_POST['city_id'];

    try {
        $pdo->beginTransaction();

        // Update users table
        if (!empty($password)) {
            $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, password=? WHERE user_id=?");
            $stmt->execute([$name, $email, $password, $patient['user_id']]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET name=?, email=? WHERE user_id=?");
            $stmt->execute([$name, $email, $patient['user_id']]);
        }

    $stmt = $pdo->prepare("UPDATE patients SET  phone=?, address=?, gender=?, dob=?, city_id=? WHERE patient_id=?");
    $stmt->execute([ $phone, $address, $gender, $dob, $city_id, $id]);

     $pdo->commit();
      echo "<script>alert('Patients updated successfully!'); window.location='viewPatients.php';</script>";

    //  echo "<div class='alert alert-success text-center mt-3'>Patient updated successfully!</div>";

    $stmt = $pdo->prepare(" SELECT p.*, u.name, u.email, u.password 
            FROM patients p
            JOIN users u ON p.user_id = u.user_id
            WHERE p.patient_id= ?");
    $stmt->execute([$id]);
    $patient = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e){
        $pdo->rollBack();
         echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>
<div class="container p-5 mt-5">
    <h2>Edit Patient</h2>
    <form method="post" class="mt-4">
        <div class="mb-3">
            <label>Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($patient['name']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($patient['email']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password: <small>(Leave blank to keep old password)</small></label>
            <input type="text" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Phone:</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($patient['phone']) ?>" class="form-control">
        </div>
        <div class="mb-3">
            <label>Address:</label>
            <textarea name="address" class="form-control"><?= htmlspecialchars($patient['address']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Gender:</label>
            <select name="gender" class="form-control">
                <option value="Male" <?= ($patient['gender'] === 'Male') ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= ($patient['gender'] === 'Female') ? 'selected' : '' ?>>Female</option>
            </select>
        </div>
        <div class="mb-3">
            <label>DOB:</label>
            <input type="date" name="dob" value="<?= $patient['dob'] ?>" class="form-control">
        </div>
        <div class="mb-3">
            <label>City:</label>
            <select name="city_id" class="form-control">
                <option value="">Select City</option>
                <?php foreach ($cities as $city): ?>
                    <option value="<?= $city['city_id'] ?>" <?= ($patient['city_id'] == $city['city_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($city['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="viewPatients.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include("components/footer.php"); ?>