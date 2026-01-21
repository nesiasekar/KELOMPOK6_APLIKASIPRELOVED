<x-app-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> <div class="bg-[#F8F9FD] min-h-screen py-10 px-4 sm:px-12">
        <div class="max-w-6xl mx-auto">
            
            <div class="flex justify-between items-center mb-10">
                <a href="{{ route('dashboard') }}" class="group flex items-center gap-3 bg-white px-4 py-2 rounded-2xl shadow-sm border border-white hover:shadow-md transition-all">
                    <div class="w-8 h-8 bg-[#5066B3]/10 rounded-lg flex items-center justify-center text-[#5066B3] group-hover:bg-[#5066B3] group-hover:text-white transition-colors">
                        <i class="fas fa-arrow-left"></i>
                    </div>
                    <span class="text-xs font-black text-gray-500 uppercase tracking-widest">Kembali</span>
                </a>

                <div class="flex items-center gap-3 relative">
                    
                    <div x-data="{ showNotif: false }" class="relative z-50">
                        <button @click="showNotif = !showNotif" class="bg-white p-4 rounded-2xl shadow-sm text-gray-400 hover:text-[#5066B3] transition-all border border-white hover:shadow-md relative" title="Notifikasi">
                            <i class="fas fa-bell fa-lg"></i>
                            
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <span class="absolute top-3 right-3 w-2.5 h-2.5 bg-pink-500 rounded-full border-2 border-white"></span>
                            @endif
                        </button>

                        <div x-show="showNotif" @click.outside="showNotif = false" x-transition x-cloak
                             class="absolute top-16 right-0 w-80 bg-white rounded-[25px] shadow-[0_20px_60px_rgba(0,0,0,0.1)] border border-slate-50 overflow-hidden z-[100]">
                            
                            <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                                <span class="text-xs font-black text-gray-400 uppercase tracking-widest">Inbox</span>
                                <span class="text-[10px] font-bold text-[#5066B3] bg-[#5066B3]/10 px-2 py-1 rounded-lg">{{ auth()->user()->unreadNotifications->count() }} Baru</span>
                            </div>

                            <div class="max-h-[300px] overflow-y-auto">
                                @forelse(auth()->user()->unreadNotifications as $notification)
                                    <div class="p-5 border-b border-gray-50 hover:bg-gray-50 transition-colors relative group">
                                        <div class="flex items-start gap-3">
                                            <div class="w-8 h-8 rounded-full bg-pink-50 flex items-center justify-center flex-shrink-0 text-pink-500">
                                                <i class="fas fa-bullhorn text-xs"></i>
                                            </div>
                                            <div>
                                                <h4 class="text-sm font-black text-gray-800 leading-tight mb-1">{{ $notification->data['title'] ?? 'Info Admin' }}</h4>
                                                <p class="text-xs text-gray-500 mb-3 leading-relaxed">{{ $notification->data['pesan'] ?? 'Cek detail di bawah:' }}</p>
                                                
                                                <div class="bg-[#F8F9FD] p-3 rounded-xl border border-dashed border-gray-200">
                                                    <div class="flex items-center gap-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">
                                                        <i class="fas fa-map-marker-alt text-[#5066B3]"></i> {{ $notification->data['lokasi'] }}
                                                    </div>
                                                    <div class="flex items-center gap-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                                                        <i class="far fa-clock text-[#5066B3]"></i> {{ $notification->data['jam'] }}
                                                    </div>
                                                </div>

                                                <a href="{{ route('notif.read', $notification->id) }}" class="inline-block mt-3 text-[10px] font-black text-gray-300 hover:text-[#5066B3] uppercase tracking-widest transition-colors">
                                                    ✔ Tandai Dibaca
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="py-12 text-center">
                                        <i class="far fa-bell-slash text-gray-200 text-3xl mb-3 block"></i>
                                        <span class="text-xs font-bold text-gray-400">Tidak ada pesan baru</span>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="bg-white p-4 rounded-2xl shadow-sm text-gray-400 hover:text-[#5066B3] transition-all border border-white hover:shadow-md" title="Pengaturan Akun">
                        <i class="fas fa-cog fa-lg"></i>
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-white p-4 rounded-2xl shadow-sm text-gray-400 hover:text-red-500 transition-all border border-white hover:shadow-md" title="Keluar Akun">
                            <i class="fas fa-sign-out-alt fa-lg"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-[#5066B3] font-black text-2xl shadow-sm border border-gray-100 uppercase">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <h1 class="text-3xl font-black text-gray-800 tracking-tight italic">Halo, {{ $user->name }}!</h1>
                        <p class="text-[#5066B3] font-bold mt-1 uppercase text-[10px] tracking-[0.3em] opacity-70">Verified Member</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
                <div class="lg:col-span-2 bg-[#7392FF] rounded-[40px] p-10 shadow-xl relative overflow-hidden flex flex-col justify-center min-h-[280px] text-white">
                    <div class="relative z-10">
                        <h2 class="text-4xl font-black mb-4 leading-tight">Siap untuk beraktivitas hari ini?</h2>
                        <div class="flex flex-wrap gap-3 mt-4">
                            <span class="bg-white/10 backdrop-blur-md px-4 py-2 rounded-xl text-xs font-bold border border-white/20">
                                <i class="fas fa-shopping-bag mr-2"></i> {{ $boughtHistory->count() }} Pembelian
                            </span>
                            <span class="bg-white/10 backdrop-blur-md px-4 py-2 rounded-xl text-xs font-bold border border-white/20">
                                <i class="fas fa-store mr-2"></i> {{ $soldHistory->count() }} Penjualan
                            </span>
                        </div>
                    </div>
                    <div class="absolute -right-10 -top-10 w-48 h-48 bg-pink-400/20 rounded-full blur-3xl"></div>
                    <div class="absolute -left-10 -bottom-10 w-32 h-32 bg-white/5 rounded-full blur-2xl"></div>
                </div>

                <div class="flex flex-col gap-6">
                    <div class="bg-white p-6 rounded-[35px] shadow-sm flex items-center gap-6 border border-white hover:translate-y-[-8px] transition-all duration-300 cursor-pointer group">
                        <div class="w-16 h-16 bg-yellow-50 rounded-2xl flex items-center justify-center text-yellow-500 group-hover:bg-yellow-400 group-hover:text-white transition-all shadow-inner">
                            <i class="fas fa-star text-2xl"></i>
                        </div>
                        <div>
                            <span class="block text-lg font-black text-gray-800">Beri Ulasan</span>
                            <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Feedback Anda</span>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-[35px] shadow-sm flex items-center gap-6 border border-white hover:translate-y-[-8px] transition-all duration-300 cursor-pointer group relative">
                        <div class="w-16 h-16 bg-pink-50 rounded-2xl flex items-center justify-center text-pink-500 group-hover:bg-pink-500 group-hover:text-white transition-all shadow-inner">
                            <i class="fas fa-undo-alt text-2xl"></i>
                        </div>
                        <div>
                            <span class="block text-lg font-black text-gray-800">Return</span>
                            <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Pengembalian</span>
                        </div>
                        @if($returnCount > 0)
                            <span class="absolute top-5 right-8 bg-pink-600 text-white text-[10px] px-2.5 py-1 rounded-full font-black border-4 border-white shadow-lg animate-pulse">
                                {{ $returnCount }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[40px] p-10 shadow-sm border border-gray-50">
                <div class="flex items-center gap-4 mb-10">
                    <div class="w-1.5 h-8 bg-[#5066B3] rounded-full"></div>
                    <h3 class="text-xl font-black text-gray-800 tracking-tight italic">Riwayat Transaksi</h3>
                </div>
                
                @include('profile.partials.transaction-history')
            </div>
        </div>
    </div>
</x-app-layout>