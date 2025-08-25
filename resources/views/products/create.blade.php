<x-app-layout>
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-12 px-4">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Add New Product</h1>
            <p class="text-gray-600">Fill in the details below to add a new product to your inventory</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-200">
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <!-- Product Name -->
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-semibold text-gray-700">
                        Product Name
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input 
                            type="text" 
                            id="name"
                            name="name" 
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 placeholder-gray-400"
                            placeholder="Enter product name"
                            value="{{ old('name') }}"
                        >
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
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
                        <input 
                            type="text" 
                            id="sku"
                            name="sku" 
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 placeholder-gray-400 uppercase"
                            placeholder="e.g., PRD-001"
                            value="{{ old('sku') }}"
                        >
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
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
                        <input 
                            type="number" 
                            id="price"
                            name="price" 
                            step="0.01" 
                            min="0"
                            required
                            class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 placeholder-gray-400"
                            placeholder="0.00"
                            value="{{ old('price') }}"
                        >
                    </div>
                    @error('price')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Images Upload -->
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">
                        Product Images
                        <span class="text-gray-500 font-normal">(Optional - You can select multiple images at once)</span>
                    </label>
                    
                    <!-- File Input -->
                    <div class="relative">
                        <input 
                            type="file" 
                            id="images"
                            name="images[]" 
                            multiple
                            accept="image/*"
                            class="hidden"
                            onchange="handleFileSelect(this)"
                        >
                        <label 
                            for="images" 
                            class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors duration-200"
                        >
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <svg class="w-8 h-8 mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                                <p class="mb-2 text-sm text-gray-500">
                                    <span class="font-semibold">Click to select multiple images</span> or drag and drop
                                </p>
                                <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB each</p>
                                <p class="text-xs text-blue-600 mt-1">Hold Ctrl/Cmd to select multiple files</p>
                            </div>
                        </label>
                    </div>

                    <!-- Selected Images Preview -->
                    <div id="image-preview-container" class="hidden mt-4">
                        <p class="text-sm font-medium text-gray-700 mb-3">Selected Images:</p>
                        <div id="image-previews" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4"></div>
                        <div class="mt-3 flex justify-between items-center">
                            <span class="text-sm text-gray-600" id="image-count">0 images selected</span>
                            <button type="button" onclick="clearAllImages()" 
                                    class="text-sm text-red-600 hover:text-red-800 font-medium">
                                Clear All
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

                <!-- Submit Button -->
                <div class="pt-6">
                    <button 
                        type="submit" 
                        class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 shadow-lg"
                    >
                        <span class="flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add Product
                        </span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Additional Info -->
        <div class="mt-6 text-center text-sm text-gray-500">
            <p>Make sure all required fields are filled out correctly before submitting.</p>
            <p class="mt-1 text-xs">Tip: You can select multiple images at once by holding Ctrl (Windows) or Cmd (Mac) while clicking files.</p>
        </div>
    </div>
</div>

<script>
let selectedFiles = new DataTransfer();

function handleFileSelect(input) {
    // Clear previous selections and add new ones
    selectedFiles = new DataTransfer();
    
    for (let i = 0; i < input.files.length; i++) {
        selectedFiles.items.add(input.files[i]);
    }
    
    // Update the file input with all selected files
    input.files = selectedFiles.files;
    
    displayImagePreviews();
}

function displayImagePreviews() {
    const previewContainer = document.getElementById('image-preview-container');
    const previewsDiv = document.getElementById('image-previews');
    const countSpan = document.getElementById('image-count');
    
    // Clear previous previews
    previewsDiv.innerHTML = '';
    
    if (selectedFiles.files.length === 0) {
        previewContainer.classList.add('hidden');
        return;
    }
    
    previewContainer.classList.remove('hidden');
    countSpan.textContent = `${selectedFiles.files.length} image${selectedFiles.files.length !== 1 ? 's' : ''} selected`;
    
    // Create preview for each selected file
    for (let i = 0; i < selectedFiles.files.length; i++) {
        const file = selectedFiles.files[i];
        
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewDiv = document.createElement('div');
                previewDiv.className = 'relative group';
                previewDiv.innerHTML = `
                    <div class="aspect-square bg-gray-100 rounded-lg overflow-hidden border-2 border-gray-200">
                        <img src="${e.target.result}" alt="Preview" class="w-full h-full object-cover">
                    </div>
                    <button type="button" 
                            onclick="removeImage(${i})"
                            class="absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                        ×
                    </button>
                    <div class="mt-1 text-xs text-gray-600 text-center truncate px-1">
                        ${file.name}
                    </div>
                    <div class="text-xs text-gray-500 text-center">
                        ${(file.size / 1024 / 1024).toFixed(2)} MB
                    </div>
                `;
                previewsDiv.appendChild(previewDiv);
            };
            reader.readAsDataURL(file);
        }
    }
}

function removeImage(index) {
    // Create new DataTransfer without the removed file
    const newDataTransfer = new DataTransfer();
    
    for (let i = 0; i < selectedFiles.files.length; i++) {
        if (i !== index) {
            newDataTransfer.items.add(selectedFiles.files[i]);
        }
    }
    
    selectedFiles = newDataTransfer;
    
    // Update the file input
    const fileInput = document.getElementById('images');
    fileInput.files = selectedFiles.files;
    
    displayImagePreviews();
}

function clearAllImages() {
    selectedFiles = new DataTransfer();
    const fileInput = document.getElementById('images');
    fileInput.files = selectedFiles.files;
    
    const previewContainer = document.getElementById('image-preview-container');
    previewContainer.classList.add('hidden');
}

// Drag and drop functionality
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
    
    // Clear previous selections and add dropped files
    selectedFiles = new DataTransfer();
    
    for (let i = 0; i < files.length; i++) {
        if (files[i].type.startsWith('image/')) {
            selectedFiles.items.add(files[i]);
        }
    }
    
    fileInput.files = selectedFiles.files;
    displayImagePreviews();
});
</script>
</x-app-layout>