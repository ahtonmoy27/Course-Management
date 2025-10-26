<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Management System</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Custom Styles -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #6b73ff 0%, #000dff 100%);
            color: white;
            overflow-x: hidden;
        }

        .hero-bg {
            height: 100vh;
            position: relative;
            overflow: hidden;
        }

        .floating-shapes div {
            position: absolute;
            border-radius: 50%;
            opacity: 0.15;
            animation: float 8s infinite ease-in-out;
        }

        .shape1 { width: 200px; height: 200px; background: #ffffff; top: 10%; left: 15%; animation-delay: 0s; }
        .shape2 { width: 150px; height: 150px; background: #00d4ff; bottom: 20%; right: 20%; animation-delay: 2s; }
        .shape3 { width: 250px; height: 250px; background: #ff0099; bottom: 10%; left: 5%; animation-delay: 4s; }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-25px); }
        }

        .btn-primary {
            background: #ffffff;
            color: #000dff;
            padding: 10px 20px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background: #00d4ff;
            color: #fff;
        }

        .btn-outline {
            border: 2px solid white;
            padding: 10px 20px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-outline:hover {
            background: white;
            color: #000dff;
        }

        footer {
            background: rgba(255, 255, 255, 0.1);
            text-align: center;
            padding: 20px;
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body>

    <!-- Hero Section -->
    <div class="hero-bg flex flex-col justify-center items-center text-center relative">
        <div class="floating-shapes">
            <div class="shape1"></div>
            <div class="shape2"></div>
            <div class="shape3"></div>
        </div>

        <header class="absolute top-0 w-full flex justify-between px-10 py-6 items-center">
            <h1 class="text-2xl font-bold text-white">
                <i class="fa-solid fa-book-open-reader"></i> Course Management System
            </h1>
            <nav class="space-x-6">
                <a href="{{ route('courses.index') }}" class="hover:text-blue-300">View Courses</a>
                <a href="{{ route('courses.create') }}" class="hover:text-blue-300">Add New</a>
            </nav>
        </header>

        <div class="z-10 px-4">
            <h2 class="text-5xl font-bold mb-6">Manage Your Courses Effortlessly</h2>
            <p class="text-lg mb-8 opacity-80 max-w-2xl mx-auto">
                A powerful and intuitive platform to create, organize, and track courses with ease.
            </p>
            <div class="flex justify-center space-x-4">
                <a href="{{ route('courses.create') }}" class="btn-primary font-semibold">Create New Course</a>
                <a href="{{ route('courses.index') }}" class="btn-outline font-semibold">View All Courses</a>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <section class="py-20 bg-white text-gray-800">
        <div class="container mx-auto px-6">
            <h3 class="text-4xl font-bold text-center mb-12">Features</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="text-center p-8 bg-gray-100 rounded-2xl shadow hover:shadow-lg transition">
                    <i class="fa-solid fa-folder-open text-5xl text-blue-600 mb-4"></i>
                    <h4 class="text-xl font-semibold mb-2">Course Creation</h4>
                    <p>Easily add, edit, and manage your courses with an elegant and intuitive interface.</p>
                </div>
                <div class="text-center p-8 bg-gray-100 rounded-2xl shadow hover:shadow-lg transition">
                    <i class="fa-solid fa-file-circle-check text-5xl text-green-600 mb-4"></i>
                    <h4 class="text-xl font-semibold mb-2">File Management</h4>
                    <p>Upload, organize, and associate course files for seamless access and learning.</p>
                </div>
                <div class="text-center p-8 bg-gray-100 rounded-2xl shadow hover:shadow-lg transition">
                    <i class="fa-solid fa-layer-group text-5xl text-purple-600 mb-4"></i>
                    <h4 class="text-xl font-semibold mb-2">Module Organization</h4>
                    <p>Structure your content into modules and lessons to make learning simple and engaging.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p class="text-sm opacity-90">&copy; {{ date('Y') }} Course Management System. All Rights Reserved.</p>
        <div class="flex justify-center space-x-6 mt-4 text-xl">
            <a href="#" class="hover:text-blue-400"><i class="fab fa-facebook"></i></a>
            <a href="#" class="hover:text-blue-400"><i class="fab fa-twitter"></i></a>
            <a href="#" class="hover:text-blue-400"><i class="fab fa-linkedin"></i></a>
            <a href="#" class="hover:text-blue-400"><i class="fab fa-github"></i></a>
        </div>
    </footer>

</body>
</html>
