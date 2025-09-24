<?php
include("php/query.php");
include("components/header.php");

// Delete City if delete_id is set
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);

    try {
        $stmt = $pdo->prepare("DELETE FROM cities WHERE city_id = ?");
        if ($stmt->execute([$id])) {
            echo "<script>alert('City Deleted Successfully'); window.location='viewCity.php';</script>";
        }
    } catch (PDOException $e) {
        echo "<script>alert('Cannot delete city. It may be linked to doctors.'); window.location='viewCity.php';</script>";
    }
}
?>

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
            <h4 class="mb-0">Cities List</h4>
            <a href="addCity.php" class="btn btn-light btn-sm fw-bold">+ Add New City</a>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>ID</th>
                            <th>City Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM cities ORDER BY city_id DESC");
                        if ($stmt->rowCount() > 0) {
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo "<tr class='text-center'>
                                        <td>{$row['city_id']}</td>
                                        <td>{$row['name']}</td>
                                        <td>
                                            <a href='editCity.php?id={$row['city_id']}' class='btn btn-primary btn-sm me-2'>
                                                <i class='bi bi-pencil-square'></i>
                                            </a>
                                            <a href='viewCity.php?delete_id={$row['city_id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>
                                                <i class='bi bi-trash'></i>
                                            </a>
                                        </td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center text-muted'>No Cities Found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include("components/footer.php"); ?>
