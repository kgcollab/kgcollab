<?php include 'header.php'; ?>

<!-- Page Header -->
<div class="bg-primary text-white py-16 relative">
    <div class="absolute inset-0 z-0 opacity-20">
        <img src="https://images.unsplash.com/photo-1596524430615-b46475ddff6e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Contact Header" class="w-full h-full object-cover">
    </div>
    <div class="container mx-auto px-4 relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Contact Us</h1>
        <p class="text-xl text-blue-100 max-w-2xl mx-auto">Get in touch for quotes, inquiries, or support. We're here to help bring your ideas to life.</p>
    </div>
</div>

<!-- Contact Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row gap-12">

            <!-- Contact Information -->
            <div class="lg:w-1/3">
                <div class="bg-white rounded-lg p-8 shadow-sm border border-gray-100 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Get In Touch</h2>

                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-blue-50 text-primary rounded-full flex items-center justify-center text-xl shrink-0">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold mb-1">Our Location</h3>
                                <p class="text-gray-600">123 Print Avenue, Industrial Area<br>New Delhi, India 110020</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-blue-50 text-primary rounded-full flex items-center justify-center text-xl shrink-0">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold mb-1">Phone Number</h3>
                                <p class="text-gray-600">+91 98765 43210<br>+91 11 2345 6789</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-blue-50 text-primary rounded-full flex items-center justify-center text-xl shrink-0">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold mb-1">Email Address</h3>
                                <p class="text-gray-600">info@printersclub.example.com<br>sales@printersclub.example.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg p-8 shadow-sm border border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Business Hours</h2>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex justify-between border-b border-gray-100 pb-2">
                            <span>Monday - Friday</span>
                            <span class="font-medium">9:00 AM - 7:00 PM</span>
                        </li>
                        <li class="flex justify-between border-b border-gray-100 pb-2">
                            <span>Saturday</span>
                            <span class="font-medium">10:00 AM - 4:00 PM</span>
                        </li>
                        <li class="flex justify-between pb-2">
                            <span>Sunday</span>
                            <span class="font-medium text-red-500">Closed</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="lg:w-2/3">
                <div class="bg-white rounded-lg p-8 md:p-10 shadow-sm border border-gray-100">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Send us a Message</h2>
                    <p class="text-gray-600 mb-8">Fill out the form below and our team will get back to you within 24 hours.</p>

                    <?php
                    // Simple form handling simulation for demonstration
                    $submitted = false;
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        $submitted = true;
                    }
                    ?>

                    <?php if($submitted): ?>
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-8">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-check-circle text-green-500"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-green-700">
                                        Thank you for your message! We have received your inquiry and will contact you shortly.
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                                <input type="text" id="first_name" name="first_name" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-primary focus:border-primary focus:outline-none transition">
                            </div>
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                                <input type="text" id="last_name" name="last_name" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-primary focus:border-primary focus:outline-none transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                                <input type="email" id="email" name="email" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-primary focus:border-primary focus:outline-none transition">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-primary focus:border-primary focus:outline-none transition">
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="service_interest" class="block text-sm font-medium text-gray-700 mb-2">Service of Interest</label>
                            <select id="service_interest" name="service_interest" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-primary focus:border-primary focus:outline-none transition bg-white">
                                <option value="">Select a service...</option>
                                <option value="business_cards">Business Cards</option>
                                <option value="corporate_stationery">Corporate Stationery</option>
                                <option value="marketing_materials">Marketing Materials</option>
                                <option value="large_format">Large Format & Banners</option>
                                <option value="apparel">Custom Apparel</option>
                                <option value="other">Other / General Inquiry</option>
                            </select>
                        </div>

                        <div class="mb-6">
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Your Message *</label>
                            <textarea id="message" name="message" rows="5" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-primary focus:border-primary focus:outline-none transition"></textarea>
                        </div>

                        <button type="submit" class="w-full md:w-auto bg-primary text-white px-8 py-3 rounded-md font-bold hover:bg-blue-800 transition shadow-md">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section (Placeholder) -->
<section class="h-96 bg-gray-200 relative">
    <div class="absolute inset-0 flex items-center justify-center text-gray-500 flex-col">
        <i class="fas fa-map-marked-alt text-6xl mb-4 text-gray-400"></i>
        <p class="text-xl font-medium">Interactive Map Integration Here</p>
        <p class="text-sm">Replace this section with a Google Maps iframe</p>
    </div>
</section>

<?php include 'footer.php'; ?>