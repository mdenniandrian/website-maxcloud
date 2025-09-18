<div>
    <!-- Background Component -->
    {{-- @livewire('show-homepage-background') --}}
    
    <!-- Hero Section -->
    <section class="relative bg-white/80 backdrop-blur-sm pt-0 pb-16 lg:pt-0 lg:pb-24 overflow-hidden scroll-animate" data-animate="fadeInUp">
        <div class="container mx-auto px-6 relative z-10">
            @livewire('show-hero-section')
        </div>
    </section>

    <!-- Garis pemisah antar section -->
    <div class="w-1/2 h-0.5 bg-blue-500 my-0 mx-auto scroll-animate" data-animate="scaleX" data-delay="200"></div>

    <!-- Features Section -->
    <section id="features" class="py-20 lg:py-0 bg-white/90 backdrop-blur-sm scroll-animate" data-animate="fadeInUp" data-delay="300">
        <div class="container mx-auto px-6">
            @livewire('show-features')
        </div>
    </section>

    <!-- Garis pemisah antar section -->
    <div class="w-1/2 h-0.5 bg-blue-500 my-0 mx-auto scroll-animate" data-animate="scaleX" data-delay="400"></div>

    <!-- Packages Section -->
    <section id="package" class="py-20 bg-white/90 backdrop-blur-sm scroll-animate" data-animate="fadeInUp" data-delay="500">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 scroll-animate" data-animate="fadeInUp" data-delay="600">
                <h2 class="text-4xl lg:text-5xl font-extrabold text-slate-900">Solusi Cloud yang Tepat untuk Anda</h2>
                <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600">Apapun skala project Anda, kami memiliki paket yang dirancang untuk bertumbuh bersama Anda.</p>
            </div>
            <div class="scroll-animate" data-animate="fadeInUp" data-delay="700">
                @livewire('show-packages')
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="py-20 bg-slate-50/90 backdrop-blur-sm scroll-animate" data-animate="fadeInUp" data-delay="800">
        <div class="container mx-auto px-6">
            @livewire('show-testimonials')
        </div>
    </section>
    
    <!-- Blog Section -->
    <section class="py-10 bg-white/90 backdrop-blur-sm scroll-animate" data-animate="fadeInUp" data-delay="900">
        <div class="container mx-auto px-6">
            @livewire('show-recent-posts')
        </div>
    </section>
    
    <!-- FAQ Section -->
    <section class="py-0 bg-white/90 backdrop-blur-sm scroll-animate" data-animate="fadeInUp" data-delay="1000">
        @livewire('show-faqs')
    </section>
    
    <!-- Trusted By Section -->
    <section class="py-0 scroll-animate" data-animate="fadeInUp" data-delay="1100">
        @livewire('show-trusted-companies')
    </section>
    
    <!-- Call to Action Section -->
    <section class="py-0 scroll-animate" data-animate="fadeInUp" data-delay="1200">
        @livewire('show-cta-section')
    </section>
    
    <!-- Footer -->
    <footer class="bg-slate-900/95 backdrop-blur-sm text-white scroll-animate" data-animate="fadeInUp" data-delay="1300">
        <div class="container mx-auto px-6 py-16">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12">
                <!-- Kolom 1: About -->
                <div class="scroll-animate" data-animate="fadeInLeft" data-delay="1400">
                    <h3 class="text-2xl font-bold">
                        Max<span class="text-indigo-400">Cloud</span>
                    </h3>
                    <p class="mt-4 text-slate-400">
                        Menyediakan layanan cloud hosting terdepan dengan teknologi terkini untuk developer dan bisnis di Indonesia.
                    </p>
                </div>
                <!-- Kolom 2: Layanan -->
                <div class="scroll-animate" data-animate="fadeInLeft" data-delay="1500">
                    <h4 class="text-lg font-semibold tracking-wider uppercase">Layanan</h4>
                    <ul class="mt-4 space-y-3">
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">Cloud VPS</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">cPanel Hosting</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">Registrasi Domain</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">SSL Certificates</a></li>
                    </ul>
                </div>
                <!-- Kolom 3: Perusahaan -->
                <div class="scroll-animate" data-animate="fadeInLeft" data-delay="1600">
                    <h4 class="text-lg font-semibold tracking-wider uppercase">Perusahaan</h4>
                    <ul class="mt-4 space-y-3">
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">Tentang Kami</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">Kontak</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">Blog</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">Kebijakan Privasi</a></li>
                    </ul>
                </div>
                <!-- Kolom 4: Hubungi Kami -->
                <div class="scroll-animate" data-animate="fadeInLeft" data-delay="1700">
                    <h4 class="text-lg font-semibold tracking-wider uppercase">Hubungi Kami</h4>
                    <ul class="mt-4 space-y-3 text-slate-400">
                        <li>Email: support@maxcloud.id</li>
                        <li>Telepon: (021) 1234-5678</li>
                    </ul>
                </div>
            </div>
            <div class="mt-16 pt-8 border-t border-slate-700 text-center text-slate-500 scroll-animate" data-animate="fadeInUp" data-delay="1800">
                &copy; {{ date('Y') }} MaxCloud. All rights reserved.
            </div>
        </div>
    </footer>
</div>

<!-- Scroll Animation Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Intersection Observer untuk animasi scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                const animationType = element.getAttribute('data-animate');
                const delay = element.getAttribute('data-delay') || 0;
                
                setTimeout(() => {
                    element.classList.add('animate-in');
                }, delay);
                
                observer.unobserve(element);
            }
        });
    }, observerOptions);

    // Observe semua elemen dengan class scroll-animate
    document.querySelectorAll('.scroll-animate').forEach(el => {
        observer.observe(el);
    });
});
</script>