<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-12 px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Product</h1>
                <p class="text-gray-600">Update the product details and manage images</p>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-200">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Product Name -->
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-semibold text-gray-700">
                            Product Name
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" id="name" name="name" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 placeholder-gray-400"
                                placeholder="Enter product name" value="{{ old('name', $product->name) }}">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        @error('name')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- SKU -->
                    <div class="space-y-2">
                        <label for="sku" class="block text-sm font-semibold text-gray-700">
                            SKU (Stock Keeping Unit)
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" id="sku" name="sku" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 placeholder-gray-400 uppercase"
                                placeholder="e.g., PRD-001" value="{{ old('sku', $product->sku) }}">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        @error('sku')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Price -->
                    <div class="space-y-2">
                        <label for="price" class="block text-sm font-semibold text-gray-700">
                            Price
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 text-lg font-medium">₹</span>
                            </div>
                            <input type="number" id="price" name="price" step="0.01" min="0" required
                                class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 placeholder-gray-400"
                                placeholder="0.00" value="{{ old('price', $product->price) }}">
                        </div>
                        @error('price')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Current Images Management -->
                    
                    @if($product->images && count($product->images) > 0)
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">
                                Current Images
                                <span class="text-gray-500 font-normal">(Click × to remove)</span>
                            </label>
                            <div
                                class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 p-4 bg-gray-50 rounded-lg">
                                @foreach($product->images as $index => $image)
                                    <div class="relative group current-image-item" data-image-id="{{ $image->id }}"
                                        data-image-path="{{ $image->image_path }}">
                                        <div
                                            class="aspect-square bg-white rounded-lg overflow-hidden border-2 border-gray-200 shadow-sm">
                                            <img src="{{ asset($image->image_path) }}" alt="Current image {{ $index + 1 }}"
                                                class="w-full h-full object-cover">
                                        </div>
                                        <button type="button" onclick="markImageForDeletion({{ $image->id }}, this)"
                                            class="absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm opacity-0 group-hover:opacity-100 transition-opacity">
                                            ×
                                        </button>
                                        <div
                                            class="absolute inset-0 bg-red-500 bg-opacity-50 hidden items-center justify-center text-white text-xs font-bold rounded-lg deleted-overlay">
                                            WILL BE DELETED
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <p class="text-xs text-gray-500 mt-2">
                                Images marked for deletion will be removed when you save the product.
                            </p>
                            <!-- Hidden input to store images to delete -->
                            <input type="hidden" name="delete_images" id="delete-images-input" value="">
                        </div>
                    @endif
                    <!-- Add New Images -->
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700">
                            Add New Images
                            <span class="text-gray-500 font-normal">(Optional - Select multiple images at once)</span>
                        </label>

                        <!-- File Input -->
                        <div class="relative">
                            <input type="file" id="images" name="images[]" multiple accept="image/*" class="hidden"
                                onchange="handleFileSelect(this)">
                            <label for="images"
                                class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors duration-200">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-8 h-8 mb-2 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                        </path>
                                    </svg>
                                    <p class="mb-2 text-sm text-gray-500">
                                        <span class="font-semibold">Click to select new images</span> or drag and drop
                                    </p>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB each</p>
                                    <p class="text-xs text-blue-600 mt-1">Hold Ctrl/Cmd to select multiple files</p>
                                </div>
                            </label>
                        </div>

                        <!-- New Images Preview -->
                        <div id="image-preview-container" class="hidden mt-4">
                            <p class="text-sm font-medium text-gray-700 mb-3">New Images to Upload:</p>
                            <div id="image-previews"
                                class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 p-4 bg-blue-50 rounded-lg">
                            </div>
                            <div class="mt-3 flex justify-between items-center">
                                <span class="text-sm text-blue-600 font-medium" id="image-count">0 new images
                                    selected</span>
                                <button type="button" onclick="clearAllImages()"
                                    class="text-sm text-red-600 hover:text-red-800 font-medium">
                                    Clear All New Images
                                </button>
                            </div>
                        </div>

                        @error('images')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        @error('images.*')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>



                    <!-- Action Buttons -->
                    <div class="pt-6 flex space-x-4">
                        <!-- Update Button -->
                        <button type="submit"
                            class="flex-1 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 shadow-lg">
                            <span class="flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                    </path>
                                </svg>
                                Update Product
                            </span>
                        </button>

                        <!-- Cancel Button -->
                        <a href="{{ route('products.show', $product->id) }}"
                            class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-6 rounded-lg transition-colors duration-200 text-center">
                            <span class="flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Cancel
                            </span>
                        </a>
                    </div>
                </form>
            </div>

            <!-- Additional Info -->
            <div class="mt-6 text-center text-sm text-gray-500">
                <p>Make sure all required fields are filled out correctly before updating.</p>
                <p class="mt-1 text-xs">Changes will be saved when you click "Update Product".</p>
            </div>
        </div>
    </div>

    <script>
      let selectedFiles = new DataTransfer();
let imagesToDelete = new Set();

