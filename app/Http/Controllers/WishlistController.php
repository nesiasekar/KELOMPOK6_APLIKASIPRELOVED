<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function toggle(Product $product)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user = \App\Models\User::find(Auth::id());
        $result = $user->wishlists()->toggle($product->id);

        $isWishlisted = count($result['attached']) > 0;

        return response()->json([
            'status' => 'success',
            'isWishlisted' => $isWishlisted,
            'count' => $user->wishlists()->count()
        ]);
    }

    public function getWishlistedIds()
    {
        if (!Auth::check()) {
            return response()->json([]);
        }

        $user = Auth::user(); 
        
        return response()->json(Auth::user()->wishlists()->allRelatedIds());
    }
}