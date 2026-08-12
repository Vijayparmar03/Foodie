<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodie - My Profile</title>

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
                        soft: '0 20px 60px rgba(0,0,0,.08)',
                        card: '0 4px 20px rgba(0,0,0,.03)'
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

        /* Fade up animation for list items */
        .fade-up {
            opacity: 0;
            transform: translateY(15px);
            animation: fadeUp .6s ease forwards;
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Mobile bottom navigation */
        .mobile-nav {
            box-shadow: 0 -8px 30px rgba(0,0,0,.08);
        }
        
        /* Hide scrollbar for a cleaner mobile look */
        ::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>

<body class="text-dark">

    <!-- =========================================
         TOP HEADER
    ========================================== -->
        <header
            class="sticky top-0 z-40 bg-white/95 backdrop-blur-md
                border-b border-gray-100
                pt-[env(safe-area-inset-top)]"
        >
            <div class="w-full max-w-3xl mx-auto px-4 sm:px-5">
                <div class="h-16 flex items-center justify-between">

                    <h1 class="text-lg sm:text-xl font-extrabold tracking-tight">
                        My Profile
                    </h1>

                    <button
                        type="button"
                        aria-label="Notifications"
                        class="relative w-10 h-10 shrink-0 rounded-full bg-gray-50
                            flex items-center justify-center
                            active:scale-95 transition"
                    >
                        <i data-lucide="bell" class="w-5 h-5"></i>

                        <span
                            class="absolute top-1.5 right-1.5
                                w-2.5 h-2.5 rounded-full
                                bg-primary border-2 border-white">
                        </span>
                    </button>

                </div>
            </div>
        </header>

    <!-- =========================================
         PROFILE CONTENT
    ========================================== -->
    <main class="max-w-3xl mx-auto px-5 pt-6">

        <!-- User Info Card -->
        <section class="fade-up bg-white rounded-[2rem] p-6 shadow-card flex items-center gap-5">
            <div class="relative">
                <img src="https://i.pravatar.cc/150?img=11" alt="Profile Picture" class="w-20 h-20 rounded-full object-cover border-4 border-orange-50">
                <button class="absolute bottom-0 right-0 w-7 h-7 bg-primary text-white rounded-full flex items-center justify-center border-2 border-white shadow-md hover:scale-110 transition">
                    <i data-lucide="camera" class="w-3.5 h-3.5"></i>
                </button>
            </div>
            <div class="flex-1">
                <h2 class="text-2xl font-bold">Vijay Parmar</h2>
                <p class="text-gray-400 text-sm mt-0.5">vijay.developer@example.com</p>
                <span class="inline-flex items-center gap-1 mt-2 text-xs font-semibold text-primary bg-orange-50 px-2.5 py-1 rounded-md">
                    <i data-lucide="crown" class="w-3.5 h-3.5"></i> Gold Member
                </span>
            </div>
        </section>

        <!-- Stats Row -->
        <section class="fade-up flex gap-4 mt-6" style="animation-delay: 0.1s;">
            <div class="flex-1 bg-white rounded-2xl p-4 shadow-card text-center">
                <i data-lucide="shopping-bag" class="w-6 h-6 mx-auto text-primary mb-2"></i>
                <h3 class="text-xl font-bold">42</h3>
                <p class="text-xs text-gray-400 font-medium">Orders</p>
            </div>
            <div class="flex-1 bg-white rounded-2xl p-4 shadow-card text-center">
                <i data-lucide="heart" class="w-6 h-6 mx-auto text-primary mb-2"></i>
                <h3 class="text-xl font-bold">12</h3>
                <p class="text-xs text-gray-400 font-medium">Favorites</p>
            </div>
            <div class="flex-1 bg-white rounded-2xl p-4 shadow-card text-center">
                <i data-lucide="star" class="w-6 h-6 mx-auto text-primary mb-2"></i>
                <h3 class="text-xl font-bold">8</h3>
                <p class="text-xs text-gray-400 font-medium">Reviews</p>
            </div>
        </section>

        <!-- Menu Options -->
        <section class="fade-up mt-8" style="animation-delay: 0.2s;">
            <h3 class="text-sm font-bold text-gray-400 mb-4 px-2 uppercase tracking-wider">Account Settings</h3>
            
            <div class="bg-white rounded-[2rem] p-2 shadow-card">
                
                <!-- My Orders -->
                <a href="#" class="flex items-center justify-between p-4 rounded-2xl hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-orange-50 text-primary flex items-center justify-center group-hover:scale-110 transition">
                            <i data-lucide="file-text" class="w-5 h-5"></i>
                        </div>
                        <span class="font-semibold">My Orders</span>
                    </div>
                    <i data-lucide="chevron-right" class="w-5 h-5 text-gray-300"></i>
                </a>

                <!-- Saved Addresses -->
                <a href="#" class="flex items-center justify-between p-4 rounded-2xl hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center group-hover:scale-110 transition">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </div>
                        <span class="font-semibold">Saved Addresses</span>
                    </div>
                    <i data-lucide="chevron-right" class="w-5 h-5 text-gray-300"></i>
                </a>

                <!-- Payment Methods -->
                <a href="#" class="flex items-center justify-between p-4 rounded-2xl hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-green-50 text-green-500 flex items-center justify-center group-hover:scale-110 transition">
                            <i data-lucide="credit-card" class="w-5 h-5"></i>
                        </div>
                        <span class="font-semibold">Payment Methods</span>
                    </div>
                    <i data-lucide="chevron-right" class="w-5 h-5 text-gray-300"></i>
                </a>

                <!-- Offers & Promos -->
                <a href="#" class="flex items-center justify-between p-4 rounded-2xl hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-500 flex items-center justify-center group-hover:scale-110 transition">
                            <i data-lucide="tag" class="w-5 h-5"></i>
                        </div>
                        <span class="font-semibold">Offers & Promos</span>
                    </div>
                    <i data-lucide="chevron-right" class="w-5 h-5 text-gray-300"></i>
                </a>

            </div>
        </section>

        <!-- General Settings -->
        <section class="fade-up mt-6" style="animation-delay: 0.3s;">
            <h3 class="text-sm font-bold text-gray-400 mb-4 px-2 uppercase tracking-wider">More</h3>
            
            <div class="bg-white rounded-[2rem] p-2 shadow-card">
                
                <!-- Support -->
                <a href="#" class="flex items-center justify-between p-4 rounded-2xl hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center group-hover:scale-110 transition">
                            <i data-lucide="help-circle" class="w-5 h-5"></i>
                        </div>
                        <span class="font-semibold">Help & Support</span>
                    </div>
                    <i data-lucide="chevron-right" class="w-5 h-5 text-gray-300"></i>
                </a>

                <!-- Settings -->
                <a href="#" class="flex items-center justify-between p-4 rounded-2xl hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center group-hover:scale-110 transition">
                            <i data-lucide="settings" class="w-5 h-5"></i>
                        </div>
                        <span class="font-semibold">Settings</span>
                    </div>
                    <i data-lucide="chevron-right" class="w-5 h-5 text-gray-300"></i>
                </a>

            </div>
        </section>

        <!-- Logout Button -->
        <section class="fade-up mt-8 mb-10 text-center" style="animation-delay: 0.4s;">
            <button class="w-full flex items-center justify-center gap-2 bg-red-50 text-red-500 font-bold py-4 rounded-2xl hover:bg-red-500 hover:text-white transition">
                <i data-lucide="log-out" class="w-5 h-5"></i>
                Log Out
            </button>
            <p class="text-xs text-gray-400 mt-4">App Version 2.1.0</p>
        </section>

    </main>

    <!-- =========================================
         MOBILE BOTTOM NAVIGATION
    ========================================== -->
    @include('navbar')

    <!-- =========================================
         JAVASCRIPT
    ========================================== -->
    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
</body>
</html>