<div x-data="{ tab: 'bought' }" class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm">
    <div class="flex border-b bg-gray-50/50">
        <button @click="tab = 'bought'" :class="tab === 'bought' ? 'border-b-2 border-[#5066B3] text-[#5066B3]' : 'text-gray-500'" class="flex-1 px-4 py-3 text-xs font-bold uppercase tracking-widest transition">Dibeli</button>
        <button @click="tab = 'selling'" :class="tab === 'selling' ? 'border-b-2 border-[#5066B3] text-[#5066B3]' : 'text-gray-500'" class="flex-1 px-4 py-3 text-xs font-bold uppercase tracking-widest transition">Barang Jualan</button>
        <button @click="tab = 'sold'" :class="tab === 'sold' ? 'border-b-2 border-[#5066B3] text-[#5066B3]' : 'text-gray-500'" class="flex-1 px-4 py-3 text-xs font-bold uppercase tracking-widest transition">Terjual</button>
        <button @click="tab = 'reviews'" :class="tab === 'reviews' ? 'border-b-2 border-[#5066B3] text-[#5066B3]' : 'text-gray-500'" class="flex-1 px-4 py-3 text-xs font-bold uppercase tracking-widest transition">Ulasan</button>
    </div>

    <div class="p-4">
        <div x-show="tab === 'bought'" class="space-y-4">
    @forelse($boughtHistory as $item)
        <div class="flex flex-col p-4 border rounded-2xl hover:bg-gray-50 transition shadow-sm bg-white">
            <div class="flex items-center gap-5">
                <img src="{{ asset('storage/' . ($item->product->images[0] ?? 'default.png')) }}" 
                     class="w-20 h-20 rounded-2xl object-cover shadow-sm border border-gray-100">
                
                <div class="flex-1">
                    <h4 class="text-base font-black text-gray-800 tracking-tight">{{ $item->product->name }}</h4>
                    <p class="text-[#5066B3] font-black text-sm mt-0.5">
                        Rp{{ number_format($item->total_price, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="mt-4 flex gap-2 border-t pt-4">
                @if($item->status == 'success')
                    @php
                        $sudahReview = \App\Models\Review::where('transaction_id', $item->id)
                                                         ->where('buyer_id', auth()->id())
                                                         ->exists();
                    @endphp

                    @if($sudahReview)
                        <span class="text-[10px] font-black uppercase text-green-600 bg-green-50 px-4 py-2 rounded-xl border border-green-100 flex items-center gap-2">
                            <i class="fas fa-check-circle"></i> Terima Kasih Atas Ulasannya!
                        </span>
                    @else
                        <button onclick="bukaModalReturn({{$item->id}})" 
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl font-black text-[9px] uppercase tracking-wider shadow-sm transition">
                            Ajukan Return
                        </button>
                        <button onclick="bukaModalReview({{ $item->id }})" 
                            class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-xl font-black text-[9px] uppercase tracking-wider shadow-sm transition">
                            Beri Ulasan
                        </button>
                    @endif

                @elseif($item->status == 'pending_return')
                    <span class="text-[9px] font-black uppercase text-orange-500 bg-orange-50 px-3 py-1.5 rounded-lg border border-orange-100">
                        Menunggu Verifikasi Admin
                    </span>

                @elseif($item->status == 'approved_return')
                    <a href="{{ route('chat.show', $item->seller_id) }}?product_id={{ $item->product_id }}" 
                        class="bg-[#5066B3] text-white px-3 py-1.5 rounded-lg font-black text-[9px] uppercase tracking-wider shadow-sm transition">
                        Chat Penjual (Bahas Return)
                    </a>

                @elseif($item->status == 'returned_success' || $item->status == 'returned_completed')
                    <span class="text-[9px] font-black uppercase text-gray-400 bg-gray-100 px-3 py-1.5 rounded-lg border border-gray-200">
                        Barang Dikembalikan
                    </span>
                @endif
            </div>
        </div>
    @empty
        <div class="text-center py-10 text-gray-400 italic text-sm">Belum ada barang yang kamu beli</div>
    @endforelse
</div>

    <div x-show="tab === 'selling'" class="space-y-4">
    <h5 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 flex items-center gap-2 px-2">
        <span class="w-2 h-2 bg-yellow-400 rounded-full animate-pulse"></span> Sedang Dipajang
    </h5>
    @forelse($myProducts as $product)
        <div class="flex items-center justify-between p-4 border rounded-2xl bg-white shadow-sm hover:border-[#5066B3] transition group">
            <div class="flex items-center gap-5">
                <img src="{{ asset('storage/' . ($product->images[0] ?? 'default.png')) }}" 
                     class="w-24 h-24 rounded-2xl object-cover shadow-sm">
                <div>
                    <h4 class="text-base font-black text-gray-800">{{ $product->name }}</h4>
                    <p class="text-[#5066B3] font-black text-sm">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
            </div>
            
            <form action="{{ route('profile.product.sold', $product->id) }}" method="POST">
                @csrf
                <button type="submit" onclick="return confirm('Apakah transaksi barang ini sudah selesai?')" 
                    class="bg-[#5066B3] hover:bg-pink-500 text-white px-4 py-2 rounded-xl text-[9px] font-black uppercase transition-all shadow-sm">
                    Pesanan Selesai
                </button>
            </form>
        </div>
    @empty
        <div class="text-center py-10">
            <p class="text-sm text-gray-400 font-medium italic">Tidak ada barang yang sedang dipajang</p>
        </div>
    @endforelse
</div>

        <div x-show="tab === 'sold'" class="space-y-4">
            @forelse($mySoldProducts as $soldItem)
                <div class="flex items-center gap-4 p-3 border border-dashed rounded-xl bg-gray-50/50">
                    <img src="{{ asset('storage/' . ($soldItem->images[0] ?? 'default.png')) }}" class="w-24 h-24 rounded-lg object-cover grayscale">
                    
                    <div class="flex-1" x-data="{ showDetail: false }">
                        <h4 class="text-sm font-bold text-gray-400">{{ $soldItem->name }}</h4>
                        
                        @php
                            $transaction = \App\Models\Transaction::where('product_id', $soldItem->id)->latest()->first();
                        @endphp

                        @if($transaction && ($transaction->status == 'pending_return' || $transaction->status == 'approved_return'))
                            <div class="mt-1 flex flex-col gap-2">
                                <button @click="showDetail = true" class="w-fit text-[9px] bg-orange-100 text-orange-600 px-2 py-0.5 rounded-full font-black uppercase flex items-center gap-1 hover:bg-orange-200 transition">
                                    Info Return (Klik Detail Kerusakan)
                                </button>
                                
                                @if($transaction->status == 'approved_return')
                                    <p class="text-[8px] text-blue-500 italic font-bold">Admin sudah setuju! Tunggu barang dikirim balik atau cek chat</p>
                                @endif
                            </div>

                            <div x-show="showDetail" x-cloak class="fixed inset-0 bg-black/60 z-[9999] flex items-center justify-center p-4 backdrop-blur-sm">
                                <div class="bg-white rounded-[2rem] p-6 w-full max-w-sm shadow-2xl text-left border border-orange-100">
                                    <h3 class="font-black text-gray-800 text-xs mb-4 uppercase tracking-widest text-orange-600">Bukti Kerusakan dari Pembeli</h3>
                                    
                                    <div class="space-y-4">
                                        @if($transaction->return_proof_photo)
                                            <img src="{{ asset('storage/' . $transaction->return_proof_photo) }}" class="w-full h-48 object-cover rounded-2xl border-4 border-gray-50 shadow-sm">
                                        @endif
                                        <div class="bg-gray-50 p-3 rounded-xl">
                                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Alasan Pembeli:</p>
                                            <p class="text-xs text-gray-600 italic leading-relaxed">"{{ $transaction->return_reason }}"</p>
                                        </div>
                                    </div>

                                    <a href="{{ route('chat.show', $transaction->buyer_id) }}?product_id={{ $transaction->product_id }}" 
                                        class="w-full mt-6 py-3 bg-[#5066B3] text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-indigo-100 transition hover:bg-indigo-700 text-center block">
                                        Mengerti & Diskusi di Chat
                                    </a>
                                </div>
                            </div>
                        @else
                            <span class="text-[9px] bg-green-100 text-green-600 px-2 py-0.5 rounded-full font-black uppercase">
                                Berhasil Terjual
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-10">
                    <p class="text-sm text-gray-400 font-medium italic">Belum ada barang yang terjual</p>
                </div>
            @endforelse
        </div>

        <div x-show="tab === 'reviews'" class="space-y-4">
            <h5 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 flex items-center gap-2 px-2">
                <span class="w-2 h-2 bg-yellow-400 rounded-full"></span> Feedback dari Pembeli
            </h5>

            @forelse($reviews as $review)
                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm hover:border-[#5066B3] transition group">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-indigo-50 flex items-center justify-center text-[#5066B3] font-bold text-xs">
                                {{ substr($review->buyer->name, 0, 1) }}
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-gray-800">{{ $review->buyer->name }}</h4>
                                <p class="text-[10px] text-gray-400">{{ $review->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        
                        <div class="flex text-yellow-400 text-[10px]">
                            @for($i=1; $i<=5; $i++)
                                <span>{{ $i <= $review->rating ? '⭐' : '☆' }}</span>
                            @endfor
                        </div>
                    </div>
                    
                    <p class="text-xs text-gray-600 leading-relaxed italic mb-3">
                        "{{ $review->comment }}"
                    </p>

                    @if($review->image)
                        <div class="relative w-20 h-20">
                            <img src="{{ asset('storage/' . $review->image) }}" 
                                 class="w-full h-full object-cover rounded-xl border-2 border-gray-50 shadow-sm">
                        </div>
                    @endif
                </div>
            @empty
                <div class="flex flex-col items-center justify-center py-12 text-center opacity-50">
                    <p class="text-xs text-gray-400 font-medium italic">Belum ada ulasan dari pembeli</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<div id="modalReturn" style="display:none;" class="fixed inset-0 bg-black/60 z-[999] flex items-center justify-center p-4 backdrop-blur-sm">
    <div class="bg-white rounded-3xl p-6 w-full max-w-md shadow-2xl">
        <h3 class="font-black text-gray-800 text-lg mb-4 flex items-center gap-2">
            <i class="fas fa-exclamation-triangle text-red-500"></i> Detail Pengembalian
        </h3>
        <form id="formReturn" action="" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Alasan / Detail Kerusakan</label>
                <textarea name="reason" required class="w-full border-gray-100 bg-gray-50 rounded-2xl text-sm focus:ring-[#5066B3] p-3" placeholder="Jelaskan detail kerusakan..."></textarea>
            </div>
            <div class="mb-6">
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Upload Foto Bukti</label>
                <input type="file" name="return_proof_photo" required class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#5066B3] file:text-white">
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="tutupModal()" class="flex-1 py-3 bg-gray-100 text-gray-500 rounded-2xl font-bold text-sm">Batal</button>
                <button type="submit" class="flex-1 py-3 bg-red-500 text-white rounded-2xl font-bold text-sm shadow-lg shadow-red-200">Kirim Bukti</button>
            </div>
        </form>
    </div>
</div>

<div id="modalReview" style="display:none;" class="fixed inset-0 bg-black/60 z-[999] flex items-center justify-center p-4 backdrop-blur-sm">
    <div class="bg-white rounded-3xl p-6 w-full max-w-md shadow-2xl">
        <h3 class="font-black text-gray-800 text-lg mb-4 flex items-center gap-2">
            <i class="fas fa-star text-yellow-400"></i> Beri Ulasan Penjual
        </h3>
        <form action="{{ route('review.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="transaction_id" id="review_transaction_id">
            
            <div class="mb-4">
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Rating Bintang</label>
                <select name="rating" required class="w-full border-gray-100 bg-gray-50 rounded-2xl text-sm focus:ring-[#5066B3] p-3">
                    <option value="5">⭐⭐⭐⭐⭐ (Sangat Puas)</option>
                    <option value="4">⭐⭐⭐⭐ (Puas)</option>
                    <option value="3">⭐⭐⭐ (Cukup)</option>
                    <option value="2">⭐⭐ (Buruk)</option>
                    <option value="1">⭐ (Sangat Buruk)</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Komentar</label>
                <textarea name="comment" required class="w-full border-gray-100 bg-gray-50 rounded-2xl text-sm focus:ring-[#5066B3] p-3" placeholder="Bagaimana pengalaman belanja anda?"></textarea>
            </div>

            <div class="mb-6">
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Foto Produk (Opsional)</label>
                <input type="file" name="image" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#5066B3] file:text-white">
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="tutupModalReview()" class="flex-1 py-3 bg-gray-100 text-gray-500 rounded-2xl font-bold text-sm">Batal</button>
                <button type="submit" class="flex-1 py-3 bg-yellow-400 text-white rounded-2xl font-bold text-sm shadow-lg shadow-yellow-100">Kirim Ulasan</button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaModalReturn(id) {
    document.getElementById('formReturn').action = "/transaction/" + id + "/return";
    document.getElementById('modalReturn').style.display = 'flex';
}

function tutupModal() {
    document.getElementById('modalReturn').style.display = 'none';
}

function bukaModalReview(id) {
    document.getElementById('review_transaction_id').value = id;
    document.getElementById('modalReview').style.display = 'flex';
}
function tutupModalReview() {
    document.getElementById('modalReview').style.display = 'none';
}
</script>