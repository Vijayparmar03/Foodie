<div id="bottomNavbar">


<nav 
    class="mobile-nav fixed bottom-0 left-0 right-0 z-50
           bg-white/95 backdrop-blur-lg
           border border-gray-100
           rounded-t-2xl
           max-w-3xl mx-auto">

    <div class="grid grid-cols-4 h-16">

        {{-- Home --}}
        <a href="{{ route('home') }}"
            class="flex flex-col items-center justify-center gap-1 transition
           {{ request()->routeIs('home') ? 'text-primary' : 'text-gray-400 hover:text-primary' }}">
            <i data-lucide="home" class="w-5 h-5 {{ request()->routeIs('home') ? 'fill-current' : '' }}"></i>
            <span class="text-[10px] font-semibold">Home</span>
        </a>

        {{-- Explore --}}
        <a href="{{ route('explore') }}"
            class="flex flex-col items-center justify-center gap-1 transition
           {{ request()->routeIs('explore') ? 'text-primary' : 'text-gray-400 hover:text-primary' }}">
            <i data-lucide="layout-grid" class="w-5 h-5 {{ request()->routeIs('explore') ? 'fill-current' : '' }}"></i>
            <span class="text-[10px] font-semibold">Explore</span>
        </a>

        {{-- Favorites --}}
        <a href="{{ route('favorites') }}"
            class="flex flex-col items-center justify-center gap-1 transition
           {{ request()->routeIs('favorites') ? 'text-primary' : 'text-gray-400 hover:text-primary' }}">
            <i data-lucide="heart" class="w-5 h-5 {{ request()->routeIs('favorites') ? 'fill-current' : '' }}"></i>
            <span class="text-[10px] font-semibold">Favorites</span>
        </a>

        {{-- Profile --}}
        <a href="{{ route('profile') }}"
            class="flex flex-col items-center justify-center gap-1 transition
           {{ request()->routeIs('profile') ? 'text-primary' : 'text-gray-400 hover:text-primary' }}">
            <i data-lucide="user" class="w-5 h-5 {{ request()->routeIs('profile') ? 'fill-current' : '' }}"></i>
            <span class="text-[10px] font-semibold">Profile</span>
        </a>

    </div>
</nav>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const navbar = document.getElementById('bottomNavbar');

        if (!navbar) {
            console.log('Bottom navbar not found');
            return;
        }

        let lastScrollY = window.scrollY;
        let ticking = false;

        const scrollThreshold = 10;

        function handleScroll() {

            const currentScrollY = window.scrollY;

            // At the top → always show
            if (currentScrollY <= 10) {

                navbar.classList.remove('translate-y-full');

                lastScrollY = currentScrollY;
                ticking = false;

                return;
            }

            const difference = Math.abs(currentScrollY - lastScrollY);

            // Ignore very small movements
            if (difference < scrollThreshold) {
                ticking = false;
                return;
            }

            // Scrolling DOWN → hide navbar
            if (currentScrollY > lastScrollY) {

                navbar.classList.add('translate-y-full');

            }

            // Scrolling UP → show navbar
            else {

                navbar.classList.remove('translate-y-full');

            }

            lastScrollY = currentScrollY;

            ticking = false;
        }


        window.addEventListener('scroll', function() {

            if (!ticking) {

                window.requestAnimationFrame(handleScroll);

                ticking = true;

            }

        }, {
            passive: true
        });

    });
</script>
