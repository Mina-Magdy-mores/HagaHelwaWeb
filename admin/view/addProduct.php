<?php
include_once "../view/header.php";
include_once "../view/sidebar.php";
include_once "../view/navbar.php";
?>

<div class="container-fluid page-body-wrapper full-page-wrapper ">
  <div class="row w-100 m-0">
    <div class="content-wrapper full-page-wrapper d-flex align-items-center auth login-bg">
      <div class="card col-lg-4 mx-auto">

        <div class="card-body px-5 py-5">
          <h3 class="card-title text-left mb-3">Add Product</h3>
          <?php
          include_once "../../inc/errors.php";
          include_once "../../inc/success.php";
          ?>
          <pre>
<?php
if (isset($_SESSION['products'])) {
  print_r($_SESSION['products']);
}

?>
</pre>
          <form method="POST" action="../handle \handleAddProduct.php" enctype="multipart/form-data">
            <div class="form-group">
              <label for="category">Category</label>
              <input id="category" type="text" name="cat" class="form-control p_input text-white">
            </div>
            <div class="form-group">
              <label for="title">Title</label>
              <input id="title" type="text" name="title" class="form-control p_input text-white">
            </div>
            <div class="form-group">
              <label for="desc">Description</label>
              <input id="desc" type="text" name="desc" class="form-control p_input text-white">
            </div>
            <div class="form-group">
              <label for="price">Price</label>
              <input id="price" type="number" name="price" class="form-control p_input text-white">
            </div>
            <div class="form-group">
              <label for="quantity">Quantity</label>
              <input id="quantity" type="number" name="quantity" class="form-control p_input text-white">
            </div>
            <div class="form-group">
              <label for="img">Image</label>
              <input id="img" type="file" name="img" class="form-control p_input  text-white">
            </div>
            <div class="text-center">
              <button type="submit" name="addProduct" class="btn btn-primary btn-block enter-btn">Add</button>
            </div>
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
include_once "../view/footer.php";
?>