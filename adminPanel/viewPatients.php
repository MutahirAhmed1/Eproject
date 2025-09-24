<?php
include("php/query.php");
include("components/header.php");

// Delete Logic
// if (isset($_GET['delete_id'])) {
//     $id = intval($_GET['delete_id']);
//     $stmt = $pdo->prepare("DELETE FROM patients WHERE patient_id = ?");
//     $stmt->execute([$id]);
//     header("Location: viewPatients.php");
//     exit;
// }
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $stmt = $pdo->prepare("DELETE FROM patients WHERE patient_id = ?");
    $stmt->execute([$id]);
    // Koi redirect nahi, same page pe data reload hoga
}



// Fetch Patients with City Name
$sql = "
    SELECT 
        p.patient_id, p.user_id, p.phone, p.address, p.gender, p.dob, p.created_at,
        u.name, u.email, u.password,
        c.name AS city_name
    FROM patients p
    JOIN users u ON p.user_id = u.user_id
    LEFT JOIN cities c ON p.city_id = c.city_id
    ORDER BY p.patient_id DESC
";
$patients = $pdo->query($sql)->fetchAll();
?>
<div class="container p-5 mt-5">
    <h2 class="mb-4">Patient List</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Password</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Gender</th>
                <th>DOB</th>
                <th>City</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
             <?php if (!empty($patients)): ?>
            <?php foreach ($patients as $i => $pat): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($pat['name']) ?></td>
                        <td><?= htmlspecialchars($pat['email']) ?></td>
                        <td><?= htmlspecialchars($pat['password']) ?></td>
                        <td><?= htmlspecialchars($pat['phone']) ?></td>
                        <td><?= htmlspecialchars($pat['address']) ?></td>
                        <td><?= htmlspecialchars($pat['gender']) ?></td>
                        <td><?= htmlspecialchars($pat['dob']) ?></td>
                        <td><?= htmlspecialchars($pat['city_name']) ?></td>
                        <td><?= htmlspecialchars($pat['created_at']) ?></td>
                <td>
                    <a href="editPatients.php?id=<?= $pat['patient_id'] ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="viewPatients.php?delete_id=<?= $pat['patient_id'] ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm('Are you sure you want to delete this patient?');">
                                <i class="bi bi-trash"></i>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="11" class="text-center">No patients found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    </div>
    <?php include("components/footer.php"); ?>

