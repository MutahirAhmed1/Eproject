<?php
include("php/query.php");
include("components/header.php");


if (isset($_GET['user_id'])) {
    $userId = $_GET['user_id'];

    $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->execute([$userId]);

    echo "<script>window.location.href='viewUser.php?msg=deleted';</script>";
    exit();
}

?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Users Management</h2>
        <a class="btn btn-primary btn-lg" href="addUser.php">
            <i class="bi bi-plus-circle"></i> Add User
        </a>
    </div>

    <div class="table-responsive shadow rounded">
        <table class="table table-hover table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Role</th>
                    <th colspan="2" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = $pdo->query("SELECT * FROM users");
                $allUsers = $query->fetchAll(PDO::FETCH_ASSOC);
                $count = 1;

                foreach ($allUsers as $user) {
                ?>
                    <tr>
                        <td><?php echo $count++; ?></td>
                        <td class="fw-semibold"><?php echo htmlspecialchars($user['name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><span class="text-muted"><?php echo $user['password']; ?></span></td>
                         <td><?php echo ucfirst($user['role_id']); ?></td>
                        <td class="text-center">
                            <a href="editUser.php?userId=<?php echo $user['user_id']; ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i> 
                            </a>
                        </td>
                        <td class="text-center">
                            <a href="?user_id=<?php echo $user['user_id']; ?>" onclick="return confirm('Are you sure to delete this user?');" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i> 
                            </a>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("components/footer.php"); ?>
