<?php
session_start();
if (isset($_SESSION['loggedIn']) && $_SESSION['loggedIn']) {
    unset($_SESSION['loggedIn']);
    unset($_SESSION['loggedInUser']);
    $_SESSION['success'] = "Logout Successfully";
    header('location:../login.php');
    exit;
} else {
    header('location:../login.php');
    exit;
}
