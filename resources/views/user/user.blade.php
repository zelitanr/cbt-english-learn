<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - EnglishLearn</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/user.css') }}" rel="stylesheet">
</head>
<body>

    <x-user-navbar />

    <!-- Banner Carousel -->
    <section class="banner-section">
        <div class="banner-carousel" id="bannerCarousel">

            <div class="banner-slide active">
                <img src="{{ asset('images/banner-1-read-the-past.jpg') }}" alt="Read the Past, Write the Future">
            </div>

            <div class="banner-slide">
                <img src="{{ asset('images/banner-2-benefits-of-literacy.jpg') }}" alt="Reflect on the Benefits of Literacy">
            </div>

            <div class="banner-slide">
                <img src="{{ asset('images/banner-3-reading-writing.jpg') }}" alt="Reading and Writing Change Lives">
            </div>

            <button type="button" class="banner-arrow prev" id="bannerPrev" aria-label="Banner sebelumnya">
                <i class="bi bi-chevron-left"></i>
            </button>

            <button type="button" class="banner-arrow next" id="bannerNext" aria-label="Banner berikutnya">
                <i class="bi bi-chevron-right"></i>
            </button>

            <div class="banner-indicators">
                <button type="button" class="banner-dot active" data-slide="0" aria-label="Banner 1"></button>
                <button type="button" class="banner-dot" data-slide="1" aria-label="Banner 2"></button>
                <button type="button" class="banner-dot" data-slide="2" aria-label="Banner 3"></button>
            </div>

        </div>
    </section>

    <main class="container">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <script>
        // Dropdown Navbar
        const btn = document.getElementById('userBtn');
        const dd = document.getElementById('userDropdown');

        if (btn && dd) {
            btn.addEventListener('click', e => {
                e.stopPropagation();
                dd.classList.toggle('show');
            });

            document.addEventListener('click', () => {
                dd.classList.remove('show');
            });
        }

        // Banner Carousel
        const slides = document.querySelectorAll('.banner-slide');
        const dots = document.querySelectorAll('.banner-dot');
        const prevBtn = document.getElementById('bannerPrev');
        const nextBtn = document.getElementById('bannerNext');

        let currentSlide = 0;
        let bannerInterval;

        function showSlide(index) {
            slides[currentSlide].classList.remove('active');
            dots[currentSlide].classList.remove('active');

            currentSlide = (index + slides.length) % slides.length;

            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        function startBannerInterval() {
            clearInterval(bannerInterval);
            bannerInterval = setInterval(nextSlide, 5000);
        }

        if (slides.length > 0) {
            nextBtn.addEventListener('click', () => {
                nextSlide();
                startBannerInterval();
            });

            prevBtn.addEventListener('click', () => {
                prevSlide();
                startBannerInterval();
            });

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    showSlide(index);
                    startBannerInterval();
                });
            });

            startBannerInterval();
        }
    </script>

    @stack('scripts')
</body>
</html>
