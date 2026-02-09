<?php
session_start();
if (isset($_POST['addProduct'])) {
    echo "<pre>";
    print_r($_POST);
    htmlspecialchars(trim(extract($_POST)));
    if (empty($cat) || empty($title) || empty($desc) || empty($price) || empty($quantity) || $_FILES['img']['size']==0) {
        $errors[] = 'Please fill all inputs';
    }
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("location:../view/addProduct.php");
        exit;
    }

    $img = $_FILES['img'];
    $imgName = $img['name'];
    $tmpName = $img['tmp_name'];
    $ext = pathinfo($imgName, PATHINFO_EXTENSION);
    $newName = uniqid() . "-" . $imgName;
    $_SESSION['products'][] = [
        "cat" => $cat,
        "title" => $title,
        "desc" => $desc,
        "price" => $price,
        "quantity" => $quantity,
        "name" => $newName,
    ];
    move_uploaded_file($tmpName, "../upload/$newName");
    $_SESSION['success'] = "Product Added Successfully";
    header("location:../view/addProduct.php");
    exit;
} else {
    header("location:../view/addProduct.php");
    exit;
}
