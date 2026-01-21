<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-200">
                
                <div class="p-6 border-b text-white flex justify-between items-center" style="background-color: #5066B3;">
                    <h2 class="font-bold text-xl tracking-tight">Pesan Saya</h2>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                </div>

                <div class="divide-y divide-gray-100">
                    @forelse($chats as $user)
                        <a href="{{ route('chat.show', $user->id) }}" class="block p-4 hover:bg-pink-50 transition items-center flex gap-4">
                            <div class="w-14 h-14 bg-pink-200 rounded-full flex items-center justify-center text-[#5066B3] font-bold text-lg shadow-sm border-2 border-white">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-center">
                                    <h3 class="font-bold text-gray-800">{{ $user->name }}</h3>
                                    <span class="text-[10px] text-gray-400">Lihat Chat →</span>
                                </div>
                                <p class="text-sm text-gray-500 truncate">Klik untuk melanjutkan percakapan...</p>
                            </div>
                        </a>
                    @empty
                        <div class="p-20 text-center">
                            <div class="inline-block p-4 rounded-full bg-gray-100 mb-4 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                                </svg>
                            </div>
                            <p class="text-gray-500 font-medium">Belum ada percakapan</p>
                            <p class="text-sm text-gray-400">Hubungi penjual untuk mulai bertanya!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>