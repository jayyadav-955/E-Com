<?php

namespace App\Http\Controllers;

use App\Models\product;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
         $products = product::with('images')->latest()->paginate(10); 
        return view('customer.index', compact('products'));
    }
     public function show($id)
    {
        $product = Product::with(['images' => function($query) {
            $query->orderBy('index_no', 'asc');
        }])->findOrFail($id);
        
        return view('customer.show', compact('product'));
    }
}
