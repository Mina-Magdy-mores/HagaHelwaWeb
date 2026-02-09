<?php
include_once 'inc/header.php';
include_once 'inc/value.php';
?>


<div class="card-body px-5 py-5" style="background-color:darkgray;">
  <h3 class="card-title text-left mb-3">Login</h3>
  <?php
  include_once 'inc/success.php';
  ?>
  <pre>
<?php
if (isset($_SESSION['user'])) {
  print_r($_SESSION['user']);
}
?>
</pre>
  <?php
  include_once 'inc/errors.php';
  ?>
  <form method="post" action="handle/handleLogin.php">
    <div class="form-group">
      <label for="email">email *</label>
      <input id="email" type="email" class="form-control p_input" name="email" value="<?php value('email') ?>">
    </div>
    <div class="form-group">
      <label for="password">Password *</label>
      <input id="password" type="text" class="form-control p_input" name="password">
    </div>
    <div class="form-group d-flex align-items-center justify-content-between">
      <div class="form-check">
        <label class="form-check-label">
          <input type="checkbox" class="form-check-input"> Remember me </label>
      </div>
      <a href="forgetPassword.php" class="forgot-pass">Forgot password</a>
    </div>
    <div class="text-center">
      <button type="submit" name="login" class="btn btn-primary btn-block enter-btn">Login</button>
    </div>
    <div class="d-flex">
      <button class="btn btn-facebook me-2 col">
        <i class="mdi mdi-facebook"></i> Facebook </button>
      <button class="btn btn-google col">
        <i class="mdi mdi-google-plus"></i> Google plus </button>
    </div>
    <p class="sign-up">Don't have an Account?<a href="signup.php"> Sign Up</a></p>
  </form>
</div>
            </div>
          </div>
          <!-- content-wrapper ends -->
        </div>
        <!-- row ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
<?php
include_once 'inc/footer.php';
?>