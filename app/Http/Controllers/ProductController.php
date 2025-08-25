<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('images')->latest()->paginate(10); 
        return view('products.index', compact('products'));
    }
    public function show(Product $product)
    {
        $product->load('images'); // Eager load images

        return view('products.show', compact('product'));
    }
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',
            'price' => 'required|numeric',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);
        // Save product
        $product = Product::create([
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
        ]);
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('product_images', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'storage/' . $path,
                    'index_no' => $index + 1,
                ]);
            }
        }
        return redirect()->route('products.index')->with('success', 'Product added successfully!');
    }
    public function create()
    {
        return view('products.create');
    }
    public function edit(Product $product)
    {

        $product->load('images');

        return view('products.edit', [
            'product' => $product
        ]);
    }

     public function update(Request $request, Product $product)
    {
        try {
            DB::beginTransaction();
            $request->validate([
                'name' => 'required|string|max:255',
                'sku' => 'required|string|max:100|unique:products,sku,' . $product->id,
                'price' => 'required|numeric',
                'images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
                'delete_images' => 'nullable|string'
            ]);

            // Update product details
            $product->update([
                'name' => $request->name,
                'sku' => $request->sku,
                'price' => $request->price,
            ]);

            
            if ($request->filled('delete_images')) {
                $imageIdsToDelete = array_filter(explode(',', $request->delete_images));
               
                foreach ($imageIdsToDelete as $imageId) {
                    $imageId = trim($imageId);
                    if (!empty($imageId) && is_numeric($imageId)) {
                        
                        $imageRecord = ProductImage::where('product_id', $product->id)
                            ->where('id', $imageId)
                            ->first();

                        if ($imageRecord) {
                            
                            // Delete physical file
                            $fullPath = public_path($imageRecord->image_path);
                           
                            if (file_exists($fullPath)) {
                                if (unlink($fullPath)) {
                                    \Log::info('File deleted successfully');
                                } else {
                                    \Log::error('Failed to delete file');
                                }
                            } else {
                                \Log::warning('File does not exist:', ['path' => $fullPath]);
                            }

                            // Delete database record
                            $imageRecord->delete();
                        
                        } else {
                            \Log::error('Image record not found for ID:', ['id' => $imageId]);
                        }
                    }
                }
            } else {
                \Log::info('No images marked for deletion');
            }

            // Handle new images if uploaded
            if ($request->hasFile('images')) {
                $maxIndex = ProductImage::where('product_id', $product->id)
                    ->max('index_no') ?? 0;

                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('product_images', 'public');
                    $imageRecord = ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => 'storage/' . $path,
                        'index_no' => $maxIndex + $index + 1,
                    ]);
                    \Log::info('New image created:', $imageRecord->toArray());
                }
            }

            DB::commit();
            return redirect()->route('products.index')->with('success', 'Product updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Product update error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'An error occurred while updating the product: ' . $e->getMessage());
        }
    }


    public function destroy($id)
    {
        // Find the product by ID
        $product = Product::with('images')->find($id);

        if (!$product) {
            return redirect()->route('products.index')->with('error', 'Product not found.');
        }

        // Delete associated images from storage and database
        foreach ($product->images as $image) {
            // Remove from storage (using public disk)
            $path = str_replace('storage/', '', $image->image_path);
            Storage::disk('public')->delete($path);

            // Delete the image record from DB
            $image->delete();
        }

        // Delete the product
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product and its images deleted successfully.');
    }

}
