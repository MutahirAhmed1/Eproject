<?php
include("php/query.php"); // Database connection
include("components/header.php");

// Add Disease
if (isset($_POST['add_disease'])) {
    $disease_name = trim($_POST['disease_name']);
    $description  = trim($_POST['description']);
    $symptoms     = trim($_POST['symptoms']);
    $prevention   = trim($_POST['prevention']);
    $cure         = trim($_POST['cure']);

    if (!empty($disease_name) && !empty($description) && !empty($symptoms) && !empty($prevention) && !empty($cure)) {
        $stmt = $pdo->prepare("INSERT INTO diseases (disease_name, description, symptoms, prevention, cure) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$disease_name, $description, $symptoms, $prevention, $cure])) {
            echo "<script>alert('Disease added successfully!'); window.location='viewDiseases.php';</script>";
        } else {
            echo "<script>alert('Error while adding disease');</script>";
        }
    } else {
        echo "<script>alert('All fields are required');</script>";
    }
}
?>

<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h3 class="text-center mb-4">Add New Disease</h3>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Disease Name</label>
                <input type="text" name="disease_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Write short information about this disease..." required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Symptoms</label>
                <textarea name="symptoms" class="form-control" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Prevention</label>
                <textarea name="prevention" class="form-control" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Cure</label>
                <textarea name="cure" class="form-control" rows="3" required></textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="viewDiseases.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" name="add_disease" class="btn btn-primary">Add Disease</button>
            </div>
        </form>
    </div>
</div>

<?php include("components/footer.php"); ?>

