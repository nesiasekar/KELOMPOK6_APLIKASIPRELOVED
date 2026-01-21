<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; 
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Menampilkan halaman dashboard utama user
     */
    public function index() 
    {
        //Menampilkan produk yang sudah disetujui
        $products = Product::with(['user'])
                            ->whereIn('status', ['approved', 'active','available'])
                            ->latest()
                            ->get();

        return view('dashboard', compact('products'));
    }

    /**
     * Menyimpan produk baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:preloved,donation',
            'name' => 'required',
            'price' => $request->type == 'preloved' ? 'required|numeric' : 'nullable',
            'images' => 'required|array|min:1', 
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'description' => 'required',
            'usage_duration' => $request->type == 'preloved' ? 'required' : 'nullable',
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $imagePaths[] = $path; 
            }
        }
       
        Product::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'type' => $request->type,
            'category' => $request->type == 'donation' ? 'Barang Donasi' : ($request->category ?? 'Umum'),
            'price' => $request->type == 'donation' ? 0 : $request->price,
            'images' => $imagePaths,
            'description' => $request->description,
            'defect_detail' => $request->defect_detail,
            'usage_duration' => $request->usage_duration,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Barang berhasil diupload, menunggu persetujuan admin!');
    }

    public function getByCategory($category)
    {
        $products = Product::where('category', $category)
                            ->whereIn('status', ['pending', 'approved', 'active', 'available'])
                            ->with(['user'])
                            ->latest()
                            ->get();
        
        return response()->json([
            'category' => $category,
            'products' => $products
        ]);
    }

    public function category($categoryName)
    {
        $products = Product::whereIn('status', ['approved', 'active', 'available'])
                            ->where('category', $categoryName)
                            ->latest()
                            ->get();

        return view('category_view', compact('products', 'categoryName'));
    }

    public function donasi() 
    {
        //Ambil data barang donasi
        $products = \App\Models\Product::where(function($query) {
                        $query->where('category', 'Barang Donasi')
                              ->orWhere('type', 'donation');
                    })
                    ->whereIn('status', ['approved', 'active', 'available']) 
                    ->latest()
                    ->get();

        //Ambil data bukti donasi
        $donationProofs = \App\Models\DonationProof::latest()->get();

        return view('donasi', compact('products', 'donationProofs'));
    }

    /**
     * Fitur pencarian produk
     */
    public function search(Request $request) 
    {
        $query = $request->input('query');
        
        $products = \App\Models\Product::with('user')
                    ->where('name', 'LIKE', "%{$query}%")
                    ->whereIn('status', ['approved', 'active','available'])
                    ->get()
                    ->map(function ($product) {
                        if (is_string($product->images)) {
                            $product->images = json_decode($product->images, true) ?: [];
                        }
                        return $product;
                    });
        
        return response()->json(['products' => $products]);
    }

   public function showKategori()
{
    $products = Product::whereIn('status', ['approved', 'active', 'pending', 'available'])
                        ->with('user')
                        ->latest()
                        ->get()
                        ->map(function ($product) {
                            if (is_string($product->images)) {
                                $product->images = json_decode($product->images, true) ?: [];
                            }
                            return $product;
                        });

    return view('kategori', compact('products'));
}
}