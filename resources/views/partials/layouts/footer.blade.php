<footer class="bg-gray-900 text-gray-300 mt-12">

    <div class="max-w-7xl mx-auto px-4 lg:px-8 py-12">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

            <div>
                <h2 class="text-2xl font-bold text-white mb-3">
                    CanDeliver
                </h2>
                <p class="text-sm text-gray-400 leading-6">
                    Discover products, connect with trusted sellers
                    and find what you need on CanDeliver.
                </p>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="#">Products</a></li>
                    <li><a href="#">Categories</a></li>
                    <li><a href="#">Sellers</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4">Support</h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="#">Help Centre</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4">Follow Us</h3>
                <div class="flex gap-5 text-xl">
                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>

        </div>

        <div class="border-t border-gray-700 mt-10 pt-6 text-center text-sm">
            &copy; {{ date('Y') }} CanDeliver. All rights reserved.
        </div>

    </div>
</footer>
