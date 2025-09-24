<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("php/query.php");
include("components/header.php");
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
   //echo "patient login";
   //echo "<pre>"; print_r($_SESSION['role']);
    exit();
} else {
    //echo "patient login";
    //exit();

    
    
    
    
    
// Fetch cities for dropdown
$cities = $pdo->query("SELECT * FROM cities")->fetchAll(PDO::FETCH_ASSOC);

// Initialize filters
$name = $city_id = $specialization = "";
$doctors = [];

// If search form is submitted
if ($_SERVER["REQUEST_METHOD"] === "GET" && (isset($_GET['name']) || isset($_GET['city_id']) || isset($_GET['specialty']))) {
    $name = trim($_GET['name']);
    $city_id = trim($_GET['city_id']);
    $specialization = trim($_GET['specialty']);

    $sql = "SELECT d.*, u.name AS doctor_name, u.email, u.phone AS user_phone, u.address AS user_address, 
        c.name AS city_name 
        FROM doctors d
        JOIN users u ON d.user_id = u.user_id
        JOIN cities c ON d.city_id = c.city_id
        WHERE 1=1";

$params = [];

if (!empty($name)) {
    $sql .= " AND u.name LIKE ?";
    $params[] = "%$name%";
}
if (!empty($city_id)) {
    $sql .= " AND d.city_id = ?";
    $params[] = $city_id;
}
if (!empty($specialization)) {
    $sql .= " AND d.speciality LIKE ?";
    $params[] = "%$specialization%";
}
//echo $sql; exit;
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

}
?>

<div class="container mt-5 p-5">
    <div class="card p-4 shadow-lg">
        <h3 class="text-center mb-4">Search Doctor</h3>

        <!-- Search Form -->
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" name="name" placeholder="Doctor Name" class="form-control" value="<?= htmlspecialchars($name); ?>">
            </div>

            <div class="col-md-3">
                <select name="city_id" class="form-control">
                    <option value="">Select City</option>
                    <?php foreach ($cities as $city): ?>
                        <option value="<?= $city['city_id']; ?>" <?= ($city_id == $city['city_id']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($city['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <input type="text" name="specialty" placeholder="Specialty" class="form-control" value="<?= htmlspecialchars($specialization); ?>">
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Search</button>
            </div>
        </form>

        <!-- Results -->
        <?php if (!empty($doctors)): ?>
            <table class="table table-bordered text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Specialty</th>
                        <th>City</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($doctors as $doctor): ?>
                    <tr>
                        <td><?= htmlspecialchars($doctor['doctor_name']); ?></td>
                        <td><?= htmlspecialchars($doctor['speciality']); ?></td>
                        <td><?= htmlspecialchars($doctor['city_name']); ?></td>
                        <td>
                            <a href="doctorProfile.php?id=<?= $doctor['doctor_id']; ?>" class="btn btn-info btn-sm">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php elseif ($_SERVER["REQUEST_METHOD"] === "GET"): ?>
            <div class="alert alert-warning text-center">No doctors found matching your criteria.</div>
        <?php endif; ?>

        <div class="text-center mt-3">
            <a href="patientsDashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>

    
    
    
    
    <?php
}
?>
<?php include("components/footer.php"); ?>

