<?php
include("php/query.php"); 
include("components/header.php");

// Step 1: Check doctor_id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Request");
}
$doctor_id = $_GET['id'];

// Step 2: Fetch doctor details
$stmt = $pdo->prepare("
    SELECT d.doctor_id, 
           u.user_id, u.name AS doctor_name, u.email, u.password,
           d.phone, d.address, d.image, d.city_id, c.name AS city_name,
           dd.specialization, dd.services, dd.education, dd.experience,
           dd.rating, dd.reviews, dd.consultation_fee, dd.availability
    FROM doctors d
    JOIN users u ON d.user_id = u.user_id
    JOIN cities c ON d.city_id = c.city_id
    LEFT JOIN doctor_details dd ON d.doctor_id = dd.doctor_id
    WHERE d.doctor_id = ?
");
$stmt->execute([$doctor_id]);
$doc = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doc) {
    die("Doctor not found!");
}

// Step 3: Update form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name            = $_POST['name'];
    $email           = $_POST['email'];
    $password        = $_POST['password'];
    $phone           = $_POST['phone'];
    $address         = $_POST['address'];
    $city_id         = $_POST['city_id'];
    $specialization  = $_POST['specialization'];
    $services        = $_POST['services'];
    $education       = $_POST['education'];
    $experience      = $_POST['experience'];
    $rating          = $_POST['rating'];
    $reviews         = $_POST['reviews'];
    $consultation_fee= $_POST['consultation_fee'];
    $availability    = $_POST['availability'];

    // ✅ Update users
    $pdo->prepare("UPDATE users SET name=?, email=?, password=? WHERE user_id=?")
        ->execute([$name, $email, $password, $doc['user_id']]);

    // ✅ Update doctors
    $pdo->prepare("UPDATE doctors SET phone=?, address=?, city_id=? WHERE doctor_id=?")
        ->execute([$phone, $address, $city_id, $doctor_id]);

    // ✅ Update doctor_details (agar pehle se exist hai)
    $stmt2 = $pdo->prepare("SELECT * FROM doctor_details WHERE doctor_id=?");
    $stmt2->execute([$doctor_id]);
    if ($stmt2->fetch()) {
        $pdo->prepare("UPDATE doctor_details 
                       SET specialization=?, services=?, education=?, experience=?, 
                           rating=?, reviews=?, consultation_fee=?, availability=? 
                       WHERE doctor_id=?")
            ->execute([$specialization, $services, $education, $experience, 
                       $rating, $reviews, $consultation_fee, $availability, $doctor_id]);
    } else {
        $pdo->prepare("INSERT INTO doctor_details 
                       (doctor_id, specialization, services, education, experience, rating, reviews, consultation_fee, availability)
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute([$doctor_id, $specialization, $services, $education, $experience, $rating, $reviews, $consultation_fee, $availability]);
    }

    echo "<script>alert('Doctor Updated Successfully!'); window.location.href='viewDoctor.php';</script>";
    exit;
}
?>

<div class="container mt-5 p-5">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white">
            <h4>Edit Doctor - <?= htmlspecialchars($doc['doctor_name']) ?></h4>
        </div>
        <div class="card-body">
            <form method="post">

                <h5 class="text-primary">User Info</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label>Name</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($doc['doctor_name']) ?>" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($doc['email']) ?>" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Password</label>
                        <input type="text" name="password" value="<?= htmlspecialchars($doc['password']) ?>" class="form-control" required>
                    </div>
                </div>

                <h5 class="text-primary">Doctor Info</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" value="<?= htmlspecialchars($doc['phone']) ?>" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Address</label>
                        <input type="text" name="address" value="<?= htmlspecialchars($doc['address']) ?>" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>City</label>
                        <select name="city_id" class="form-control">
                            <?php
                            $cities = $pdo->query("SELECT * FROM cities")->fetchAll();
                            foreach ($cities as $city) {
                                $selected = ($doc['city_id'] == $city['city_id']) ? "selected" : "";
                                echo "<option value='{$city['city_id']}' $selected>{$city['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <h5 class="text-primary">Doctor Details</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label>Specialization</label>
                        <input type="text" name="specialization" value="<?= htmlspecialchars($doc['specialization']) ?>" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Services</label>
                        <input type="text" name="services" value="<?= htmlspecialchars($doc['services']) ?>" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Education</label>
                        <input type="text" name="education" value="<?= htmlspecialchars($doc['education']) ?>" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Experience</label>
                        <input type="text" name="experience" value="<?= htmlspecialchars($doc['experience']) ?>" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Rating</label>
                        <input type="number" step="0.1" name="rating" value="<?= htmlspecialchars($doc['rating']) ?>" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Reviews</label>
                        <input type="text" name="reviews" value="<?= htmlspecialchars($doc['reviews']) ?>" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Consultation Fee</label>
                        <input type="number" name="consultation_fee" value="<?= htmlspecialchars($doc['consultation_fee']) ?>" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Availability</label>
                        <input type="text" name="availability" value="<?= htmlspecialchars($doc['availability']) ?>" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Update Doctor</button>
                <a href="viewDoctor.php" class="btn btn-secondary">Cancel</a>

            </form>
        </div>
    </div>
</div>
<?php include("components/footer.php"); ?>
