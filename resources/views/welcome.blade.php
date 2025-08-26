<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TasnuCloth - Products</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <!-- Header -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo -->
            <h1 class="text-2xl font-bold text-blue-700">👕 TasnuCloth</h1>
            
            <!-- Nav Links -->
            <nav class="space-x-6 text-gray-700 font-medium">
                <a href="{{ route('register') }}" class="hover:text-blue-600">Register</a>
                <a href="{{ route('login') }}" class="hover:text-blue-600">Login</a>
                <a href="#" class="hover:text-blue-600">Cart 🛒</a>
                <a href="#" class="hover:text-blue-600">Offer 🎉</a>
            </nav>
        </div>
    </header>

    <!-- Banner Section -->
      <!-- Banner Section -->
    <section class="w-full">
        <img src="https://s7ap1.scene7.com/is/image/adityabirlafashion/Sashiko_Hero%20Banner%20Desktop_432KB?resMode=sharp2&wid=1600&hei=650" 
             alt="Fashion Banner" 
             class="w-full h-80 object-cover">
    </section>

    <!-- Category Tabs -->
    <section class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-center space-x-8">
            <a href="#" class="text-lg font-semibold text-gray-700 hover:text-blue-600 border-b-2 border-transparent hover:border-blue-600 transition">
                Kids
            </a>
            <a href="#" class="text-lg font-semibold text-gray-700 hover:text-blue-600 border-b-2 border-transparent hover:border-blue-600 transition">
                Men
            </a>
            <a href="#" class="text-lg font-semibold text-gray-700 hover:text-blue-600 border-b-2 border-transparent hover:border-blue-600 transition">
                Women
            </a>
        </div>
    </section>

  <!-- Image Slider Section -->
<section class="relative w-full max-w-5xl mx-auto mt-6">
    <div class="overflow-hidden rounded-lg shadow-lg">
        <div class="slider flex transition-transform duration-700">
            <!-- Slide 1 -->
            <div class="w-full h-72 flex items-center justify-center flex-shrink-0 bg-gray-100">
                <img src="https://www.anitadongre.com/dw/image/v2/BGCX_PRD/on/demandware.static/-/Sites-masterCatalog_AD_India/default/dwbb8813a2/images/hires/S25/Women/S25RN49_Powder%20Blue_2C.jpg?sw=400&sh=600&sm=fit&strip=false" 
                     class="w-56 h-56 rounded-full object-cover shadow-md" 
                     alt="Slide 1">
            </div>
            <!-- Slide 2 -->
            <div class="w-full h-72 flex items-center justify-center flex-shrink-0 bg-gray-100">
                <img src="https://www.anitadongre.com/dw/image/v2/BGCX_PRD/on/demandware.static/-/Sites-masterCatalog_AD_India/default/dwc8221324/images/hires/S25/Women/S25R15_PWBL_2.jpg?sw=400&sh=600&sm=fit&strip=false" 
                     class="w-56 h-56 rounded-full object-cover shadow-md" 
                     alt="Slide 2">
            </div>
            <!-- Slide 3 -->
            <div class="w-full h-72 flex items-center justify-center flex-shrink-0 bg-gray-100">
                <img src="https://www.anitadongre.com/dw/image/v2/BGCX_PRD/on/demandware.static/-/Sites-masterCatalog_AD_India/default/dwc513b7b6/images/hires/S25/Women/S25R15_IVRY_3.jpg?sw=400&sh=600&sm=fit&strip=false" 
                     class="w-56 h-56 rounded-full object-cover shadow-md" 
                     alt="Slide 3">
            </div>
        </div>
    </div>
</section>





    <!-- Products Section -->
    <main class="max-w-7xl mx-auto px-6 py-10">
        <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">✨ Latest Products</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($products as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                    @if($product->image)
                        <img src="{{ asset($product->image) }}" class="w-full h-48 object-cover" alt="{{ $product->name }}">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">
                            No Image
                        </div>
                    @endif
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $product->name }}</h3>
                        <p class="text-gray-600 mt-1">₹{{ number_format($product->price, 2) }}</p>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-4 text-center">No products available.</p>
            @endforelse
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 mt-10">
        <div class="max-w-7xl mx-auto px-6 py-8 grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div>
                <h3 class="text-lg font-bold text-white">TasnuCloth</h3>
                <p class="mt-2 text-sm">Best quality fashion products at your doorstep.</p>
            </div>
            <div>
                <h3 class="text-lg font-bold text-white">Quick Links</h3>
                <ul class="mt-2 space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white">Home</a></li>
                    <li><a href="#" class="hover:text-white">Shop</a></li>
                    <li><a href="#" class="hover:text-white">Cart</a></li>
                    <li><a href="#" class="hover:text-white">Offers</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-lg font-bold text-white">Contact</h3>
                <p class="mt-2 text-sm">Email: support@tasnucloth.com</p>
                <p class="text-sm">Phone: +91 9876543210</p>
            </div>
        </div>
        <div class="text-center py-4 border-t border-gray-700 text-sm">
            © {{ date('Y') }} TasnuCloth. All rights reserved.
        </div>
    </footer>
<script>
        const slider = document.querySelector('.slider');
        const slides = slider.children.length;
        let index = 0;

        setInterval(() => {
            index = (index + 1) % slides;
            slider.style.transform = `translateX(-${index * 100}%)`;
        }, 5000); // 5 sec
    </script>
</body>
</html>