// Handle new file selection
function handleFileSelect(input) {
    selectedFiles = new DataTransfer();
    
    for (let i = 0; i < input.files.length; i++) {
        selectedFiles.items.add(input.files[i]);
    }
    
    input.files = selectedFiles.files;
    displayImagePreviews();
}

// Display previews of new images
function displayImagePreviews() {
    const previewContainer = document.getElementById('image-preview-container');
    const previewsDiv = document.getElementById('image-previews');
    const countSpan = document.getElementById('image-count');
    
    previewsDiv.innerHTML = '';
    
    if (selectedFiles.files.length === 0) {
        previewContainer.classList.add('hidden');
        return;
    }
    
    previewContainer.classList.remove('hidden');
    countSpan.textContent = `${selectedFiles.files.length} new image${selectedFiles.files.length !== 1 ? 's' : ''} selected`;
    
    for (let i = 0; i < selectedFiles.files.length; i++) {
        const file = selectedFiles.files[i];
        
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewDiv = document.createElement('div');
                previewDiv.className = 'relative group';
                previewDiv.innerHTML = `
                    <div class="aspect-square bg-white rounded-lg overflow-hidden border-2 border-blue-300 shadow-sm">
                        <img src="${e.target.result}" alt="New image preview" class="w-full h-full object-cover">
                    </div>
                    <button type="button" 
                            onclick="removeNewImage(${i})"
                            class="absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                        ×
                    </button>
                    <div class="mt-1 text-xs text-gray-600 text-center truncate px-1">
                        ${file.name}
                    </div>
                    <div class="text-xs text-gray-500 text-center">
                        ${(file.size / 1024 / 1024).toFixed(2)} MB
                    </div>
                    <div class="text-xs text-blue-600 text-center font-medium">NEW</div>
                `;
                previewsDiv.appendChild(previewDiv);
            };
            reader.readAsDataURL(file);
        }
    }
}

// Remove a new image from selection
function removeNewImage(index) {
    const newDataTransfer = new DataTransfer();
    
    for (let i = 0; i < selectedFiles.files.length; i++) {
        if (i !== index) {
            newDataTransfer.items.add(selectedFiles.files[i]);
        }
    }
    
    selectedFiles = newDataTransfer;
    const fileInput = document.getElementById('images');
    fileInput.files = selectedFiles.files;
    
    displayImagePreviews();
}

// Clear all new images
function clearAllImages() {
    selectedFiles = new DataTransfer();
    const fileInput = document.getElementById('images');
    fileInput.files = selectedFiles.files;
    
    const previewContainer = document.getElementById('image-preview-container');
    previewContainer.classList.add('hidden');
}

// FIXED: Mark existing image for deletion
function markImageForDeletion(imageId, button) {
    const imageItem = button.closest('.current-image-item');
    const overlay = imageItem.querySelector('.deleted-overlay');
    
    console.log('Marking for deletion - Image ID:', imageId); // Debug log
    
    if (imagesToDelete.has(imageId.toString())) {
        // Unmark for deletion
        imagesToDelete.delete(imageId.toString());
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
        button.style.backgroundColor = '#ef4444'; // red-500
        button.innerHTML = '×';
        imageItem.style.opacity = '1';
    } else {
        // Mark for deletion
        imagesToDelete.add(imageId.toString());
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        button.style.backgroundColor = '#16a34a'; // green-600
        button.innerHTML = '↺';
        imageItem.style.opacity = '0.6';
    }
    
    // Update hidden input
    const deleteInput = document.getElementById('delete-images-input');
    deleteInput.value = Array.from(imagesToDelete).join(',');
    
    console.log('Images to delete:', Array.from(imagesToDelete)); // Debug log
    console.log('Hidden input value:', deleteInput.value); // Debug log
}

// Drag and drop functionality for new images
const dropZone = document.querySelector('label[for="images"]');

dropZone.addEventListener('dragover', function(e) {
    e.preventDefault();
    this.classList.add('bg-gray-200', 'border-blue-500');
});

dropZone.addEventListener('dragleave', function(e) {
    e.preventDefault();
    this.classList.remove('bg-gray-200', 'border-blue-500');
});

dropZone.addEventListener('drop', function(e) {
    e.preventDefault();
    this.classList.remove('bg-gray-200', 'border-blue-500');
    
    const files = e.dataTransfer.files;
    const fileInput = document.getElementById('images');
    
    selectedFiles = new DataTransfer();
    
    for (let i = 0; i < files.length; i++) {
        if (files[i].type.startsWith('image/')) {
            selectedFiles.items.add(files[i]);
        }
    }
    
    fileInput.files = selectedFiles.files;
    displayImagePreviews();
});

// Form submission warning and debugging
    document.querySelector('form').addEventListener('submit', function(e) {
        const deleteInput = document.getElementById('delete-images-input');
        console.log('Form submission - Images to delete:', deleteInput.value); // Debug log
        
        if (imagesToDelete.size > 0) {
            if (!confirm(`Are you sure you want to delete ${imagesToDelete.size} image(s)? This action cannot be undone.`)) {
                e.preventDefault();
            }
        }
    });
    </script>

    <style>
        .deleted-overlay {
            backdrop-filter: blur(2px);
        }
    </style>
</x-app-layout>