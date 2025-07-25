<footer class="text-gray-300 bg-black font-galano sm:ml-48">
    <div class="px-4 py-6 border-t border-gray-800">
        <div class="flex items-center justify-center text-center">
            <p class="text-sm text-gray-400">
                &copy; {{ date('Y') }}
                <a href="https://bestamericanhomes.com" target="_blank" class="font-semibold text-white hover:text-amber-500">
                    Best American Homes
                </a>
                — Powered by
                <span class="font-bold text-white transition-colors duration-200 cursor-default hover:text-blue-400">
                    REPBOND
                </span>.
                All rights reserved.
            </p>
        </div>
    </div>
</footer>

    <!--========== SCROLL UP ==========-->
    <a href="" class="scrollup" id="scroll-up">
        <i class='bx bxs-chevrons-up'></i>
    </a>
    <!--=============== CKE EDITOR ===============-->
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
    <!--=============== SCROLLREVEAL ===============-->
    <script src=""></script>
    <!--=============== MAIN JS ===============-->
    <script src="{{ asset('frontend/js/main.js') }}"></script>
    <!--=============== CHART JS ===============-->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
     <!--=============== App JS ===============-->
    <script src="{{ mix('js/app.js') }}"></script>
    <!--=============== Swiper Slider ===============-->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


</body>
</html>