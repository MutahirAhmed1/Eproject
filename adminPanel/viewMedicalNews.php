<?php
include("php/query.php");
include("components/header.php");

// Delete news
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $pdo->prepare("DELETE FROM medical_news WHERE news_id = ?");
    if ($stmt->execute([$delete_id])) {
        echo "<script>alert('News deleted successfully!'); window.location='viewMedicalNews.php';</script>";
    } else {
        echo "<script>alert('Error deleting news!');</script>";
    }
}

// Fetch all news
$stmt = $pdo->query("SELECT * FROM medical_news ORDER BY date DESC");
$news = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">📰 Medical News</h2>
        <a href="addMedicalNews.php" class="btn btn-success shadow-sm">
            <i class="bi bi-plus-circle"></i> Add News
        </a>
    </div>

    <?php if ($news): ?>
        <div class="row g-4">
            <?php foreach ($news as $item): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <h5 class="card-title text-primary fw-bold">
                                <?php echo htmlspecialchars($item['title']); ?>
                            </h5>
                            <p class="card-text small text-muted">
                                <?php echo nl2br(htmlspecialchars(substr($item['content'], 0, 150))); ?>...
                            </p>
                            <p class="text-secondary mb-1">
                                <strong>Source:</strong> 
                                <?php echo $item['source'] ? htmlspecialchars($item['source']) : "N/A"; ?>
                            </p>
                            <p class="text-muted small">
                                <i class="bi bi-calendar-event"></i> 
                                <?php echo htmlspecialchars($item['date']); ?>
                            </p>
                        </div>
                        <div class="card-footer bg-light d-flex justify-content-between">
                            <a href="editMedicalNews.php?id=<?php echo $item['news_id']; ?>" 
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <a href="viewMedicalNews.php?delete_id=<?php echo $item['news_id']; ?>" 
                               onclick="return confirm('Are you sure you want to delete this news?');" 
                               class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            ⚠️ No medical news available.
        </div>
    <?php endif; ?>
</div>

<?php include("components/footer.php"); ?>
