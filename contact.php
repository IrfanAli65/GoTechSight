<?php
// include "db.php";
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | GoTechSight</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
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

<!-- ================= CONTACT SECTION ================= -->
<section class="max-w-7xl mx-auto px-6 py-20">

    <!-- Section Heading -->
    <div class="text-center mb-16">
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4">
            Contact Us
        </h2>
        <p class="text-gray-300 max-w-2xl mx-auto">
            Have a question, project idea, or need support?
            Reach out to us and let’s build something amazing together.
        </p>
    </div>

    <!-- Contact Card -->
    <div class="rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-2">

        <!-- LEFT INFO -->
        <div class="bg-gradient-to-br from-blue-800 to-cyan-600 p-6 sm:p-10 text-white">
            <h3 class="text-3xl font-bold mb-6">Get in Touch</h3>
            <p class="text-gray-200 mb-10">
                We’re always open to discussing new projects, creative ideas,
                or opportunities to be part of your vision.
            </p>

            <div class="space-y-6 text-lg mb-12">
                <p>📍 <span class="ml-2">Pakistan</span></p>
                <p>📧 <span class="ml-2">contact@gotechsight.com</span></p>
                <p>📞 <span class="ml-2">+92 300 0000000</span></p>
            </div>

            <!-- FORM -->
            <h3 class="text-3xl font-bold mb-6">Send Us a Message</h3>
            <?php if (isset($_GET['success'])) { ?>
    <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl">
        ✅ Your message has been sent successfully!
    </div>
<?php } ?>


            <form class="space-y-6" action="message.php" method="POST">
                <div>
                    <label class="block text-gray-200 mb-1">Full Name</label>
                    <input type="text"
                    name="name"
                           placeholder="Enter your name"
                           class="w-full px-4 py-3 rounded-xl text-gray-800
                                  focus:outline-none focus:ring-2 focus:ring-white">
                </div>

                <div>
                    <label class="block text-gray-200 mb-1">Email Address</label>
                    <input type="email"
                    name="email"
                           placeholder="Enter your email"
                           class="w-full px-4 py-3 rounded-xl text-gray-800
                                  focus:outline-none focus:ring-2 focus:ring-white">
                </div>

                <div>
                    <label class="block text-gray-200 mb-1">Message</label>
                    <textarea rows="4"
                    name="messages"
                              placeholder="Write your message here..."
                              class="w-full px-4 py-3 rounded-xl text-gray-800
                                     focus:outline-none focus:ring-2 focus:ring-white"></textarea>
                </div>

                <button type="submit"
                        class="w-full bg-white text-blue-700 py-3 rounded-xl
                               font-semibold hover:bg-gray-100 transition shadow-lg">
                    Send Message
                </button>
            </form>
        </div>

    </div>
</section>


    

    <!-- ================= FOOTER (SAME AS INDEX) ================= -->
    <footer class="bg-blue-900 text-gray-300 mt-20 pt-10 pb-6">

        <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 px-6">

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
