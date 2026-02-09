<?php
session_start();
require_once "../inc/conn.php";
if (isset($_POST['login'])) {
    $email = trim(htmlspecialchars($_POST['email']));
    $password = trim(htmlspecialchars($_POST['password']));
    $errors = [];
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!is_string($email)) {
        $errors[] = "Email must be string";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email is invalid";
    }
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (!is_string($password)) {
        $errors[] = "Password must be string";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }

    if (!empty($errors)) {
        $_SESSION['email'] = $email;
        $_SESSION['errors'] = $errors;
        header('location:../login.php');
        exit;
    }
    $query = "SELECT * FROM `users` WHERE `email` = '$email'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) == 0) {
        $errors[] = "User Not Found";
        $_SESSION['errors'] = $errors;
        header('location:../login.php');
        exit;
    }
    // if ($email == "admin@admin.com" && $password == "admin123") {
    //     $_SESSION['success'] = "Login Successfully";
    //     $_SESSION['loggedInAdmin'] = true;
    //     $_SESSION['loggedInUser']  = [
    //         'name' => 'Admin',
    //         'email' => $email,
    //     ];
    //     header('location:../admin/view/layout.php');
    //     exit;
    // }
    $user = mysqli_fetch_assoc($result);
    $hashedPassword = $user['password'];
    if ($email == $user['email'] && password_verify($password, $hashedPassword)) {
        $_SESSION['success'] = "Login Successfully";
        $_SESSION['loggedIn'] = true;
        $_SESSION['loggedInUser']  = [
            'name' => $user['name'],
            'email' => $user['name'],
        ];
        header('location:../shop.php');
        exit;
    } else {
        $errors[] = 'Invalid Email or Password';
        $_SESSION['email'] = $email;
        $_SESSION['errors'] = $errors;
        header('location:../login.php');
        exit;
    }
} else {
    header('location:../login.php');
    exit;
}
