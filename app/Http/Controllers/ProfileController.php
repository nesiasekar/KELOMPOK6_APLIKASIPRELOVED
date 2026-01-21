<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Product;
use App\Models\Transaction; 
use App\Models\Review;

class ProfileController extends Controller
{
    /**
     * Menampilkan formulir profil pengguna
     */
    public function dashboard(Request $request): View
    {
        $user = $request->user();

        return view('profile.dashboard', [
            'user' => $user,
            'boughtHistory' => Transaction::where('buyer_id', $user->id)->with('product')->latest()->get(),
            'soldHistory' => Transaction::where('seller_id', $user->id)->with('product')->latest()->get(),
            'myProducts' => Product::where('user_id', $user->id)
                ->where('status', '!=', 'sold')
                ->latest()
                ->get(),
                
            'mySoldProducts' => Product::where('user_id', $user->id)->where('status', 'sold')->latest()->get(),
            'reviews' => Review::where('seller_id', $user->id)->with('buyer')->latest()->get(),
            'returnCount' => Transaction::where('buyer_id', $user->id)
                ->whereIn('status', ['pending_return', 'approved_return'])
                ->count(),
        ]);
    }

    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Memperbarui informasi profil pengguna
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Hapus akun pengguna
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function index() {
    $products = Product::active()->latest()->get(); 
    return view('home', compact('products'));
    }

    public function category($category) {
        $products = Product::active()->where('category', $category)->get();
        return view('category', compact('products'));
    }

    public function markAsSold($id): RedirectResponse
    {
        //Mencari produk berdasarkan ID
        $product = Product::findOrFail($id);

        if (Auth::id() !== $product->user_id) {
            return back()->with('error', 'Anda tidak memiliki akses untuk aksi ini!');
        }

        //Update status produk
        $product->update([
            'status' => 'sold'
        ]);

        return back()->with('status', 'Barang telah dipindahkan ke daftar terjual!');
    }
}