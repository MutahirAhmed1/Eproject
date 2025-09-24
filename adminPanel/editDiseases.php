<?php
include("php/query.php");
include("components/header.php");

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Invalid request!'); window.location='viewDiseases.php';</script>";
    exit;
}

$disease_id = intval($_GET['id']);

// Fetch disease details
$stmt = $pdo->prepare("SELECT * FROM diseases WHERE disease_id = ?");
$stmt->execute([$disease_id]);
$disease = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$disease) {
    echo "<script>alert('Disease not found!'); window.location='viewDiseases.php';</script>";
    exit;
}

// Update disease
if (isset($_POST['update_disease'])) {
    $disease_name = trim($_POST['disease_name']);
    $description  = trim($_POST['description']);
    $symptoms     = trim($_POST['symptoms']);
    $prevention   = trim($_POST['prevention']);
    $cure         = trim($_POST['cure']);

    if (!empty($disease_name) && !empty($description) && !empty($symptoms) && !empty($prevention) && !empty($cure)) {
        $update = $pdo->prepare("UPDATE diseases SET disease_name=?, description=?, symptoms=?, prevention=?, cure=? WHERE disease_id=?");
        if ($update->execute([$disease_name, $description, $symptoms, $prevention, $cure, $disease_id])) {
            echo "<script>alert('Disease updated successfully!'); window.location='viewDiseases.php';</script>";
        } else {
            echo "<script>alert('Error updating disease');</script>";
        }
    } else {
        echo "<script>alert('All fields are required!');</script>";
    }
}
?>

<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h3 class="text-center mb-4 text-primary">✏️ Edit Disease</h3>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Disease Name</label>
                <input type="text" name="disease_name" class="form-control" 
                       value="<?php echo htmlspecialchars($disease['disease_name']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" required><?php echo htmlspecialchars($disease['description']); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Symptoms</label>
                <textarea name="symptoms" class="form-control" rows="3" required><?php echo htmlspecialchars($disease['symptoms']); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Prevention</label>
                <textarea name="prevention" class="form-control" rows="3" required><?php echo htmlspecialchars($disease['prevention']); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Cure</label>
                <textarea name="cure" class="form-control" rows="3" required><?php echo htmlspecialchars($disease['cure']); ?></textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="viewDiseases.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" name="update_disease" class="btn btn-primary">Update Disease</button>
            </div>
        </form>
    </div>
</div>

<?php include("components/footer.php"); ?>
