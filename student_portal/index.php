<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>UIBT - Student Login</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <link rel="stylesheet" href="css/style.css" />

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
      top: 0; left: 0;
      width: 100%; height: 100%;
      z-index: 0;
    }
  </style>
</head>
<body class="relative flex flex-col items-center justify-center text-white">
  <div class="overlay"></div>

  <nav class="z-10 flex justify-between items-center px-8 py-4 bg-black/50 backdrop-blur-md fixed w-full">
  <h1 class="text-2xl font-bold text-yellow-400">🎓 Versity Portal</h1>
  <!-- <ul class="flex space-x-6">
    <li><a href="/index.html" class="hover:text-yellow-300">Home</a></li>
    <li><a href="/dashboard.html" class="hover:text-yellow-300">Dashboard</a></li>
    <li><a href="/admin.html" class="hover:text-yellow-300">Admin</a></li>
    <li><a href="/index.html" class="hover:text-red-400">Logout</a></li>
  </ul> -->
</nav>

  <!-- Header -->
  <header class="z-10 text-center mt-24">
    <h1 class="text-5xl font-bold mb-2 animate__animated animate__fadeInDown">
      UIBT ACADEMIC SERVICES PROVIDER
    </h1>
    <p class="text-xl animate__animated animate__fadeInUp">
      A Unified Platform for Academic and Student Services
    </p>
  </header>

  <!-- Login Card -->
  <div data-aos="zoom-in" class="z-10 mt-12 bg-white/10 backdrop-blur-md rounded-2xl shadow-xl p-8 w-80 text-center">
    <h2 class="text-2xl font-semibold mb-4 text-yellow-300">Login to Continue</h2>
    <input type="text" id="username" placeholder="Enter your name"
      class="w-full p-2 mb-3 rounded bg-white/80 text-black focus:outline-none">
    <input type="password" id="password" placeholder="Enter your password"
      class="w-full p-2 mb-3 rounded bg-white/80 text-black focus:outline-none">
    <button id="loginBtn"
      class="bg-yellow-400 hover:bg-yellow-500 text-black font-semibold px-6 py-2 rounded-lg transition">
      Login
    </button>

    <div class="mt-4 text-sm">
      <a href="#" class="text-blue-300 hover:underline">Forgot Password?</a>
    </div>
  </div>


  <!-- AOS Animation Init -->
  <script>
    AOS.init({
      duration: 1000,
      once: true
    });
  </script>

  
</body>
</html>
