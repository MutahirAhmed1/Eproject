<?php
include ("php/query.php");
include ("components/header.php"); ?>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        } 
        /* .container {
            max-width: 800px;
            margin: 0 auto;
        } */
        
        .feedback-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            position: relative;
            overflow: hidden;
        }
        
        .feedback-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #f5576c);
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .header h1 {
            color: #333;
            font-size: 2.5em;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .header p {
            color: #666;
            font-size: 1.2em;
            margin-bottom: 20px;
        }
        
        .doctor-selection {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            border-left: 5px solid #667eea;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
            font-size: 1.1em;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 1em;
            transition: all 0.3s ease;
            background: white;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-1px);
        }
        
        .rating-section {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            text-align: center;
        }
        
        .rating-section h3 {
            margin-bottom: 20px;
            font-size: 1.3em;
        }
        
        .star-rating {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
        }
        
        .star {
            font-size: 2.5em;
            color: rgba(255,255,255,0.3);
            cursor: pointer;
            transition: all 0.3s ease;
            user-select: none;
        }
        
        .star:hover,
        .star.active {
            color: #ffd700;
            transform: scale(1.1);
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
        }
        
        .rating-text {
            font-size: 1.1em;
            margin-top: 15px;
            min-height: 25px;
        }
        
        .submit-section {
            text-align: center;
            margin-top: 40px;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 18px 40px;
            border: none;
            border-radius: 50px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.6);
        }
        
        .btn-submit:active {
            transform: translateY(-1px);
        }
        
        .alert {
            padding: 15px 20px;
            margin-bottom: 25px;
            border-radius: 10px;
            display: none;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.5s ease;
        }
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 5px solid #28a745;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 5px solid #dc3545;
        }
        
        .loading {
            display: none;
            text-align: center;
            margin: 20px 0;
        }
        
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .required {
            color: #e74c3c;
        }
        
        .char-count {
            text-align: right;
            font-size: 0.9em;
            color: #666;
            margin-top: 5px;
        }
        
        @media (max-width: 768px) {
            .feedback-card {
                padding: 25px;
                margin: 10px;
            }
            
            .header h1 {
                font-size: 2em;
                flex-direction: column;
                gap: 10px;
            }
            
            .star {
                font-size: 2em;
            }
            
            .btn-submit {
                width: 100%;
                padding: 15px;
            }
        }
    </style>

    <div class="container mt-5 p-5">
        <div class="feedback-card">
            <div class="header">
                <h1>
                    <i class="fas fa-star"></i>
                    Patient Feedback Form
                </h1>
                <p>آ Share Your Experience</p>
            </div>
            
            <!-- Success/Error Alert -->
            <div id="alert" class="alert">
                <i class="fas fa-check-circle"></i>
                <span id="alertMessage"></span>
            </div>
            
            <!-- Loading Spinner -->
            <div id="loading" class="loading">
                <div class="spinner"></div>
                <p>Submitting feedback...</p>
            </div>
            
            <form id="feedbackForm">
                <!-- Doctor Selection -->
                <div class="doctor-selection">
                    <div class="form-group">
                        <label for="doctorSelect">
                            <i class="fas fa-user-md"></i> 
                            Select Doctor <span class="required">*</span>
                        </label>
                        <select id="doctorSelect" name="doctor_id" required>
                            <option value="">-- Select Doctor --</option>
                            <!-- Doctors will be loaded dynamically -->
                        </select>
                    </div>
                </div>
                
                <!-- Patient Information -->
                <div class="form-group">
                    <label for="patientName">
                        <i class="fas fa-user"></i> 
                        Your Name <span class="required">*</span>
                    </label>
                    <input type="text" id="patientName" name="patient_name" placeholder=" Your Full Name" required>
                </div>
                
                <div class="form-group">
                    <label for="patientEmail">
                        <i class="fas fa-envelope"></i> 
                        Email Address <span class="required">*</span>
                    </label>
                    <input type="email" id="patientEmail" name="patient_email" placeholder="your.email@example.com" required>
                </div>
                
                <!-- Rating Section -->
                <div class="rating-section">
                    <h3><i class="fas fa-star"></i> Rate Your Experience</h3>
                    <p><button>575698196**</button></p>
                    <div class="star-rating">
                        <span class="star" data-rating="1">★</span>
                        <span class="star" data-rating="2">★</span>
                        <span class="star" data-rating="3">★</span>
                        <span class="star" data-rating="4">★</span>
                        <span class="star" data-rating="5">★</span>
                    </div>
                    <div class="rating-text" id="ratingText">Click stars to rate</div>
                    <input type="hidden" id="rating" name="rating" value="0" required>
                </div>
                
                <!-- Comments Section -->
                <div class="form-group">
                    <label for="comments">
                        <i class="fas fa-comments"></i> 
                        Your Feedback <span class="required">*</span>
                    </label>
                    <textarea 
                        id="comments" 
                        name="comments" 
                        rows="5" 
                        placeholder="Please share your experience with the doctor... / ڈاکٹر کے ساتھ اپنا تجربہ شیئر کریں..."
                        maxlength="500"
                        required
                    ></textarea>
                    <div class="char-count">
                        <span id="charCount">0</span>/500 characters
                    </div>
                </div>
                
                <!-- Submit Section -->
                <div class="submit-section">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i>
                        Submit Feedback
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Sample doctors data (in real app, this will come from PHP)
        const doctors = [
            {id: 1, name: 'Dr. محمد حسن شاہ', specialty: 'Cardiologist'},
            {id: 2, name: 'Dr. فاطمہ خان', specialty: 'Dermatologist'}, 
            {id: 3, name: 'Dr. علی احمد', specialty: 'Neurologist'},
            {id: 4, name: 'Dr. عائشہ صدیقی', specialty: 'Pediatrician'},
            {id: 5, name: 'Dr. عمر فاروق', specialty: 'Orthopedic Surgeon'}
        ];
        
        let selectedRating = 0;
        
        // Load doctors into select dropdown
        function loadDoctors() {
            const select = document.getElementById('doctorSelect');
            
            doctors.forEach(doctor => {
                const option = document.createElement('option');
                option.value = doctor.id;
                option.textContent = `${doctor.name} - ${doctor.specialty}`;
                select.appendChild(option);
            });
        }
        
        // Star rating functionality
        function initStarRating() {
            const stars = document.querySelectorAll('.star');
            const ratingText = document.getElementById('ratingText');
            const ratingInput = document.getElementById('rating');
            
            const ratingTexts = {
                1: 'Poor - بہت برا',
                2: 'Fair - ٹھیک ٹھاک', 
                3: 'Good - اچھا',
                4: 'Very Good - بہت اچھا',
                5: 'Excellent - بہترین'
            };
            
            stars.forEach(star => {
                star.addEventListener('mouseover', function() {
                    const rating = parseInt(this.dataset.rating);
                    highlightStars(rating);
                    ratingText.textContent = ratingTexts[rating];
                });
                
                star.addEventListener('click', function() {
                    selectedRating = parseInt(this.dataset.rating);
                    ratingInput.value = selectedRating;
                    highlightStars(selectedRating);
                    ratingText.textContent = ratingTexts[selectedRating];
                });
            });
            
            document.querySelector('.star-rating').addEventListener('mouseleave', function() {
                if (selectedRating > 0) {
                    highlightStars(selectedRating);
                    ratingText.textContent = ratingTexts[selectedRating];
                } else {
                    highlightStars(0);
                    ratingText.textContent = 'Click stars to rate';
                }
            });
        }
        
        function highlightStars(rating) {
            const stars = document.querySelectorAll('.star');
            stars.forEach((star, index) => {
                if (index < rating) {
                    star.classList.add('active');
                } else {
                    star.classList.remove('active');
                }
            });
        }
        
        // Character counter for comments
        function initCharCounter() {
            const textarea = document.getElementById('comments');
            const charCount = document.getElementById('charCount');
            
            textarea.addEventListener('input', function() {
                const count = this.value.length;
                charCount.textContent = count;
                
                if (count > 450) {
                    charCount.style.color = '#e74c3c';
                } else {
                    charCount.style.color = '#666';
                }
            });
        }
        
        // Form submission
        function initFormSubmission() {
            const form = document.getElementById('feedbackForm');
            
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Validate rating
                if (selectedRating === 0) {
                    showAlert('error', 'Please select a rating!');
                    return;
                }
                
                // Show loading
                document.getElementById('loading').style.display = 'block';
                
                // Collect form data
                const formData = new FormData(form);
                
                // In real application, send to PHP backend
                submitFeedback(formData);
            });
        }
        
        // Submit feedback to PHP backend
        function submitFeedback(formData) {
            // Simulate API call (replace with actual fetch to PHP file)
            fetch('submit_feedback.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('loading').style.display = 'none';
                
                if (data.success) {
                    showAlert('success', 'شکریہ! آپ کا فیڈبیک کامیابی سے محفوظ ہو گیا۔');
                    document.getElementById('feedbackForm').reset();
                    selectedRating = 0;
                    highlightStars(0);
                    document.getElementById('ratingText').textContent = 'Click stars to rate';
                    document.getElementById('charCount').textContent = '0';
                } else {
                    showAlert('error', 'Error: ' + data.message);
                }
            })
            .catch(error => {
                document.getElementById('loading').style.display = 'none';
                console.error('Error:', error);
                showAlert('error', 'An error occurred. Please try again.');
            });
        }
        
        // Show alert message
        function showAlert(type, message) {
            const alert = document.getElementById('alert');
            const alertMessage = document.getElementById('alertMessage');
            
            alert.className = `alert alert-${type}`;
            alertMessage.textContent = message;
            alert.style.display = 'flex';
            
            // Auto hide after 5 seconds
            setTimeout(() => {
                alert.style.display = 'none';
            }, 5000);
            
            // Scroll to top to show alert
            window.scrollTo({top: 0, behavior: 'smooth'});
        }
        
        // Initialize everything when page loads
        document.addEventListener('DOMContentLoaded', function() {
            loadDoctors();
            initStarRating();
            initCharCounter();
            initFormSubmission();
        });
    </script>
    
    <!-- 
    PHP Backend Files Required:
    
    1. submit_feedback.php
    <?php
    include 'config.php';
    header('Content-Type: application/json');
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $doctor_id = intval($_POST['doctor_id']);
            $patient_name = mysqli_real_escape_string($conn, $_POST['patient_name']);
            $patient_email = mysqli_real_escape_string($conn, $_POST['patient_email']);
            $rating = intval($_POST['rating']);
            $comments = mysqli_real_escape_string($conn, $_POST['comments']);
            
            // Get doctor name
            $doctor_query = "SELECT name FROM doctors WHERE id = $doctor_id";
            $doctor_result = $conn->query($doctor_query);
            $doctor_name = '';
            
            if ($doctor_result->num_rows > 0) {
                $doctor_row = $doctor_result->fetch_assoc();
                $doctor_name = $doctor_row['name'];
            }
            
            // Get patient_id if exists (optional)
            $patient_id = null;
            $patient_query = "SELECT id FROM patients WHERE email = '$patient_email'";
            $patient_result = $conn->query($patient_query);
            
            if ($patient_result->num_rows > 0) {
                $patient_row = $patient_result->fetch_assoc();
                $patient_id = $patient_row['id'];
            }
            
            // Insert feedback
            $sql = "INSERT INTO feedback (doctor_id, doctor_name, patient_id, patient_name, patient_email, rating, comments, created_at) 
                    VALUES ($doctor_id, '$doctor_name', " . ($patient_id ? $patient_id : 'NULL') . ", '$patient_name', '$patient_email', $rating, '$comments', NOW())";
            
            if ($conn->query($sql) === TRUE) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Feedback submitted successfully!',
                    'feedback_id' => $conn->insert_id
                ]);
            } else {
                throw new Exception($conn->error);
            }
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false, 
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Invalid request method'
        ]);
    }
    
    $conn->close();
    ?>
    
    2. get_doctors.php (for loading doctors dynamically)
    <?php
    header('Content-Type: application/json');
    
    $sql = "SELECT id, name, specialty FROM doctors ORDER BY name";
    $result = $conn->query($sql);
    
    $doctors = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $doctors[] = $row;
        }
    }
    
    echo json_encode($doctors);
    $conn->close();
    ?>
    
    3. Updated Database Schema:
    
    CREATE TABLE IF NOT EXISTS feedback (
        feedback_id INT AUTO_INCREMENT PRIMARY KEY,
        doctor_id INT NOT NULL,
        doctor_name VARCHAR(255) NOT NULL,
        patient_id INT NULL,
        patient_name VARCHAR(255) NOT NULL,
        patient_email VARCHAR(255) NOT NULL,
        rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
        comments TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_doctor_id (doctor_id),
        INDEX idx_patient_id (patient_id),
        INDEX idx_rating (rating),
        INDEX idx_created_at (created_at)
    );
    
    4. Optional: View Feedback (view_feedback.php)
    <?php
    $sql = "SELECT f.*, d.specialty 
            FROM feedback f 
            LEFT JOIN doctors d ON f.doctor_id = d.id 
            ORDER BY f.created_at DESC";
    
    $result = $conn->query($sql);
    ?>
    
    <div class="feedback-list">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="feedback-item">
                    <h4><?php echo htmlspecialchars($row['patient_name']); ?></h4>
                    <p><strong>Doctor:</strong> <?php echo htmlspecialchars($row['doctor_name']); ?></p>
                    <p><strong>Rating:</strong> <?php echo str_repeat('⭐', $row['rating']); ?></p>
                    <p><strong>Comments:</strong> <?php echo htmlspecialchars($row['comments']); ?></p>
                    <small><?php echo date('F j, Y, g:i a', strtotime($row['created_at'])); ?></small>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No feedback found.</p>
        <?php endif; ?>
    </div>
    -->
<?php include("components/footer.php");?>