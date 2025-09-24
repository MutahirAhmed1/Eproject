<?php
include("php/query.php");
include("components/header.php");

if (isset($_POST['add_news'])) {
    $title   = trim($_POST['title']);
    $content = trim($_POST['content']);
    $source  = trim($_POST['source']);
    $date    = trim($_POST['date']);

    if (!empty($title) && !empty($content) && !empty($date)) {
        $stmt = $pdo->prepare("INSERT INTO medical_news (title, content, source, date) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$title, $content, $source, $date])) {
            echo "<script>alert('Medical News added successfully!'); window.location='viewMedicalNews.php';</script>";
        } else {
            echo "<script>alert('Error adding news!');</script>";
        }
    } else {
        echo "<script>alert('Title, Content, and Date are required!');</script>";
    }
}
?>

<div class="container mt-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">📰 Add Medical News</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label for="title" class="form-label">News Title</label>
                    <input type="text" name="title" id="title" class="form-control" placeholder="Enter news title" required>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea name="content" id="content" rows="5" class="form-control" placeholder="Enter detailed content" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="source" class="form-label">Source</label>
                    <input type="text" name="source" id="source" class="form-control" placeholder="Enter source (optional)">
                </div>

                <div class="mb-3">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" name="date" id="date" class="form-control" required>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" name="add_news" class="btn btn-success px-4">
                        <i class="bi bi-save"></i> Save News
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include("components/footer.php"); ?>
