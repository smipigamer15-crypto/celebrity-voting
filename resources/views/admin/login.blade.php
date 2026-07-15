<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            background: #0a0a0a;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .glass {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #8b5cf6, #ec4899, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        input:focus {
            outline: none;
            ring: 2px solid #8b5cf6;
        }
    </style>
</head>
<body>
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute top-[-50%] left-[-50%] w-[200%] h-[200%] bg-[radial-gradient(ellipse_at_center,rgba(139,92,246,0.08)_0%,transparent_70%)]"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-purple-600/5 rounded-full blur-3xl"></div>
    </div>

    <div class="w-full max-w-md px-4">
        <div class="glass rounded-3xl p-8">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500 to-blue-500 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-lock text-white text-2xl"></i>
                </div>
                <h1 class="text-3xl font-black">
                    <span class="text-gradient">Celebrity Vote</span>
                </h1>
                <p class="text-gray-400 text-sm mt-2">Admin Login</p>
            </div>

            <!-- Errors -->
            @if ($errors->any())
                <div class="glass rounded-xl p-4 mb-6 border border-red-500/30 bg-red-500/10">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-exclamation-circle text-red-400 text-xl"></i>
                        <span class="text-red-400 text-sm">{{ $errors->first() }}</span>
                    </div>
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('admin.login') }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">
                        <i class="fas fa-envelope mr-2"></i>Email
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full glass rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-purple-500 transition-all"
                           placeholder="admin@admin.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">
                        <i class="fas fa-key mr-2"></i>Password
                    </label>
                    <input type="password" name="password" required
                           class="w-full glass rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-purple-500 transition-all"
                           placeholder="••••••••">
                </div>

                <button type="submit" 
                        class="w-full glass rounded-xl py-4 font-semibold hover:bg-white/10 transition-all flex items-center justify-center gap-2 text-gradient">
                    <i class="fas fa-sign-in-alt"></i>
                    Login
                </button>
            </form>

            <!-- Back to site -->
            <div class="mt-6 text-center">
                <a href="/{{ session('locale', 'uk') }}" class="text-gray-500 hover:text-white text-sm transition-colors">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Site
                </a>
            </div>
        </div>
    </div>
</body>
</html>