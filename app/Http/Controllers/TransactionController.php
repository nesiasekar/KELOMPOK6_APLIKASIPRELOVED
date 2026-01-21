<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'buyer_id' => 'required|exists:users,id',
            'total_price' => 'required|numeric'
        ]);

        $transaction = Transaction::create([
            'product_id'  => $request->product_id,
            'buyer_id'    => $request->buyer_id,
            'seller_id'   => Auth::id(), 
            'total_price' => $request->total_price,
            'status'      => 'success', 
        ]);

        $product = Product::find($request->product_id);
        $product->update(['status' => 'sold']);

        return response()->json([
            'message' => 'Deal berhasil! Barang telah masuk ke history pembeli',
            'transaction' => $transaction
        ]);
    }

    public function requestReturn(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required',
            'return_proof_photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $transaction = Transaction::findOrFail($id);
        
        $photoPath = null;
        if ($request->hasFile('return_proof_photo')) {
            $photoPath = $request->file('return_proof_photo')->store('return_proofs', 'public');
        }

        $transaction->update([
            'status' => 'pending_return',
            'return_reason' => $request->reason,
            'return_proof_photo' => $photoPath
        ]);

        return back()->with('success', 'Permintaan return telah dikirim ke Admin');
    }

    public function verifyReturnByAdmin($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->update([
            'status' => 'approved_return'
        ]);

        return back()->with('success', 'Return diverifikasi! Pembeli sekarang dapat menghubungi penjual');
    }

    public function confirmReturn($id)
    {
        $transaction = Transaction::findOrFail($id);

        if (Auth::id() !== $transaction->seller_id) {
            abort(403);
        }

        $transaction->update([
            'status' => 'returned_success'
        ]);

        $product = Product::find($transaction->product_id);
        $product->update([
            'status' => 'active','available'
        ]);

        $product->touch();
        \Illuminate\Support\Facades\Artisan::call('cache:clear');

        return back()->with('success', 'Barang telah diterima kembali dan otomatis dipajang ulang!');
    }

    public function rejectReturn($id)
    {
        $transaction = Transaction::findOrFail($id);
        
        $transaction->update([
            'status' => 'success',
            'return_reason' => $transaction->return_reason . "(Ditolak Penjual)"
        ]);

        return redirect()->route('chat.home')->with('error', 'Permintaan return ditolak');
    }
}