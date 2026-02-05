<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - NyHocuSphere72</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-600 to-purple-700 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">NyHocuSphere72</h1>
            <p class="text-gray-600">Admin Panel Login</p>
        </div>

        <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4 mb-6">
            <p class="text-sm font-semibold text-indigo-900 mb-2">Test Credentials:</p>
            <div class="text-xs text-indigo-700 space-y-1">
                <div><span class="font-semibold">Email:</span> admin@nyhocusphere.com</div>
                <div><span class="font-semibold">Password:</span> admin123</div>
                <div class="mt-2 pt-2 border-t border-indigo-200">
                    <div><span class="font-semibold">Alt:</span> manager@nyhocusphere.com / manager123</div>
                    <div><span class="font-semibold">Alt:</span> supervisor@nyhocusphere.com / supervisor123</div>
                </div>
            </div>
        </div>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/admin/login" method="POST">
            @csrf
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Email Address</label>
                <input type="email" name="email" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="admin@nyhocusphere.com">
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Password</label>
                <input type="password" name="password" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Enter your password">
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                Login to Admin Panel
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="/" class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold">
                ← Back to Home
            </a>
        </div>
    </div>
</body>
</html>
