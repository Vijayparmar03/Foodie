<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodie - Contact Support</title>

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

        .delay-1 { animation-delay: .1s; }
        .delay-2 { animation-delay: .2s; }
        .delay-3 { animation-delay: .3s; }

        /* Form Inputs */
        .input-field {
            transition: all 0.3s ease;
        }
        .input-field:focus {
            background-color: #ffffff;
            border-color: #ff5a36;
            box-shadow: 0 0 0 4px rgba(255, 90, 54, 0.1);
        }

        /* Hide scrollbar */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* FAQ Details/Summary Styling */
        details > summary {
            list-style: none;
        }
        details > summary::-webkit-details-marker {
            display: none;
        }
    </style>
</head>

<body class="text-dark bg-gray-50  lg:pb-0">

    <!-- =========================================
         TOP HEADER
    ========================================== -->
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-5 lg:px-8">
            <div class="h-16 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="javascript:history.back()" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center hover:bg-gray-100 transition shrink-0">
                        <i data-lucide="arrow-left" class="w-5 h-5 text-dark"></i>
                    </a>
                    <h1 class="text-lg sm:text-xl font-extrabold tracking-tight">Help & Support</h1>
                </div>
            </div>
        </div>
    </header>

    <!-- =========================================
         MAIN CONTENT
    ========================================== -->
    <main class="max-w-7xl mx-auto px-4 sm:px-5 lg:px-8 pt-6 lg:pt-10 overflow-x-hidden">

        <!-- Header Text -->
        <div class="fade-up text-center max-w-xl mx-auto mb-8 sm:mb-12">
            <div class="w-16 h-16 rounded-full bg-orange-100 text-primary flex items-center justify-center mx-auto mb-4">
                <i data-lucide="headset" class="w-8 h-8"></i>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold mb-3">How can we help you?</h2>
            <p class="text-sm sm:text-base text-gray-500">Have an issue with your order or want to give feedback? We are here to assist you 24/7.</p>
        </div>

        <!-- Quick Contacts Cards -->
        <section class="fade-up delay-1 grid grid-cols-1 sm:grid-cols-3 gap-4 mb-10 lg:mb-16">
            <!-- Chat -->
            <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-card flex items-center gap-4 cursor-pointer hover:border-primary group transition">
                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-primary flex items-center justify-center shrink-0 group-hover:scale-110 transition">
                    <i data-lucide="message-circle" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm">Live Chat</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Typical reply: 2 mins</p>
                </div>
            </div>

            <!-- Call -->
            <a href="tel:+919876543210" class="bg-white p-5 rounded-3xl border border-gray-100 shadow-card flex items-center gap-4 cursor-pointer hover:border-blue-500 group transition">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center shrink-0 group-hover:scale-110 transition">
                    <i data-lucide="phone" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm">Call Us</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Toll-free, 24/7 support</p>
                </div>
            </a>

            <!-- Email -->
            <a href="mailto:support@foodieapp.com" class="bg-white p-5 rounded-3xl border border-gray-100 shadow-card flex items-center gap-4 cursor-pointer hover:border-green-500 group transition">
                <div class="w-12 h-12 rounded-2xl bg-green-50 text-green-600 flex items-center justify-center shrink-0 group-hover:scale-110 transition">
                    <i data-lucide="mail" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm">Email Us</h3>
                    <p class="text-xs text-gray-400 mt-0.5">support@foodieapp.com</p>
                </div>
            </a>
        </section>

        <!-- Form & Location Split -->
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-start">
            
            <!-- Contact Form -->
            <section class="fade-up delay-2 bg-white p-6 sm:p-8 rounded-[2rem] border border-gray-100 shadow-card">
                <h2 class="text-xl font-bold mb-6">Send us a message</h2>
                
                <form id="contactForm" class="space-y-4 sm:space-y-5">
                    <!-- Name -->
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1.5 ml-1">Full Name</label>
                        <input type="text" placeholder="John Doe" class="input-field w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none" required>
                    </div>

                    <!-- Email & Phone Row -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1.5 ml-1">Email Address</label>
                            <input type="email" placeholder="john@example.com" class="input-field w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1.5 ml-1">Phone Number</label>
                            <input type="tel" placeholder="+91 98765 43210" class="input-field w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none">
                        </div>
                    </div>

                    <!-- Subject / Category -->
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1.5 ml-1">What is this regarding?</label>
                        <div class="relative">
                            <select class="input-field w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none appearance-none cursor-pointer">
                                <option value="" disabled selected>Select an option</option>
                                <option value="order">Issue with an Order</option>
                                <option value="refund">Refund Status</option>
                                <option value="feedback">App Feedback</option>
                                <option value="partner">Partner with Us</option>
                                <option value="other">Other</option>
                            </select>
                            <i data-lucide="chevron-down" class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                        </div>
                    </div>

                    <!-- Message -->
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1.5 ml-1">Your Message</label>
                        <textarea rows="4" placeholder="Please describe your issue in detail..." class="input-field w-full bg-gray-50 border border-gray-200 rounded-xl p-4 text-sm outline-none resize-none" required></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="submitBtn" class="w-full bg-dark text-white font-bold text-sm py-4 rounded-xl hover:bg-primary transition shadow-lg shadow-dark/20 flex items-center justify-center gap-2 mt-2">
                        <span>Send Message</span>
                        <i data-lucide="send" class="w-4 h-4"></i>
                    </button>
                </form>
            </section>

            <!-- Office & FAQs -->
            <div class="space-y-10">
                
                <!-- Location details -->
                <section class="fade-up delay-3">
                    <h2 class="text-lg font-bold mb-4">Our Headquarters</h2>
                    <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-card">
                        <!-- Map Placeholder -->
                        <div class="w-full h-40 bg-gray-200 relative">
                            <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?auto=format&fit=crop&w=800&q=80" alt="Map" class="w-full h-full object-cover opacity-80 mix-blend-multiply">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white shadow-lg shadow-primary/40 animate-bounce">
                                    <i data-lucide="map-pin" class="w-6 h-6"></i>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="font-bold text-base mb-1">Foodie Technologies Ltd.</h3>
                            <p class="text-sm text-gray-500 leading-relaxed mb-4">123 Tech Park, Phase 2, SG Highway<br>Ahmedabad, Gujarat 380015, India</p>
                            
                            <div class="flex items-center gap-3 text-sm font-semibold text-gray-700 bg-gray-50 p-3 rounded-xl border border-gray-100">
                                <i data-lucide="clock" class="w-5 h-5 text-primary"></i>
                                Office Hours: Mon-Fri, 9:00 AM - 6:00 PM
                            </div>
                        </div>
                    </div>
                </section>

                <!-- FAQs -->
                <section class="fade-up delay-3">
                    <h2 class="text-lg font-bold mb-4">Frequently Asked Questions</h2>
                    <div class="space-y-3">
                        
                        <!-- FAQ 1 -->
                        <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden [&_summary::-webkit-details-marker]:hidden">
                            <summary class="flex items-center justify-between cursor-pointer p-4 font-bold text-sm text-dark outline-none">
                                How can I track my order?
                                <i data-lucide="chevron-down" class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform"></i>
                            </summary>
                            <div class="px-4 pb-4 text-xs sm:text-sm text-gray-500 leading-relaxed pt-1 border-t border-gray-50">
                                You can track your order in real-time by going to the "Orders" tab in the bottom navigation menu and selecting your current active order.
                            </div>
                        </details>

                        <!-- FAQ 2 -->
                        <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden [&_summary::-webkit-details-marker]:hidden">
                            <summary class="flex items-center justify-between cursor-pointer p-4 font-bold text-sm text-dark outline-none">
                                How long do refunds take?
                                <i data-lucide="chevron-down" class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform"></i>
                            </summary>
                            <div class="px-4 pb-4 text-xs sm:text-sm text-gray-500 leading-relaxed pt-1 border-t border-gray-50">
                                Once approved, refunds are processed immediately on our end. However, it may take 3-5 business days for the amount to reflect in your original payment method depending on your bank.
                            </div>
                        </details>

                        <!-- FAQ 3 -->
                        <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden [&_summary::-webkit-details-marker]:hidden">
                            <summary class="flex items-center justify-between cursor-pointer p-4 font-bold text-sm text-dark outline-none">
                                Can I cancel my order?
                                <i data-lucide="chevron-down" class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform"></i>
                            </summary>
                            <div class="px-4 pb-4 text-xs sm:text-sm text-gray-500 leading-relaxed pt-1 border-t border-gray-50">
                                Orders can only be cancelled within the first 60 seconds of placing them, or before the restaurant begins preparing your food. Check your order status for the cancellation option.
                            </div>
                        </details>

                    </div>
                </section>

            </div>
        </div>
    </main>

    <!-- =========================================
         FOOTER (Desktop only)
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

        // Contact Form Submission Animation
        const contactForm = document.getElementById('contactForm');
        const submitBtn = document.getElementById('submitBtn');

        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Loading state
            submitBtn.innerHTML = `<i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i>`;
            submitBtn.disabled = true;
            lucide.createIcons();

            // Simulate network request
            setTimeout(() => {
                submitBtn.classList.remove('bg-dark', 'hover:bg-primary');
                submitBtn.classList.add('bg-green-500');
                submitBtn.innerHTML = `
                    <span>Message Sent</span>
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                `;
                lucide.createIcons();
                
                contactForm.reset();

                // Reset button after 3 seconds
                setTimeout(() => {
                    submitBtn.classList.remove('bg-green-500');
                    submitBtn.classList.add('bg-dark', 'hover:bg-primary');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = `
                        <span>Send Message</span>
                        <i data-lucide="send" class="w-4 h-4"></i>
                    `;
                    lucide.createIcons();
                }, 3000);
            }, 1500);
        });
    </script>
</body>
</html>