<?php include("../config/db.php"); 
session_start()
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>UIBT - Admin Signup</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <link rel="stylesheet" href="../assets/css/sweetalert2.min.css">
  <script src="../assets/js/sweetalert2.all.min.js"></script>

  <style>
    body {
      background-image: url("../assets/images/imagescampus.jpg");
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      position: relative;
      color: white;
    }
    .overlay {
      background: rgba(0, 0, 0, 0.6);
      position: absolute;
      top:0;left:0;
      width:100%;height:100%;
      z-index:0;
    }
  </style>
</head>

<body class="relative flex flex-col items-center justify-center">
  <div class="overlay"></div>

  <!-- Header -->
  <header class="z-10 text-center mt-20">
    <h1 class="text-4xl font-bold">Create Admin Account</h1>
    <p class="text-lg">UIBT Academic Services Provider</p>
  </header>

<form method="post">
  <div data-aos="zoom-in"
    class="z-10 mt-10 bg-white/10 backdrop-blur-md rounded-2xl shadow-xl p-8 w-80 text-center">

    <h2 class="text-2xl font-semibold mb-4 text-yellow-300">Admin Signup</h2>

    <input type="text" name="fullname" placeholder="Enter full name"
      class="w-full p-2 mb-3 rounded bg-white/80 text-black focus:outline-none">

    <input type="email" name="email" placeholder="Enter email"
      class="w-full p-2 mb-3 rounded bg-white/80 text-black focus:outline-none">

    <input type="password" name="password" placeholder="Enter password"
      class="w-full p-2 mb-3 rounded bg-white/80 text-black focus:outline-none">

    <input type="password" name="repassword" placeholder="Retype password"
      class="w-full p-2 mb-3 rounded bg-white/80 text-black focus:outline-none">

    <button name="btnSignup"
      class="bg-yellow-400 hover:bg-yellow-500 text-black font-semibold px-6 py-2 rounded-lg transition">
      Create Account
    </button>

    <p class="mt-3 text-sm">
      Already have an account?
      <a href="admin_login.php" class="text-blue-300 hover:underline">Login here</a>
    </p>

  </div>
</form>


<?php
if (isset($_POST['btnSignup'])) {

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $repassword = $_POST['repassword'];

    if ($password !== $repassword) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Password Mismatch!',
                text: 'Passwords do not match.'
            });
        </script>";
        exit();
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Check if admin already exists
    $check = $conn->prepare("SELECT COUNT(*) AS total FROM tbl_admins");
    $check->execute();
    $res = $check->get_result()->fetch_assoc();

    if ($res['total'] >= 1) {
        echo "<script>
            Swal.fire({
                icon: 'warning',
                title: 'Admin Already Exists!',
                text: 'Only one admin account is allowed.'
            }).then(() => window.location='admin_login.php');
        </script>";
        exit();
    }

    // Insert query prepared statement
    $stmt = $conn->prepare(
        "INSERT INTO tbl_admins (fullname, email, password, role) 
         VALUES (?, ?, ?, 'admin')"
    );

    $stmt->bind_param("sss", $fullname, $email, $hash);

    if ($stmt->execute()) {
        //  $_SESSION["Ad_id"] = $row["id"];
         $_SESSION["Ad_email"] = $email;
         $_SESSION["Ad_name"] = $fullname;
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Signup Successful!',
                text: 'Admin account created successfully.'
            }).then(() => window.location='admin_login.php');
        </script>";
    } else {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to create admin account.'
            });
        </script>";
    }
}
?>

<script>
AOS.init({
  duration: 1000,
  once: true
});
</script>

</body>
</html>