<?php
include("php/query.php");
include("components/header.php");

// Check if ID is passed
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Invalid Request'); window.location='viewCity.php';</script>";
    exit;
}

$id = intval($_GET['id']);

// Fetch current city details
$stmt = $pdo->prepare("SELECT * FROM cities WHERE city_id = ?");
$stmt->execute([$id]);
$cityData = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cityData) {
    echo "<script>alert('City not found'); window.location='viewCity.php';</script>";
    exit;
}

// Update city when form is submitted
if (isset($_POST['update_city'])) {
    $city_name = trim($_POST['city_name']);

    if (!empty($city_name)) {
        $update = $pdo->prepare("UPDATE cities SET name = ? WHERE city_id = ?");
        if ($update->execute([$city_name, $id])) {
            echo "<script>alert('City updated successfully!'); window.location='viewCity.php';</script>";
        } else {
            echo "<script>alert('Error updating city');</script>";
        }
    } else {
        echo "<script>alert('City name cannot be empty');</script>";
    }
}
?>

<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h3 class="text-center mb-4">Edit City</h3>
        <form method="POST">
            <div class="mb-3">
                <label for="city_name" class="form-label">City Name</label>
                <input type="text" name="city_name" id="city_name" class="form-control" value="<?php echo htmlspecialchars($cityData['name']); ?>" required>
            </div>
            <div class="d-flex justify-content-between">
                <a href="viewCity.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" name="update_city" class="btn btn-primary">Update City</button>
            </div>
        </form>
    </div>
</div>

<?php include("components/footer.php"); ?>

