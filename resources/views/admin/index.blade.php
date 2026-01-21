<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Admin Dashboard - Loopin'</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F8F9FC] text-slate-800">
    <nav class="h-24 bg-white border-b border-slate-100 flex items-center justify-between px-12 sticky top-0 z-50 backdrop-blur-md bg-white/90">
        <div class="flex items-center gap-4">
            <div class="h-12 w-12 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-100">
                <span class="text-white font-bold text-2xl">L</span>
            </div>
            <div>
                <span class="text-2xl font-black tracking-tighter text-slate-900 block leading-none">Loopin'</span>
                <span class="text-[10px] font-black text-indigo-600 uppercase tracking-widest">Admin Central</span>
            </div>
        </div>

        <div class="flex items-center gap-8">
            <div class="text-right hidden sm:block">
                <p class="text-xs font-black uppercase text-slate-900 leading-none">{{ auth()->user()->name }}</p>
                <p class="text-[10px] font-bold text-green-500 uppercase mt-1">Online Access</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-6 py-3 bg-slate-900 text-white text-[10px] font-black rounded-xl hover:bg-slate-800 transition-all uppercase tracking-widest">Logout</button>
            </form>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-8 lg:p-12 space-y-12">
        <section x-data="{ open: false }">
            <div class="bg-white p-10 rounded-[3rem] shadow-sm border border-slate-50 relative overflow-hidden">
                <div class="flex justify-between items-center relative z-10">
                    <h2 class="text-2xl font-black text-slate-900">Monthly Donation Report</h2>
                    <button @click="open = !open" type="button" class="px-8 py-4 bg-pink-500 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-pink-600 transition-all">
                        <span x-text="open ? 'Close' : '+ Create Report'"></span>
                    </button>
                </div>

                <div x-show="open" x-transition x-cloak class="mt-10 pt-10 border-t border-slate-100">
                    @if ($errors->any())
                        <div class="bg-red-50 text-red-500 p-4 rounded-2xl mb-6 text-xs font-bold">
                            <p class="mb-2">Aduh Nes, ada yang salah nih:</p>
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('admin.donation_proof.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Period</label>
                                <input type="month" name="distribution_date" required class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 text-sm font-bold focus:ring-2 focus:ring-pink-500">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Documentation</label>
                                <input type="file" name="proof_image" required class="w-full text-xs text-slate-500 file:mr-4 file:py-3 file:px-6 file:rounded-full file:border-0 file:bg-pink-50 file:text-pink-600">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Notes</label>
                                <input type="text" name="notes" class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 text-sm font-bold focus:ring-2 focus:ring-pink-500" placeholder="Summary...">
                            </div>
                            <div class="md:col-span-3">
                                <button type="submit" class="w-full py-5 bg-slate-900 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl hover:bg-slate-800 transition-all">
                                    Publish Official Report
                                </button>
                            </div>
                        </div>
                    </form> 
                </div>
            </div>
        </section>

        <section x-data="{ openNotif: false }">
            <div class="bg-white p-10 rounded-[3rem] shadow-sm border border-slate-50 relative overflow-hidden">
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-indigo-50 rounded-full blur-3xl opacity-50 pointer-events-none"></div>

                <div class="flex justify-between items-center relative z-10">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900">Broadcast Notification</h2>
                        <p class="text-slate-400 text-sm font-medium mt-1">Send collection details to all active donors.</p>
                    </div>
                    <button @click="openNotif = !openNotif" type="button" class="px-8 py-4 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100">
                        <span x-text="openNotif ? 'Close' : '📢 Blast Message'"></span>
                    </button>
                </div>

                <div x-show="openNotif" x-transition x-cloak class="mt-10 pt-10 border-t border-slate-100 relative z-10">
                    <form action="{{ route('admin.blast.donasi') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2 md:col-span-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Notification Title</label>
                                <input type="text" name="title" value="Info Pengumpulan Barang Donasi" class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 text-sm font-bold focus:ring-2 focus:ring-indigo-500 text-slate-800">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Location (Room)</label>
                                <input type="text" name="lokasi" placeholder="e.g. Ruang 2101" required class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 text-sm font-bold focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Date</label>
                                    <input type="text" name="tanggal" placeholder="e.g. 15 Feb 2026" required class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 text-sm font-bold focus:ring-2 focus:ring-indigo-500">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Time</label>
                                    <input type="text" name="jam" placeholder="e.g. 10.00 - 15.00" required class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 text-sm font-bold focus:ring-2 focus:ring-indigo-500">
                                </div>
                            </div>
                            <div class="space-y-2 md:col-span-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Additional Message</label>
                                <textarea name="pesan" rows="2" class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 text-sm font-bold focus:ring-2 focus:ring-indigo-500 resize-none">Halo! Ini detail jadwal pengumpulan barang donasi kamu:</textarea>
                            </div>
                            <div class="md:col-span-2">
                                <button type="submit" onclick="return confirm('Send notification to all donors?')" class="w-full py-5 bg-slate-900 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl hover:bg-slate-800 transition-all flex items-center justify-center gap-2">
                                    <span>🚀 Send Blast Notification</span>
                                </button>
                            </div>
                        </div>
                    </form> 
                </div>
            </div>
        </section>

        <section class="space-y-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-black text-slate-900">Product Verification Queue</h2>
                    <p class="text-slate-400 text-sm font-medium mt-1">Review new submissions from community sellers</p>
                </div>
                <div class="flex gap-4">
                    <span class="px-4 py-2 bg-white border border-slate-100 rounded-xl text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $products->where('status', 'pending')->count() }} Waiting</span>
                </div>
            </div>

            <div class="bg-white rounded-[3rem] shadow-[0_20px_60px_rgba(0,0,0,0.02)] border border-slate-50 overflow-hidden text-center">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-50 text-center">
                            <th class="px-12 py-8 text-[11px] font-black text-slate-400 uppercase tracking-widest">Product Info</th>
                            <th class="px-12 py-8 text-[11px] font-black text-slate-400 uppercase tracking-widest text-center">Type</th>
                            <th class="px-12 py-8 text-[11px] font-black text-slate-400 uppercase tracking-widest">Value</th>
                            <th class="px-12 py-8 text-[11px] font-black text-slate-400 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($products as $product)
                        <tr class="group hover:bg-indigo-50/20 transition-all duration-300">
                            <td class="px-12 py-10">
                                <div class="flex items-center gap-8 text-left">
                                    <div class="h-24 w-24 rounded-[2rem] overflow-hidden shadow-xl border-4 border-white group-hover:rotate-2 transition-transform">
                                        <img src="{{ asset('storage/'.($product->images[0] ?? 'no-image.png')) }}" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <h4 class="font-black text-slate-800 text-base leading-none mb-2">{{ $product->name }}</h4>
                                        <div class="flex items-center gap-2">
                                            <div class="h-1.5 w-1.5 rounded-full bg-indigo-500"></div>
                                            <p class="text-[11px] font-bold text-slate-400">Seller: {{ $product->user->name }}</p>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-12 py-10 text-center">
                                <span class="px-5 py-2 {{ $product->type == 'donation' ? 'bg-pink-50 text-pink-500' : 'bg-indigo-50 text-indigo-500' }} rounded-2xl text-[10px] font-black uppercase tracking-[0.1em]">
                                    {{ $product->type }}
                                </span>
                            </td>
                            <td class="px-12 py-10">
                                <p class="text-lg font-black text-slate-900 leading-none">
                                    {{ $product->price > 0 ? 'Rp '.number_format($product->price, 0, ',', '.') : 'FREE' }}
                                </p>
                                <p class="text-[10px] font-bold text-slate-300 uppercase mt-2 tracking-widest">{{ $product->status }}</p>
                            </td>
                            <td class="px-12 py-10">
                                <div class="flex justify-end gap-3">
                                    <form action="{{ route('admin.approve', $product->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="bg-indigo-600 text-white h-14 px-8 rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all active:scale-95">Approve</button>
                                    </form>
                                    <form action="{{ route('admin.reject', $product->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="bg-white border border-slate-200 text-slate-300 h-14 w-14 rounded-2xl flex items-center justify-center hover:text-red-500 hover:border-red-100 hover:bg-red-50 transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-32 text-center text-slate-300 font-black">No verification requests.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="space-y-8" x-data="{ imgOpen: false, imgUrl: '' }">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-black text-slate-900">Return Verification Queue</h2>
                    <p class="text-slate-400 text-sm font-medium mt-1">Mediate buyer return requests with proof documentation.</p>
                </div>
                <div class="flex gap-4">
                    <span class="px-4 py-2 bg-white border border-slate-100 rounded-xl text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ count($pendingReturns) }} Requests</span>
                </div>
            </div>

            <div class="bg-white rounded-[3rem] shadow-[0_20px_60px_rgba(0,0,0,0.02)] border border-slate-50 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-50">
                            <th class="px-12 py-8 text-[11px] font-black text-slate-400 uppercase tracking-widest">Buyer & Item</th>
                            <th class="px-12 py-8 text-[11px] font-black text-slate-400 uppercase tracking-widest">Damage Reason</th>
                            <th class="px-12 py-8 text-[11px] font-black text-slate-400 uppercase tracking-widest text-center">Evidence</th>
                            <th class="px-12 py-8 text-[11px] font-black text-slate-400 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($pendingReturns as $tr)
                        <tr class="group hover:bg-red-50/20 transition-all">
                            <td class="px-12 py-10">
                                <div class="flex items-center gap-6">
                                    <img src="{{ asset('storage/'.($tr->product->images[0] ?? 'no-image.png')) }}" class="h-16 w-16 rounded-2xl object-cover shadow-md">
                                    <div>
                                        <p class="text-sm font-black text-slate-800 leading-none">{{ $tr->buyer->name }}</p>
                                        <p class="text-[10px] font-bold text-slate-400 mt-2 uppercase tracking-widest">Item: {{ $tr->product->name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-12 py-10">
                                <p class="text-xs font-bold text-slate-600 italic leading-relaxed max-w-xs">"{{ $tr->return_reason }}"</p>
                            </td>
                            <td class="px-12 py-10 text-center">
                                @if($tr->return_proof_photo)
                                    <button @click="imgOpen = true; imgUrl = '{{ asset('storage/' . $tr->return_proof_photo) }}'" 
                                            class="text-pink-500 font-black text-[10px] uppercase tracking-widest hover:underline">
                                        Check Evidence
                                    </button>
                                @else
                                    <span class="text-slate-300 text-[10px] font-black uppercase tracking-widest">No Photo</span>
                                @endif
                            </td>
                            <td class="px-12 py-10">
                                <div class="flex justify-end">
                                    <form action="{{ route('transactions.verify-return', $tr->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-pink-500 text-white h-12 px-6 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-pink-100 hover:bg-pink-600 transition-all active:scale-95">Verify Return</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-24 text-center text-slate-300 font-black">No pending return requests</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div x-show="imgOpen" x-cloak class="fixed inset-0 bg-slate-900/90 z-[9999] flex items-center justify-center p-8 backdrop-blur-sm" @click.self="imgOpen = false">
                <div class="relative max-w-2xl w-full">
                    <button @click="imgOpen = false" class="absolute -top-12 right-0 text-white font-black text-xs uppercase tracking-widest bg-white/20 px-4 py-2 rounded-xl">Close Preview</button>
                    <img :src="imgUrl" class="w-full rounded-[2rem] shadow-2xl border-4 border-white/10">
                </div>
            </div>
        </section>
    </main>

    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed bottom-10 right-10 bg-slate-900 text-white px-8 py-4 rounded-2xl shadow-2xl flex items-center gap-4 z-[9999]">
        <span class="text-green-400">✅</span>
        <span class="text-xs font-bold uppercase tracking-widest">{{ session('success') }}</span>
    </div>
    @endif
</body>
</html>