<?php
include("../config/db.php");
session_start();

// 1. Check if admin table is empty
$check = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_admins");
$row = mysqli_fetch_assoc($check);

if ($row['total'] < 1) {
    // No admin exists → redirect to signup
    header("Location: admin_signup.php");
    exit();
}




// // 2. Check if user is logged in
// if (!isset($_SESSION['Ad_email'])) {
//     header("Location: admin_login.php");
//     exit();
// }


// // 3. Check if logged-in user is admin
// $user_email = $_SESSION['Ad_email'];
// $result = mysqli_query($conn, "SELECT role FROM tbl_admins WHERE email='$user_email'");
// $user = mysqli_fetch_assoc($result);

// if (!$user || $user['role'] !== 'admin') {
//     // Not an admin → logout and redirect
//     session_destroy();
//     header("Location: admin_login.php");
//     exit();
// }

?>