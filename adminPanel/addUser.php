<?php
include("php/query.php");
include("components/header.php");

// Last insert ka patient name
$patientName = $name;

// Insert notification
$stmt = $pdo->prepare("INSERT INTO notifications (message, type) VALUES (?, ?)");
$stmt->execute(["New patient registered: $patientName", "patient"]);

?>
<div class="container p-5 mt-5">
<h2>Add User</h2>
<form action="" method="POST">
  <div class="mb-3">
    <label>Name:</label>
    <input type="text" value="<?php echo $userName ?>" name="userName" class="form-control">
     <small id="helpId" class="text-danger"><?php echo $userNameErr?></small>
  </div>
  
  <div class="mb-3">
    <label>Email:</label>
    <input type="email" value= "<?php echo $userEmail?>" name="userEmail" class="form-control">
    <small id="helpId" class="text-danger"><?php echo $userEmailErr?></small> 
  </div>
  
  <div class="mb-3">
    <label>Password:</label>
    <input type="password" value = "<?php echo $userPassword?>" name="userPassword" class="form-control">
    <small id="helpId" class="text-danger"><?php echo $userPasswordErr?></small> 
  </div>
  
  <div class="mb-3">
    <label>Role:</label>
    <select name="role" class="form-control" required>
      <option value="doctor">Doctor</option>
      <option value="patient">Patient</option>
    </select>
  </div>
  
  <!-- Extra fields based on role -->
  <div id="extra-fields"></div>
  
  <button type="submit" name="addUser" class="btn btn-primary">Add User</button>
</form>
</div>

<?php
include("components/footer.php");
?>
