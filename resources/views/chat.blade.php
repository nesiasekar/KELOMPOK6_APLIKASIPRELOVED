<x-app-layout>
    <style>
        [x-cloak] { display: none !important; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.3s ease-out; }
    </style>

    <div class="fixed inset-0 flex flex-col bg-gray-100" style="margin-top: 65px;" 
         x-data="chatSystem()" x-init="init()">
        
        <div class="w-full text-white shadow-lg z-10" style="background-color: #5066B3;">
            <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <a href="javascript:history.back()" class="p-2 hover:bg-white/20 rounded-full transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                    <div class="w-10 h-10 bg-pink-200 rounded-full flex items-center justify-center text-[#5066B3] font-bold shadow-sm">
                        {{ substr($receiverName, 0, 1) }}
                    </div>
                    <div>
                        <h2 class="font-bold text-lg leading-tight">{{ $receiverName }}</h2>
                        <p class="text-xs text-green-300 flex items-center gap-1">
                            <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span> Online
                        </p>
                    </div>
                </div>

                @if($product && auth()->id() == $product->user_id)
                <div x-data="{ localStatus: '{{ $product->status }}' }">
                    @php
                        $returnRequest = \App\Models\Transaction::where('product_id', $product->id)
                                            ->whereIn('status', ['pending_return', 'approved_return'])
                                            ->first();
                    @endphp

                    @if($returnRequest)
                        <div class="flex gap-2">
                            @if($returnRequest->status == 'pending_return')
                                <span class="bg-orange-500 text-white px-4 py-2 rounded-xl font-bold text-[10px] uppercase shadow-md flex items-center gap-2">
                                    <i class="fas fa-clock"></i> Menunggu Verifikasi Admin
                                </span>
                            @else
                                <form action="{{ route('transactions.confirm-return', $returnRequest->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Barang sudah diterima kembali?')" 
                                            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-xl font-bold text-[10px] uppercase shadow-md transition transform active:scale-95 flex items-center gap-2">
                                        <i class="fas fa-check-circle"></i> Konfirmasi Barang Kembali
                                    </button>
                                </form>
                            @endif
                        </div>
                    @else
                        <template x-if="localStatus !== 'sold'">
                            <button @click="prosesDeal()" 
                                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-xl font-bold text-sm shadow-md transition transform active:scale-95 flex items-center gap-2">
                                <i class="fas fa-handshake"></i>
                                Deal dengan Pembeli
                            </button>
                        </template>
                        <template x-if="localStatus === 'sold'">
                            <span class="bg-white/20 text-white px-4 py-2 rounded-xl font-bold text-sm border border-white/20">
                                Barang Terjual
                            </span>
                        </template>
                    @endif
                </div>
                @endif
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-4 md:p-8 space-y-4" id="chat-box" style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');">
            <div class="max-w-4xl mx-auto flex flex-col gap-4">
                @if($product && auth()->id() == $product->user_id && isset($returnRequest) && $returnRequest->status == 'approved_return')
                    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 text-center animate-fade-in shadow-sm">
                        <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest">Instruksi Pengembalian</p>
                        <p class="text-xs text-blue-800 mt-1">Admin menyetujui return! Silakan melakukan kesepakatan. Klik <b>Konfirmasi</b> jika sudah berhasil return</p>
                    </div>
                @endif

                <template x-for="msg in messages" :key="msg.id">
                    <div :class="msg.sender_id == authId ? 'justify-end' : 'justify-start'" class="flex w-full">
                        <div class="flex flex-col max-w-[75%] md:max-w-[60%]">
                            <span class="text-[10px] font-bold text-gray-500 mb-1 px-2 uppercase" 
                                  x-text="msg.sender_id == authId ? 'Anda' : '{{ $receiverName }}'"></span>
                            
                            <div :class="msg.sender_id == authId ? 'bg-[#FFC0CB] text-gray-800 rounded-2xl rounded-tr-none shadow-md' : 'bg-white text-gray-800 rounded-2xl rounded-tl-none shadow-md'" 
                                 class="p-4 border border-pink-100">
                                
                                <template x-if="msg.product_id && msg.product">
                                    <div class="mb-3 p-2 bg-white/50 rounded-xl border border-pink-200 flex items-center gap-3">
                                        <img :src="'/storage/' + (msg.product.images[0] ?? 'default.png')" class="w-10 h-10 rounded-lg object-cover shadow-sm">
                                        <div class="flex-1 text-left">
                                            <h5 class="text-[10px] font-bold text-gray-800" x-text="msg.product.name"></h5>
                                            <p class="text-[9px] text-gray-500 font-bold" x-text="'Rp' + new Intl.NumberFormat('id-ID').format(msg.product.price)"></p>
                                        </div>
                                    </div>
                                </template>

                                <p x-text="msg.message" class="text-sm md:text-base"></p>
                                <span class="text-[9px] opacity-50 mt-2 block text-right" 
                                      x-text="new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="bg-white border-t border-gray-200 p-4 shadow-[0_-4px_10px_rgba(0,0,0,0.05)]">
            <div class="max-w-4xl mx-auto">
                @if($product)
                <div x-show="showProductContext" x-transition class="mb-3 p-3 bg-white border border-gray-100 rounded-2xl shadow-sm flex items-center gap-4 relative animate-fade-in">
                    <button type="button" @click="showProductContext = false" class="absolute top-2 right-3 text-gray-300 hover:text-red-400">
                        <i class="fas fa-times-circle text-lg"></i>
                    </button>
                    <img src="{{ asset('storage/' . ($product->images[0] ?? 'default.png')) }}" class="w-12 h-12 rounded-xl object-cover border border-gray-50 shadow-sm">
                    <div class="flex-1 text-left">
                        <p class="text-[9px] font-black text-[#5066B3] uppercase tracking-[0.2em]">Tertarik pada:</p>
                        <h5 class="text-xs font-bold text-gray-800">{{ $product->name }}</h5>
                        <p class="text-[10px] text-gray-400 font-bold">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                    <input type="hidden" id="context_product_id" value="{{ $product->id }}">
                </div>
                @endif

                <form @submit.prevent="send()" class="flex items-center gap-3 bg-gray-50 border border-gray-300 rounded-full px-4 py-2 focus-within:border-pink-400 transition-all">
                    <input type="text" x-model="newMessage" class="flex-1 bg-transparent border-none focus:ring-0 text-sm text-gray-700" placeholder="Ketik pesan...">
                    <button type="submit" class="p-2 rounded-full text-white transition transform active:scale-90" style="background-color: #5066B3;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function chatSystem() {
            return {
                messages: [],
                newMessage: '',
                receiverId: {{ $receiverId }},
                authId: {{ auth()->id() }},
                showProductContext: true,

                init() {
                    @if($product)
                        this.newMessage = "Halo, saya tertarik dengan {{ $product->name }}. Apakah masih tersedia?";
                    @endif
                    this.fetchMessages();
                    if (window.Echo) {
                        window.Echo.private(`chat.${this.authId}`).listen('MessageSent', (e) => {
                            if(e.message.sender_id == this.receiverId) {
                                this.messages.push(e.message);
                                this.scrollToBottom();
                            }
                        });
                    }
                },
                fetchMessages() {
                    fetch(`/messages/${this.receiverId}`).then(res => res.json()).then(data => {
                        this.messages = data;
                        this.scrollToBottom();
                    });
                },
                send() {
                    if (!this.newMessage.trim()) return;
                    const productId = document.getElementById('context_product_id')?.value;
                    fetch('/messages', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ 
                            receiver_id: this.receiverId, 
                            message: this.newMessage,
                            product_id: this.showProductContext ? productId : null 
                        })
                    }).then(res => res.json()).then(data => {
                        this.messages.push(data.message);
                        this.newMessage = '';
                        this.scrollToBottom();
                    });
                },
                async prosesDeal() {
                    if (!confirm('Deal barang ini?')) return;
                    try {
                        const response = await fetch("/transactions/deal", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                product_id: "{{ $product->id ?? '' }}",
                                buyer_id: this.receiverId,
                                total_price: "{{ $product->price ?? 0 }}"
                            })
                        });
                        if (response.ok) {
                            alert('Berhasil! Barang sudah di-deal.');
                            window.location.reload();
                        } else {
                            alert('Gagal memproses transaksi.');
                        }
                    } catch (err) {
                        alert('Terjadi kesalahan koneksi.');
                    }
                },
                scrollToBottom() {
                    setTimeout(() => {
                        const box = document.getElementById('chat-box');
                        if (box) box.scrollTop = box.scrollHeight;
                    }, 100);
                }
            }
        }
    </script>
</x-app-layout>