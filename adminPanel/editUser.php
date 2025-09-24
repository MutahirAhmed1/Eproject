<?php
include("php/query.php");
include("components/header.php");

// Get userId from URL
$userId = $_GET['userId'] ?? null;
$user = null;

// Fetch user details
if ($userId) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Update user details
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password']; // Agar plain text rakhna hai to hashing na lagayein
    $role_id = $_POST['role_id'];
    $update = $pdo->prepare("UPDATE users SET name=?, email=?, password=?,role_id=?  WHERE user_id=?");
    $update->execute([$name, $email, $password,$role_id, $userId]);

     echo "<script>window.location.href = 'viewUser.php?msg=updated';</script>";
    exit();
}
?>



<div class="container mt-5 p-5">
    <h2 class="mb-4 text-center">Edit User</h2>
    <?php if ($user): ?>
    <form method="POST" class="card p-4 shadow-sm" style="max-width: 500px; margin: auto;">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="text" name="password" value="<?php echo htmlspecialchars($user['password']); ?>" class="form-control" required>
        </div>
          <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="role_id" class="form-control" required>
             <option value="1" <?php echo ($user['role_id'] == '1') ? 'selected' : ''; ?>>Admin</option>
            <option value="2" <?php echo ($user['role_id'] == '2') ? 'selected' : ''; ?>>Doctor</option>
            <option value="3" <?php echo ($user['role_id'] == '3') ? 'selected' : ''; ?>>Patient</option>
        </select>
        <br>
        <button type="submit" name="update" class="btn btn-primary w-100">Update User</button>
    </form>
    <?php else: ?>
    <p class="text-danger text-center">User not found.</p>
    <?php endif; ?>
</div>

<?php include("components/footer.php"); ?>


