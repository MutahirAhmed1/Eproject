<?php
include("php/query.php");
include("components/header.php");

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='alert alert-danger text-center mt-5'>Invalid doctor ID</div>";
    exit();
}

$doctor_id = intval($_GET['id']);

// ✅ Fetch doctor details including user info
$stmt = $pdo->prepare("
    SELECT d.*, dd.*, u.name AS doctor_name, u.email AS doctor_email, c.name AS city_name
    FROM doctors d
    LEFT JOIN users u ON d.user_id = u.user_id
    LEFT JOIN doctor_details dd ON d.doctor_id = dd.doctor_id
    LEFT JOIN cities c ON d.city_id = c.city_id
    WHERE d.doctor_id = ?
");
$stmt->execute([$doctor_id]);
$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doctor) {
    echo "<div class='alert alert-danger text-center mt-5'>Doctor not found</div>";
    exit();
}
?>

<div class="container mt-5 p-5">
    <div class="card shadow-lg p-4 col-md-8 mx-auto">
        <div class="text-center">
            <img src="<?= htmlspecialchars($doctor['image']); ?>" alt="Doctor Image" 
                 class="img-thumbnail mb-3" style="width:150px;height:150px;object-fit:cover;border-radius:50%;">
            <h3 class="mb-2"><?= htmlspecialchars($doctor['doctor_name']); ?></h3>
            <p><strong>Specialization:</strong> <?= htmlspecialchars($doctor['specialization'] ?? $doctor['specialization']); ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($doctor['doctor_email']); ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($doctor['phone']); ?></p>
            <p><strong>City:</strong> <?= htmlspecialchars($doctor['city_name']); ?></p>
            <p><strong>Availability:</strong> <?= htmlspecialchars($doctor['availability'] ?? 'Not Set'); ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($doctor['address']); ?></p>
        </div>

        <div class="text-center mt-4">
            <a href="bookAppointment.php?doctor_id=<?= $doctor['doctor_id']; ?>" class="btn btn-primary btn-lg">
                Book Appointment
            </a>
            <a href="searchDoctor.php" class="btn btn-secondary btn-lg">Back to Search</a>
        </div>
    </div>
</div>
<?php include("components/footer.php"); ?>
