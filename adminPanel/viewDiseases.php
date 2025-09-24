<?php
include("php/query.php"); 
include("components/header.php");

// Ensure $diseases is defined to avoid "undefined variable" warning
$diseases = [];

try {
    // Delete Disease if requested
    if (isset($_GET['delete_id'])) {
        $delete_id = intval($_GET['delete_id']);
        $stmtDel = $pdo->prepare("DELETE FROM diseases WHERE disease_id = ?");
        if ($stmtDel->execute([$delete_id])) {
            echo "<script>alert('Disease deleted successfully!'); window.location='viewDiseases.php';</script>";
            exit;
        } else {
            echo "<script>alert('Error deleting disease');</script>";
        }
    }

    // Fetch all diseases
    $stmt = $pdo->prepare("SELECT * FROM diseases ORDER BY disease_id DESC");
    $stmt->execute();
    $diseases = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // show friendly message (you can log $e->getMessage() to file for debugging)
    echo "<div class='alert alert-danger'>Database error: " . htmlspecialchars($e->getMessage()) . "</div>";
}
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">🩺 Diseases Directory</h2>
        <a href="addDisease.php" class="btn btn-success shadow-sm">
            <i class="bi bi-plus-circle"></i> Add New Disease
        </a>
    </div>

    <?php if (!empty($diseases)): ?>
        <div class="row g-4 align-items-center">
            <?php foreach ($diseases as $disease): ?>
                <div class="col-sm-12 col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <h5 class="card-title text-primary fw-bold mb-2">
                                <?php echo htmlspecialchars($disease['disease_name']); ?>
                            </h5>

                            <?php if (!empty($disease['description'])): ?>
                                <p class="text-muted small mb-2"><strong>Description:</strong><br>
                                    <?php echo nl2br(htmlspecialchars($disease['description'])); ?>
                                </p>
                            <?php endif; ?>

                            <?php if (!empty($disease['symptoms'])): ?>
                                <p class="small mb-2"><strong>Symptoms:</strong><br>
                                    <?php echo nl2br(htmlspecialchars($disease['symptoms'])); ?>
                                </p>
                            <?php endif; ?>

                            <?php if (!empty($disease['prevention'])): ?>
                                <p class="small mb-2"><strong>Prevention:</strong><br>
                                    <?php echo nl2br(htmlspecialchars($disease['prevention'])); ?>
                                </p>
                            <?php endif; ?>

                            <?php if (!empty($disease['cure'])): ?>
                                <p class="small mb-0"><strong>Cure:</strong><br>
                                    <?php echo nl2br(htmlspecialchars($disease['cure'])); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer bg-light d-flex justify-content-between">
                            <a href="editDiseases.php?id=<?php echo $disease['disease_id']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <a href="viewDiseases.php?delete_id=<?php echo $disease['disease_id']; ?>"
                               onclick="return confirm('Are you sure you want to delete this disease?');"
                               class="btn btn-sm btn-outline-danger">
                               <i class="bi bi-trash"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center mt-3">
            ⚠️ No diseases found. <a href="addDisease.php" class="alert-link">Add a new disease</a>.
        </div>
    <?php endif; ?>
</div>

<?php include("components/footer.php"); ?>

