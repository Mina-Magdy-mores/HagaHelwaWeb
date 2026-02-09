<?php
include_once 'inc/header.php';
?>
<!-- Start Hero -->

<section id="page-header">
    <h2>Super value deals</h2>
    <p>Save more woth coupons & up to 70% off!</p>
</section>

<!-- End Hero -->

<?php
include_once 'inc/success.php';
if (isset($_SESSION['loggedInUser']) && !empty($_SESSION['loggedInUser'])) {
    echo "<h4 class='text-center m-3 text-danger w-100 fs-1 '>Welcome " . $_SESSION['loggedInUser']['name'] . "</h4>";
}
?>

<!-- Start New Arrival or productCard Features -->
<section id="product1" class="section-p1">
    <h2>Featured Products</h2>
    <p>Summer Collection New Modren Desgin</p>
    <div class="pro-container">
        <?php
        if (isset($_SESSION['products']) && !empty($_SESSION['products'])) :
            foreach ($_SESSION['products'] as $product) :
        ?>
                <div class="pro" onclick="window.location.href='product.html'">
                    <img src="admin/upload/<?php echo $product['name']; ?>" alt="p1 ">
                    <div class="des ">
                        <span><?php echo $product['cat']; ?></span>
                        <h5><?php echo $product['title']; ?></h5>
                        <p class="lead"><?php echo $product['desc']; ?></p>
                        <div class="star ">
                            <i class="fas fa-star "></i>
                            <i class="fas fa-star "></i>
                            <i class="fas fa-star "></i>
                            <i class="fas fa-star "></i>
                            <i class="fas fa-star "></i>
                        </div>
                        <h4><?php echo $product['price']; ?> $</h4>
                        <a href="# " class="cart "><i class="fas fa-shopping-cart "></i></a>
                    </div>
                </div>
        <?php
            endforeach;
        else :
            echo "<p class='text-center m-3 text-danger w-100 fs-1'>No Products Found</p>";
        endif;
        ?>
    </div>
</section>

<section id="pagenation" class="section-p1">

    <a href="# ">1</a>
    <a href="# ">2</a>
    <a href="# "><i class="fas fa-long-arrow-alt-right "></i></a>

</section>

<section id="newsletter" class="section-p1 section-m1">
    <div class="newstext ">
        <h4>Sign Up For Newletters</h4>
        <p>Get E-mail Updates about our latest shop and <span class="text-warning ">Special Offers.</span></p>
    </div>
    <div class="form ">
        <input type="text " placeholder="Enter Your E-mail... ">
        <button class="normal ">Sign Up</button>
    </div>
</section>

<?php
include_once 'inc/footer.php';
?>