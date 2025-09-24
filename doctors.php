<?php 
include("php/query.php"); // make sure $pdo is defined here
include("components/header.php");

// Enable PDO error mode
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>

<style>
/* Your existing doctor card CSS */
.doctor-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    overflow: hidden;
    margin-bottom: 30px;
    transition: transform 0.3s ease-in-out;
    min-height: 480px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.doctor-card:hover { transform: translateY(-5px); }
.doctor-image { position: relative; }
.doctor-image img { width: 100%; height: 200px; object-fit: cover; display: block; }
.doctor-overlay {
    position: absolute; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.4); display: flex; align-items: center; justify-content: center;
    opacity: 0; transition: opacity 0.3s ease-in-out;
}
.doctor-card:hover .doctor-overlay { opacity: 1; }
.social-links a {
    color: #fff; font-size: 18px; margin: 0 8px; display: inline-block; transition: color 0.3s;
}
.social-links a:hover { color: #0dcaf0; }
.doctor-content { padding: 15px; text-align: center; }
.doctor-content h4 { font-size: 1.2rem; margin-bottom: 5px; color: #333; }
.doctor-content .specialty { display: block; font-size: 0.95rem; color: #0dcaf0; margin-bottom: 10px; font-weight: 500; }
.doctor-meta { display: flex; justify-content: space-between; margin-top: 10px; font-size: 0.9rem; color: #555; }
.doctor-meta i { color: #0dcaf0; margin-right: 5px; }
.btn-appointment {
    display: inline-block; margin-top: 15px; padding: 8px 16px; background: #0dcaf0;
    color: #fff; font-size: 0.95rem; font-weight: 500; text-decoration: none; border-radius: 6px;
    transition: background 0.3s ease-in-out;
}
.btn-appointment:hover { background: #0aa2c0; }
</style>

<main class="main">
  <div class="page-title">
    <div class="heading">
      <div class="container text-center">
        <h1 class="heading-title">Doctors</h1>
        <p>Meet our experienced medical team.</p>
      </div>
    </div>
  </div>

  <section id="doctors" class="doctors section">
    <div class="container" data-aos="fade-up">
      <div class="row gy-4">

<?php
try {
    // Fetch doctors with user info, city, and doctor details
    $stmt = $pdo->query("
        SELECT d.doctor_id, u.name AS doctor_name, d.speciality, d.image, 
               dd.experience, dd.education, dd.consultation_fee, c.name AS city_name
        FROM doctors d
        JOIN users u ON d.user_id = u.user_id
        LEFT JOIN doctor_details dd ON d.doctor_id = dd.doctor_id
        LEFT JOIN cities c ON d.city_id = c.city_id
        ORDER BY d.doctor_id DESC
    ");
    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$doctors) {
        echo '<p class="text-center">No doctors found in the database.</p>';
    } else {
        foreach ($doctors as $doc) {
            // Handle image path
            $imageFile = $doc['image'];
            if (!empty($imageFile) && file_exists("adminPanel/" . $imageFile)) {
                $imagePath = "adminPanel/" . $imageFile;
            } else {
                $imagePath = "images/no-image.png";
            }
?>
<div class="col-lg-3 col-md-6" data-aos="fade-up">
    <div class="doctor-card">
        <div class="doctor-image">
            <img src="<?= htmlspecialchars($imagePath) ?>" 
                 alt="<?= htmlspecialchars($doc['doctor_name']) ?>" class="img-fluid">
            <div class="doctor-overlay">
                <div class="social-links">
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                    <a href="#"><i class="bi bi-envelope"></i></a>
                    <a href="#"><i class="bi bi-phone"></i></a>
                </div>
            </div>
        </div>
        <div class="doctor-content">
            <h4><?= htmlspecialchars($doc['doctor_name']) ?></h4>
            <span class="specialty"><?= htmlspecialchars($doc['speciality']) ?></span>
            <p><?= htmlspecialchars($doc['education'] ?? 'Experienced Doctor') ?></p>
            <div class="doctor-meta">
                <div class="experience">
                    <i class="bi bi-award"></i>
                    <span><?= htmlspecialchars($doc['experience'] ?? 'N/A') ?> Years</span>
                </div>
                <div class="department">
                    <i class="bi bi-geo-alt"></i>
                    <span><?= htmlspecialchars($doc['city_name'] ?? 'N/A') ?></span>
                </div>
                <div class="fee">
                    <i class="bi bi-cash-stack"></i>
                    <span>$<?= htmlspecialchars($doc['consultation_fee'] ?? '0.00') ?></span>
                </div>
            </div>
            <a href="bookAppointment.php?doctor_id=<?= $doc['doctor_id'] ?>" class="btn-appointment">Book Appointment</a>
        </div>
    </div>
</div>
<?php
        }
    }
} catch (PDOException $e) {
    echo '<p class="text-center text-danger">Database error: ' . $e->getMessage() . '</p>';
}
?>

      </div>
    </div>
  </section>
</main>

<?php include("components/footer.php"); ?>
