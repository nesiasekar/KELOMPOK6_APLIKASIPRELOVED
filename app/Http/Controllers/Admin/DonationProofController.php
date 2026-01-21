<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonationProof;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class DonationProofController extends Controller
{
    /**
     * Menyimpan bukti donasi yang diupload oleh Admin
     */
   public function store(Request $request)
    {
        $request->validate([
            'proof_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'distribution_date' => 'required',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            $imagePath = $request->file('proof_image')->store('donation_proofs', 'public');

            \App\Models\DonationProof::create([
                'admin_id'     => auth()->id(), 
                'proof_image'  => $imagePath,
                'month_period' => $request->distribution_date,
                'notes'        => $request->notes,
            ]);

            return back()->with('success', 'Bukti penyaluran donasi berhasil diupload!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal simpan: ' . $e->getMessage());
        }
    }

    //Jika ingin menghapus bukti donasi
    public function destroy($id)
    {
        $proof = DonationProof::findOrFail($id);

        //Hapus file fisik dari storage
        if (Storage::disk('public')->exists($proof->proof_image)) {
            Storage::disk('public')->delete($proof->proof_image);
        }

        //Hapus data dari database
        $proof->delete();
        return back()->with('success', 'Bukti donasi berhasil dihapus');
    }
}