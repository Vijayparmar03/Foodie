<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Foodie</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif']
                    },
                    colors: {
                        primary: '#ff5a36',
                        dark: '#171717'
                    },
                    boxShadow: {
                        soft: '0 20px 60px rgba(0,0,0,.08)'
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #fafafa;
        }

        /* Fade animation */
        .fade-up {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp .8s ease forwards;
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .delay-1 {
            animation-delay: .1s;
        }

        .delay-2 {
            animation-delay: .2s;
        }

        .delay-3 {
            animation-delay: .3s;
        }

        /* Custom input focus ring */
        .input-focus:focus-within {
            border-color: #ff5a36;
            box-shadow: 0 0 0 4px rgba(255, 90, 54, 0.1);
        }
    </style>
</head>

<body class="text-dark min-h-screen flex items-center justify-center p-4 sm:p-8">

    <div class="max-w-5xl w-full bg-white rounded-[2rem] shadow-soft overflow-hidden flex min-h-[600px]">

        <!-- =========================================
             LEFT SIDE: LOGIN FORM
        ========================================== -->
        <div class="w-full lg:w-1/2 p-8 sm:p-12 lg:p-16 flex flex-col justify-center relative">

            <!-- Logo -->
            <a href="{{ route('home') }}"
                class="fade-up flex items-center gap-2 mb-10 w-fit hover:opacity-80 transition">
                <div
                    class="w-10 h-10 rounded-2xl bg-primary text-white flex items-center justify-center shadow-lg shadow-orange-200">
                    <i data-lucide="utensils" class="w-5 h-5"></i>
                </div>
                <span class="text-xl font-extrabold tracking-tight">
                    Food<span class="text-primary">ie</span>
                </span>
            </a>

            <!-- Heading -->
            <div class="fade-up delay-1 mb-8">
                <h1 class="text-3xl font-extrabold mb-2">Welcome back! 👋</h1>
                <p class="text-gray-500 text-sm">Please enter your details to sign in to your account.</p>
            </div>

            <!-- Form -->
            <form method="POST" class="fade-up delay-2 space-y-5">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Email Address</label>
                    <div
                        class="input-focus flex items-center bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 transition-all duration-300">
                        <i data-lucide="mail" class="w-5 h-5 text-gray-400 mr-3"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            autofocus class="w-full bg-transparent outline-none text-sm placeholder-gray-400"
                            placeholder="Enter your email">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                    <div
                        class="input-focus flex items-center bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 transition-all duration-300">
                        <i data-lucide="lock" class="w-5 h-5 text-gray-400 mr-3"></i>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="w-full bg-transparent outline-none text-sm placeholder-gray-400"
                            placeholder="Enter your password">
                        <button type="button" onclick="togglePassword()"
                            class="text-gray-400 hover:text-primary transition focus:outline-none">
                            <i data-lucide="eye" id="eyeIcon" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <div class="relative flex items-center justify-center">
                            <input type="checkbox" name="remember" id="remember"
                                class="peer appearance-none w-5 h-5 border-2 border-gray-200 rounded-md checked:bg-primary checked:border-primary transition-colors cursor-pointer">
                            <i data-lucide="check"
                                class="w-3.5 h-3.5 text-white absolute opacity-0 peer-checked:opacity-100 pointer-events-none transition-opacity"></i>
                        </div>
                        <span class="font-medium text-gray-600 group-hover:text-dark transition">Remember me</span>
                    </label>


                    <a href="#" class="font-bold text-primary hover:text-orange-600 transition">
                        Forgot Password?
                    </a>
                </div>

                <!-- Submit Button -->
                <a href="{{ route('home') }}"
                    class="w-full flex items-center justify-center
                        bg-primary text-white font-bold
                        py-3.5 px-5 rounded-xl
                        hover:scale-[1.02]
                        hover:shadow-lg hover:shadow-orange-200
                        transition-all duration-200
                        active:scale-[0.98]
                        mt-2">
                    Sign In
                </a>
            </form>

            <!-- Divider -->
            <div class="fade-up delay-3 flex items-center gap-4 mt-8 mb-6">
                <div class="flex-1 h-px bg-gray-200"></div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Or continue with</span>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            <!-- Social Login -->
            <div class="fade-up delay-3 grid grid-cols-2 gap-4">

                <a href="{{ route('home') }}"
                    class="flex items-center justify-center gap-2 py-3
              border border-gray-200 rounded-xl
              hover:bg-gray-50 transition
              font-semibold text-sm">

                    <svg class="w-5 h-5" viewBox="0 0 24 24">
                        <path
                            d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                            fill="#4285F4" />
                        <path
                            d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                            fill="#34A853" />
                        <path
                            d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"
                            fill="#FBBC05" />
                        <path
                            d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                            fill="#EA4335" />
                    </svg>

                    Google
                </a>

                <a href="{{ route('home') }}"
                    class="flex items-center justify-center gap-2 py-3
          border border-gray-200 rounded-xl
          hover:bg-gray-50 transition
          font-semibold text-sm">

                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#1877F2" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073c0 6.019 4.388 11.003 10.125 11.925v-8.432H7.078v-3.52h3.047V9.368c0-3.025 1.792-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.973h-1.514c-1.491 0-1.956.93-1.956 1.885v2.281h3.328l-.532 3.52h-2.796v8.432C19.612 23.076 24 18.092 24 12.073z" />
                    </svg>

                    Facebook
                </a>

            </div>

            <!-- Sign Up Link -->
            <p class="fade-up delay-3 text-center text-sm text-gray-500 mt-8">
                Don't have an account?
                <a href="" class="font-bold text-primary hover:underline">Sign up for free</a>
            </p>

        </div>

        <!-- =========================================
             RIGHT SIDE: IMAGE (Hidden on Mobile)
        ========================================== -->
        <div class="hidden lg:block w-1/2 relative bg-orange-50">
            <!-- Decorative Elements -->
            <div class="absolute top-0 right-0 w-full h-full bg-gradient-to-br from-primary/10 to-transparent z-0">
            </div>

            <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=80"
                alt="Delicious Food Spread"
                class="absolute inset-0 w-full h-full object-cover rounded-l-[4rem] shadow-2xl z-10">

            <!-- Overlay Content -->
            <div
                class="absolute inset-0 z-20 bg-gradient-to-t from-dark/80 via-dark/20 to-transparent flex flex-col justify-end p-12 rounded-l-[4rem]">
                <div
                    class="bg-white/10 backdrop-blur-md border border-white/20 p-6 rounded-2xl text-white fade-up delay-2">
                    <div class="flex items-center gap-2 mb-3">
                        <i data-lucide="star" class="w-5 h-5 fill-yellow-400 text-yellow-400"></i>
                        <i data-lucide="star" class="w-5 h-5 fill-yellow-400 text-yellow-400"></i>
                        <i data-lucide="star" class="w-5 h-5 fill-yellow-400 text-yellow-400"></i>
                        <i data-lucide="star" class="w-5 h-5 fill-yellow-400 text-yellow-400"></i>
                        <i data-lucide="star" class="w-5 h-5 fill-yellow-400 text-yellow-400"></i>
                    </div>
                    <p class="font-medium text-lg leading-snug mb-4">
                        "Foodie is a game changer! The delivery is incredibly fast, and the food always arrives fresh
                        and piping hot."
                    </p>
                    <div class="flex items-center gap-3">
                        <img src="https://i.pravatar.cc/100?img=47" alt="User"
                            class="w-10 h-10 rounded-full border-2 border-white/50">
                        <div>
                            <p class="font-bold text-sm">Sarah Jenkins</p>
                            <p class="text-xs text-white/70">Food Blogger</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- =========================================
         JAVASCRIPT
    ========================================== -->
    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Password Visibility Toggle
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.setAttribute('data-lucide', 'eye-off');
            } else {
                passwordInput.type = 'password';
                eyeIcon.setAttribute('data-lucide', 'eye');
            }

            // Re-initialize the specific icon to update the DOM
            lucide.createIcons();
        }
    </script>
</body>

</html>
