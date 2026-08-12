<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodie - Explore</title>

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

        /* Fade up animation */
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

        .delay-1 {
            animation-delay: .1s;
        }

        .delay-2 {
            animation-delay: .2s;
        }

        .delay-3 {
            animation-delay: .3s;
        }

        .delay-4 {
            animation-delay: .4s;
        }

        /* Mobile bottom navigation */
        .mobile-nav {
            box-shadow: 0 -8px 30px rgba(0, 0, 0, .08);
        }

        /* Hide scrollbar for horizontal scrolling containers */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Category Card Hover */
        .cat-card:hover {
            border-color: #ff5a36;
            background-color: #fff5f3;
            /* very light orange */
        }

        /* Food & Promo Image hover */
        .food-card img,
        .promo-card img,
        .restaurant-card img {
            transition: transform .5s ease;
        }

        .food-card:hover img,
        .promo-card:hover img,
        .restaurant-card:hover img {
            transform: scale(1.08);
        }
    </style>
</head>

<body class="text-dark bg-gray-50 pb-24 lg:pb-0">

    <!-- =========================================
         TOP HEADER
    ========================================== -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm">

        <!-- NativePHP Mobile Safe Area -->
        <div class="pt-[env(safe-area-inset-top)]">

            <div class="w-full max-w-7xl mx-auto px-4 sm:px-5 lg:px-8">

                <div class="h-16 flex items-center justify-between">

                    <!-- Title -->
                    <h1 class="text-lg sm:text-xl font-extrabold tracking-tight text-gray-900">
                        Explore
                    </h1>

                    <!-- Filter Button -->
                    <button type="button" aria-label="Filters"
                        class="w-10 h-10 shrink-0 rounded-full bg-gray-50
                           flex items-center justify-center
                           hover:bg-orange-50 hover:text-primary
                           active:scale-95 transition">
                        <i data-lucide="sliders-horizontal" class="w-5 h-5"></i>
                    </button>

                </div>

            </div>

        </div>
    </header>

    <!-- =========================================
         EXPLORE CONTENT
    ========================================== -->
    <main class="max-w-7xl mx-auto px-5 lg:px-8 pt-6 pb-16">

        <!-- Search Bar -->
        <section class="fade-up">
            <div
                class="bg-white p-2 rounded-2xl shadow-card border border-gray-100 flex items-center transition-all focus-within:ring-2 focus-within:ring-orange-200 focus-within:border-primary">
                <div
                    class="w-11 h-11 rounded-xl bg-gray-50 text-gray-400 flex items-center justify-center flex-shrink-0">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </div>
                <input type="text" placeholder="Search for restaurants, dishes..."
                    class="flex-1 px-4 outline-none text-sm bg-transparent min-w-0 placeholder-gray-400 font-medium">
            </div>
        </section>

        <!-- Curated Collections -->
        <section class="fade-up delay-1 mt-8">
            <h2 class="text-lg font-bold mb-4">Curated Collections</h2>
            <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-hide snap-x">

                <!-- Promo 1 -->
                <div
                    class="snap-start relative flex-shrink-0 w-[280px] sm:w-[320px] h-40 rounded-3xl overflow-hidden group cursor-pointer shadow-sm">
                    <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=600&q=80"
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500"
                        alt="Healthy Food">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent"></div>
                    <div class="absolute inset-0 p-5 flex flex-col justify-center text-white">
                        <span
                            class="bg-primary text-xs font-bold px-2 py-1 rounded w-max mb-2 uppercase tracking-wide">Healthy</span>
                        <h3 class="text-xl font-extrabold mb-1">Guilt-Free<br>Meals</h3>
                        <p class="text-xs text-gray-200">24 places</p>
                    </div>
                </div>

                <!-- Promo 2 -->
                <div
                    class="snap-start relative flex-shrink-0 w-[280px] sm:w-[320px] h-40 rounded-3xl overflow-hidden group cursor-pointer shadow-sm">
                    <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=600&q=80"
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500"
                        alt="Spicy Food">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent"></div>
                    <div class="absolute inset-0 p-5 flex flex-col justify-center text-white">
                        <span
                            class="bg-red-500 text-xs font-bold px-2 py-1 rounded w-max mb-2 uppercase tracking-wide">Hot</span>
                        <h3 class="text-xl font-extrabold mb-1">Spicy<br>Cravings</h3>
                        <p class="text-xs text-gray-200">18 places</p>
                    </div>
                </div>

                <!-- Promo 3 -->
                <div
                    class="snap-start relative flex-shrink-0 w-[280px] sm:w-[320px] h-40 rounded-3xl overflow-hidden group cursor-pointer shadow-sm">
                    <img src="https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=600&q=80"
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500"
                        alt="Desserts">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent"></div>
                    <div class="absolute inset-0 p-5 flex flex-col justify-center text-white">
                        <span
                            class="bg-purple-500 text-xs font-bold px-2 py-1 rounded w-max mb-2 uppercase tracking-wide">Sweet</span>
                        <h3 class="text-xl font-extrabold mb-1">Midnight<br>Desserts</h3>
                        <p class="text-xs text-gray-200">12 places</p>
                    </div>
                </div>

            </div>
        </section>

        <!-- Dietary & Lifestyle (NEW) -->
        <section class="fade-up delay-2 mt-4">
            <h2 class="text-lg font-bold mb-4">Dietary & Lifestyle</h2>
            <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-hide">
                <button
                    class="flex-shrink-0 flex items-center gap-2 px-5 py-2.5 rounded-full bg-green-50 text-green-700 border border-green-100 font-bold text-sm hover:bg-green-100 transition">
                    🌱 Vegan
                </button>
                <button
                    class="flex-shrink-0 flex items-center gap-2 px-5 py-2.5 rounded-full bg-orange-50 text-orange-700 border border-orange-100 font-bold text-sm hover:bg-orange-100 transition">
                    🥩 Keto
                </button>
                <button
                    class="flex-shrink-0 flex items-center gap-2 px-5 py-2.5 rounded-full bg-blue-50 text-blue-700 border border-blue-100 font-bold text-sm hover:bg-blue-100 transition">
                    🌾 Gluten-Free
                </button>
                <button
                    class="flex-shrink-0 flex items-center gap-2 px-5 py-2.5 rounded-full bg-purple-50 text-purple-700 border border-purple-100 font-bold text-sm hover:bg-purple-100 transition">
                    💪 High Protein
                </button>
            </div>
        </section>

        <!-- Top Categories Grid -->
        <section class="fade-up delay-2 mt-8">
            <h2 class="text-lg font-bold mb-4">Top Categories</h2>

            <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-3 sm:gap-4">

                <!-- Category 1 -->
                <a href="#"
                    class="cat-card flex flex-col items-center justify-center gap-2 bg-white p-4 rounded-[1.5rem] border border-gray-100 shadow-card transition text-center group">
                    <div class="w-12 h-12 flex items-center justify-center text-3xl group-hover:scale-110 transition">🍕
                    </div>
                    <span class="text-xs font-bold text-gray-600 group-hover:text-primary transition">Pizza</span>
                </a>

                <!-- Category 2 -->
                <a href="#"
                    class="cat-card flex flex-col items-center justify-center gap-2 bg-white p-4 rounded-[1.5rem] border border-gray-100 shadow-card transition text-center group">
                    <div class="w-12 h-12 flex items-center justify-center text-3xl group-hover:scale-110 transition">🍔
                    </div>
                    <span class="text-xs font-bold text-gray-600 group-hover:text-primary transition">Burger</span>
                </a>

                <!-- Category 3 -->
                <a href="#"
                    class="cat-card flex flex-col items-center justify-center gap-2 bg-white p-4 rounded-[1.5rem] border border-gray-100 shadow-card transition text-center group">
                    <div class="w-12 h-12 flex items-center justify-center text-3xl group-hover:scale-110 transition">🍣
                    </div>
                    <span class="text-xs font-bold text-gray-600 group-hover:text-primary transition">Sushi</span>
                </a>

                <!-- Category 4 -->
                <a href="#"
                    class="cat-card flex flex-col items-center justify-center gap-2 bg-white p-4 rounded-[1.5rem] border border-gray-100 shadow-card transition text-center group">
                    <div class="w-12 h-12 flex items-center justify-center text-3xl group-hover:scale-110 transition">🥗
                    </div>
                    <span class="text-xs font-bold text-gray-600 group-hover:text-primary transition">Salad</span>
                </a>

                <!-- Category 5 -->
                <a href="#"
                    class="cat-card flex flex-col items-center justify-center gap-2 bg-white p-4 rounded-[1.5rem] border border-gray-100 shadow-card transition text-center group">
                    <div class="w-12 h-12 flex items-center justify-center text-3xl group-hover:scale-110 transition">☕
                    </div>
                    <span class="text-xs font-bold text-gray-600 group-hover:text-primary transition">Coffee</span>
                </a>

                <!-- Category 6 -->
                <a href="#"
                    class="cat-card flex flex-col items-center justify-center gap-2 bg-white p-4 rounded-[1.5rem] border border-gray-100 shadow-card transition text-center group">
                    <div class="w-12 h-12 flex items-center justify-center text-3xl group-hover:scale-110 transition">🍩
                    </div>
                    <span class="text-xs font-bold text-gray-600 group-hover:text-primary transition">Bakery</span>
                </a>

                <!-- Category 7 -->
                <a href="#"
                    class="cat-card flex flex-col items-center justify-center gap-2 bg-white p-4 rounded-[1.5rem] border border-gray-100 shadow-card transition text-center group">
                    <div class="w-12 h-12 flex items-center justify-center text-3xl group-hover:scale-110 transition">🌮
                    </div>
                    <span class="text-xs font-bold text-gray-600 group-hover:text-primary transition">Mexican</span>
                </a>

                <!-- Category 8 -->
                <a href="#"
                    class="cat-card flex flex-col items-center justify-center gap-2 bg-white p-4 rounded-[1.5rem] border border-gray-100 shadow-card transition text-center group">
                    <div class="w-12 h-12 flex items-center justify-center text-3xl group-hover:scale-110 transition">
                        🍜</div>
                    <span class="text-xs font-bold text-gray-600 group-hover:text-primary transition">Asian</span>
                </a>

                <!-- More Button -->
                <a href="#"
                    class="cat-card flex flex-col items-center justify-center gap-2 bg-gray-50 p-4 rounded-[1.5rem] border border-gray-200 shadow-inner transition text-center group">
                    <div
                        class="w-12 h-12 flex items-center justify-center text-gray-400 group-hover:scale-110 group-hover:text-primary transition">
                        <i data-lucide="grid-2x2" class="w-6 h-6"></i>
                    </div>
                    <span class="text-xs font-bold text-gray-600 group-hover:text-primary transition">View All</span>
                </a>

            </div>
        </section>

        <!-- Trending Near You (NEW) -->
        <section class="fade-up delay-3 mt-10">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold">Trending Near You</h2>
                <a href="#" class="text-xs font-bold text-primary hover:underline flex items-center gap-1">
                    See All <i data-lucide="arrow-right" class="w-3 h-3"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                <!-- Food Card 1 -->
                <div
                    class="food-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=600&q=80"
                            class="w-full h-40 object-cover" alt="Burger">
                        <button
                            class="heart-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-gray-400 hover:text-primary transition">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                        </button>
                        <span class="absolute bottom-3 left-3 bg-white px-2 py-1 rounded-full text-[10px] font-bold">15
                            min</span>
                    </div>
                    <div class="p-3 sm:p-4">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-bold text-sm truncate">Smash Burger</h3>
                            <span
                                class="flex items-center gap-1 text-[10px] font-semibold shrink-0 bg-yellow-100 text-yellow-700 px-1.5 py-0.5 rounded">
                                <i data-lucide="star" class="w-3 h-3 fill-current"></i> 4.8
                            </span>
                        </div>
                        <p class="text-[10px] text-gray-400 mt-1">Burger Station</p>
                        <div class="flex items-center justify-between mt-3">
                            <span class="font-extrabold text-sm">₹199</span>
                            <button
                                class="add-btn w-8 h-8 rounded-xl bg-orange-50 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Food Card 2 -->
                <div
                    class="food-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=600&q=80"
                            class="w-full h-40 object-cover" alt="Pizza">
                        <button
                            class="heart-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-gray-400 hover:text-primary transition">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                        </button>
                        <span class="absolute bottom-3 left-3 bg-white px-2 py-1 rounded-full text-[10px] font-bold">25
                            min</span>
                    </div>
                    <div class="p-3 sm:p-4">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-bold text-sm truncate">Margherita</h3>
                            <span
                                class="flex items-center gap-1 text-[10px] font-semibold shrink-0 bg-yellow-100 text-yellow-700 px-1.5 py-0.5 rounded">
                                <i data-lucide="star" class="w-3 h-3 fill-current"></i> 4.9
                            </span>
                        </div>
                        <p class="text-[10px] text-gray-400 mt-1">Luigi's Pizzeria</p>
                        <div class="flex items-center justify-between mt-3">
                            <span class="font-extrabold text-sm">₹299</span>
                            <button
                                class="add-btn w-8 h-8 rounded-xl bg-orange-50 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Food Card 3 -->
                <div
                    class="food-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 hidden sm:block">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1563227812-0ea4c22e6cc8?auto=format&fit=crop&w=600&q=80"
                            class="w-full h-40 object-cover" alt="Biryani">
                        <button
                            class="heart-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-gray-400 hover:text-primary transition">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                        </button>
                        <span class="absolute bottom-3 left-3 bg-white px-2 py-1 rounded-full text-[10px] font-bold">35
                            min</span>
                    </div>
                    <div class="p-3 sm:p-4">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-bold text-sm truncate">Chicken Biryani</h3>
                            <span
                                class="flex items-center gap-1 text-[10px] font-semibold shrink-0 bg-yellow-100 text-yellow-700 px-1.5 py-0.5 rounded">
                                <i data-lucide="star" class="w-3 h-3 fill-current"></i> 4.7
                            </span>
                        </div>
                        <p class="text-[10px] text-gray-400 mt-1">Spice House</p>
                        <div class="flex items-center justify-between mt-3">
                            <span class="font-extrabold text-sm">₹250</span>
                            <button
                                class="add-btn w-8 h-8 rounded-xl bg-orange-50 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Food Card 4 -->
                <div
                    class="food-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 hidden lg:block">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1499961024600-ad094db305cc?auto=format&fit=crop&w=600&q=80"
                            class="w-full h-40 object-cover" alt="Cold Brew">
                        <button
                            class="heart-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-gray-400 hover:text-primary transition">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                        </button>
                        <span class="absolute bottom-3 left-3 bg-white px-2 py-1 rounded-full text-[10px] font-bold">10
                            min</span>
                    </div>
                    <div class="p-3 sm:p-4">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-bold text-sm truncate">Cold Brew</h3>
                            <span
                                class="flex items-center gap-1 text-[10px] font-semibold shrink-0 bg-yellow-100 text-yellow-700 px-1.5 py-0.5 rounded">
                                <i data-lucide="star" class="w-3 h-3 fill-current"></i> 4.9
                            </span>
                        </div>
                        <p class="text-[10px] text-gray-400 mt-1">Brew & Co.</p>
                        <div class="flex items-center justify-between mt-3">
                            <span class="font-extrabold text-sm">₹120</span>
                            <button
                                class="add-btn w-8 h-8 rounded-xl bg-orange-50 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Brands Section -->
        <section class="fade-up delay-3 mt-12">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold">Popular Brands</h2>
                <a href="#" class="text-xs font-bold text-primary hover:underline">See All</a>
            </div>

            <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-hide">
                <!-- Brand 1: McDonald's -->
                <div class="flex flex-col items-center gap-2 flex-shrink-0 w-20">
                    <div
                        class="w-16 h-16 rounded-full bg-white shadow-card border border-gray-100 flex items-center justify-center p-3 hover:border-primary transition cursor-pointer">
                        <img src="https://www.google.com/s2/favicons?domain=mcdonalds.com&sz=128" alt="McDonald's"
                            class="w-full h-full object-contain">
                    </div>
                    <span class="text-[10px] font-bold text-gray-600 truncate w-full text-center">McDonald's</span>
                </div>

                <!-- Brand 2: KFC -->
                <div class="flex flex-col items-center gap-2 flex-shrink-0 w-20">
                    <div
                        class="w-16 h-16 rounded-full bg-white shadow-card border border-gray-100 flex items-center justify-center p-3 hover:border-primary transition cursor-pointer">
                        <img src="https://www.google.com/s2/favicons?domain=kfc.com&sz=128" alt="KFC"
                            class="w-full h-full object-contain">
                    </div>
                    <span class="text-[10px] font-bold text-gray-600 truncate w-full text-center">KFC</span>
                </div>

                <!-- Brand 3: Domino's -->
                <div class="flex flex-col items-center gap-2 flex-shrink-0 w-20">
                    <div
                        class="w-16 h-16 rounded-full bg-white shadow-card border border-gray-100 flex items-center justify-center p-3 hover:border-primary transition cursor-pointer">
                        <img src="https://www.google.com/s2/favicons?domain=dominos.com&sz=128" alt="Domino's"
                            class="w-full h-full object-contain">
                    </div>
                    <span class="text-[10px] font-bold text-gray-600 truncate w-full text-center">Domino's</span>
                </div>

                <!-- Brand 4: Starbucks -->
                <div class="flex flex-col items-center gap-2 flex-shrink-0 w-20">
                    <div
                        class="w-16 h-16 rounded-full bg-white shadow-card border border-gray-100 flex items-center justify-center p-3 hover:border-primary transition cursor-pointer">
                        <img src="https://www.google.com/s2/favicons?domain=starbucks.com&sz=128" alt="Starbucks"
                            class="w-full h-full object-contain">
                    </div>
                    <span class="text-[10px] font-bold text-gray-600 truncate w-full text-center">Starbucks</span>
                </div>

                <!-- Brand 5: Burger King -->
                <div class="flex flex-col items-center gap-2 flex-shrink-0 w-20">
                    <div
                        class="w-16 h-16 rounded-full bg-white shadow-card border border-gray-100 flex items-center justify-center p-3 hover:border-primary transition cursor-pointer">
                        <img src="https://www.google.com/s2/favicons?domain=burgerking.com&sz=128" alt="Burger King"
                            class="w-full h-full object-contain">
                    </div>
                    <span class="text-[10px] font-bold text-gray-600 truncate w-full text-center">Burger King</span>
                </div>
            </div>
        </section>

        <!-- Special Offers (NEW) -->
        <section class="fade-up delay-4 mt-8">
            <h2 class="text-lg font-bold mb-4">Exclusive Offers</h2>
            <div class="grid md:grid-cols-2 gap-4 sm:gap-6">
                <!-- Offer 1 -->
                <div
                    class="promo-card relative bg-orange-100 rounded-3xl p-6 sm:p-8 overflow-hidden flex items-center justify-between min-h-[12rem] shadow-sm hover:shadow-lg transition">
                    <div class="relative z-10 max-w-[55%]">
                        <span
                            class="bg-primary text-white text-[10px] sm:text-xs font-bold px-3 py-1 rounded-full mb-2 inline-block">Flash
                            Deal</span>
                        <h3 class="text-xl sm:text-2xl font-extrabold text-dark mb-1 leading-tight">Get 50% Off</h3>
                        <p class="text-gray-600 text-xs sm:text-sm mb-4 line-clamp-2">On your first order over ₹499</p>
                        <button
                            class="bg-dark text-white text-xs sm:text-sm font-bold px-4 py-2 rounded-full hover:bg-primary transition">Claim
                            Now</button>
                    </div>
                    <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=400&q=80"
                        alt="Burger Promo"
                        class="absolute -right-6 -bottom-6 w-36 h-36 sm:w-48 sm:h-48 object-cover rounded-full border-[6px] border-white shadow-xl opacity-90">
                </div>

                <!-- Offer 2 -->
                <div
                    class="promo-card relative bg-blue-100 rounded-3xl p-6 sm:p-8 overflow-hidden flex items-center justify-between min-h-[12rem] shadow-sm hover:shadow-lg transition">
                    <div class="relative z-10 max-w-[55%]">
                        <span
                            class="bg-blue-600 text-white text-[10px] sm:text-xs font-bold px-3 py-1 rounded-full mb-2 inline-block">Free
                            Delivery</span>
                        <h3 class="text-xl sm:text-2xl font-extrabold text-dark mb-1 leading-tight">Zero Fees</h3>
                        <p class="text-gray-600 text-xs sm:text-sm mb-4 line-clamp-2">On all premium coffees</p>
                        <button
                            class="bg-dark text-white text-xs sm:text-sm font-bold px-4 py-2 rounded-full hover:bg-blue-600 transition">Explore</button>
                    </div>
                    <img src="https://images.unsplash.com/photo-1499961024600-ad094db305cc?auto=format&fit=crop&w=400&q=80"
                        alt="Coffee Promo"
                        class="absolute -right-6 -bottom-6 w-36 h-36 sm:w-48 sm:h-48 object-cover rounded-full border-[6px] border-white shadow-xl opacity-90">
                </div>
            </div>
        </section>

        <!-- New on Foodie (NEW) -->
        <section class="fade-up delay-4 mt-12">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold">New on Foodie</h2>
                <a href="#" class="text-xs font-bold text-primary hover:underline">See All</a>
            </div>

            <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-hide">
                <!-- Restaurant 1 -->
                <div
                    class="restaurant-card flex-shrink-0 w-64 bg-white rounded-2xl overflow-hidden shadow-card border border-gray-100 group cursor-pointer">
                    <div class="relative h-32 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=600&q=80"
                            alt="Restaurant" class="w-full h-full object-cover">
                        <span
                            class="absolute top-2 left-2 bg-primary text-white text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wide">New</span>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-sm mb-1">The Rustic Oven</h3>
                        <p class="text-[10px] text-gray-400 mb-2">Italian • Wood-fired Pizza</p>
                        <div class="flex items-center gap-3 text-[10px] font-semibold text-gray-500">
                            <span class="flex items-center gap-1"><i data-lucide="clock" class="w-3 h-3"></i> 30-40
                                min</span>
                            <span class="flex items-center gap-1"><i data-lucide="bike" class="w-3 h-3"></i> Free
                                delivery</span>
                        </div>
                    </div>
                </div>

                <!-- Restaurant 2 -->
                <div
                    class="restaurant-card flex-shrink-0 w-64 bg-white rounded-2xl overflow-hidden shadow-card border border-gray-100 group cursor-pointer">
                    <div class="relative h-32 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=600&q=80"
                            alt="Restaurant" class="w-full h-full object-cover">
                        <span
                            class="absolute top-2 left-2 bg-primary text-white text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wide">New</span>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-sm mb-1">Green Bowl Co.</h3>
                        <p class="text-[10px] text-gray-400 mb-2">Healthy • Salads • Vegan</p>
                        <div class="flex items-center gap-3 text-[10px] font-semibold text-gray-500">
                            <span class="flex items-center gap-1"><i data-lucide="clock" class="w-3 h-3"></i> 15-25
                                min</span>
                            <span class="flex items-center gap-1"><i data-lucide="bike" class="w-3 h-3"></i> ₹40
                                delivery</span>
                        </div>
                    </div>
                </div>

                <!-- Restaurant 3 -->
                <div
                    class="restaurant-card flex-shrink-0 w-64 bg-white rounded-2xl overflow-hidden shadow-card border border-gray-100 group cursor-pointer">
                    <div class="relative h-32 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=600&q=80"
                            alt="Restaurant" class="w-full h-full object-cover">
                        <span
                            class="absolute top-2 left-2 bg-primary text-white text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wide">New</span>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-sm mb-1">Matcha Heaven</h3>
                        <p class="text-[10px] text-gray-400 mb-2">Cafe • Desserts • Beverages</p>
                        <div class="flex items-center gap-3 text-[10px] font-semibold text-gray-500">
                            <span class="flex items-center gap-1"><i data-lucide="clock" class="w-3 h-3"></i> 10-20
                                min</span>
                            <span class="flex items-center gap-1"><i data-lucide="bike" class="w-3 h-3"></i> ₹20
                                delivery</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- =========================================
         FOOTER (NEW to this page)
    ========================================== -->
    @include('footer')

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

        // Heart Button Toggle logic
        const heartBtns = document.querySelectorAll('.heart-btn');
        heartBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const icon = this.querySelector('svg');

                if (this.classList.contains('text-primary')) {
                    // Remove like
                    this.classList.remove('text-primary');
                    this.classList.add('text-gray-400');
                    if (icon) icon.classList.remove('fill-current');
                } else {
                    // Add like
                    this.classList.add('text-primary');
                    this.classList.remove('text-gray-400');
                    if (icon) icon.classList.add('fill-current');
                }
            });
        });

        // Add to Cart Animation
        const addButtons = document.querySelectorAll('.add-btn');
        addButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                this.innerHTML = `<i data-lucide="check" class="w-4 h-4"></i>`;
                this.classList.remove('bg-orange-50', 'text-primary');
                this.classList.add('bg-green-500', 'text-white');
                lucide.createIcons();

                setTimeout(() => {
                    this.innerHTML = `<i data-lucide="plus" class="w-4 h-4"></i>`;
                    this.classList.remove('bg-green-500', 'text-white');
                    this.classList.add('bg-orange-50', 'text-primary');
                    lucide.createIcons();
                }, 1500);
            });
        });
    </script>
</body>

</html>
