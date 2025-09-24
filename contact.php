<?php 

include("php/query.php"); // Database connection
include("components/header.php"); 

// Test ke liye doctor_id / patient_id set kar rahe hain
$patient_id = isset($_SESSION['patient_id']) ? $_SESSION['patient_id'] : 1;
$doctor_id = isset($_GET['doctor_id']) ? $_GET['doctor_id'] : 1;

// AJAX request handle
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $doctor_id = $_POST['doctor_id'];
    $patient_id = $_POST['patient_id'];
    $rating = $_POST['rating'];
    $comments = $_POST['comments'];
    $created_at = date('Y-m-d H:i:s');

    if(!empty($doctor_id) && !empty($patient_id) && !empty($rating) && !empty($comments)){
        $sql = "INSERT INTO feedback (doctor_id, patient_id, rating, comments, created_at) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiiss", $doctor_id, $patient_id, $rating, $comments, $created_at);

        if($stmt->execute()){
            echo "Feedback submitted successfully!";
        } else {
            echo "Error: ".$stmt->error;
        }
    } else {
        echo "All fields are required.";
    }
    exit; // AJAX response ke liye
}
?>

<main class="main">

<!-- Page Title -->
<div class="page-title">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1 class="heading-title">Contact</h1>
          <p class="mb-0">
            Odio et unde deleniti. Deserunt numquam exercitationem. Officiis quo
            odio sint voluptas consequatur ut a odio voluptatem. Sit dolorum
            debitis veritatis natus dolores. Quasi ratione sint. Sit quaerat
            ipsum dolorem.
          </p>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li class="current">Contact</li>
      </ol>
    </div>
  </nav>
</div>

<!-- Contact Section -->
<section id="contact" class="contact section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row g-5">
      
      <!-- Contact Info -->
      <div class="col-lg-5">
        <div class="contact-info-wrapper">
          <div class="contact-info-item" data-aos="fade-up" data-aos-delay="100">
            <div class="info-icon">
              <i class="bi bi-geo-alt"></i>
            </div>
            <div class="info-content">
              <h3>Our Address</h3>
              <p>1842 Maple Avenue, Portland, Oregon 97204</p>
            </div>
          </div>

          <div class="contact-info-item" data-aos="fade-up" data-aos-delay="200">
            <div class="info-icon">
              <i class="bi bi-envelope"></i>
            </div>
            <div class="info-content">
              <h3>Email Address</h3>
              <p>info@example.com</p>
              <p>contact@example.com</p>
            </div>
          </div>

          <div class="contact-info-item" data-aos="fade-up" data-aos-delay="300">
            <div class="info-icon">
              <i class="bi bi-headset"></i>
            </div>
            <div class="info-content">
              <h3>Hours of Operation</h3>
              <p>Sunday-Fri: 9 AM - 6 PM</p>
              <p>Saturday: 9 AM - 4 PM</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Feedback Form -->
      <div class="col-lg-7"> 
        <div class="contact-form-card" data-aos="fade-up" data-aos-delay="200">
          <h2>Send us a FEEDBACK</h2>
          <p class="mb-4">Have questions or want to learn more? Reach out to us and our team will get back to you shortly.</p>

          <form id="feedbackForm" method="post">
            <!-- Hidden IDs -->
            <input type="hidden" name="doctor_id" value="<?php echo $doctor_id; ?>">
            <input type="hidden" name="patient_id" value="<?php echo $patient_id; ?>">

            <div class="row g-4">
              <!-- Rating -->
              <div class="col-12">
                <label for="rating">Rating:</label>
                <select class="form-control" name="rating" id="rating" required>
                  <option value="">Select Rating</option>
                  <option value="1">1 - Poor</option>
                  <option value="2">2 - Fair</option>
                  <option value="3">3 - Good</option>
                  <option value="4">4 - Very Good</option>
                  <option value="5">5 - Excellent</option>
                </select>
              </div>

              <!-- Comments -->
              <div class="col-12">
                <textarea class="form-control" name="comments" id="comments" placeholder="Your Feedback" rows="6" required></textarea>
              </div>

              <!-- Messages -->
              <div class="col-12">
                <div class="loading" style="display:none;">Loading...</div>
                <div class="error-message text-danger"></div>
                <div class="sent-message text-success"></div>
              </div>

              <!-- Submit -->
              <div class="col-12">
                <button type="submit" class="btn btn-submit">Submit Feedback</button>
              </div>
            </div>
          </form>
        </div>
      </div>

    </div>

    <div class="container-fluid map-container" data-aos="fade-up" data-aos-delay="200">
      <div class="map-overlay"></div>
      <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.78314118045!2d-74.006138!3d40.710059!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1676961268712!5m2!1sen!2sus" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>

</section>

</main>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $("#feedbackForm").on("submit", function(e){
        e.preventDefault();
        $(".loading").show();
        $(".error-message, .sent-message").hide();

        $.ajax({
            url: "", // current page
            type: "POST",
            data: $(this).serialize(),
            success: function(response){
                $(".loading").hide();
                if(response.includes("successfully")){
                    $(".sent-message").text(response).show();
                    $("#feedbackForm")[0].reset();
                } else {
                    $(".error-message").text(response).show();
                }
            },
            error: function(){
                $(".loading").hide();
                $(".error-message").text("Something went wrong!").show();
            }
        });
    });
});
</script>

<?php include("components/footer.php"); ?>
