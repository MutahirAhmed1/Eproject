<?php
include("php/query.php");
include("components/header.php");

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../adminLogin.php");
    exit();
}
?>

<div class="container mt-5">
    <h2>Welcome Admin, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</h2>
    <p>You are now in the Admin Panel Dashboard.</p>

    <div class="mt-4">
        <a href="manage_doctors.php" class="btn btn-primary">Manage Doctors</a>
        <a href="manage_patients.php" class="btn btn-secondary">Manage Patients</a>
        <a href="manage_appointments.php" class="btn btn-info">Manage Appointments</a>
        <a href="adminLogout.php" class="btn btn-danger">Logout</a>
    </div>
</div>

<?php include("../components/footer.php"); ?>
