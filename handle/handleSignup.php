<?php
session_start();
require_once "../inc/conn.php";
if (isset($_POST['signup'])) {
    $name = trim(htmlspecialchars($_POST['name']));
    $email = trim(htmlspecialchars($_POST['email']));
    $password = trim(htmlspecialchars($_POST['password']));
    $phone = trim(htmlspecialchars($_POST['phone']));
    $address = trim(htmlspecialchars($_POST['address']));
    $errors = [];
    if (empty($name)) {
        $errors[] = "Name is required";
    } elseif (!is_string($name)) {
        $errors[] = "Name must be string";
    } elseif (strlen($name) < 3 || strlen($name) > 255) {
        $errors[] = "Name must be at least 3 characters and less than 255 characters";
    }
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!is_string($email)) {
        $errors[] = "Email must be string";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email is invalid";
    }
    $query = "SELECT * FROM `users` WHERE `email` = '$email'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
        $errors[] = "Email Exists";
    }

    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (!is_string($password)) {
        $errors[] = "Password must be string";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    if (empty($phone)) {
        $errors[] = "Phone is required";
    }
    if (!empty($errors)) {
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        $_SESSION['phone'] = $phone;
        $_SESSION['address'] = $address;
        $_SESSION['errors'] = $errors;
        header('location:../signup.php');
        exit;
    }
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $query = "INSERT INTO `users` (`name`,`email`,`password`,`phone`,`address`) 
    VALUES ('$name','$email','$hashedPassword','$phone','$address')";
    $result = mysqli_query($conn, $query);
    if ($result) {
        $_SESSION['success'] = "Registration Successfully";
        $_SESSION['user'][] = [
            'name' => $name,
            'password' => $hashedPassword,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
        ];
        header('location:../login.php');
        exit;
    } else {
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        $_SESSION['phone'] = $phone;
        $_SESSION['address'] = $address;
        $_SESSION['errors'] = ["Error while Register " . mysqli_error($conn)];
        header('location:../signup.php');
        exit;
    }
} else {
    header('location:../signup.php');
    exit;
}
