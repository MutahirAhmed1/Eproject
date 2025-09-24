<?php
include("php/query.php");
include("components/header.php");

// Fetch all doctors with city names
//exit;
$doctors = $pdo->query("SELECT 
           d.doctor_id, 
           u.name AS doctor_name, u.email, u.password,
           d.phone, d.address, d.image, c.name AS city_name,
           dd.specialization, dd.services, dd.education, dd.experience,
           dd.rating, dd.reviews, dd.consultation_fee, dd.availability
    FROM doctors d
    JOIN users u ON d.user_id = u.user_id
    JOIN cities c ON d.city_id = c.city_id
    LEFT JOIN doctor_details dd ON d.doctor_id = dd.doctor_id
    ORDER BY d.doctor_id DESC
")->fetchAll();


if (isset($_GET['delete_id'])) {
    $deleteId = $_GET['delete_id'];

    // Fetch doctor image path
    $stmt = $pdo->prepare("SELECT image FROM doctors WHERE doctor_id = ?");
    $stmt->execute([$deleteId]);
    $doctor = $stmt->fetch();

    // Delete image if exists
    if ($doctor && !empty($doctor['image']) && file_exists($doctor['image'])) {
        unlink($doctor['image']);
    }

    // Delete from doctor_details first
    $stmt = $pdo->prepare("DELETE FROM doctor_details WHERE doctor_id = ?");
    $stmt->execute([$deleteId]);

    // Then delete doctor
    $stmt = $pdo->prepare("DELETE FROM doctors WHERE doctor_id = ?");
    $stmt->execute([$deleteId]);

    echo "<script>alert('Doctor Deleted Successfully');location.assign('viewDoctor.php');</script>";
    exit;
}

?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">View Doctors</h2>
        <a href="addDoctor.php" class="btn btn-success">Add New Doctor</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Specialization</th>
                    <th>Availability</th>
                    <th>View</th> 
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($doctors)): ?>
                <?php foreach ($doctors as $index => $doc): ?>
                    <?php 
                        $image = (!empty($doc['image']) && file_exists($doc['image'])) 
                                 ? $doc['image'] 
                                 : 'images/no-image.png'; 
                    ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <img src="<?= htmlspecialchars($image) ?>" 
                                 alt="Doctor Image" 
                                 class="img-thumbnail" 
                                 style="width:60px; height:60px; object-fit:cover;">
                        </td>
                        <td><?= htmlspecialchars($doc['doctor_name']) ?></td>
                        <td><?= htmlspecialchars($doc['specialization']) ?></td>
                        <td><?= htmlspecialchars($doc['availability']) ?></td>
   <td>
  <button type="button" 
          class="btn btn-sm btn-info mb-1" 
          data-bs-toggle="modal" 
          data-bs-target="#doctorModal<?= $doc['doctor_id'] ?>">
    View
  </button>
</td>

<td>
    <a href="editDoctor.php?id=<?= $doc['doctor_id'] ?>" 
       class="btn btn-sm btn-warning mb-1"><i class='bi bi-pencil-square'></i></a>
    <a href="viewDoctor.php?delete_id=<?= $doc['doctor_id'] ?>" 
       class="btn btn-sm btn-danger mb-1" 
       onclick="return confirm('Are you sure you want to delete this doctor?');"><i class='bi bi-trash'></i>
       
    </a>
</td>
<div class="modal fade" id="doctorModal<?= $doc['doctor_id'] ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title">Doctor Details - <?= htmlspecialchars($doc['doctor_name']) ?></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="row">
          <!-- Image -->
          <div class="col-md-4 text-center">
            <img src="<?= htmlspecialchars($image) ?>" 
                 alt="Doctor Image" 
                 class="img-fluid rounded mb-3" 
                 style="max-height:200px; object-fit:cover;">
          </div>

          <!-- Info -->
          <div class="col-md-8">
            <p><strong>Name:</strong> <?= htmlspecialchars($doc['doctor_name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($doc['email'] ?? 'N/A') ?></p>
            <p><strong>Password:</strong> <?= htmlspecialchars($doc['password'] ?? 'N/A') ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($doc['phone'] ?? 'N/A') ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($doc['address'] ?? 'N/A') ?></p>
            <p><strong>City:</strong> <?= htmlspecialchars($doc['city_name'] ?? 'N/A') ?></p>
            <hr>
            <p><strong>Specialization:</strong> <?= htmlspecialchars($doc['specialization'] ?? 'N/A') ?></p>
            <p><strong>Services:</strong> <?= htmlspecialchars($doc['services'] ?? 'N/A') ?></p>
            <p><strong>Education:</strong> <?= htmlspecialchars($doc['education'] ?? 'N/A') ?></p>
            <p><strong>Experience:</strong> <?= htmlspecialchars($doc['experience'] ?? 'N/A') ?> years</p>
            <p><strong>Rating:</strong> <?= htmlspecialchars($doc['rating'] ?? 'N/A') ?></p>
            <p><strong>Reviews:</strong> <?= htmlspecialchars($doc['reviews'] ?? 'N/A') ?></p>
            <p><strong>Consultation Fee:</strong> <?= htmlspecialchars($doc['consultation_fee'] ?? 'N/A') ?></p>
            <p><strong>Availability:</strong> <?= htmlspecialchars($doc['availability'] ?? 'N/A') ?></p>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="modal-footer">
        <a href="editDoctor.php?id=<?= $doc['doctor_id'] ?>" class="btn btn-primary">
          <i class="bi bi-pencil-square"></i>
        </a>
        <a href="viewDoctor.php?delete_id=<?= $doc['doctor_id'] ?>" 
           onclick="return confirm('Are you sure you want to delete this doctor?');" 
           class="btn btn-danger">
          <i class="bi bi-trash"></i> 
        </a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
</tr>

                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="14" class="text-center py-3">No doctors found</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("components/footer.php"); ?>




