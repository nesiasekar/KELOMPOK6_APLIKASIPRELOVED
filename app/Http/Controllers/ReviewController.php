<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048', 
        ]);

        $transaction = Transaction::findOrFail($request->transaction_id);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('reviews', 'public');
        }

        Review::create([
            'transaction_id' => $transaction->id,
            'buyer_id' => Auth::id(), 
            'seller_id' => $transaction->seller_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'image' => $imagePath ?? '', 
        ]);
        
        return redirect()->route('profile.dashboard')->with('success', 'Terima kasih atas ulasannya!');
    }
}