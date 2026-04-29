<!-- FOOTER -->
<footer class="bg-gray-900 text-gray-300 mt-16">
    <div class="max-w-7xl mx-auto px-6 py-12">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-10">

            <!-- Brand -->
            <div>
                <h2 class="text-2xl font-bold text-white mb-4">
                    <img class="mt-2 w-35 h-17 filter invert" src="{{ asset('images/logo/logo.png') }}">
                </h2>
                <p class="text-sm text-gray-400">
                    Premium quality shirts for every occasion. Style that speaks confidence.
                </p>

                <!-- Social Icons -->
                <div class="flex space-x-4 mt-6">
                    <a href="#" class="hover:text-white transition">🌐</a>
                    <a href="#" class="hover:text-white transition">📘</a>
                    <a href="#" class="hover:text-white transition">📸</a>
                    <a href="#" class="hover:text-white transition">🐦</a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-white font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white transition">Home</a></li>
                    <li><a href="#" class="hover:text-white transition">Shop</a></li>
                    <li><a href="#" class="hover:text-white transition">Categories</a></li>
                    <li><a href="#" class="hover:text-white transition">About Us</a></li>
                    <li><a href="#" class="hover:text-white transition">Contact</a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div>
                <h3 class="text-white font-semibold mb-4">Categories</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white transition">Casual Shirts</a></li>
                    <li><a href="#" class="hover:text-white transition">Formal Shirts</a></li>
                    <li><a href="#" class="hover:text-white transition">Printed Shirts</a></li>
                    <li><a href="#" class="hover:text-white transition">Oversized</a></li>
                    <li><a href="#" class="hover:text-white transition">New Arrivals</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div>
                <h3 class="text-white font-semibold mb-4">Subscribe</h3>
                <p class="text-sm text-gray-400 mb-4">
                    Get updates on new arrivals and special offers.
                </p>

                <form class="flex flex-col space-y-3">
                    <input type="email" placeholder="Enter your email"
                        class="px-4 py-2 rounded-md bg-gray-800 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <button class="bg-indigo-600 hover:bg-indigo-700 transition text-white px-4 py-2 rounded-md">
                        Subscribe
                    </button>
                </form>
            </div>

        </div>

        <!-- Bottom -->
        <div class="border-t border-gray-700 mt-12 pt-6 text-center text-sm text-gray-500">
            © {{ date('Y') }} ShirtStore. All rights reserved.
        </div>

    </div>
</footer>
