<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodie - Delicious Food Delivered</title>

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
        * {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #fafafa;
        }

        /* Floating animation */
        .float {
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-12px);
            }
        }

        /* Fade animation */
        .fade-up {
            opacity: 0;
            transform: translateY(25px);
            animation: fadeUp .8s ease forwards;
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .delay-1 {
            animation-delay: .15s;
        }

        .delay-2 {
            animation-delay: .3s;
        }

        .delay-3 {
            animation-delay: .45s;
        }

        /* Food image hover */
        .food-card img,
        .promo-card img {
            transition: transform .5s ease;
        }

        .food-card:hover img,
        .promo-card:hover img {
            transform: scale(1.08);
        }

        /* Category active */
        .category.active {
            background: #ff5a36;
            color: white;
            border-color: #ff5a36;
        }

        /* Mobile bottom navigation */
        .mobile-nav {
            box-shadow: 0 -8px 30px rgba(0, 0, 0, .08);
        }

        /* Hero background */
        .hero-bg {
            background:
                radial-gradient(circle at 85% 20%, rgba(255, 90, 54, .12), transparent 25%),
                radial-gradient(circle at 15% 80%, rgba(255, 185, 70, .10), transparent 25%);
        }

        /* Hide scrollbar for horizontal scroll areas */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="text-dark">

    <!-- =========================================
         HEADER
    ========================================== -->
    <header class="relative z-50 backdrop-blur-md mt-4 sm:mt-9">
        <div class="max-w-7xl mx-auto px-5 lg:px-8 mt-10">
            <div class="h-16 flex items-center justify-between">

                <!-- Logo -->
                <a href="#" class="flex items-center gap-2">
                    <div
                        class="w-10 h-10 rounded-2xl bg-primary text-white flex items-center justify-center shadow-lg shadow-orange-200">
                        <i data-lucide="utensils" class="w-5 h-5"></i>
                    </div>
                    <span class="text-xl font-extrabold tracking-tight">
                        Food<span class="text-primary">ie</span>
                    </span>
                </a>

                <!-- Desktop Menu -->
                <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-gray-600">
                    <a href="#" class="text-primary">Home</a>
                    <a href="#categories" class="hover:text-primary transition">Categories</a>
                    <a href="#offers" class="hover:text-primary transition">Offers</a>
                    <a href="#popular" class="hover:text-primary transition">Popular</a>
                    <a href="#how-it-works" class="hover:text-primary transition">How it Works</a>
                </nav>

                <!-- Actions -->
                <div class="flex items-center gap-3">
                    <button
                        class="hidden sm:flex w-10 h-10 rounded-full bg-gray-100 items-center justify-center hover:bg-orange-50 hover:text-primary transition">
                        <i data-lucide="heart" class="w-5 h-5"></i>
                    </button>

                    <a href="{{ route('checkout') }}"
                        class="relative w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center hover:bg-orange-50 hover:text-primary transition">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                        <span
                            class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-primary text-white text-[10px] flex items-center justify-center font-bold">
                            2
                        </span>
                    </a>

                    <button
                        class="hidden sm:flex px-5 py-2.5 rounded-full bg-dark text-white text-sm font-semibold hover:bg-primary transition">
                        Login
                    </button>
                </div>
            </div>
        </div>
    </header>


    <!-- =========================================
         HERO
    ========================================== -->
    <main>
        <section class="hero-bg relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-5 lg:px-8">
                <div class="min-h-[600px] lg:min-h-[720px] grid lg:grid-cols-2 items-center gap-10 py-12 lg:py-16">

                    <!-- Hero Content -->
                    <div class="max-w-xl">
                        <div
                            class="fade-up inline-flex items-center gap-2 bg-orange-50 text-primary px-4 py-2 rounded-full text-sm font-semibold mb-6">
                            <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                            Fresh food delivered fast
                        </div>

                        <h1
                            class="fade-up delay-1 text-5xl sm:text-6xl lg:text-7xl font-extrabold leading-[1.02] tracking-tight">
                            Good food.
                            <br>
                            <span class="text-primary">Good mood.</span>
                        </h1>

                        <p class="fade-up delay-2 mt-6 text-gray-500 text-base sm:text-lg leading-relaxed max-w-lg">
                            Discover delicious meals from your favourite restaurants
                            and get them delivered straight to your door.
                        </p>

                        <!-- Search -->
                        <div class="fade-up delay-3 mt-8">
                            <div class="bg-white p-2 rounded-2xl shadow-soft border border-gray-100 flex items-center">
                                <div
                                    class="w-11 h-11 rounded-xl bg-orange-50 text-primary flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="search" class="w-5 h-5"></i>
                                </div>
                                <input type="text" id="foodSearch" placeholder="Search pizza, burger, biryani..."
                                    class="flex-1 px-4 outline-none text-sm bg-transparent min-w-0">
                                <button id="searchBtn"
                                    class="bg-primary text-white px-5 sm:px-7 py-3 rounded-xl font-semibold text-sm hover:scale-[1.02] transition">
                                    Search
                                </button>
                            </div>
                        </div>

                        <!-- Small Stats -->
                        <div class="mt-8 flex flex-wrap items-center gap-6 text-sm">
                            <div class="flex items-center gap-2">
                                <div class="flex -space-x-2">
                                    <img src="https://i.pravatar.cc/80?img=12"
                                        class="w-8 h-8 rounded-full border-2 border-white" alt="Customer">
                                    <img src="https://i.pravatar.cc/80?img=32"
                                        class="w-8 h-8 rounded-full border-2 border-white" alt="Customer">
                                    <img src="https://i.pravatar.cc/80?img=44"
                                        class="w-8 h-8 rounded-full border-2 border-white" alt="Customer">
                                </div>
                                <span class="text-gray-500">
                                    <strong class="text-dark">10k+</strong> happy customers
                                </span>
                            </div>

                            <div class="flex items-center gap-1">
                                <i data-lucide="star" class="w-4 h-4 fill-yellow-400 text-yellow-400"></i>
                                <strong>4.9</strong>
                                <span class="text-gray-400">(2k+ reviews)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Hero Image -->
                    <div class="relative flex justify-center lg:justify-end mt-8 lg:mt-0">
                        <!-- Decorative Circle -->
                        <div
                            class="absolute w-[310px] h-[310px] sm:w-[450px] sm:h-[450px] lg:w-[520px] lg:h-[520px] bg-orange-100 rounded-full">
                        </div>

                        <!-- Food Image -->
                        <div class="relative z-10 float">
                            <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=900&q=90"
                                alt="Delicious pizza"
                                class="w-[280px] h-[280px] sm:w-[400px] sm:h-[400px] lg:w-[500px] lg:h-[500px] object-cover rounded-full border-[12px] border-white shadow-2xl">
                        </div>

                        <!-- Floating Rating -->
                        <div
                            class="absolute z-20 top-5 left-0 sm:left-5 bg-white rounded-2xl p-3 sm:p-4 shadow-xl flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-yellow-50 flex items-center justify-center">
                                <i data-lucide="star" class="w-5 h-5 text-yellow-500 fill-yellow-500"></i>
                            </div>
                            <div>
                                <p class="font-bold text-sm">4.9 Rating</p>
                                <p class="text-xs text-gray-400">Excellent food</p>
                            </div>
                        </div>

                        <!-- Floating Delivery -->
                        <div
                            class="absolute z-20 bottom-5 right-0 sm:right-5 bg-white rounded-2xl p-3 sm:p-4 shadow-xl flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center">
                                <i data-lucide="bike" class="w-5 h-5 text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-bold text-sm">Fast Delivery</p>
                                <p class="text-xs text-gray-400">25-30 minutes</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================
             CATEGORIES
        ========================================== -->
        <section id="categories" class="py-14 bg-white">
            <div class="max-w-7xl mx-auto px-5 lg:px-8">
                <div class="flex items-end justify-between mb-7">
                    <div>
                        <p class="text-primary font-semibold text-sm mb-1">Explore</p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold">What are you craving?</h2>
                    </div>
                    <button class="hidden sm:flex items-center gap-1 text-primary font-semibold text-sm">
                        See all
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- Category List -->
                <div class="flex gap-3 overflow-x-auto pb-3 scrollbar-hide">
                    <button
                        class="category active flex-shrink-0 flex items-center gap-2 px-5 py-3 rounded-full border border-gray-200 font-semibold text-sm transition">
                        🍕 Pizza
                    </button>
                    <button
                        class="category flex-shrink-0 flex items-center gap-2 px-5 py-3 rounded-full border border-gray-200 font-semibold text-sm hover:border-primary transition">
                        🍔 Burgers
                    </button>
                    <button
                        class="category flex-shrink-0 flex items-center gap-2 px-5 py-3 rounded-full border border-gray-200 font-semibold text-sm hover:border-primary transition">
                        🍜 Noodles
                    </button>
                    <button
                        class="category flex-shrink-0 flex items-center gap-2 px-5 py-3 rounded-full border border-gray-200 font-semibold text-sm hover:border-primary transition">
                        🍛 Indian
                    </button>
                    <button
                        class="category flex-shrink-0 flex items-center gap-2 px-5 py-3 rounded-full border border-gray-200 font-semibold text-sm hover:border-primary transition">
                        🌮 Mexican
                    </button>
                    <button
                        class="category flex-shrink-0 flex items-center gap-2 px-5 py-3 rounded-full border border-gray-200 font-semibold text-sm hover:border-primary transition">
                        🍰 Desserts
                    </button>
                    <button
                        class="category flex-shrink-0 flex items-center gap-2 px-5 py-3 rounded-full border border-gray-200 font-semibold text-sm hover:border-primary transition">
                        🥗 Healthy
                    </button>
                </div>
            </div>
        </section>

        <!-- =========================================
             SPECIAL OFFERS
        ========================================== -->
        <!-- =========================================
             SPECIAL OFFERS
        ========================================== -->
        <section id="offers" class="py-12 bg-gray-50">
            <div class="max-w-7xl mx-auto px-5 lg:px-8">

                <!-- Section Header -->
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <p class="text-primary font-semibold text-sm mb-1">Deals & Discounts</p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold">Special offers for you</h2>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Offer 1 -->
                    <div
                        class="promo-card relative bg-gradient-to-br from-orange-50 via-orange-100/70 to-orange-200/50 rounded-[2rem] p-6 sm:p-8 overflow-hidden flex items-center justify-between min-h-[230px] border border-orange-200/60 shadow-sm hover:shadow-xl transition duration-300">
                        <!-- Decorative subtle glow -->
                        <div
                            class="absolute -left-10 -top-10 w-40 h-40 bg-orange-300/20 rounded-full blur-2xl pointer-events-none">
                        </div>

                        <div class="relative z-10 max-w-[65%] sm:max-w-[60%]">
                            <span
                                class="inline-flex items-center gap-1.5 bg-primary text-white text-xs font-bold px-3 py-1.5 rounded-full mb-3 shadow-sm shadow-primary/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                Limited Time
                            </span>
                            <h3 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-dark leading-tight mb-2">
                                Get 50% Off
                            </h3>
                            <p class="text-gray-600 text-xs sm:text-sm font-medium mb-5 line-clamp-2">
                                On your first order over ₹499. Use code <span
                                    class="text-dark font-bold underline">FOODIE50</span>
                            </p>
                            <button
                                class="bg-dark text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl hover:bg-primary hover:shadow-lg hover:shadow-primary/20 transition duration-200">
                                Order Now
                            </button>
                        </div>

                        <!-- Repositioned & scaled image to prevent text overlap -->
                        <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=400&q=80"
                            alt="Burger Promo"
                            class="absolute -right-6 sm:-right-8 -bottom-8 w-44 h-44 sm:w-56 sm:h-56 lg:w-60 lg:h-60 object-cover rounded-full border-[6px] sm:border-8 border-white shadow-xl pointer-events-none">
                    </div>

                    <!-- Offer 2 -->
                    <div
                        class="promo-card relative bg-gradient-to-br from-emerald-50 via-emerald-100/70 to-emerald-200/50 rounded-[2rem] p-6 sm:p-8 overflow-hidden flex items-center justify-between min-h-[230px] border border-emerald-200/60 shadow-sm hover:shadow-xl transition duration-300">
                        <!-- Decorative subtle glow -->
                        <div
                            class="absolute -left-10 -top-10 w-40 h-40 bg-emerald-300/20 rounded-full blur-2xl pointer-events-none">
                        </div>

                        <div class="relative z-10 max-w-[65%] sm:max-w-[60%]">
                            <span
                                class="inline-flex items-center gap-1.5 bg-emerald-600 text-white text-xs font-bold px-3 py-1.5 rounded-full mb-3 shadow-sm shadow-emerald-600/20">
                                <i data-lucide="bike" class="w-3.5 h-3.5"></i>
                                Free Delivery
                            </span>
                            <h3 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-dark leading-tight mb-2">
                                Zero Delivery Fee
                            </h3>
                            <p class="text-gray-600 text-xs sm:text-sm font-medium mb-5 line-clamp-2">
                                On all healthy salads & bowls above ₹299 this week
                            </p>
                            <button
                                class="bg-dark text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl hover:bg-emerald-600 hover:shadow-lg hover:shadow-emerald-600/20 transition duration-200">
                                Explore Menu
                            </button>
                        </div>

                        <!-- Repositioned & scaled image to prevent text overlap -->
                        <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=400&q=80"
                            alt="Salad Promo"
                            class="absolute -right-6 sm:-right-8 -bottom-8 w-44 h-44 sm:w-56 sm:h-56 lg:w-60 lg:h-60 object-cover rounded-full border-[6px] sm:border-8 border-white shadow-xl pointer-events-none">
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================
             POPULAR FOOD
        ========================================== -->
        <section id="popular" class="py-14 bg-gray-50">
            <div class="max-w-7xl mx-auto px-5 lg:px-8">
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <p class="text-primary font-semibold text-sm mb-1">Top picks</p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold">Popular near you</h2>
                    </div>
                    <button class="hidden sm:flex items-center gap-1 text-primary font-semibold text-sm">
                        View all
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>

                <div id="foodGrid" class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    <!-- Food Card 1 -->
                    <a href="{{ route('product_details') }}"
                        class="block food-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=600&q=80"
                                class="w-full h-40 sm:h-52 object-cover" alt="Classic Burger">
                            <button type="button"
                            onclick="hello('Add to Favorites', 'This item has been added to your favorites.')"
                            class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center">

                            <i data-lucide="heart" class="w-4 h-4"></i>
                        </button>

                        <script>
                            function hello(title, message) {
                                const url = new URL("{{ route('test.dialog') }}");

                                url.searchParams.set('title', title);
                                url.searchParams.set('message', message);

                                window.location.href = url.toString();
                            }
                        </script>
                            <span
                                class="absolute bottom-3 left-3 bg-white px-2.5 py-1 rounded-full text-xs font-bold">25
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
                    </a>

                    <!-- Food Card 2 -->
                    <a href="{{ route('product_details') }}"
                        class="block food-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=600&q=80"
                                class="w-full h-40 sm:h-52 object-cover" alt="Cheese Pizza">
                            <button
                                class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center">
                                <i data-lucide="heart" class="w-4 h-4 text-primary fill-primary"></i>
                            </button>
                            <span
                                class="absolute bottom-3 left-3 bg-white px-2.5 py-1 rounded-full text-xs font-bold">20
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
                    </a>

                    <!-- Food Card 3 -->
                    <a href="{{ route('product_details') }}"
                        class="block food-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1563379926898-05f4575a45d8?auto=format&fit=crop&w=600&q=80"
                                class="w-full h-40 sm:h-52 object-cover" alt="Pasta">
                            <button
                                class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center">
                                <i data-lucide="heart" class="w-4 h-4"></i>
                            </button>
                            <span
                                class="absolute bottom-3 left-3 bg-white px-2.5 py-1 rounded-full text-xs font-bold">30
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
                    </a>

                    <!-- Food Card 4 -->
                    <a href="{{ route('product_details') }}"
                        class="block food-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=600&q=80"
                                class="w-full h-40 sm:h-52 object-cover" alt="Samosa">

                            <!-- Heart button -->
                            <button type="button"
                                onclick="event.preventDefault(); event.stopPropagation(); toggleHeart(this);"
                                class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center z-10">
                                <i data-lucide="heart" class="w-4 h-4"></i>
                            </button>

                            <span class="absolute bottom-3 left-3 bg-white px-2.5 py-1 rounded-full text-xs font-bold">
                                15 min
                            </span>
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

                                <!-- Add button -->
                                <button type="button"
                                    onclick="event.preventDefault(); event.stopPropagation(); animateAddBtn(this);"
                                    class="add-btn w-9 h-9 rounded-xl bg-orange-50 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition z-10">
                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <!-- =========================================
             HOW IT WORKS
        ========================================== -->
        <section id="how-it-works" class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-5 lg:px-8">
                <div class="text-center max-w-xl mx-auto mb-12">
                    <p class="text-primary font-semibold text-sm mb-2">Simple Process</p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold">How it works</h2>
                </div>

                <div class="grid md:grid-cols-3 gap-8 text-center relative">
                    <!-- Desktop connection line -->
                    <div
                        class="hidden md:block absolute top-12 left-[15%] right-[15%] h-[2px] bg-gray-100 border-t-2 border-dashed border-gray-200 z-0">
                    </div>

                    <!-- Step 1 -->
                    <div class="relative z-10 bg-white group">
                        <div
                            class="w-24 h-24 mx-auto rounded-3xl bg-orange-50 flex items-center justify-center mb-6 group-hover:-translate-y-2 transition duration-300 shadow-sm group-hover:shadow-lg">
                            <i data-lucide="smartphone" class="w-10 h-10 text-primary"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2">1. Easy Ordering</h3>
                        <p class="text-gray-500 text-sm">Browse menus from top restaurants and select your favorite
                            meals easily.</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="relative z-10 bg-white group">
                        <div
                            class="w-24 h-24 mx-auto rounded-3xl bg-orange-50 flex items-center justify-center mb-6 group-hover:-translate-y-2 transition duration-300 shadow-sm group-hover:shadow-lg">
                            <i data-lucide="chef-hat" class="w-10 h-10 text-primary"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2">2. Fast Preparation</h3>
                        <p class="text-gray-500 text-sm">The restaurant prepares your order with fresh ingredients
                            right away.</p>
                    </div>

                    <!-- Step 3 -->
                    <div class="relative z-10 bg-white group">
                        <div
                            class="w-24 h-24 mx-auto rounded-3xl bg-orange-50 flex items-center justify-center mb-6 group-hover:-translate-y-2 transition duration-300 shadow-sm group-hover:shadow-lg">
                            <i data-lucide="bike" class="w-10 h-10 text-primary"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2">3. Quick Delivery</h3>
                        <p class="text-gray-500 text-sm">Our rider delivers the food hot and fresh straight to your
                            doorstep.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- =========================================
             ADVANCED FEATURES
        ========================================== -->
        <section id="advancements" class="py-16 sm:py-24 bg-white relative overflow-hidden border-t border-gray-100">
            <!-- Background decorative blob -->
            <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 pointer-events-none">
                <div
                    class="absolute -left-40 top-20 w-96 h-96 bg-orange-50 rounded-full mix-blend-multiply filter blur-3xl opacity-70">
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-5 lg:px-8 relative z-10">
                <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">

                    <!-- Left: Visual / Images -->
                    <div class="relative order-2 lg:order-1">
                        <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=800&q=80"
                            alt="Restaurant experience"
                            class="rounded-[2.5rem] shadow-2xl object-cover h-[400px] sm:h-[500px] w-full">

                        <!-- Floating Status Card -->
                        <div
                            class="absolute -bottom-6 -left-2 sm:bottom-10 sm:-left-10 bg-white p-4 sm:p-5 rounded-3xl shadow-xl flex items-center gap-4 float">
                            <div
                                class="w-12 h-12 rounded-2xl bg-orange-50 flex items-center justify-center text-primary shrink-0">
                                <i data-lucide="map-pin" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 font-medium">Order Status</p>
                                <p class="font-bold text-dark text-sm sm:text-base">Arriving in 5 mins</p>
                            </div>
                        </div>

                        <!-- Floating Points Card -->
                        <div
                            class="absolute -top-6 -right-2 sm:top-10 sm:-right-8 bg-white p-4 rounded-3xl shadow-xl flex items-center gap-3 animate-[float_4s_ease-in-out_infinite_reverse]">
                            <div
                                class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-500 shrink-0">
                                <i data-lucide="award" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="font-bold text-dark text-sm">+50 Points</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Content -->
                    <div class="order-1 lg:order-2">
                        <p class="text-primary font-semibold text-sm mb-2">Next-Gen Experience</p>
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-dark mb-6 leading-tight">
                            More than just <br class="hidden sm:block" /> food delivery.
                        </h2>
                        <p class="text-gray-500 mb-10 text-base sm:text-lg leading-relaxed">
                            We've integrated cutting-edge features into the Foodie app to ensure your ordering
                            experience is seamless, rewarding, and highly personalized.
                        </p>

                        <div class="space-y-8">
                            <!-- Feature 1 -->
                            <div class="flex gap-4 sm:gap-6 group cursor-default">
                                <div
                                    class="w-14 h-14 rounded-2xl bg-gray-50 group-hover:bg-orange-50 text-gray-400 group-hover:text-primary flex items-center justify-center shrink-0 transition duration-300 shadow-sm group-hover:shadow-md">
                                    <i data-lucide="crosshair" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-dark mb-1">Pinpoint Live Tracking</h3>
                                    <p class="text-sm text-gray-500 leading-relaxed">Watch your meal travel from the
                                        restaurant's kitchen straight to your door with real-time GPS updates.</p>
                                </div>
                            </div>

                            <!-- Feature 2 -->
                            <div class="flex gap-4 sm:gap-6 group cursor-default">
                                <div
                                    class="w-14 h-14 rounded-2xl bg-gray-50 group-hover:bg-orange-50 text-gray-400 group-hover:text-primary flex items-center justify-center shrink-0 transition duration-300 shadow-sm group-hover:shadow-md">
                                    <i data-lucide="sparkles" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-dark mb-1">AI Taste Suggestions</h3>
                                    <p class="text-sm text-gray-500 leading-relaxed">Our smart algorithm learns your
                                        flavor profile and recommends hidden gems you'll absolutely love.</p>
                                </div>
                            </div>

                            <!-- Feature 3 -->
                            <div class="flex gap-4 sm:gap-6 group cursor-default">
                                <div
                                    class="w-14 h-14 rounded-2xl bg-gray-50 group-hover:bg-orange-50 text-gray-400 group-hover:text-primary flex items-center justify-center shrink-0 transition duration-300 shadow-sm group-hover:shadow-md">
                                    <i data-lucide="crown" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-dark mb-1">Foodie Premium Perks</h3>
                                    <p class="text-sm text-gray-500 leading-relaxed">Join our loyalty program to bypass
                                        delivery fees, get priority support, and earn free meals.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- =========================================
             REVIEWS / TESTIMONIALS
        ========================================== -->
       <section class="py-16 bg-gray-50 overflow-hidden">
            <div class="max-w-7xl mx-auto px-5 lg:px-8">
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <p class="text-primary font-semibold text-sm mb-1">Testimonials</p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold">What our foodies say</h2>
                    </div>
                </div>

                <!-- Added id="reviewsSlider" and cursor-grab -->
                <div id="reviewsSlider" class="flex gap-6 overflow-x-auto pb-6 scrollbar-hide snap-x cursor-grab">
                    
                    <!-- Review 1 -->
                    <div class="snap-center shrink-0 w-80 bg-white p-6 rounded-3xl shadow-sm border border-gray-100 select-none">
                        <div class="flex gap-1 mb-4 text-yellow-400">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">"The delivery is unbelievably fast! The food arrives hot, and the app interface is completely lag-free. Highly recommended for daily orders."</p>
                        <div class="flex items-center gap-3 pointer-events-none">
                            <img src="https://i.pravatar.cc/100?img=11" alt="User" class="w-10 h-10 rounded-full object-cover">
                            <div>
                                <h4 class="font-bold text-sm">Rahul S.</h4>
                                <p class="text-xs text-gray-400">Food Blogger</p>
                            </div>
                        </div>
                    </div>

                    <!-- Review 2 -->
                    <div class="snap-center shrink-0 w-80 bg-white p-6 rounded-3xl shadow-sm border border-gray-100 select-none">
                        <div class="flex gap-1 mb-4 text-yellow-400">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">"I love how easy it is to find new restaurants. The UI is incredibly smooth and the tracking feature is pinpoint accurate. 10/10 experience!"</p>
                        <div class="flex items-center gap-3 pointer-events-none">
                            <img src="https://i.pravatar.cc/100?img=5" alt="User" class="w-10 h-10 rounded-full object-cover">
                            <div>
                                <h4 class="font-bold text-sm">Ananya K.</h4>
                                <p class="text-xs text-gray-400">Regular Customer</p>
                            </div>
                        </div>
                    </div>

                    <!-- Review 3 -->
                    <div class="snap-center shrink-0 w-80 bg-white p-6 rounded-3xl shadow-sm border border-gray-100 select-none">
                        <div class="flex gap-1 mb-4 text-yellow-400">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 text-gray-300"></i>
                        </div>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">"Great discounts and an awesome variety of Indian and continental food. Customer support actually responds quickly if there's an issue."</p>
                        <div class="flex items-center gap-3 pointer-events-none">
                            <img src="https://i.pravatar.cc/100?img=3" alt="User" class="w-10 h-10 rounded-full object-cover">
                            <div>
                                <h4 class="font-bold text-sm">Vikram M.</h4>
                                <p class="text-xs text-gray-400">Software Engineer</p>
                            </div>
                        </div>
                    </div>

                    <!-- Review 4 -->
                    <div class="snap-center shrink-0 w-80 bg-white p-6 rounded-3xl shadow-sm border border-gray-100 select-none">
                        <div class="flex gap-1 mb-4 text-yellow-400">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">"The live tracking feature is an absolute game-changer. I know exactly when my food will arrive, and the packaging is always secure."</p>
                        <div class="flex items-center gap-3 pointer-events-none">
                            <img src="https://i.pravatar.cc/100?img=9" alt="User" class="w-10 h-10 rounded-full object-cover">
                            <div>
                                <h4 class="font-bold text-sm">Priya D.</h4>
                                <p class="text-xs text-gray-400">Marketing Manager</p>
                            </div>
                        </div>
                    </div>

                    <!-- Review 5 -->
                    <div class="snap-center shrink-0 w-80 bg-white p-6 rounded-3xl shadow-sm border border-gray-100 select-none">
                        <div class="flex gap-1 mb-4 text-yellow-400">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">"I've discovered so many hidden gems in my city thanks to the AI recommendations. The premium perks pay for themselves quickly!"</p>
                        <div class="flex items-center gap-3 pointer-events-none">
                            <img src="https://i.pravatar.cc/100?img=12" alt="User" class="w-10 h-10 rounded-full object-cover">
                            <div>
                                <h4 class="font-bold text-sm">Amit P.</h4>
                                <p class="text-xs text-gray-400">Fitness Coach</p>
                            </div>
                        </div>
                    </div>

                    <!-- Review 6 -->
                    <div class="snap-center shrink-0 w-80 bg-white p-6 rounded-3xl shadow-sm border border-gray-100 select-none">
                        <div class="flex gap-1 mb-4 text-yellow-400">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 text-gray-300"></i>
                        </div>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">"As someone who works late nights, I rely on this app heavily. The interface is clean, modern, and the night-time delivery options are unmatched."</p>
                        <div class="flex items-center gap-3 pointer-events-none">
                            <img src="https://i.pravatar.cc/100?img=14" alt="User" class="w-10 h-10 rounded-full object-cover">
                            <div>
                                <h4 class="font-bold text-sm">Sanjay K.</h4>
                                <p class="text-xs text-gray-400">UI/UX Designer</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- =========================================
             CONTACT SUPPORT BANNER
        ========================================== -->
        <section class="py-12 bg-white fade-up delay-2">
            <div class="max-w-7xl mx-auto px-5 lg:px-8">
                <div class="relative overflow-hidden rounded-[2rem] bg-orange-50 border border-orange-100 p-8 sm:p-10 lg:p-12 flex flex-col md:flex-row items-center justify-between gap-8 shadow-sm transition-all hover:shadow-md">
                    
                    <!-- Decorative Background Blobs -->
                    <div class="absolute -left-12 -top-12 w-48 h-48 bg-orange-200/50 rounded-full mix-blend-multiply blur-2xl pointer-events-none"></div>
                    <div class="absolute -right-12 -bottom-12 w-48 h-48 bg-primary/10 rounded-full mix-blend-multiply blur-2xl pointer-events-none"></div>

                    <!-- Left Content: Icon & Text -->
                    <div class="relative z-10 flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left gap-5 sm:gap-6 md:max-w-[65%]">
                        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-white shadow-card flex items-center justify-center text-primary shrink-0 float">
                            <i data-lucide="headset" class="w-8 h-8 sm:w-10 sm:h-10"></i>
                        </div>
                        <div class="mt-1">
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-dark mb-2">Need help with your order?</h2>
                            <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                                Our support team is available 24/7 to assist you with tracking, refunds, partner inquiries, or any other questions.
                            </p>
                        </div>
                    </div>

                    <!-- Right Content: Call to Action Button -->
                    <div class="relative z-10 w-full md:w-auto shrink-0 mt-2 md:mt-0">
                        <a href="{{ route('contact') }}" class="flex items-center justify-center gap-2 w-full md:w-auto bg-primary text-white px-8 py-4 rounded-xl font-bold text-sm sm:text-base hover:bg-orange-600 hover:scale-105 transition shadow-lg shadow-primary/30 whitespace-nowrap">
                            Contact Support
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                    
                </div>
            </div>
        </section>
        <!-- =========================================
             APP PROMO
        ========================================== -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-5 lg:px-8">
                <div class="relative overflow-hidden rounded-[2rem] bg-dark text-white p-8 sm:p-12 lg:p-16">
                    <div class="relative z-10 max-w-xl">
                        <span class="inline-flex bg-white/10 px-4 py-2 rounded-full text-sm font-semibold">
                            🚀 Foodie App
                        </span>
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold mt-5 leading-tight">
                            Your favourite food,
                            <span class="text-primary">one tap away.</span>
                        </h2>
                        <p class="text-gray-400 mt-4 leading-relaxed">
                            Order your favourite meals, track your delivery and
                            discover new restaurants from anywhere.
                        </p>
                        <button type="button" onclick="window.location.href='{{ route('login') }}'"
                            class="mt-7 bg-primary px-6 py-3.5 rounded-xl font-bold hover:scale-105 transition shadow-lg shadow-primary/30">
                            Get Started
                        </button>
                    </div>
                    <!-- Decorative icon -->
                    <div class="absolute right-[-30px] bottom-[-60px] opacity-10">
                        <i data-lucide="chef-hat" class="w-72 h-72"></i>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- =========================================
         FOOTER
    ========================================== -->
    <!-- pb-24 on mobile ensures content isn't hidden behind the fixed mobile navbar -->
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

        // Category buttons toggle
        const categories = document.querySelectorAll('.category');
        categories.forEach(category => {
            category.addEventListener('click', function() {
                categories.forEach(item => item.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Search logic
        const searchInput = document.getElementById('foodSearch');
        const searchBtn = document.getElementById('searchBtn');

        function searchFood() {
            const value = searchInput.value.trim();
            if (!value) {
                searchInput.focus();
                searchInput.parentElement.classList.add('ring-2', 'ring-primary');
                setTimeout(() => {
                    searchInput.parentElement.classList.remove('ring-2', 'ring-primary');
                }, 1000);
                return;
            }
            alert(`Searching for: ${value}`);
        }

        searchBtn.addEventListener('click', searchFood);
        searchInput.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                searchFood();
            }
        });

        // Extracted Add to Cart logic so it works on the inline onclick handlers
        function animateAddBtn(element) {
            element.innerHTML = `<i data-lucide="check" class="w-4 h-4"></i>`;
            element.classList.remove('bg-orange-50', 'text-primary');
            element.classList.add('bg-green-500', 'text-white');
            lucide.createIcons();

            setTimeout(() => {
                element.innerHTML = `<i data-lucide="plus" class="w-4 h-4"></i>`;
                element.classList.remove('bg-green-500', 'text-white');
                element.classList.add('bg-orange-50', 'text-primary');
                lucide.createIcons();
            }, 1500);
        }

        // Extracted Favorite toggle logic
        function toggleHeart(element) {
            const icon = element.querySelector('svg');
            element.classList.toggle('text-primary');
            if (icon) {
                icon.classList.toggle('fill-current');
            }
        }

        // Apply standard event listeners to any buttons not using inline onclicks
        const addButtons = document.querySelectorAll('.food-card .add-btn:not([onclick])');
        addButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                animateAddBtn(this);
            });
        });

        const favoriteButtons = document.querySelectorAll('.food-card button:not(.add-btn):not([onclick])');
        favoriteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                toggleHeart(this);
            });
        });
    </script>
    <script>
        // Drag-to-Scroll logic for Testimonials
        const slider = document.getElementById('reviewsSlider');
        let isDown = false;
        let startX;
        let scrollLeft;

        if (slider) {
            slider.addEventListener('mousedown', (e) => {
                isDown = true;
                // Briefly remove CSS snapping so dragging feels smooth
                slider.classList.remove('snap-x'); 
                startX = e.pageX - slider.offsetLeft;
                scrollLeft = slider.scrollLeft;
            });

            slider.addEventListener('mouseleave', () => {
                isDown = false;
                slider.classList.add('snap-x');
            });

            slider.addEventListener('mouseup', () => {
                isDown = false;
                slider.classList.add('snap-x');
            });

            slider.addEventListener('mousemove', (e) => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - slider.offsetLeft;
                const walk = (x - startX) * 1.5; // Scroll speed multiplier
                slider.scrollLeft = scrollLeft - walk;
            });
        }
    </script>
</body>

</html>
