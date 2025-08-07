<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    <!-- Tailwind CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .form-control.is-invalid {
            border-color: #ef4444 !important;
        }
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 8s infinite cubic-bezier(0.6, 0.01, 0.4, 1);
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-blue-900 to-indigo-900 min-h-screen flex items-center justify-center relative overflow-hidden">

    <!-- Decorative blobs -->
    <div class="absolute top-0 left-0 w-64 h-64 bg-blue-400 opacity-20 rounded-full animate-blob"></div>
    <div class="absolute bottom-0 right-0 w-80 h-80 bg-purple-500 opacity-20 rounded-full animate-blob animation-delay-2000"></div>

    <!-- Login Card -->
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl z-10 p-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800 flex items-center justify-center">
                <i class="fas fa-user-shield text-blue-600 mr-2"></i> Admin Login
            </h2>
            <p class="text-gray-500 text-sm mt-2">Silakan masuk untuk melanjutkan</p>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-5">
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                <div class="relative">
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        class="form-control w-full px-4 py-2 pl-10 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none @error('email') is-invalid @enderror"
                        placeholder="contoh@domain.com">
                    <div class="absolute left-3 top-2.5 text-gray-400"><i class="fas fa-envelope"></i></div>
                </div>
                @error('email')
                    <span class="text-red-500 text-sm mt-1 block"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Kata Sandi</label>
                <div class="relative">
                    <input type="password" id="password" name="password" required
                        class="form-control w-full px-4 py-2 pl-10 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none @error('password') is-invalid @enderror"
                        placeholder="••••••••">
                    <div class="absolute left-3 top-2.5 text-gray-400"><i class="fas fa-lock"></i></div>
                </div>
                @error('password')
                    <span class="text-red-500 text-sm mt-1 block"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <!-- Submit -->
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition-all duration-300 shadow-md">
                <i class="fas fa-sign-in-alt mr-2"></i> Masuk
            </button>
        </form>
    </div>
</body>
</html>
