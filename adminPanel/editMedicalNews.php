<?php
include("php/query.php");
include("components/header.php");

// Check if ID is passed
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Invalid Request'); window.location='viewMedicalNews.php';</script>";
    exit;
}

$id = intval($_GET['id']);

// Fetch current news details
$stmt = $pdo->prepare("SELECT * FROM medical_news WHERE news_id = ?");
$stmt->execute([$id]);
$newsData = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$newsData) {
    echo "<script>alert('News not found'); window.location='viewMedicalNews.php';</script>";
    exit;
}

// Update news when form is submitted
if (isset($_POST['update_news'])) {
    $title   = trim($_POST['title']);
    $content = trim($_POST['content']);
    $source  = trim($_POST['source']);
    $date    = trim($_POST['date']);

    if (!empty($title) && !empty($content) && !empty($date)) {
        $update = $pdo->prepare("UPDATE medical_news SET title = ?, content = ?, source = ?, date = ? WHERE news_id = ?");
        if ($update->execute([$title, $content, $source, $date, $id])) {
            echo "<script>alert('News updated successfully!'); window.location='viewMedicalNews.php';</script>";
        } else {
            echo "<script>alert('Error updating news');</script>";
        }
    } else {
        echo "<script>alert('Title, Content, and Date cannot be empty');</script>";
    }
}
?>

<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h3 class="text-center mb-4 text-primary">✏️ Edit Medical News</h3>
        <form method="POST">
            <div class="mb-3">
                <label for="title" class="form-label fw-bold">Title</label>
                <input type="text" name="title" id="title" class="form-control"
                       value="<?php echo htmlspecialchars($newsData['title']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="content" class="form-label fw-bold">Content</label>
                <textarea name="content" id="content" class="form-control" rows="6" required><?php echo htmlspecialchars($newsData['content']); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="source" class="form-label fw-bold">Source</label>
                <input type="text" name="source" id="source" class="form-control"
                       value="<?php echo htmlspecialchars($newsData['source']); ?>">
            </div>

            <div class="mb-3">
                <label for="date" class="form-label fw-bold">Date</label>
                <input type="date" name="date" id="date" class="form-control"
                       value="<?php echo htmlspecialchars($newsData['date']); ?>" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="viewMedicalNews.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" name="update_news" class="btn btn-primary">Update News</button>
            </div>
        </form>
    </div>
</div>

<?php include("components/footer.php"); ?>
