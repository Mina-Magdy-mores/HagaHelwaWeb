<?php
include_once 'inc/header.php';
include_once 'inc/conn.php';
$limit = 8;
$pageCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT count(id) as total FROM products"))['total'];
$pageCount = ceil($pageCount / $limit);
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
    header("Location: $_SERVER[PHP_SELF]?page=$page");
}
if ($page > $pageCount) {
    $page = $pageCount;
    header("Location: $_SERVER[PHP_SELF]?page=$pageCount");
}
$offset = ($page - 1) * $limit;
$result = mysqli_query($conn, "SELECT p.*, c.name_en as category FROM products p 
JOIN categories c ON p.categories_id = c.id LIMIT $limit OFFSET $offset");
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);
$_SESSION['products'] = $products;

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
                    <img src="img/products/<?php echo $product['image']; ?>" alt="p1 ">
                    <div class="des ">
                        <span><?php echo $product['category']; ?></span>
                        <h5><?php echo $product['name_en']; ?></h5>
                        <p class="lead"><?php echo $product['description_en']; ?></p>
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
    <?php
    if ($page > 1) {
        echo "<a href='$_SERVER[PHP_SELF]?page=" . ($page - 1) . "'><i class='fas fa-long-arrow-alt-left'></i></a>";
    }
    if ($page == 1)
        $start = 1;
    else
        $start = $page - 1;
    if ($page == $pageCount )
        $end = $pageCount;
    else
    $end = $page + 1;
    for ($i = $start; $i <= $end; $i++) {
        if ($i == $page)
            $class = "bg-white text-success border border-success";
        else
            $class = "";
        echo "<a class='$class' href='$_SERVER[PHP_SELF]?page=$i'>$i</a>";
    }
    if ($page < $pageCount) {
        echo "<a href='$_SERVER[PHP_SELF]?page=" . ($page + 1) . "'><i class='fas fa-long-arrow-alt-right'></i></a>";
    }
    ?>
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
unset($_SESSION['products']);
?>