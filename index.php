<?php
// include "db.php";
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoTechSight</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: #f0f6ff; /* soft light blue */
        }
    </style>
</head>

<body>

    <!-- ================= NAVBAR ================= -->
    <header class="bg-gradient-to-r from-blue-900 to-blue-700 shadow-xl">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">

            <!-- LOGO -->
            <h1 class="text-3xl font-extrabold text-cyan-300 tracking-wide">
                GotechSight
            </h1>
              
            <!-- NAV LINKS -->
            <nav class="hidden sm:flex space-x-6 lg:space-x-8 text-gray-200 text-base lg:text-lg font-medium">
                <a href="index.php" class="hover:text-cyan-300 transition">Home</a>
                <a href="about.php" class="hover:text-cyan-300 transition">About</a>
                <a href="#" class="hover:text-cyan-300 transition">Services</a>
                <a href="contact.php" class="hover:text-cyan-300 transition">Contact Us</a>
               
            </nav>
           

            <!-- MOBILE MENU ICON -->
            <div class="md:hidden text-cyan-300 text-4xl cursor-pointer">☰</div>
        </div>
    </header>


    <!-- MAIN CONTENT -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-12 sm:py-20">
        <h2 class="text-5xl font-bold text-blue-800 mb-4">
            Welcome to GoTechSight
        </h2>

        <p class="text-gray-700 text-lg leading-relaxed max-w-2xl">
            At Caddsight Design and Drafting Company, we bring your construction visions to life through precise, professional CAD Services
        </p>
    </section>

    <!-- HERO SECTION -->

     <section class="hero">
        <div class="hero-content">
            <h1>Build Modern & Powerfull Website</h1>
            <p> We design high-quality web experiences using modern
                technologies and creative ideas.</p>
                <a href="#" class="hero-btn">Get Started</a>
        </div>

        <div class="hero-image">
            <img src="/Assests/land-o-lakes-inc-iVINr8-ZFmY-unsplash.jpg" alt="">
        </div>
     </section>

       <!-- LATEST NEWS -->
        <section class="news">
            <h2>Latest News</h2>

            <div class="news-gird">
                <div class="news-card">
                    <img src="/Assests/Web-Design-Course-Fees-and-Duration-In-Delhi.jpg" alt="">
                    <h3>Web Development Courses 2026</h3>
                    <p>Discover the latest technologies shaping modern web development.</p>
                </div>
                <div class="news-card">
                    <img src="/Assests/FREE-Python-Course-For-Beginners.png" alt="">
                    <h3>Why Python is Powerfull</h3>
                    <p>Learn how to use python in real time projects and learn course first the use it</p>
                </div>

                <div class="news-card">
                    <img src="/Assests/What-is-uiux-Design-20-Best-uiux-Design-Examples-in-2023.png" alt="">
                    <h3>UI/UX Design Tips</h3>
                    <p>Improve your website’s look and usability with these tips.</p>
                </div>
            </div>

        </section>


    <!-- ================= FOOTER ================= -->
    <footer class="bg-blue-900 text-gray-300 mt-20 pt-10 pb-6">

        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10 px-6">

            <!-- Column 1 -->
            <div>
                <h3 class="text-2xl font-bold text-cyan-300 mb-3">GotechSight</h3>
                <p class="text-gray-400">
                    Creating beautiful, modern and responsive web designs.
                </p>
            </div>

            <!-- Column 2 -->
            <div>
                <h3 class="text-xl font-semibold mb-3">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="#" class="hover:text-cyan-300 transition">Home</a></li>
                    <li><a href="#" class="hover:text-cyan-300 transition">Services</a></li>
                    <li><a href="#" class="hover:text-cyan-300 transition">Portfolio</a></li>
                    <li><a href="#" class="hover:text-cyan-300 transition">Contact</a></li>
                </ul>
            </div>

            <!-- Column 3 -->
            <div>
                <h3 class="text-xl font-semibold mb-3">Follow Us</h3>
                <ul class="space-y-2">
                    <li><a href="#" class="hover:text-cyan-300 transition">Facebook</a></li>
                    <li><a href="#" class="hover:text-cyan-300 transition">Instagram</a></li>
                    <li><a href="#" class="hover:text-cyan-300 transition">YouTube</a></li>
                </ul>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="text-center mt-10 text-gray-500 border-t border-blue-700 pt-4">
            © 2025 Fresh — All Rights Reserved.
        </div>
    </footer>

</body>
</html>
