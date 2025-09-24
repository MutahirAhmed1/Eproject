
<?php
include("php/query.php");

$type = $_GET['type'] ?? 'patients';    // patients / doctors / appointments
$format = $_GET['format'] ?? 'csv';    // csv / pdf

// 1️⃣ Select query based on type
if ($type === 'patients') {
    $stmt = $pdo->query("SELECT name, email, phone, created_at FROM users WHERE role='patient'");
} elseif ($type === 'doctors') {
    $stmt = $pdo->query("SELECT name, specialization, city, created_at FROM users WHERE role='doctor'");
} else { // appointments
    $stmt = $pdo->query("
        SELECT a.appointment_id, u.name AS patient, d.name AS doctor, a.appointment_date, a.status
        FROM appointments a
        JOIN users u ON a.patient_id = u.user_id
        JOIN users d ON a.doctor_id = d.user_id
    ");
}

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 2️⃣ Export CSV
if ($format === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename='.$type.'_report.csv');

    $output = fopen('php://output', 'w');

    if (!empty($data)) {
        fputcsv($output, array_keys($data[0])); // column headers
        foreach ($data as $row) {
            fputcsv($output, $row);
        }
    }
    fclose($output);
    exit();
}

// 3️⃣ Export PDF (using FPDF)
if ($format === 'pdf') {
    require('fpdf/fpdf.php');
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(0,10, ucfirst($type).' Report',0,1,'C');
    $pdf->SetFont('Arial','',12);

    foreach ($data as $row) {
        $line = implode(' | ', $row);
        $pdf->Cell(0,10,$line,0,1);
    }

    $pdf->Output('D', $type.'_report.pdf');
    exit();
}
