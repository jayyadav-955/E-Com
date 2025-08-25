<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $product->name }}
            </h2>
            <a href="{{ route('customer.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                ← Back to Products
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        
                        <!-- Product Images Section -->
                        <div class="space-y-4">
                            @if($product->images->count() > 0)
                                <!-- Main Image -->
                                <div class="aspect-square bg-gray-100 rounded-lg overflow-hidden">
                                    <img id="mainImage" 
                                         src="{{ asset($product->images[0]->image_path) }}"
                                         class="w-full h-full object-cover">
                                </div>
                                
                                <!-- Thumbnail Images -->
                                @if($product->images->count() > 1)
                                    <div class="grid grid-cols-4 gap-2">
                                        @foreach($product->images as $index => $image)
                                            <div class="aspect-square bg-gray-100 rounded-md overflow-hidden cursor-pointer hover:ring-2 hover:ring-blue-500 transition-all {{ $index === 0 ? 'ring-2 ring-blue-500' : '' }}"
                                                 onclick="changeMainImage('{{ asset($image->image_path) }}', this)">
                                                <img src="{{ asset($image->image_path) }}" 
                                                     alt="{{ $product->name }}"
                                                     class="w-full h-full object-cover">
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            @else
                                <!-- No Image Placeholder -->
                                <div class="aspect-square bg-gray-200 rounded-lg flex items-center justify-center">
                                    <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <!-- Product Details Section -->
                        <div class="space-y-6">
                            
                            <!-- Product Title & SKU -->
                            <div>
                                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
                                <p class="text-gray-600">SKU: <span class="font-medium">{{ $product->sku }}</span></p>
                            </div>

                            <!-- Price -->
                            <div class="border-t border-b border-gray-200 py-6">
                                <div class="flex items-center space-x-4">
                                    <span class="text-4xl font-bold text-green-600">₹{{ number_format($product->price, 2) }}</span>
                                    <span class="text-sm text-gray-500">Free shipping on orders over ₹50</span>
                                </div>
                            </div>

                            <!-- Quantity Selector -->
                            <div class="space-y-4">
                                <div>
                                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                                    <div class="flex items-center space-x-3">
                                        <button onclick="decreaseQuantity()" 
                                                class="w-10 h-10 rounded-md border border-gray-300 flex items-center justify-center hover:bg-gray-100 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                            </svg>
                                        </button>
                                        <input type="number" 
                                               id="quantity" 
                                               value="1" 
                                               min="1" 
                                               class="w-20 text-center border border-gray-300 rounded-md py-2 focus:ring-blue-500 focus:border-blue-500">
                                        <button onclick="increaseQuantity()" 
                                                class="w-10 h-10 rounded-md border border-gray-300 flex items-center justify-center hover:bg-gray-100 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="space-y-3">
                                <button onclick="addToCart({{ $product->id }})" 
                                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-colors flex items-center justify-center text-lg">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m.6 8L3 3H1m6 10v6a2 2 0 002 2h8a2 2 0 002-2v-6M7 13l-2.293 2.293A1 1 0 005 16h10a1 1 0 00.707-.293L17 13H7z"></path>
                                    </svg>
                                    Add to Cart
                                </button>
                                
                                <button onclick="buyNow({{ $product->id }})" 
                                        class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-6 rounded-lg transition-colors flex items-center justify-center text-lg">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                    Buy Now
                                </button>
                            </div>

                            <!-- Product Features -->
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Product Features</h3>
                                <ul class="space-y-2 text-gray-600">
                                    <li class="flex items-center">
                                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        High quality materials
                                    </li>
                                    <li class="flex items-center">
                                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        30-day money-back guarantee
                                    </li>
                                    <li class="flex items-center">
                                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Fast and secure shipping
                                    </li>
                                    <li class="flex items-center">
                                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        24/7 customer support
                                    </li>
                                </ul>
                            </div>

                            <!-- Share Product -->
                            <div class="border-t border-gray-200 pt-6">
                                <h4 class="text-sm font-medium text-gray-900 mb-3">Share this product</h4>
                                <div class="flex space-x-3">
                                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm transition-colors">
                                        Facebook
                                    </button>
                                    <button class="bg-blue-400 hover:bg-blue-500 text-white px-4 py-2 rounded-md text-sm transition-colors">
                                        Twitter
                                    </button>
                                    <button class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm transition-colors">
                                        Copy Link
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Functions -->
    <script>
        // Change main image when thumbnail is clicked
        function changeMainImage(imageSrc, element) {
            document.getElementById('mainImage').src = imageSrc;
            
            // Remove ring from all thumbnails
            document.querySelectorAll('.grid.grid-cols-4 > div').forEach(div => {
                div.classList.remove('ring-2', 'ring-blue-500');
            });
            
            // Add ring to clicked thumbnail
            element.classList.add('ring-2', 'ring-blue-500');
        }

        // Quantity controls
        function increaseQuantity() {
            const quantityInput = document.getElementById('quantity');
            quantityInput.value = parseInt(quantityInput.value) + 1;
        }

        function decreaseQuantity() {
            const quantityInput = document.getElementById('quantity');
            if (parseInt(quantityInput.value) > 1) {
                quantityInput.value = parseInt(quantityInput.value) - 1;
            }
        }

        // Add to cart function
        function addToCart(productId) {
            const quantity = document.getElementById('quantity').value;
            
            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: parseInt(quantity)
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Product added to cart successfully!', 'success');
                } else {
                    showNotification('Failed to add product to cart', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Something went wrong', 'error');
            });
        }

        // Buy now function
        function buyNow(productId) {
            const quantity = document.getElementById('quantity').value;
            
            // Add to cart first, then redirect to checkout
            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: parseInt(quantity)
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Redirect to checkout page
                    window.location.href = '/checkout';
                } else {
                    showNotification('Failed to proceed to checkout', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Something went wrong', 'error');
            });
        }

        // Notification system
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg text-white transform transition-all duration-300 ${
                type === 'success' ? 'bg-green-500' : 'bg-red-500'
            }`;
            notification.textContent = message;
            notification.style.transform = 'translateX(100%)';
            
            document.body.appendChild(notification);
            
            // Animate in
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 100);
            
            // Animate out and remove
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 3000);
        }
    </script>
</x-app-layout>