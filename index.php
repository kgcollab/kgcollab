<?php include 'header.php'; ?>

<!-- Hero Section -->
<section class="relative bg-gray-900 text-white">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0 opacity-40">
        <img src="https://images.unsplash.com/photo-1563986768494-4dee2763ff3f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Printing Press" class="w-full h-full object-cover">
    </div>

    <div class="container mx-auto px-4 py-24 md:py-32 relative z-10">
        <div class="max-w-3xl">
            <h1 class="text-4xl md:text-6xl font-bold leading-tight mb-6">Premium Quality Printing for Your Business</h1>
            <p class="text-lg md:text-xl text-gray-200 mb-10">From business cards to large format banners, we deliver exceptional print quality with fast turnaround times to help your brand stand out.</p>
            <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="services.php" class="bg-secondary text-white px-8 py-4 rounded-md font-bold text-center hover:bg-yellow-600 transition shadow-lg transform hover:-translate-y-1">Explore Services</a>
                <a href="contact.php" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-md font-bold text-center hover:bg-white hover:text-primary transition shadow-lg transform hover:-translate-y-1">Request a Quote</a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="flex flex-col items-center text-center p-6 border border-gray-100 rounded-lg shadow-sm hover:shadow-md transition">
                <div class="w-16 h-16 bg-blue-50 text-primary rounded-full flex items-center justify-center text-2xl mb-4">
                    <i class="fas fa-medal"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Premium Quality</h3>
                <p class="text-gray-600">We use state-of-the-art printing technology and premium materials to ensure your prints look professional and vibrant.</p>
            </div>

            <!-- Feature 2 -->
            <div class="flex flex-col items-center text-center p-6 border border-gray-100 rounded-lg shadow-sm hover:shadow-md transition">
                <div class="w-16 h-16 bg-blue-50 text-primary rounded-full flex items-center justify-center text-2xl mb-4">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Fast Turnaround</h3>
                <p class="text-gray-600">Need it yesterday? We offer expedited printing options to meet your tightest deadlines without compromising quality.</p>
            </div>

            <!-- Feature 3 -->
            <div class="flex flex-col items-center text-center p-6 border border-gray-100 rounded-lg shadow-sm hover:shadow-md transition">
                <div class="w-16 h-16 bg-blue-50 text-primary rounded-full flex items-center justify-center text-2xl mb-4">
                    <i class="fas fa-tags"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Competitive Pricing</h3>
                <p class="text-gray-600">Get the best value for your money with our affordable pricing structures and bulk discount options.</p>
            </div>
        </div>
    </div>
</section>

<!-- Popular Services Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <span class="text-secondary font-bold uppercase tracking-wider text-sm">What We Offer</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2 mb-4">Our Popular Printing Services</h2>
            <div class="w-24 h-1 bg-secondary mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Service 1 -->
            <div class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-xl transition group">
                <div class="h-48 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1590412200988-a436970781fa?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" alt="Business Cards" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-primary opacity-0 group-hover:opacity-20 transition duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2"><a href="#" class="hover:text-primary transition">Business Cards</a></h3>
                    <p class="text-gray-600 mb-4 text-sm">Make a lasting first impression with our premium quality business cards in various finishes.</p>
                    <a href="#" class="text-primary font-semibold hover:text-secondary flex items-center text-sm">
                        Learn More <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </a>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-xl transition group">
                <div class="h-48 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1562283087-73d82729a67e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" alt="Corporate Stationery" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-primary opacity-0 group-hover:opacity-20 transition duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2"><a href="#" class="hover:text-primary transition">Letterheads</a></h3>
                    <p class="text-gray-600 mb-4 text-sm">Professional corporate stationery that reflects your brand's identity and values.</p>
                    <a href="#" class="text-primary font-semibold hover:text-secondary flex items-center text-sm">
                        Learn More <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </a>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-xl transition group">
                <div class="h-48 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1576566588028-4147f3842f27?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" alt="Custom T-Shirts" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-primary opacity-0 group-hover:opacity-20 transition duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2"><a href="#" class="hover:text-primary transition">Apparel Printing</a></h3>
                    <p class="text-gray-600 mb-4 text-sm">Custom printed t-shirts, hoodies, and uniforms for your team or promotional events.</p>
                    <a href="#" class="text-primary font-semibold hover:text-secondary flex items-center text-sm">
                        Learn More <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </a>
                </div>
            </div>

            <!-- Service 4 -->
            <div class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-xl transition group">
                <div class="h-48 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1520694178551-7f919d70d7eb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" alt="Banners and Signs" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-primary opacity-0 group-hover:opacity-20 transition duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2"><a href="#" class="hover:text-primary transition">Large Format</a></h3>
                    <p class="text-gray-600 mb-4 text-sm">Eye-catching banners, posters, and signs to grab attention and promote your business.</p>
                    <a href="#" class="text-primary font-semibold hover:text-secondary flex items-center text-sm">
                        Learn More <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="text-center mt-12">
            <a href="services.php" class="inline-block bg-white border-2 border-primary text-primary px-8 py-3 rounded-md font-bold hover:bg-primary hover:text-white transition shadow-sm">View All Services</a>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-20 bg-primary relative overflow-hidden">
    <!-- Abstract Shape -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-blue-800 opacity-50 z-0"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-blue-800 opacity-50 z-0"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h2 class="text-3xl md:text-5xl font-bold mb-6">Ready to bring your ideas to print?</h2>
            <p class="text-xl text-blue-100 mb-10">Get in touch with us today for a free consultation and quote. Our experts are ready to help you with your next printing project.</p>
            <a href="contact.php" class="inline-block bg-secondary text-white px-10 py-4 rounded-md font-bold text-lg hover:bg-yellow-600 transition shadow-lg transform hover:-translate-y-1">Get Your Free Quote Now</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>