<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Shopping Cart') }}
            </h2>
            <a href="{{ route('customer.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                ← Continue Shopping
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($cartItems->count() > 0)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <!-- Cart Items -->
                    <div class="lg:col-span-2">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-6">Cart Items ({{ $cart->getTotalItems() }})</h3>
                                
                                <div class="space-y-6" id="cartItemsContainer">
                                    @foreach($cartItems as $item)
                                        <div class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg hover:shadow-md transition-shadow" 
                                             data-item-id="{{ $item->id }}">
                                            
                                            <!-- Product Image -->
                                            <div class="flex-shrink-0">
                                                <div class="w-20 h-20 bg-gray-100 rounded-md overflow-hidden">
                                                    @if($item->product->images->count() > 0)
                                                        <img src="{{ asset('storage/' . $item->product->images->first()->image_path) }}" 
                                                             alt="{{ $item->product->name }}"
                                                             class="w-full h-full object-cover">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center">
                                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Product Details -->
                                            <div class="flex-1 min-w-0">
                                                <h4 class="text-lg font-medium text-gray-900 truncate">{{ $item->product->name }}</h4>
                                                <p class="text-sm text-gray-500">SKU: {{ $item->product->sku }}</p>
                                                <p class="text-lg font-semibold text-green-600">${{ number_format($item->product->price, 2) }}</p>
                                            </div>

                                            <!-- Quantity Controls -->
                                            <div class="flex items-center space-x-2">
                                                <button onclick="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})" 
                                                        class="w-8 h-8 rounded-md border border-gray-300 flex items-center justify-center hover:bg-gray-100 transition-colors"
                                                        {{ $item->quantity <= 1 ? 'disabled' : '' }}>
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                                    </svg>
                                                </button>
                                                
                                                <span class="w-12 text-center font-medium" id="quantity-{{ $item->id }}">{{ $item->quantity }}</span>
                                                
                                                <button onclick="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})" 
                                                        class="w-8 h-8 rounded-md border border-gray-300 flex items-center justify-center hover:bg-gray-100 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                    </svg>
                                                </button>
                                            </div>

                                            <!-- Subtotal & Remove -->
                                            <div class="flex flex-col items-end space-y-2">
                                                <span class="text-lg font-bold text-gray-900" id="subtotal-{{ $item->id }}">
                                                    ${{ number_format($item->getSubtotal(), 2) }}
                                                </span>
                                                <button onclick="removeItem({{ $item->id }})" 
                                                        class="text-red-600 hover:text-red-800 text-sm font-medium transition-colors">
                                                    Remove
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Cart Actions -->
                                <div class="mt-6 pt-6 border-t border-gray-200">
                                    <button onclick="clearCart()" 
                                            class="text-red-600 hover:text-red-800 font-medium transition-colors">
                                        Clear Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg sticky top-6">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-6">Order Summary</h3>
                                
                                <div class="space-y-4">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Subtotal</span>
                                        <span class="font-medium" id="cartSubtotal">${{ number_format($cart->getTotalAmount(), 2) }}</span>
                                    </div>
                                    
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Shipping</span>
                                        <span class="font-medium text-green-600">Free</span>
                                    </div>
                                    
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Tax</span>
                                        <span class="font-medium">$0.00</span>
                                    </div>
                                    
                                    <div class="border-t border-gray-200 pt-4">
                                        <div class="flex justify-between">
                                            <span class="text-lg font-semibold text-gray-900">Total</span>
                                            <span class="text-lg font-bold text-gray-900" id="cartTotal">${{ number_format($cart->getTotalAmount(), 2) }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Checkout Button -->
                                <div class="mt-6">
                                    <button onclick="proceedToCheckout()" 
                                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-colors">
                                        Proceed to Checkout
                                    </button>
                                </div>

                                <!-- Continue Shopping -->
                                <div class="mt-4">
                                    <a href="{{ route('customer.index') }}" 
                                       class="block w-full text-center bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-3 px-6 rounded-lg transition-colors">
                                        Continue Shopping
                                    </a>
                                </div>

                                <!-- Payment Methods -->
                                <div class="mt-6 pt-6 border-t border-gray-200">
                                    <p class="text-sm text-gray-600 mb-3">We accept:</p>
                                    <div class="flex space-x-2">
                                        <div class="bg-blue-600 text-white px-3 py-1 rounded text-xs font-medium">VISA</div>
                                        <div class="bg-red-600 text-white px-3 py-1 rounded text-xs font-medium">MC</div>
                                        <div class="bg-blue-500 text-white px-3 py-1 rounded text-xs font-medium">AMEX</div>
                                        <div class="bg-yellow-500 text-white px-3 py-1 rounded text-xs font-medium">PP</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty Cart -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-12 text-center">
                        <svg class="w-24 h-24 text-gray-400 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m.6 8L3 3H1m6 10v6a2 2 0 002 2h8a2 2 0 002-2v-6M7 13l-2.293 2.293A1 1 0 005 16h10a1 1 0 00.707-.293L17 13H7z"></path>
                        </svg>
                        <h3 class="text-2xl font-semibold text-gray-900 mb-2">Your cart is empty</h3>
                        <p class="text-gray-600 mb-6">Looks like you haven't added any items to your cart yet.</p>
                        <a href="{{ route('customer.index') }}" 
                           class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                            </svg>
                            Start Shopping
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- JavaScript for Cart Functions -->
    <script>
        // Update item quantity
        function updateQuantity(itemId, newQuantity) {
            if (newQuantity < 1) {
                removeItem(itemId);
                return;
            }

            fetch(`/cart/update/${itemId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    quantity: newQuantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById(`quantity-${itemId}`).textContent = newQuantity;
                    document.getElementById(`subtotal-${itemId}`).textContent = `$${data.subtotal}`;
                    document.getElementById('cartSubtotal').textContent = `$${data.total}`;
                    document.getElementById('cartTotal').textContent = `$${data.total}`;
                    showNotification(data.message, 'success');
                } else {
                    showNotification('Failed to update cart', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Something went wrong', 'error');
            });
        }

        // Remove item from cart
        function removeItem(itemId) {
            if (!confirm('Are you sure you want to remove this item from your cart?')) {
                return;
            }

            fetch(`/cart/remove/${itemId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.querySelector(`[data-item-id="${itemId}"]`).remove();
                    document.getElementById('cartSubtotal').textContent = `$${data.total}`;
                    document.getElementById('cartTotal').textContent = `$${data.total}`;
                    showNotification(data.message, 'success');
                    
                    // Reload page if cart is empty
                    if (document.querySelectorAll('[data-item-id]').length === 0) {
                        location.reload();
                    }
                } else {
                    showNotification('Failed to remove item', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Something went wrong', 'error');
            });
        }

        // Clear entire cart
        function clearCart() {
            if (!confirm('Are you sure you want to clear your entire cart?')) {
                return;
            }

            fetch('/cart/clear', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    showNotification('Failed to clear cart', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Something went wrong', 'error');
            });
        }

        // Proceed to checkout
        function proceedToCheckout() {
            window.location.href = '/checkout';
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
            
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 100);
            
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 3000);
        }
    </script>
</x-app-layout>