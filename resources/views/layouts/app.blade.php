<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NyHocuSphere72 - @yield('title', 'Welcome')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50">
    <nav class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="/" class="text-2xl font-bold hover:text-indigo-200 transition-colors duration-300">
                        NyHocuSphere72
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-6">
                    <a href="/" class="hover:text-indigo-200 transition-colors duration-300">Home</a>
                    <a href="/#features" class="hover:text-indigo-200 transition-colors duration-300">Features</a>
                    <a href="/#about" class="hover:text-indigo-200 transition-colors duration-300">About</a>
                    <a href="/#contact" class="hover:text-indigo-200 transition-colors duration-300">Contact</a>
                    <a href="{{ route('admin.login') }}" class="bg-white text-indigo-600 px-4 py-2 rounded-lg hover:bg-indigo-50 transition-all duration-300 font-semibold">Admin Login</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white">
        <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <h3 class="text-xl font-bold mb-4">NyHocuSphere72</h3>
                <p class="text-gray-400">Advanced technology solutions for modern businesses. Empowering innovation through cutting-edge platforms.</p>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Quick Links</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="/" class="hover:text-white transition-colors">Home</a></li>
                    <li><a href="/#features" class="hover:text-white transition-colors">Features</a></li>
                    <li><a href="/#about" class="hover:text-white transition-colors">About Us</a></li>
                    <li><a href="/#contact" class="hover:text-white transition-colors">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Resources</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="#" class="hover:text-white transition-colors">Documentation</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">API Reference</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Support Center</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Community</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Connect</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="#" class="hover:text-white transition-colors">Twitter</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">LinkedIn</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">GitHub</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Blog</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-700 py-6 text-center text-sm">
            <p>© {{ date('Y') }} NyHocuSphere72. All rights reserved.</p>
            <p class="mt-2">Made with ❤️ by <a href="https://laracopilot.com/" target="_blank" class="hover:underline text-indigo-400">LaraCopilot</a></p>
        </div>
    </footer>
</body>
</html>
