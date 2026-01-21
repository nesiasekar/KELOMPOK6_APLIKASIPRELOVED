<?php

namespace App\Http\Controllers;

use App\Models\Product; 
use App\Models\Transaction; 
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $products = Product::where('status', 'pending')->get();

        $pendingReturns = Transaction::with(['product', 'buyer'])
                            ->where('status', 'pending_return')
                            ->get();

        return view('admin.index', compact('products', 'pendingReturns'));
    }

    public function approve($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['status' => 'active']);
        $product->save();

        return back()->with('success', 'Barang berhasil di-approve!');
    }

    public function reject($id)
    {
        $product = Product::findOrFail($id);
        $product->status = 'rejected';
        $product->save();

        return back()->with('error', 'Barang telah ditolak');
    }
}