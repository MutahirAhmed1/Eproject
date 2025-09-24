<?php
include('php/query.php');
header('Content-Type: application/json');

$q = $_GET['q'] ?? '';
$q = "%$q%";

$results = [];

// Patients
$stmt = $pdo->prepare("SELECT name, user_id FROM users WHERE role_id='patient' AND name LIKE ?");
$stmt->execute([$q]);
while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    $results[] = ['type'=>'Patient','name'=>$row['name'],'url'=>"viewPatient.php?id=".$row['user_id']];
}

// Doctors
$stmt = $pdo->prepare("SELECT name, user_id FROM users WHERE role_id='doctor' AND name LIKE ?");
$stmt->execute([$q]);
while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    $results[] = ['type'=>'Doctor','name'=>$row['name'],'url'=>"viewDoctor.php?id=".$row['user_id']];
}

// Appointments
$stmt = $pdo->prepare("
    SELECT a.appointment_id, u.name as patient, d.name as doctor 
    FROM appointments a
    JOIN users u ON a.patient_id = u.user_id
    JOIN users d ON a.doctor_id = d.user_id
    WHERE u.name LIKE ? OR d.name LIKE ?
");
$stmt->execute([$q,$q]);
while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    $results[] = ['type'=>'Appointment','name'=>$row['patient'].' & '.$row['doctor'],'url'=>"viewAppointments.php"];
}

// JSON output
echo json_encode($results);
