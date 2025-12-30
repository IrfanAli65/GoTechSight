<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | GoTechSight</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: #f0f6ff;
        }
    </style>
</head>

<body>

    <!-- ================= NAVBAR (SAME AS INDEX) ================= -->
    <header class="bg-gradient-to-r from-blue-900 to-blue-700 shadow-xl">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">

            <!-- LOGO -->
            <h1 class="text-3xl font-extrabold text-cyan-300 tracking-wide">
                GotechSight
            </h1>

            <!-- NAV LINKS -->
            <nav class="hidden md:flex space-x-8 text-gray-200 text-lg font-medium">
                <a href="index.php" class="hover:text-cyan-300 transition">Home</a>
                <a href="about.php" class="text-cyan-300 font-semibold">About</a>
                <a href="#" class="hover:text-cyan-300 transition">Services</a>
                <a href="contact.php" class="hover:text-cyan-300 transition">Contact Us</a>
            </nav>

            <!-- MOBILE MENU ICON -->
            <div class="md:hidden text-cyan-300 text-4xl cursor-pointer">☰</div>
        </div>
    </header>

   <!-- ================= ABOUT SECTION ================= -->
    <section class="max-w-7xl mx-auto px-6 py-20">

    <!-- SECTION HEADER -->
    <div class="text-center mb-16">
        <h2 class="text-5xl font-bold text-blue-800 mb-4">
            About GoTechSight
        </h2>
        <p class="text-gray-600 text-lg max-w-3xl mx-auto">
            We build modern, high-performance digital experiences that help
            businesses grow and stand out in the digital world.
        </p>
    </div>

    <!-- IMAGE + TEXT -->
    <div class="grid md:grid-cols-2 gap-14 items-center mb-20">

        <!-- Image -->
        <div class="relative">
            <img src="/Assests/shirish-suwal-WdSbG2X-2oI-unsplash.jpg"
                 class="rounded-3xl shadow-2xl w-full object-cover"
                 alt="Our Team">
            <div class="absolute -bottom-6 -right-6 bg-cyan-400 text-blue-900
                        px-6 py-4 rounded-2xl font-bold shadow-lg">
                5+ Years Experience
            </div>
        </div>

        <!-- Content -->
        <div>
            <h3 class="text-3xl font-bold text-blue-700 mb-5">
                Who We Are
            </h3>
            <p class="text-gray-700 leading-relaxed mb-4">
                GoTechSight is a creative digital agency specializing in modern
                web development, UI/UX design, and scalable digital solutions.
                We focus on delivering clean code and visually engaging designs.
            </p>
            <p class="text-gray-700 leading-relaxed">
                Our mission is to turn ideas into powerful online experiences
                using modern technologies and innovative strategies.
            </p>
        </div>
    </div>

    <!-- FEATURES / CARDS -->
    <div class="grid md:grid-cols-3 gap-10 mb-20">

        <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition">
            <img src="/Assests/shirish-suwal-WdSbG2X-2oI-unsplash.jpg" class="w-40 mb-4" alt="">
            <h4 class="text-xl font-semibold text-blue-700 mb-3">Our Mission</h4>
            <p class="text-gray-600">
                To create impactful digital solutions that empower businesses
                and improve user experiences.
            </p>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition">
            <img src="/Assests/thisisengineering-uyfohHiTxho-unsplash.jpg" class="w-40 mb-4" alt="">
            <h4 class="text-xl font-semibold text-blue-700 mb-3">Our Vision</h4>
            <p class="text-gray-600">
                To become a trusted technology partner delivering innovative
                solutions worldwide.
            </p>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition">
            <img src="/Assests/christian-wiediger-c3ZWXOv1Ndc-unsplash.jpg" class="w-40 mb-4" alt="">
            <h4 class="text-xl font-semibold text-blue-700 mb-3">Our Quality</h4>
            <p class="text-gray-600">
                We focus on clean design, performance, scalability, and
                long-term success.
            </p>
        </div>

    </div>

    <!-- STATS SECTION -->
    <div class="bg-gradient-to-r from-blue-900 to-blue-700 rounded-3xl p-12 text-white">
        <div class="grid md:grid-cols-4 text-center gap-10">

            <div>
                <h3 class="text-4xl font-extrabold text-cyan-300">120+</h3>
                <p class="mt-2 text-gray-200">Projects Completed</p>
            </div>

            <div>
                <h3 class="text-4xl font-extrabold text-cyan-300">60+</h3>
                <p class="mt-2 text-gray-200">Happy Clients</p>
            </div>

            <div>
                <h3 class="text-4xl font-extrabold text-cyan-300">10+</h3>
                <p class="mt-2 text-gray-200">Technologies Used</p>
            </div>

            <div>
                <h3 class="text-4xl font-extrabold text-cyan-300">24/7</h3>
                <p class="mt-2 text-gray-200">Support</p>
            </div>

        </div>
    </div>

</section>

    

    <!-- ================= FOOTER (SAME AS INDEX) ================= -->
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
                    <li><a href="index.html" class="hover:text-cyan-300 transition">Home</a></li>
                    <li><a href="about.html" class="hover:text-cyan-300 transition">About</a></li>
                    <li><a href="#" class="hover:text-cyan-300 transition">Services</a></li>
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
