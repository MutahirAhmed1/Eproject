<?php
include('php/query.php');
include("components/header.php"); 

// Insert new record
if(isset($_POST['add'])){
    $patient_name = $_POST['patient_name'];
    $age = $_POST['age'];
    $diagnosis = $_POST['diagnosis'];
    $treatment = $_POST['treatment'];

    $stmt = $pdo->prepare("INSERT INTO medical_records (patient_name, age, diagnosis, treatment) VALUES (?,?,?,?)");
    $stmt->execute([$patient_name, $age, $diagnosis, $treatment]);
    header("Location: medicalRecord.php");
    exit;
}

// Delete record
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM medical_records WHERE id=?");
    $stmt->execute([$id]);
    header("Location: medicalRecord.php");
    exit;
}

// Update record
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $patient_name = $_POST['patient_name'];
    $age = $_POST['age'];
    $diagnosis = $_POST['diagnosis'];
    $treatment = $_POST['treatment'];

    $stmt = $pdo->prepare("UPDATE medical_records SET patient_name=?, age=?, diagnosis=?, treatment=? WHERE id=?");
    $stmt->execute([$patient_name, $age, $diagnosis, $treatment, $id]);
    header("Location: medicalRecord.php");
    exit;
}

// Search
$search = '';
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $stmt = $pdo->prepare("SELECT * FROM medical_records WHERE patient_name LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM medical_records ORDER BY id DESC");
}

$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<div class="container mt-5 p-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Medical Records</h2>
         <a href="doctorDashboard.php" class="btn btn-secondary me-2">Back to Dashboard</a>
        <!-- Add Record Button -->
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">Add Medical Record</button>
    </div>

    <!-- Search Form -->
    <form class="mb-3" method="GET" action="medicalRecord.php">
        <div class="input-group">
            <input type="text" class="form-control" name="search" placeholder="Search patient name..." value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-primary" type="submit">Search</button>
        </div>
    </form>

    <!-- Records Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient Name</th>
                <th>Age</th>
                <th>Diagnosis</th>
                <th>Treatment</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if($records): ?>
                <?php foreach($records as $row): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['patient_name'] ?></td>
                    <td><?= $row['age'] ?></td>
                    <td><?= $row['diagnosis'] ?></td>
                    <td><?= $row['treatment'] ?></td>
                    <td>
                        <!-- Edit Button -->
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>
                        <!-- Delete Button -->
                        <a href="medicalRecord.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this record?')">Delete</a>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <form method="POST" action="medicalRecord.php">
                      <div class="modal-header">
                        <h5 class="modal-title">Edit Record</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <div class="mb-3">
                            <label>Patient Name</label>
                            <input type="text" name="patient_name" class="form-control" value="<?= $row['patient_name'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Age</label>
                            <input type="number" name="age" class="form-control" value="<?= $row['age'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Diagnosis</label>
                            <textarea name="diagnosis" class="form-control" required><?= $row['diagnosis'] ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Treatment</label>
                            <textarea name="treatment" class="form-control" required><?= $row['treatment'] ?></textarea>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" name="update" class="btn btn-success">Update</button>
                      </div>
                      </form>
                    </div>
                  </div>
                </div>

                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">No records found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Add Record Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="medicalRecord.php">
      <div class="modal-header">
        <h5 class="modal-title">Add Medical Record</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label>Patient Name</label>
            <input type="text" name="patient_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Age</label>
            <input type="number" name="age" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Diagnosis</label>
            <textarea name="diagnosis" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Treatment</label>
            <textarea name="treatment" class="form-control" required></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="add" class="btn btn-success">Add Record</button>
      </div>
      </form>
    </div>
  </div>
</div>

<?php include('components/footer.php'); ?>
