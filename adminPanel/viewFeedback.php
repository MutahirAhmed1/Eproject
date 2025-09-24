<?php 
include("php/query.php");
include("components/header.php");

// Fetch feedback with doctor & patient names
$stmt = $pdo->query("
    SELECT f.feedback_id, 
           f.rating, 
           f.comments, 
           f.created_at,
           d.name AS doctor_name, 
           p.name AS patient_name
    FROM feedback f
    JOIN users d ON f.doctor_id = d.user_id
    JOIN users p ON f.patient_id = p.user_id
    ORDER BY f.created_at DESC
");
$feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Patient Feedback</h4>
        </div>
        <div class="card-body">
            <?php if ($feedbacks): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Doctor</th>
                                <th>Patient</th>
                                <th>Rating</th>
                                <th>Comments</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($feedbacks as $index => $fb): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($fb['doctor_name']) ?></td>
                                    <td><?= htmlspecialchars($fb['patient_name']) ?></td>
                                    <td>
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <i class="fa fa-star <?= $i <= $fb['rating'] ? 'text-warning' : 'text-muted' ?>"></i>
                                        <?php endfor; ?>
                                    </td>
                                    <td><?= htmlspecialchars($fb['comments']) ?></td>
                                    <td><?= date("d M Y", strtotime($fb['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted">No feedback available yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include("components/footer.php"); ?>


























<?php include("components/footer.php"); ?>