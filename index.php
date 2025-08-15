<?php include_once './parts/header.php'; ?>
<div class="container py-5">
  <!-- Header -->
  <div class="row mb-5">
    <div class="col-12 text-center">
      <h1 class="display-4 text-primary mb-3">Win The Prize</h1>
      <p class="lead text-muted">Subscribe to win the prize</p>
      <p id="counter"></p>
    </div>
  </div>

  <!-- Form Section -->
  <div class="row justify-content-center mb-5" id="form">
    <div class="col-md-8 col-lg-6">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
          <h4 class="mb-0"><i class="bi bi-person-plus me-2"></i>Subscribe</h4>
        </div>
        <div class="card-body p-4">
          <form action="<?php $_SERVER['PHP_SELF']; ?>" method="post" class="needs-validation" novalidate>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="first_name" value="<?= $first_name ?>" id="first_name" placeholder="Enter first name" required>
                <div class="form-text error"><?php echo $errors['first_name']; ?></div>
              </div>
              <div class="col-md-6 mb-3">
                <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="last_name" value="<?= $last_name ?>" id="last_name" placeholder="Enter last name" required>
                <div class="form-text error"><?php echo $errors['last_name']; ?></div>

              </div>
            </div>
            <div class="mb-4">
              <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
              <input type="email" class="form-control" name="email" value="<?= $email ?>" id="email" placeholder="Enter email address" required>
              <div class="form-text error"><?php echo $errors['email']; ?></div>

            </div>
            <div class="d-grid">
              <button type="submit" name="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-check-circle me-2"></i>Add User
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <?php include_once './parts/users-table.php'; ?>
</div>

<?php include_once './parts/footer.php'; ?>