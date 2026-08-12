<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodie - Favorites</title>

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

        /* Remove animation */
        .fade-out {
            animation: fadeOut 0.4s ease forwards;
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: scale(0.9);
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

        /* Food image hover */
        .food-card img,
        .collection-card img {
            transition: transform .5s ease;
        }

        .food-card:hover img,
        .collection-card:hover img {
            transform: scale(1.08);
        }

        /* Mobile bottom navigation */
        .mobile-nav {
            box-shadow: 0 -8px 30px rgba(0, 0, 0, .08);
        }

        /* Filter Active */
        .filter-btn.active {
            background: #171717;
            color: white;
            border-color: #171717;
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="text-dark bg-gray-50">

    <!-- =========================================
         TOP HEADER
    ========================================== -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm">

        <!-- Safe area for mobile status bar -->
        <div class="pt-[env(safe-area-inset-top)]">

            <div class="w-full max-w-7xl mx-auto px-4 sm:px-5 lg:px-8">

                <div class="h-16 flex items-center justify-between">

                    <!-- Page Title -->
                    <h1 class="text-lg sm:text-xl font-extrabold tracking-tight text-gray-900">
                        My Favorites
                    </h1>

                    <!-- Actions -->
                    <div class="flex items-center gap-2 sm:gap-3">

                        <!-- Search -->
                        <button type="button" aria-label="Search"
                            class="w-10 h-10 shrink-0 rounded-full bg-gray-50
                               flex items-center justify-center
                               hover:bg-orange-50 hover:text-primary
                               active:scale-95 transition">
                            <i data-lucide="search" class="w-5 h-5"></i>
                        </button>

                        <!-- Cart -->
                        <button type="button" aria-label="Shopping bag"
                            class="relative w-10 h-10 shrink-0 rounded-full bg-gray-50
                               flex items-center justify-center
                               hover:bg-orange-50 hover:text-primary
                               active:scale-95 transition">
                            <i data-lucide="shopping-bag" class="w-5 h-5"></i>

                            <!-- Cart Count -->
                            <span
                                class="absolute -top-1 -right-1
                                   min-w-5 h-5 px-1
                                   rounded-full bg-primary text-white
                                   text-[10px] leading-none
                                   flex items-center justify-center
                                   font-bold border-2 border-white">
                                2
                            </span>
                        </button>

                    </div>

                </div>

            </div>

        </div>
    </header>

    <!-- =========================================
         FAVORITES CONTENT
    ========================================== -->
    <main class="max-w-7xl mx-auto px-5 lg:px-8 pt-6 pb-16">

        <!-- =========================================
             MY COLLECTIONS (NEW)
        ========================================== -->
        <section class="fade-up mb-10">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold">My Collections</h2>
                <button class="text-primary text-sm font-bold flex items-center gap-1 hover:underline">
                    <i data-lucide="plus" class="w-4 h-4"></i> New
                </button>
            </div>

            <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-hide">
                <!-- Collection 1 -->
                <div
                    class="collection-card relative w-40 h-24 sm:w-48 sm:h-28 rounded-2xl overflow-hidden shrink-0 cursor-pointer shadow-sm hover:shadow-md transition">
                    <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=600&q=80"
                        alt="Late Night" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                    <div class="absolute bottom-3 left-3 text-white">
                        <p class="font-bold text-sm">Late Night</p>
                        <p class="text-[10px] opacity-80">12 items</p>
                    </div>
                </div>

                <!-- Collection 2 -->
                <div
                    class="collection-card relative w-40 h-24 sm:w-48 sm:h-28 rounded-2xl overflow-hidden shrink-0 cursor-pointer shadow-sm hover:shadow-md transition">
                    <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=600&q=80"
                        alt="Healthy Diet" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                    <div class="absolute bottom-3 left-3 text-white">
                        <p class="font-bold text-sm">Healthy Diet</p>
                        <p class="text-[10px] opacity-80">5 items</p>
                    </div>
                </div>

                <!-- Collection 3 -->
                <div
                    class="collection-card relative w-40 h-24 sm:w-48 sm:h-28 rounded-2xl overflow-hidden shrink-0 cursor-pointer shadow-sm hover:shadow-md transition">
                    <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=600&q=80"
                        alt="Weekend BBQ" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                    <div class="absolute bottom-3 left-3 text-white">
                        <p class="font-bold text-sm">Weekend BBQ</p>
                        <p class="text-[10px] opacity-80">8 items</p>
                    </div>
                </div>

                <!-- Add New Collection -->
                <div
                    class="relative w-40 h-24 sm:w-48 sm:h-28 rounded-2xl overflow-hidden shrink-0 cursor-pointer border-2 border-dashed border-gray-300 flex flex-col items-center justify-center text-gray-400 hover:border-primary hover:text-primary transition bg-white">
                    <i data-lucide="folder-plus" class="w-6 h-6 mb-2"></i>
                    <span class="text-xs font-bold">Create List</span>
                </div>
            </div>
        </section>

        <!-- =========================================
             ALL FAVORITES GRID
        ========================================== -->
        <!-- Filters -->
        <div class="fade-up delay-1 flex gap-3 overflow-x-auto pb-2 scrollbar-hide">
            <button
                class="filter-btn active flex-shrink-0 px-5 py-2.5 rounded-full border border-gray-200 font-semibold text-sm transition">
                All Items
            </button>
            <button
                class="filter-btn flex-shrink-0 px-5 py-2.5 rounded-full border border-gray-200 bg-white font-semibold text-sm hover:border-gray-300 transition shadow-sm">
                Restaurants
            </button>
            <button
                class="filter-btn flex-shrink-0 px-5 py-2.5 rounded-full border border-gray-200 bg-white font-semibold text-sm hover:border-gray-300 transition shadow-sm">
                Dishes
            </button>
            <button
                class="filter-btn flex-shrink-0 px-5 py-2.5 rounded-full border border-gray-200 bg-white font-semibold text-sm hover:border-gray-300 transition shadow-sm">
                Beverages
            </button>
        </div>

        <div class="fade-up delay-1 flex items-center justify-between mt-6 mb-4 border-b border-gray-200 pb-2">
            <p class="text-gray-500 font-medium text-sm">Showing <span id="favCount"
                    class="text-dark font-bold">8</span> saved items</p>

            <button class="text-gray-400 hover:text-dark transition flex items-center gap-1 text-sm font-semibold">
                <i data-lucide="sliders-horizontal" class="w-4 h-4"></i> Sort
            </button>
        </div>

        <!-- Grid -->
        <div id="favoritesGrid" class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">

            <!-- Food Card 1 -->
            <div
                class="fade-up delay-1 food-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100">
                <div class="relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=600&q=80"
                        class="w-full h-40 sm:h-52 object-cover" alt="Cheese Pizza">
                    <button
                        class="remove-fav-btn absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-primary shadow-sm hover:scale-110 transition">
                        <i data-lucide="heart" class="w-4 h-4 fill-current"></i>
                    </button>
                    <span
                        class="absolute bottom-3 left-3 bg-white px-2.5 py-1 rounded-full text-xs font-bold shadow-sm">20
                        min</span>
                </div>
                <div class="p-4">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-bold text-sm sm:text-base truncate">Cheese Pizza</h3>
                        <span class="flex items-center gap-1 text-xs font-semibold shrink-0">
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-yellow-400 text-yellow-400"></i>
                            4.9
                        </span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Pizza • Italian</p>
                    <div class="flex items-center justify-between mt-4">
                        <span class="font-extrabold">₹299</span>
                        <button
                            class="add-btn w-9 h-9 rounded-xl bg-orange-50 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Food Card 2 -->
            <div
                class="fade-up delay-2 food-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100">
                <div class="relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=600&q=80"
                        class="w-full h-40 sm:h-52 object-cover" alt="Classic Burger">
                    <button
                        class="remove-fav-btn absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-primary shadow-sm hover:scale-110 transition">
                        <i data-lucide="heart" class="w-4 h-4 fill-current"></i>
                    </button>
                    <span
                        class="absolute bottom-3 left-3 bg-white px-2.5 py-1 rounded-full text-xs font-bold shadow-sm">25
                        min</span>
                </div>
                <div class="p-4">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-bold text-sm sm:text-base truncate">Classic Burger</h3>
                        <span class="flex items-center gap-1 text-xs font-semibold shrink-0">
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-yellow-400 text-yellow-400"></i>
                            4.8
                        </span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Burger • Fast Food</p>
                    <div class="flex items-center justify-between mt-4">
                        <span class="font-extrabold">₹199</span>
                        <button
                            class="add-btn w-9 h-9 rounded-xl bg-orange-50 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Food Card 3 -->
            <div
                class="fade-up delay-3 food-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100">
                <div class="relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1563379926898-05f4575a45d8?auto=format&fit=crop&w=600&q=80"
                        class="w-full h-40 sm:h-52 object-cover" alt="Creamy Pasta">
                    <button
                        class="remove-fav-btn absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-primary shadow-sm hover:scale-110 transition">
                        <i data-lucide="heart" class="w-4 h-4 fill-current"></i>
                    </button>
                    <span
                        class="absolute bottom-3 left-3 bg-white px-2.5 py-1 rounded-full text-xs font-bold shadow-sm">30
                        min</span>
                </div>
                <div class="p-4">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-bold text-sm sm:text-base truncate">Creamy Pasta</h3>
                        <span class="flex items-center gap-1 text-xs font-semibold shrink-0">
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-yellow-400 text-yellow-400"></i>
                            4.7
                        </span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Pasta • Italian</p>
                    <div class="flex items-center justify-between mt-4">
                        <span class="font-extrabold">₹249</span>
                        <button
                            class="add-btn w-9 h-9 rounded-xl bg-orange-50 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Food Card 4 -->
            <div
                class="fade-up delay-4 food-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100">
                <div class="relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=600&q=80"
                        class="w-full h-40 sm:h-52 object-cover" alt="Crispy Samosa">
                    <button
                        class="remove-fav-btn absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-primary shadow-sm hover:scale-110 transition">
                        <i data-lucide="heart" class="w-4 h-4 fill-current"></i>
                    </button>
                    <span
                        class="absolute bottom-3 left-3 bg-white px-2.5 py-1 rounded-full text-xs font-bold shadow-sm">15
                        min</span>
                </div>
                <div class="p-4">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-bold text-sm sm:text-base truncate">Crispy Samosa</h3>
                        <span class="flex items-center gap-1 text-xs font-semibold shrink-0">
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-yellow-400 text-yellow-400"></i>
                            4.9
                        </span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Indian • Snacks</p>
                    <div class="flex items-center justify-between mt-4">
                        <span class="font-extrabold">₹99</span>
                        <button
                            class="add-btn w-9 h-9 rounded-xl bg-orange-50 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Food Card 5 (New) -->
            <div
                class="fade-up delay-2 food-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100">
                <div class="relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1563227812-0ea4c22e6cc8?auto=format&fit=crop&w=600&q=80"
                        class="w-full h-40 sm:h-52 object-cover" alt="Chicken Biryani">
                    <button
                        class="remove-fav-btn absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-primary shadow-sm hover:scale-110 transition">
                        <i data-lucide="heart" class="w-4 h-4 fill-current"></i>
                    </button>
                    <span
                        class="absolute bottom-3 left-3 bg-white px-2.5 py-1 rounded-full text-xs font-bold shadow-sm">35
                        min</span>
                </div>
                <div class="p-4">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-bold text-sm sm:text-base truncate">Chicken Biryani</h3>
                        <span class="flex items-center gap-1 text-xs font-semibold shrink-0">
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-yellow-400 text-yellow-400"></i>
                            4.8
                        </span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Indian • Rice</p>
                    <div class="flex items-center justify-between mt-4">
                        <span class="font-extrabold">₹350</span>
                        <button
                            class="add-btn w-9 h-9 rounded-xl bg-orange-50 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Food Card 6 (New) -->
            <div
                class="fade-up delay-3 food-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100">
                <div class="relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=600&q=80"
                        class="w-full h-40 sm:h-52 object-cover" alt="Spicy Ramen">
                    <button
                        class="remove-fav-btn absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-primary shadow-sm hover:scale-110 transition">
                        <i data-lucide="heart" class="w-4 h-4 fill-current"></i>
                    </button>
                    <span
                        class="absolute bottom-3 left-3 bg-white px-2.5 py-1 rounded-full text-xs font-bold shadow-sm">40
                        min</span>
                </div>
                <div class="p-4">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-bold text-sm sm:text-base truncate">Spicy Ramen</h3>
                        <span class="flex items-center gap-1 text-xs font-semibold shrink-0">
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-yellow-400 text-yellow-400"></i>
                            4.6
                        </span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Japanese • Noodles</p>
                    <div class="flex items-center justify-between mt-4">
                        <span class="font-extrabold">₹420</span>
                        <button
                            class="add-btn w-9 h-9 rounded-xl bg-orange-50 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Food Card 7 (New) -->
            <div
                class="fade-up delay-4 food-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100">
                <div class="relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1541592106381-b31e9677c0e5?auto=format&fit=crop&w=600&q=80"
                        class="w-full h-40 sm:h-52 object-cover" alt="French Fries">
                    <button
                        class="remove-fav-btn absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-primary shadow-sm hover:scale-110 transition">
                        <i data-lucide="heart" class="w-4 h-4 fill-current"></i>
                    </button>
                    <span
                        class="absolute bottom-3 left-3 bg-white px-2.5 py-1 rounded-full text-xs font-bold shadow-sm">15
                        min</span>
                </div>
                <div class="p-4">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-bold text-sm sm:text-base truncate">Loaded Fries</h3>
                        <span class="flex items-center gap-1 text-xs font-semibold shrink-0">
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-yellow-400 text-yellow-400"></i>
                            4.5
                        </span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Fast Food • Sides</p>
                    <div class="flex items-center justify-between mt-4">
                        <span class="font-extrabold">₹150</span>
                        <button
                            class="add-btn w-9 h-9 rounded-xl bg-orange-50 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Food Card 8 (New) -->
            <div
                class="fade-up delay-4 food-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100">
                <div class="relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1579954115545-a95591f28bfc?auto=format&fit=crop&w=600&q=80"
                        class="w-full h-40 sm:h-52 object-cover" alt="Strawberry Shake">
                    <button
                        class="remove-fav-btn absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-primary shadow-sm hover:scale-110 transition">
                        <i data-lucide="heart" class="w-4 h-4 fill-current"></i>
                    </button>
                    <span
                        class="absolute bottom-3 left-3 bg-white px-2.5 py-1 rounded-full text-xs font-bold shadow-sm">10
                        min</span>
                </div>
                <div class="p-4">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-bold text-sm sm:text-base truncate">Berry Shake</h3>
                        <span class="flex items-center gap-1 text-xs font-semibold shrink-0">
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-yellow-400 text-yellow-400"></i>
                            4.9
                        </span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Beverage • Sweet</p>
                    <div class="flex items-center justify-between mt-4">
                        <span class="font-extrabold">₹180</span>
                        <button
                            class="add-btn w-9 h-9 rounded-xl bg-orange-50 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <!-- Empty State (Hidden by default) -->
        <div id="emptyState" class="hidden flex flex-col items-center justify-center py-20 text-center">
            <div
                class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center text-gray-300 mb-4 shadow-inner">
                <i data-lucide="heart-crack" class="w-10 h-10"></i>
            </div>
            <h3 class="text-xl font-bold mb-2">No favorites yet</h3>
            <p class="text-gray-400 text-sm max-w-[250px] mx-auto">Tap the heart icon on any food item to save it here
                for later.</p>
            <a href="index.html"
                class="mt-6 bg-primary text-white px-8 py-3.5 rounded-full font-bold text-sm hover:scale-105 transition shadow-lg shadow-primary/30">
                Start Exploring
            </a>
        </div>

        <!-- =========================================
             RECOMMENDED FOR YOU (NEW)
        ========================================== -->
        <section class="mt-20 fade-up">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold">Based on your favorites</h2>
                    <p class="text-sm text-gray-400 mt-1">You might also like these dishes</p>
                </div>
                <button class="text-primary text-sm font-bold flex items-center gap-1 hover:underline hidden sm:flex">
                    See All <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>

            <div class="flex gap-4 sm:gap-6 overflow-x-auto pb-6 scrollbar-hide">
                <!-- Recommended 1 -->
                <div class="flex flex-col gap-3 w-40 sm:w-48 shrink-0 group">
                    <div class="relative h-32 sm:h-40 rounded-2xl overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1590947132387-155cc02f3212?auto=format&fit=crop&w=600&q=80"
                            alt="Tacos"
                            class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                        <button
                            class="absolute top-2 right-2 w-8 h-8 rounded-full bg-white/80 backdrop-blur flex items-center justify-center text-gray-400 hover:text-primary transition">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm truncate">Spicy Tacos</h4>
                        <div class="flex items-center justify-between mt-1">
                            <p class="text-xs text-gray-400">Mexican</p>
                            <span class="font-bold text-sm">₹199</span>
                        </div>
                    </div>
                </div>

                <!-- Recommended 2 -->
                <div class="flex flex-col gap-3 w-40 sm:w-48 shrink-0 group">
                    <div class="relative h-32 sm:h-40 rounded-2xl overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1628840042765-356cda07504e?auto=format&fit=crop&w=600&q=80"
                            alt="Pepperoni Pizza"
                            class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                        <button
                            class="absolute top-2 right-2 w-8 h-8 rounded-full bg-white/80 backdrop-blur flex items-center justify-center text-gray-400 hover:text-primary transition">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm truncate">Pepperoni Pizza</h4>
                        <div class="flex items-center justify-between mt-1">
                            <p class="text-xs text-gray-400">Italian</p>
                            <span class="font-bold text-sm">₹349</span>
                        </div>
                    </div>
                </div>

                <!-- Recommended 3 -->
                <div class="flex flex-col gap-3 w-40 sm:w-48 shrink-0 group">
                    <div class="relative h-32 sm:h-40 rounded-2xl overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1499961024600-ad094db305cc?auto=format&fit=crop&w=600&q=80"
                            alt="Iced Coffee"
                            class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                        <button
                            class="absolute top-2 right-2 w-8 h-8 rounded-full bg-white/80 backdrop-blur flex items-center justify-center text-gray-400 hover:text-primary transition">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm truncate">Cold Brew Coffee</h4>
                        <div class="flex items-center justify-between mt-1">
                            <p class="text-xs text-gray-400">Beverage</p>
                            <span class="font-bold text-sm">₹120</span>
                        </div>
                    </div>
                </div>

                <!-- Recommended 4 -->
                <div class="flex flex-col gap-3 w-40 sm:w-48 shrink-0 group">
                    <div class="relative h-32 sm:h-40 rounded-2xl overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=600&q=80"
                            alt="Double Burger"
                            class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                        <button
                            class="absolute top-2 right-2 w-8 h-8 rounded-full bg-white/80 backdrop-blur flex items-center justify-center text-gray-400 hover:text-primary transition">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm truncate">Double Beef Burger</h4>
                        <div class="flex items-center justify-between mt-1">
                            <p class="text-xs text-gray-400">Fast Food</p>
                            <span class="font-bold text-sm">₹280</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- =========================================
         FOOTER
    ========================================== -->
    <!-- pb-24 ensures content isn't hidden behind the fixed mobile navbar -->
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

        // Filter buttons toggle
        const filterBtns = document.querySelectorAll('.filter-btn');
        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                filterBtns.forEach(item => {
                    item.classList.remove('active', 'bg-dark', 'text-white');
                    item.classList.add('bg-white', 'text-dark');
                });
                this.classList.add('active');
                this.classList.remove('bg-white', 'text-dark');
            });
        });

        // Add to cart animation (same as hero page)
        const addButtons = document.querySelectorAll('.add-btn');
        addButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault(); // Prevent page jump if it's in an anchor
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

        // Remove from favorites logic
        const removeFavBtns = document.querySelectorAll('.remove-fav-btn');
        let currentCount = removeFavBtns.length; // Dynamically sets to 8 based on new HTML
        const favCountSpan = document.getElementById('favCount');
        const emptyState = document.getElementById('emptyState');
        const grid = document.getElementById('favoritesGrid');

        // Initial setup for the count
        if (favCountSpan) {
            favCountSpan.textContent = currentCount;
        }

        removeFavBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // Change icon to hollow before removing
                this.classList.remove('text-primary');
                this.classList.add('text-gray-400');
                const icon = this.querySelector('svg');
                if (icon) icon.classList.remove('fill-current');

                // Find the parent food card
                const card = this.closest('.food-card');

                // Add fade out animation
                card.classList.add('fade-out');

                // Remove from DOM after animation completes
                setTimeout(() => {
                    card.remove();
                    currentCount--;
                    favCountSpan.textContent = currentCount;

                    // Show empty state if no items left
                    if (currentCount === 0) {
                        grid.style.display = 'none';
                        emptyState.classList.remove('hidden');
                        emptyState.classList.add('fade-up');
                    }
                }, 400); // Matches the 0.4s animation duration
            });
        });

        // Toggle heart logic for recommended section
        const recommendedHearts = document.querySelectorAll('.mt-20 .w-8.h-8');
        recommendedHearts.forEach(btn => {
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
    </script>
</body>

</html>
