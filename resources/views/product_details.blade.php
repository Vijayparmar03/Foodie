<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodie - Product Details</title>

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
                        soft: '0 -10px 40px rgba(0,0,0,.05)',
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

        /* Animations */
        .fade-up {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp 0.6s ease forwards;
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .delay-1 { animation-delay: .1s; }
        .delay-2 { animation-delay: .2s; }
        .delay-3 { animation-delay: .3s; }

        /* Custom Checkbox for Add-ons */
        .addon-checkbox:checked + div {
            border-color: #ff5a36;
            background-color: #fff5f3;
        }
        .addon-checkbox:checked + div .check-icon {
            background-color: #ff5a36;
            border-color: #ff5a36;
        }
        .addon-checkbox:checked + div .check-icon svg {
            opacity: 1;
        }

        /* Hide Scrollbar */
        ::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>

<body class="text-dark bg-white">

    <!-- =========================================
         HERO IMAGE & HEADER
    ========================================== -->
    <div class="relative h-[45vh] min-h-[300px] w-full">
        <!-- Background Image -->
        <img 
            src="https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=1000&q=80" 
            class="w-full h-full object-cover" 
            alt="Crispy Samosa"
        >
        
        <!-- Gradient Overlay for Header visibility -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-transparent to-transparent"></div>

        <!-- Sticky Header -->
        <header class="absolute top-0 left-0 right-0 z-40 px-5 py-6 flex items-center justify-between max-w-3xl mx-auto">
            <a href="javascript:history.back()" class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white hover:bg-white hover:text-dark transition">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <button id="favBtn" class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white hover:bg-white hover:text-primary transition">
                <i data-lucide="heart" class="w-5 h-5"></i>
            </button>
        </header>
    </div>

    <!-- =========================================
         PRODUCT DETAILS CONTAINER
    ========================================== -->
    <main class="relative -mt-10 bg-white rounded-t-[2.5rem] px-5 pt-8 pb-32 z-10 min-h-[60vh] max-w-3xl mx-auto shadow-[0_-10px_40px_rgba(0,0,0,0.1)]">
        
        <!-- Title & Price -->
        <div class="fade-up flex items-start justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-orange-50 text-primary text-[10px] font-extrabold uppercase tracking-wider mb-3">
                    <i data-lucide="flame" class="w-3 h-3"></i> Bestseller
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight">Crispy Samosa</h1>
                <p class="text-sm text-gray-400 mt-1">Indian • Snacks • Vegetarian</p>
            </div>
            <div class="text-right shrink-0">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-primary">₹99</h2>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="fade-up delay-1 flex items-center gap-5 mt-6 pb-6 border-b border-gray-100">
            <div class="flex items-center gap-2">
                <i data-lucide="star" class="w-5 h-5 fill-yellow-400 text-yellow-400"></i>
                <span class="font-bold">4.9</span>
                <span class="text-xs text-gray-400 font-medium">(1.2k Reviews)</span>
            </div>
            <div class="w-px h-4 bg-gray-200"></div>
            <div class="flex items-center gap-2">
                <i data-lucide="clock" class="w-4 h-4 text-primary"></i>
                <span class="font-bold text-sm">15 min</span>
            </div>
            <div class="w-px h-4 bg-gray-200"></div>
            <div class="flex items-center gap-2">
                <i data-lucide="flame" class="w-4 h-4 text-orange-400"></i>
                <span class="font-bold text-sm text-gray-500">320 kcal</span>
            </div>
        </div>

        <!-- Description -->
        <div class="fade-up delay-2 mt-6">
            <h3 class="text-base font-bold mb-2">Description</h3>
            <p class="text-sm text-gray-500 leading-relaxed">
                Golden, flaky pastry filled with a spiced mixture of mashed potatoes, green peas, and aromatic Indian spices. Served piping hot with our signature mint and tamarind chutneys. Perfect for your evening tea!
            </p>
        </div>

        <!-- Add-ons Section -->
        <div class="fade-up delay-3 mt-8">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold">Add-ons</h3>
                <span class="text-xs text-gray-400 font-medium">Optional</span>
            </div>

            <div class="space-y-3">
                
                <!-- Add-on 1 -->
                <label class="block cursor-pointer">
                    <input type="checkbox" class="addon-checkbox hidden" value="15" onchange="calculateTotal()">
                    <div class="flex items-center justify-between p-4 rounded-2xl border border-gray-100 transition">
                        <div class="flex items-center gap-3">
                            <div class="check-icon w-5 h-5 rounded border-2 border-gray-200 flex items-center justify-center transition">
                                <i data-lucide="check" class="w-3 h-3 text-white opacity-0 transition"></i>
                            </div>
                            <span class="text-sm font-semibold">Extra Green Chutney</span>
                        </div>
                        <span class="text-sm font-bold text-gray-500">+₹15</span>
                    </div>
                </label>

                <!-- Add-on 2 -->
                <label class="block cursor-pointer">
                    <input type="checkbox" class="addon-checkbox hidden" value="15" onchange="calculateTotal()">
                    <div class="flex items-center justify-between p-4 rounded-2xl border border-gray-100 transition">
                        <div class="flex items-center gap-3">
                            <div class="check-icon w-5 h-5 rounded border-2 border-gray-200 flex items-center justify-center transition">
                                <i data-lucide="check" class="w-3 h-3 text-white opacity-0 transition"></i>
                            </div>
                            <span class="text-sm font-semibold">Sweet Tamarind Chutney</span>
                        </div>
                        <span class="text-sm font-bold text-gray-500">+₹15</span>
                    </div>
                </label>

                <!-- Add-on 3 -->
                <label class="block cursor-pointer">
                    <input type="checkbox" class="addon-checkbox hidden" value="40" onchange="calculateTotal()">
                    <div class="flex items-center justify-between p-4 rounded-2xl border border-gray-100 transition">
                        <div class="flex items-center gap-3">
                            <div class="check-icon w-5 h-5 rounded border-2 border-gray-200 flex items-center justify-center transition">
                                <i data-lucide="check" class="w-3 h-3 text-white opacity-0 transition"></i>
                            </div>
                            <span class="text-sm font-semibold">Masala Chai</span>
                        </div>
                        <span class="text-sm font-bold text-gray-500">+₹40</span>
                    </div>
                </label>

            </div>
        </div>

    </main>

    <!-- =========================================
         FIXED BOTTOM ACTION BAR
    ========================================== -->
    <div class="fixed bottom-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-md border-t border-gray-100 shadow-soft pb-safe">
        <div class="max-w-3xl mx-auto px-5 py-4 flex items-center gap-4">
            
            <!-- Quantity Selector -->
            <div class="flex items-center justify-between bg-gray-50 rounded-2xl px-2 h-14 w-32 shrink-0 border border-gray-100">
                <button id="decreaseBtn" class="w-10 h-10 rounded-xl flex items-center justify-center text-dark hover:bg-white shadow-sm transition" onclick="updateQuantity(-1)">
                    <i data-lucide="minus" class="w-4 h-4"></i>
                </button>
                <span id="quantityDisplay" class="font-bold text-base w-6 text-center">1</span>
                <button id="increaseBtn" class="w-10 h-10 rounded-xl flex items-center justify-center bg-primary text-white shadow-md shadow-orange-200 hover:scale-105 transition" onclick="updateQuantity(1)">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Add to Cart Button -->
            <button id="addToCartBtn" class="flex-1 h-14 bg-dark text-white rounded-2xl font-bold text-sm sm:text-base flex items-center justify-center gap-2 hover:bg-primary transition-all duration-300">
                <span>Add to Cart</span>
                <div class="w-1 h-1 bg-white/30 rounded-full mx-1"></div>
                <span id="totalPriceBtn">₹99</span>
            </button>

        </div>
    </div>

    <!-- =========================================
         JAVASCRIPT
    ========================================== -->
    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Product Variables
        const basePrice = 99;
        let quantity = 1;
        let totalAddons = 0;

        // DOM Elements
        const qtyDisplay = document.getElementById('quantityDisplay');
        const totalPriceBtn = document.getElementById('totalPriceBtn');
        const decreaseBtn = document.getElementById('decreaseBtn');
        const addonCheckboxes = document.querySelectorAll('.addon-checkbox');
        const favBtn = document.getElementById('favBtn');
        const addToCartBtn = document.getElementById('addToCartBtn');

        // Function to handle quantity change
        function updateQuantity(change) {
            let newQuantity = quantity + change;
            
            // Prevent going below 1
            if (newQuantity >= 1) {
                quantity = newQuantity;
                qtyDisplay.innerText = quantity;
                calculateTotal();
            }

            // Disable/Enable decrease button styling based on quantity
            if (quantity === 1) {
                decreaseBtn.classList.remove('bg-white', 'text-primary');
                decreaseBtn.classList.add('text-dark');
            } else {
                decreaseBtn.classList.add('bg-white', 'text-primary');
                decreaseBtn.classList.remove('text-dark');
            }
        }

        // Function to calculate total price
        function calculateTotal() {
            // Reset addons total
            totalAddons = 0;

            // Loop through checked addons
            addonCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    totalAddons += parseInt(checkbox.value);
                }
            });

            // Calculate final price: (Base Price + Addons) * Quantity
            const finalPrice = (basePrice + totalAddons) * quantity;
            
            // Update button text
            totalPriceBtn.innerText = `₹${finalPrice}`;
            
            // Re-render icons just in case
            lucide.createIcons();
        }

        // Favorite Toggle Animation
        favBtn.addEventListener('click', function() {
            const icon = this.querySelector('svg');
            
            this.classList.toggle('text-primary');
            this.classList.toggle('text-white');
            
            if(this.classList.contains('text-primary')) {
                icon.classList.add('fill-current');
            } else {
                icon.classList.remove('fill-current');
            }
        });

        // Add to Cart Animation
        addToCartBtn.addEventListener('click', function() {
            const originalHTML = this.innerHTML;
            
            this.innerHTML = `<i data-lucide="check-circle" class="w-5 h-5"></i> Added Successfully`;
            this.classList.replace('bg-dark', 'bg-green-500');
            lucide.createIcons();

            setTimeout(() => {
                this.innerHTML = originalHTML;
                this.classList.replace('bg-green-500', 'bg-dark');
            }, 2000);
        });

    </script>
</body>
</html>