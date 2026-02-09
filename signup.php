<?php
include_once 'inc/header.php';
include_once 'inc/value.php';
?>
<div class="card-body px-5 py-5" style="background-color:darkgray;">
  <h3 class="card-title text-left mb-3">Register</h3>
  <?php
  include_once 'inc/errors.php';
  ?>
  <form action="handle/handleSignup.php" method="post">
    <div class="form-group">
      <label for="username">Username</label>
      <input name="name" id="username" type="text" class="form-control p_input" value="<?php value('name') ?>">
    </div>
    <div class="form-group">
      <label for="email">Email</label>
      <input name="email" id="email" type="email" class="form-control p_input" value="<?php value('email') ?>">
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <input name="password" id="password" type="text" class="form-control p_input">
    </div>
    <div class="form-group">
      <label for="phone">Phone</label>
      <input name="phone" id="phone" type="text" class="form-control p_input" value="<?php value('phone') ?>">
    </div>
    <div class="form-group">
      <label for="address">Address</label>
      <input name="address" id="address" type="text" class="form-control p_input" value="<?php value('address') ?>">
    </div>
    <div class="form-group d-flex align-items-center justify-content-between">
      <div class="form-check">
        <div class="text-center">
          <button name="signup" type="submit" class="btn btn-primary btn-block enter-btn">Signup</button>
        </div>
        <div class="d-flex">
          <button class="btn btn-facebook col me-2">
            <i class="mdi mdi-facebook"></i> Facebook </button>
          <button class="btn btn-google col">
            <i class="mdi mdi-google-plus"></i> Google plus </button>
        </div>
        <p class="sign-up text-center">Already have an Account?<a href="login.php"> Login</a></p>
        <p class="terms">By creating an account you are accepting our<a href="#"> Terms & Conditions</a></p>
      </div>
    </div>
  </form>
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