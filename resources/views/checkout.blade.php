<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodie - My Cart</title>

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
                        card: '0 4px 20px rgba(0,0,0,.03)',
                        up: '0 -4px 20px rgba(0,0,0,.05)'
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

        /* Remove animation */
        .fade-out {
            animation: fadeOut 0.3s ease forwards;
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: translateX(20px);
            }
        }

        /* Hide scrollbar for horizontal scrolling containers */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .addon-card img {
            transition: transform .5s ease;
        }

        .addon-card:hover img {
            transform: scale(1.08);
        }

        /* Tip Active state */
        .tip-btn.active {
            background-color: #ff5a36;
            color: white;
            border-color: #ff5a36;
        }
    </style>
</head>

<body class="text-dark bg-gray-50 pb-40 lg:pb-0">

    <!-- =========================================
         TOP HEADER
    ========================================== -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm">

        <!-- NativePHP Mobile Safe Area -->
        <div class="pt-[env(safe-area-inset-top)]">

            <div class="w-full max-w-7xl mx-auto px-4 sm:px-5 lg:px-8">

                <div class="h-16 flex items-center justify-between">

                    <!-- Back + Title -->
                    <div class="flex items-center gap-3 min-w-0">

                        <a href="javascript:history.back()" aria-label="Go back"
                            class="w-10 h-10 shrink-0 rounded-full bg-gray-50
                               flex items-center justify-center
                               hover:bg-gray-100
                               active:scale-95 transition">
                            <i data-lucide="arrow-left" class="w-5 h-5 text-dark"></i>
                        </a>

                        <h1 class="text-lg sm:text-xl font-extrabold tracking-tight truncate">
                            My Cart
                        </h1>

                    </div>

                    <!-- Clear -->
                    <button type="button"
                        class="shrink-0 text-xs sm:text-sm font-bold
                           text-gray-400 hover:text-red-500
                           active:scale-95 transition">
                        Clear
                    </button>

                </div>

            </div>

        </div>

    </header>

    <!-- =========================================
         CART CONTENT
    ========================================== -->
    <main class="max-w-7xl mx-auto px-4 sm:px-5 lg:px-8 pt-6 overflow-x-hidden">
        <!-- Added grid-cols-1 to ensure it doesn't break on mobile -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-12">

            <!-- LEFT COLUMN: Cart Items & Add-ons -->
            <div class="lg:col-span-7 xl:col-span-8 w-full min-w-0">

                <!-- Delivery Info -->
                <section
                    class="fade-up bg-white p-4 sm:p-5 rounded-3xl border border-gray-100 shadow-card mb-6 flex items-center justify-between gap-3 sm:gap-4">
                    <!-- min-w-0 ensures the flex child can shrink and truncate properly -->
                    <div class="flex items-center gap-3 sm:gap-4 min-w-0 flex-1">
                        <div
                            class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-orange-50 text-primary flex items-center justify-center shrink-0">
                            <i data-lucide="map-pin" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-sm truncate">Delivery to <span class="text-primary">Home</span>
                            </h3>
                            <p class="text-xs text-gray-500 mt-0.5 truncate w-full">123 Tech Park, Phase 2, Ahmedabad
                            </p>
                        </div>
                    </div>
                    <button
                        class="text-primary text-xs font-bold px-3 py-1.5 bg-orange-50 rounded-lg hover:bg-primary hover:text-white transition shrink-0">
                        Change
                    </button>
                </section>

                <!-- Cart Items List -->
                <section class="fade-up delay-1 space-y-4">
                    <h2 class="text-lg font-bold">Your Order</h2>

                    <!-- Item 1 -->
                    <div
                        class="cart-item bg-white p-3 sm:p-4 rounded-3xl border border-gray-100 shadow-card flex items-center gap-3 sm:gap-4 relative">
                        <!-- Reduced image size on mobile (w-16 h-16) for better spacing -->
                        <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=200&q=80"
                            alt="Burger" class="w-16 h-16 sm:w-24 sm:h-24 rounded-2xl object-cover shrink-0">

                        <!-- min-w-0 to prevent flex blowout -->
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-sm sm:text-base truncate">Classic Double Burger</h3>
                            <p class="text-[10px] sm:text-xs text-gray-400 mt-0.5 sm:mt-1 truncate">Fast Food</p>
                            <p class="font-extrabold text-sm sm:text-base mt-1 sm:mt-2">₹199</p>
                        </div>

                        <div class="flex flex-col items-end gap-2 sm:gap-3 shrink-0">
                            <button class="remove-item-btn text-gray-300 hover:text-red-500 transition">
                                <i data-lucide="trash-2" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                            </button>
                            <!-- Quantity Controls -->
                            <div class="flex items-center bg-gray-50 rounded-full p-1 border border-gray-200">
                                <button
                                    class="qty-btn minus w-6 h-6 sm:w-8 sm:h-8 flex items-center justify-center text-gray-500 hover:text-dark transition">
                                    <i data-lucide="minus" class="w-3 h-3 sm:w-4 sm:h-4"></i>
                                </button>
                                <span class="qty-val w-6 sm:w-8 text-center text-xs sm:text-sm font-bold">2</span>
                                <button
                                    class="qty-btn plus w-6 h-6 sm:w-8 sm:h-8 flex items-center justify-center bg-white shadow-sm rounded-full text-primary hover:bg-primary hover:text-white transition">
                                    <i data-lucide="plus" class="w-3 h-3 sm:w-4 sm:h-4"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div
                        class="cart-item bg-white p-3 sm:p-4 rounded-3xl border border-gray-100 shadow-card flex items-center gap-3 sm:gap-4 relative">
                        <!-- Reduced image size on mobile -->
                        <img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=200&q=80"
                            alt="Pizza" class="w-16 h-16 sm:w-24 sm:h-24 rounded-2xl object-cover shrink-0">

                        <!-- min-w-0 to prevent flex blowout -->
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-sm sm:text-base truncate">Cheese Margherita</h3>
                            <p class="text-[10px] sm:text-xs text-gray-400 mt-0.5 sm:mt-1 truncate">Italian</p>
                            <p class="font-extrabold text-sm sm:text-base mt-1 sm:mt-2">₹299</p>
                        </div>

                        <div class="flex flex-col items-end gap-2 sm:gap-3 shrink-0">
                            <button class="remove-item-btn text-gray-300 hover:text-red-500 transition">
                                <i data-lucide="trash-2" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                            </button>
                            <!-- Quantity Controls -->
                            <div class="flex items-center bg-gray-50 rounded-full p-1 border border-gray-200">
                                <button
                                    class="qty-btn minus w-6 h-6 sm:w-8 sm:h-8 flex items-center justify-center text-gray-500 hover:text-dark transition">
                                    <i data-lucide="minus" class="w-3 h-3 sm:w-4 sm:h-4"></i>
                                </button>
                                <span class="qty-val w-6 sm:w-8 text-center text-xs sm:text-sm font-bold">1</span>
                                <button
                                    class="qty-btn plus w-6 h-6 sm:w-8 sm:h-8 flex items-center justify-center bg-white shadow-sm rounded-full text-primary hover:bg-primary hover:text-white transition">
                                    <i data-lucide="plus" class="w-3 h-3 sm:w-4 sm:h-4"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                </section>

                <!-- Frequently Bought Together -->
                <section class="fade-up delay-2 mt-8 lg:mt-10">
                    <h2 class="text-lg font-bold mb-4">Complete your meal</h2>
                    <div class="flex gap-3 sm:gap-4 overflow-x-auto pb-4 scrollbar-hide">
                        <!-- Addon 1 -->
                        <div
                            class="addon-card flex-shrink-0 w-32 sm:w-36 bg-white rounded-2xl p-2.5 sm:p-3 border border-gray-100 shadow-sm cursor-pointer group">
                            <div class="w-full h-20 sm:h-24 rounded-xl overflow-hidden mb-2 sm:mb-3 relative">
                                <img src="https://images.unsplash.com/photo-1541592106381-b31e9677c0e5?auto=format&fit=crop&w=200&q=80"
                                    alt="Fries" class="w-full h-full object-cover">
                                <button
                                    class="absolute bottom-2 right-2 w-6 h-6 sm:w-7 sm:h-7 bg-white rounded-full flex items-center justify-center text-primary shadow-md hover:bg-primary hover:text-white transition">
                                    <i data-lucide="plus" class="w-3 h-3 sm:w-4 sm:h-4"></i>
                                </button>
                            </div>
                            <h4 class="font-bold text-xs truncate">Salted Fries</h4>
                            <p class="font-extrabold text-sm mt-0.5 sm:mt-1">₹110</p>
                        </div>

                        <!-- Addon 2 -->
                        <div
                            class="addon-card flex-shrink-0 w-32 sm:w-36 bg-white rounded-2xl p-2.5 sm:p-3 border border-gray-100 shadow-sm cursor-pointer group">
                            <div class="w-full h-20 sm:h-24 rounded-xl overflow-hidden mb-2 sm:mb-3 relative">
                                <img src="https://images.unsplash.com/photo-1622483767028-3f66f32aef97?auto=format&fit=crop&w=200&q=80"
                                    alt="Coke" class="w-full h-full object-cover">
                                <button
                                    class="absolute bottom-2 right-2 w-6 h-6 sm:w-7 sm:h-7 bg-white rounded-full flex items-center justify-center text-primary shadow-md hover:bg-primary hover:text-white transition">
                                    <i data-lucide="plus" class="w-3 h-3 sm:w-4 sm:h-4"></i>
                                </button>
                            </div>
                            <h4 class="font-bold text-xs truncate">Cola Drink</h4>
                            <p class="font-extrabold text-sm mt-0.5 sm:mt-1">₹60</p>
                        </div>

                        <!-- Addon 3 -->
                        <div
                            class="addon-card flex-shrink-0 w-32 sm:w-36 bg-white rounded-2xl p-2.5 sm:p-3 border border-gray-100 shadow-sm cursor-pointer group">
                            <div class="w-full h-20 sm:h-24 rounded-xl overflow-hidden mb-2 sm:mb-3 relative">
                                <img src="https://images.unsplash.com/photo-1579954115545-a95591f28bfc?auto=format&fit=crop&w=200&q=80"
                                    alt="Shake" class="w-full h-full object-cover">
                                <button
                                    class="absolute bottom-2 right-2 w-6 h-6 sm:w-7 sm:h-7 bg-white rounded-full flex items-center justify-center text-primary shadow-md hover:bg-primary hover:text-white transition">
                                    <i data-lucide="plus" class="w-3 h-3 sm:w-4 sm:h-4"></i>
                                </button>
                            </div>
                            <h4 class="font-bold text-xs truncate">Strawberry Shake</h4>
                            <p class="font-extrabold text-sm mt-0.5 sm:mt-1">₹140</p>
                        </div>
                    </div>
                </section>

                <!-- Cooking Instructions -->
                <section class="fade-up delay-3 mt-4 sm:mt-6 mb-8 lg:mb-0">
                    <h2 class="text-lg font-bold mb-3">Cooking Instructions</h2>
                    <textarea rows="2"
                        class="w-full bg-white border border-gray-200 rounded-2xl p-3 sm:p-4 text-xs sm:text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary transition resize-none placeholder-gray-400"
                        placeholder="E.g. Make it extra spicy, no mayo..."></textarea>
                </section>

            </div>

            <!-- RIGHT COLUMN: Billing & Checkout -->
            <div class="lg:col-span-5 xl:col-span-4 w-full min-w-0">

                <!-- Offers & Promos -->
                <section class="fade-up delay-2 mb-6">
                    <div
                        class="bg-white p-1.5 rounded-2xl border border-gray-200 shadow-sm flex items-center focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition">
                        <div class="pl-2 sm:pl-3 text-primary shrink-0">
                            <i data-lucide="ticket" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                        </div>
                        <input type="text" id="promoInput" placeholder="Apply Promo Code"
                            class="flex-1 bg-transparent px-2 sm:px-3 py-2 text-xs sm:text-sm outline-none font-medium uppercase placeholder:normal-case min-w-0">
                        <button id="applyPromoBtn"
                            class="bg-dark text-white px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl text-xs sm:text-sm font-bold hover:bg-primary transition shrink-0">Apply</button>
                    </div>
                </section>

                <!-- Tip Partner -->
                <section
                    class="fade-up delay-3 bg-white p-4 sm:p-5 rounded-3xl border border-gray-100 shadow-card mb-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-10 h-10 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center shrink-0">
                            <i data-lucide="bike" class="w-5 h-5"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-sm truncate">Tip your delivery partner</h3>
                            <p class="text-[10px] text-gray-400 truncate">100% of the tip goes to the rider.</p>
                        </div>
                    </div>
                    <!-- Added flex-wrap just in case screens are extremely narrow -->
                    <div class="flex flex-wrap sm:flex-nowrap gap-2">
                        <button
                            class="tip-btn flex-1 min-w-[3.5rem] py-2 rounded-xl border border-gray-200 text-xs sm:text-sm font-bold text-gray-500 hover:border-primary transition">₹20</button>
                        <button
                            class="tip-btn active flex-1 min-w-[3.5rem] py-2 rounded-xl border border-gray-200 text-xs sm:text-sm font-bold text-gray-500 hover:border-primary transition">₹30</button>
                        <button
                            class="tip-btn flex-1 min-w-[3.5rem] py-2 rounded-xl border border-gray-200 text-xs sm:text-sm font-bold text-gray-500 hover:border-primary transition">₹50</button>
                        <button
                            class="tip-btn flex-1 min-w-[3.5rem] py-2 rounded-xl border border-gray-200 text-xs sm:text-sm font-bold text-gray-500 hover:border-primary transition">Other</button>
                    </div>
                </section>

                <!-- Bill Details -->
                <section class="fade-up delay-4 bg-white p-4 sm:p-6 rounded-3xl border border-gray-100 shadow-card">
                    <h2
                        class="text-base sm:text-lg font-bold mb-4 border-b border-dashed border-gray-200 pb-3 sm:pb-4">
                        Bill Details</h2>

                    <div class="space-y-2.5 sm:space-y-3 text-xs sm:text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Item Total</span>
                            <span class="font-bold text-dark">₹697.00</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Delivery Fee</span>
                            <span class="font-bold text-green-600">Free</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Delivery Partner Tip</span>
                            <span class="font-bold text-dark">₹30.00</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Taxes & Charges</span>
                            <span class="font-bold text-dark">₹45.00</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-dashed border-gray-200 flex justify-between items-center">
                        <span class="font-bold text-sm sm:text-base">To Pay</span>
                        <span class="font-extrabold text-lg sm:text-xl text-primary">₹772.00</span>
                    </div>

                    <div
                        class="mt-5 sm:mt-6 bg-orange-50 text-primary p-3 rounded-xl flex items-start gap-2 text-[10px] sm:text-xs leading-relaxed">
                        <i data-lucide="info" class="w-3 h-3 sm:w-4 sm:h-4 shrink-0 mt-0.5"></i>
                        <p>Review your order and address details to avoid cancellations. Orders cannot be cancelled once
                            packed.</p>
                    </div>
                </section>

            </div>
        </div>
    </main>

    <!-- =========================================
         STICKY CHECKOUT BAR (Mobile & Desktop)
    ========================================== -->
    <div
        class="fixed bottom-16 lg:bottom-0 left-0 w-full bg-white border-t border-gray-100 shadow-up z-40 p-3 sm:p-4 lg:py-5">
        <div class="max-w-7xl mx-auto px-2 lg:px-4 flex items-center justify-between gap-3">
            <div class="flex flex-col shrink-0">
                <span class="text-[10px] sm:text-xs text-gray-500 font-bold uppercase tracking-wider">Total</span>
                <span class="text-lg sm:text-2xl font-extrabold text-dark leading-none">₹772.00</span>
            </div>

            <button onclick="window.location.href='#'"
                class="bg-primary text-white px-5 sm:px-10 py-3 sm:py-4 rounded-xl sm:rounded-2xl font-bold text-sm sm:text-base flex items-center justify-center gap-1 sm:gap-2 hover:scale-[1.02] transition shadow-lg shadow-primary/30 min-w-0">
                <!-- Text shortens on very small screens to avoid overflow -->
                <span class="truncate"><span class="hidden sm:inline">Proceed to </span>Checkout</span>
                <i data-lucide="chevron-right" class="w-4 h-4 sm:w-5 sm:h-5 shrink-0"></i>
            </button>
        </div>
    </div>

    <!-- =========================================
         FOOTER (Desktop only)
    ========================================== -->
    <footer class="hidden lg:block bg-dark text-white pt-16 pb-24 lg:pb-24 mt-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 border-b border-white/10 pb-12 mb-8">
                <div>
                    <a href="#" class="flex items-center gap-2 mb-6">
                        <div class="w-10 h-10 rounded-2xl bg-primary text-white flex items-center justify-center">
                            <i data-lucide="utensils" class="w-5 h-5"></i>
                        </div>
                        <span class="text-xl font-extrabold tracking-tight">Food<span
                                class="text-primary">ie</span></span>
                    </a>
                    <p class="text-gray-400 text-sm">Delivering happiness to your door.</p>
                </div>
            </div>
            <div class="text-sm text-gray-500 text-center">
                <p>&copy; 2026 Foodie App. All rights reserved.</p>
            </div>
        </div>
    </footer>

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

        // Tip Selection Logic
        const tipBtns = document.querySelectorAll('.tip-btn');
        tipBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                tipBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Addon Plus Button Animation
        const addonBtns = document.querySelectorAll('.addon-card button');
        addonBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                this.innerHTML = `<i data-lucide="check" class="w-4 h-4 sm:w-4 sm:h-4"></i>`;
                this.classList.remove('text-primary');
                this.classList.add('bg-green-500', 'text-white');
                lucide.createIcons();

                setTimeout(() => {
                    this.innerHTML = `<i data-lucide="plus" class="w-3 h-3 sm:w-4 sm:h-4"></i>`;
                    this.classList.remove('bg-green-500', 'text-white');
                    this.classList.add('text-primary');
                    lucide.createIcons();
                }, 1000);
            });
        });

        // Basic Promo Apply Interaction
        const applyBtn = document.getElementById('applyPromoBtn');
        const promoInput = document.getElementById('promoInput');
        applyBtn.addEventListener('click', function() {
            if (promoInput.value.trim() !== "") {
                this.textContent = "Applied!";
                this.classList.remove('bg-dark');
                this.classList.add('bg-green-500');
                promoInput.disabled = true;

                setTimeout(() => {
                    this.textContent = "Remove";
                    this.classList.remove('bg-green-500');
                    this.classList.add('bg-red-500');
                }, 2000);
            }
        });

        // Quantity & Remove Item Logic
        const cartItems = document.querySelectorAll('.cart-item');
        cartItems.forEach(item => {
            const minus = item.querySelector('.minus');
            const plus = item.querySelector('.plus');
            const val = item.querySelector('.qty-val');
            const removeBtn = item.querySelector('.remove-item-btn');

            let qty = parseInt(val.textContent);

            plus.addEventListener('click', () => {
                qty++;
                val.textContent = qty;
            });

            minus.addEventListener('click', () => {
                if (qty > 1) {
                    qty--;
                    val.textContent = qty;
                } else if (qty === 1) {
                    removeItem(item);
                }
            });

            removeBtn.addEventListener('click', () => {
                removeItem(item);
            });
        });

        function removeItem(element) {
            element.classList.add('fade-out');
            setTimeout(() => {
                element.remove();
            }, 300);
        }
    </script>
</body>

</html>
