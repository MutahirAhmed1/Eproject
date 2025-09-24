<?php
include("php/query.php");
include("components/header.php");

// Initialize variables
$doctorName = $doctorAddress = $doctorPhone = $doctorEmail = $doctorSpecialization = $doctorEducation = $doctorExperience = $doctorRating = $doctorReviews = $doctorCity = $doctorPassword = $doctorAvailability = $doctorConsultationFee = "";
$doctorNameErr = $doctorAddressErr = $doctorPhoneErr = $doctorEmailErr = $doctorSpecializationErr = $doctorEducationErr = $doctorExperienceErr = $doctorRatingErr = $doctorReviewsErr = $doctorCityErr = $doctorPasswordErr = $doctorAvailabilityErr = $doctorImageErr = $doctorConsultationFeeErr = ""; "";

// Fetch cities
$cities = $pdo->query("SELECT city_id, name FROM cities")->fetchAll();

// Form submission
if(isset($_POST['addDoctor'])){
    $doctorName = trim($_POST['doctorName']);
    $doctorAddress = trim($_POST['doctorAddress']);
    $doctorPhone = trim($_POST['doctorPhone']);
    $doctorEmail = trim($_POST['doctorEmail']);
    $doctorSpecialization = trim($_POST['doctorSpecialization']);
    $doctorEducation = trim($_POST['doctorEducation']);
    $doctorExperience = trim($_POST['doctorExperience']);
    $doctorRating = trim($_POST['doctorRating']);
    $doctorReviews = trim($_POST['doctorReviews']);
    $doctorPassword = trim($_POST['doctorPassword']);
   $doctorAvailability       = trim($_POST['doctorAvailability']);
   $doctorCustomAvailability = trim($_POST['doctorCustomAvailability']);
   $doctorConsultationFee = trim($_POST['doctorConsultationFee']);
   $doctorCity               = trim($_POST['doctorCity']);

// Final availability value
if (!empty($doctorCustomAvailability)) {
    $finalAvailability = $doctorAvailability . " | " . $doctorCustomAvailability;
} else {
    $finalAvailability = $doctorAvailability;
}


    // Image
    $imageName = $_FILES['doctorImage']['name'];
    $imageTmp = $_FILES['doctorImage']['tmp_name'];
    $destination = "images/";

    if(!is_dir($destination)){
        mkdir($destination, 0777, true);
    }

    $imagePath = $destination . time() . "_" . basename($imageName);

    // Basic validation
    if(empty($doctorName)) $doctorNameErr = "Name is required";
    if(empty($doctorAddress)) $doctorAddressErr = "Address is required";
    if(empty($doctorPhone)) $doctorPhoneErr = "Phone is required";
    if(empty($doctorEmail)) $doctorEmailErr = "Email is required";
    if(empty($doctorSpecialization)) $doctorSpecializationErr = "Specialization is required";
    if(empty($doctorEducation)) $doctorEducationErr = "Education is required";
    if(empty($doctorExperience)) $doctorExperienceErr = "Experience is required";
    if(empty($doctorRating)) $doctorRatingErr = "Rating is required";
    if(empty($doctorReviews)) $doctorReviewsErr = "Reviews required";
    if(empty($doctorPassword)) $doctorPasswordErr = "Password required";
    if(empty($doctorAvailability)) $doctorAvailabilityErr = "Availability required";
    if(empty($doctorConsultationFee)) $doctorConsultationFeeErr = "Consultation Fee is required";
    if(empty($doctorCity)) $doctorCityErr = "City required";
    if(empty($imageName)) $doctorImageErr = "Image required";

   // Validation (shortened)
    if (empty($doctorName) || empty($doctorEmail) || empty($doctorPassword) || empty($imageName)) {
        echo "<script>alert('Please fill all required fields');</script>";
    } else {
        move_uploaded_file($imageTmp, $imagePath);

        try {
            $pdo->beginTransaction();

            // Step 1: Insert into users
            $role_id = 2; // doctor role id
            $stmtUser = $pdo->prepare("INSERT INTO users (name, email, password, role_id, created_at) 
                                       VALUES (?, ?, ?, ?, NOW())");
            $stmtUser->execute([$doctorName, $doctorEmail, $doctorPassword, $role_id]);
            $user_id = $pdo->lastInsertId();

            // Step 2: Insert into doctors
            $stmtDoctor = $pdo->prepare("INSERT INTO doctors (user_id, speciality, phone, address, city_id, image, created_at) 
                                         VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $stmtDoctor->execute([$user_id, $doctorSpecialization, $doctorPhone, $doctorAddress, $doctorCity, $imagePath]);
            $doctor_id = $pdo->lastInsertId();

           $stmtDetails = $pdo->prepare("INSERT INTO doctor_details 
    (doctor_id, specialization, services, education, experience, rating, reviews, consultation_fee, availability) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmtDetails->execute([
    $doctor_id,
    $doctorSpecialization,
    '',
    $doctorEducation,
    $doctorExperience,
    $doctorRating,
    $doctorReviews,
    $doctorConsultationFee,
    $finalAvailability
]);


            $pdo->commit();

            echo "<script>alert('Doctor Added Successfully');location.assign('viewDoctor.php');</script>";
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            echo "Error: " . $e->getMessage();
        }
    }
}
?>

<div class="container p-5 mt-5">
<h2>Add Doctor</h2>
<form action="" method="POST" enctype="multipart/form-data">
  <div class="mb-3">
    <label>Name:</label>
    <input type="text" value="<?= htmlspecialchars($doctorName) ?>" name="doctorName" class="form-control">
    <small class="text-danger"><?= $doctorNameErr ?></small>
  </div>

  <div class="mb-3">
    <label>Address:</label>
    <textarea name="doctorAddress" class="form-control"><?= htmlspecialchars($doctorAddress) ?></textarea>
    <small class="text-danger"><?= $doctorAddressErr ?></small>
  </div>

  <div class="mb-3">
    <label>Phone:</label>
    <input type="text" value="<?= htmlspecialchars($doctorPhone) ?>" name="doctorPhone" class="form-control">
    <small class="text-danger"><?= $doctorPhoneErr ?></small>
  </div>

  <div class="mb-3">
    <label>Email:</label>
    <input type="email" value="<?= htmlspecialchars($doctorEmail) ?>" name="doctorEmail" class="form-control">
    <small class="text-danger"><?= $doctorEmailErr ?></small>
  </div>

  <div class="mb-3">
    <label>Specialization:</label>
    <input type="text" value="<?= htmlspecialchars($doctorSpecialization) ?>" name="doctorSpecialization" class="form-control">
    <small class="text-danger"><?= $doctorSpecializationErr ?></small>
  </div>

  <div class="mb-3">
    <label>Password:</label>
    <input type="text" value="<?= htmlspecialchars($doctorPassword) ?>" name="doctorPassword" class="form-control">
    <small class="text-danger"><?= $doctorPasswordErr ?></small>
  </div>

  <div class="mb-3">
  <label>Availability:</label>
  <select name="doctorAvailability" class="form-control">
      <option value="">Select Availability</option>
      <option value="Morning" <?= ($doctorAvailability=='Morning')?'selected':'' ?>>Morning</option>
      <option value="Evening" <?= ($doctorAvailability=='Evening')?'selected':'' ?>>Evening</option>
      <option value="Both" <?= ($doctorAvailability=='Both')?'selected':'' ?>>Both</option>
  </select>
  <small class="text-danger"><?= $doctorAvailabilityErr ?></small>
</div>

<div class="mb-3">
  <label>Custom Availability (Optional):</label>
  <input type="text" 
         value="<?= htmlspecialchars($doctorCustomAvailability ?? '') ?>" 
         name="doctorCustomAvailability" 
         class="form-control" 
         placeholder="e.g., Mon - Fri 2AM till 5AM">
</div>
<div class="mb-3">
  <label>Consultation Fee:</label>
  <input type="number" value="<?= htmlspecialchars($doctorConsultationFee) ?>" name="doctorConsultationFee" class="form-control">
  <small class="text-danger"><?= $doctorConsultationFeeErr ?></small>
</div>
  <div class="mb-3">
    <label>City:</label>
    <select name="doctorCity" class="form-control">
      <option value="">Select City</option>
      <?php foreach($cities as $city): ?>
        <option value="<?= $city['city_id'] ?>" <?= ($doctorCity==$city['city_id'])?'selected':'' ?>><?= $city['name'] ?></option>
      <?php endforeach; ?>
    </select>
    <small class="text-danger"><?= $doctorCityErr ?></small>
  </div>

  <div class="mb-3">
    <label>Education:</label>
    <input type="text" name="doctorEducation" class="form-control" placeholder="e.g., M.B.B.S, F.C.P.S">
  </div>

  <div class="mb-3">
    <label>Experience:</label>
    <input type="number" name="doctorExperience" class="form-control">
  </div>

  <div class="mb-3">
    <label>Rating:</label>
    <input type="number" step="0.1" name="doctorRating" class="form-control">
  </div>

  <div class="mb-3">
    <label>Reviews Count:</label>
    <input type="number" name="doctorReviews" class="form-control">
  </div>

  <div class="mb-3">
    <label>Doctor Image:</label>
    <input type="file" name="doctorImage" class="form-control">
    <small class="text-danger"><?= $doctorImageErr ?></small>
  </div>

  <button type="submit" name="addDoctor" class="btn btn-primary">Add Doctor</button>
</form>
</div>

<?php include("components/footer.php"); ?>


