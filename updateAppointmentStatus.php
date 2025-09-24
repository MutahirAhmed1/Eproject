<?php
include("php/query.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: doctorLogin.php");
    exit;
}

if (isset($_GET['id'], $_GET['status'])) {
    $id = (int) $_GET['id'];
    $status = $_GET['status'];

    // Allowed statuses
    $allowed = ['Pending', 'Confirmed', 'Cancelled', 'Completed'];
    if (!in_array($status, $allowed)) {
        die("Invalid status");
    }

    $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE appointment_id = ?");
    $stmt->execute([$status, $id]);
}

header("Location: viewAppointments.php");
exit;

