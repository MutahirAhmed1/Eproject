<?php
include("php/query.php");
include ("components/header.php")
?>

<div class="container mt-5 p-5">
    <div class="card shadow-lg p-4">
        <h3 class="text-center mb-4">Add City</h3>
        <form action="" method="POST">
            <div class="mb-3">
                <label for="city" class="form-label">City Name</label>
                <input type="text" name="city" id="city" class="form-control" placeholder="Enter City Name" required>
            </div>
            <div class="d-grid">
                <button type="submit" name="add_city" class="btn btn-primary">Add City</button>
            </div>
        </form>
    </div>
</div>

<?php include("components/footer.php"); ?>
