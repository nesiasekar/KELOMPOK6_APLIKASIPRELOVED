<x-app-layout>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        [x-cloak] { display: none !important; }
        .modal-pencarian { z-index: 99999 !important; }
        .hero-swiper { width: 100%; height: 100%; border-radius: inherit; }
        .hero-swiper img { width: 100%; height: 100%; object-fit: cover; }
        .fixed.inset-0 { z-index: 9999 !important; }
        .blue-nav a.active-donasi { 
            color: #ffffff; 
            text-decoration: underline;
            font-weight: 800;
            border-radius: 12px;
        }

        .product-list-card {
            display: flex;
            align-items: center;
            background: white;
            border-radius: 25px;
            padding: 15px;
            border: 1px solid #f0f0f0;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }
        .product-list-card:hover {
            transform: translateX(5px);
            border-color: #7392FF;
            box-shadow: 0 10px 25px rgba(115, 146, 255, 0.1);
        }
        .product-img-wrapper {
            width: 120px;
            height: 120px;
            flex-shrink: 0;
            border-radius: 20px;
            overflow: hidden;
            background: #f8fafc;
        }
        .product-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .action-btn-blue {
            background: #F0F4FF;
            color: #7392FF;
            border: none;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }
        .action-btn-blue:hover {
            background: #7392FF;
            color: white;
        }
        
        .charity-hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 60px 10%;
            background-color: #f9f9f9;
            border-radius: 30px;
            margin: 20px 0;
        }
        .charity-text h1 {
            font-size: 48px;
            font-weight: 800;
            color: #2d3748;
            line-height: 1.2;
        }
        .charity-text h1 span { color: #7392FF; }
        .charity-text p {
            font-size: 18px;
            color: #718096;
            margin: 20px 0;
        }
        .charity-image img {
            max-width: 450px;
            filter: drop-shadow(0 20px 30px rgba(0,0,0,0.1));
        }
        .btn-donate {
            background: #7392FF;
            color: white;
            padding: 15px 35px;
            border-radius: 50px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-donate:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(115, 146, 255, 0.3);
        }
    </style>

    <div class="main-wrapper" x-data="{ 
        showPopover: false, 
        showPrelovedModal: false, 
        showDonationModal: false,
        showProfileMenu: false,
        prelovedImages: [],
        donationImages: [],
        searchQuery: '', 
        showCategoryModal: false,
        selectedCategory: '',
        categoryProducts: [],
        showWishlistModal: false, 
        wishlist: [],
        showDetailModal: false,
        selectedProduct: {},
        activeImageIndex: 0,

        openDetail(p) {
            console.log('Membuka detail:', p.name);
            let productData = JSON.parse(JSON.stringify(p));

            if (typeof productData.images === 'string') {
                try { productData.images = JSON.parse(productData.images); } catch(e) { productData.images = []; }
            }

            this.selectedProduct = productData;
            this.showDetailModal = true;
            this.showWishlistModal = false;
            this.showCategoryModal = false;
            this.activeImageIndex = 0;
        },

        async init() {
            try {
                const response = await fetch('/wishlist/ids');
                if (response.ok) {
                    this.wishlist = await response.json();
                }
            } catch (err) {
                console.error('Gagal mengambil data wishlist:', err);
            }
        },

        async toggleWishlist(productId) {
            try {
                const response = await fetch(`/wishlist/toggle/${productId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });

                if (response.ok) {
                    if (this.wishlist.includes(productId)) {
                        this.wishlist = this.wishlist.filter(id => id !== productId);
                    } else {
                        this.wishlist.push(productId);
                    }
                }
            } catch (err) {
                console.error('Gagal update wishlist:', err);
            }
        },

        handleFileSelect(event, type) {
            const files = Array.from(event.target.files).slice(0, 10);
            const previews = [];
            files.forEach(file => {
                previews.push(URL.createObjectURL(file));
            });
            if(type === 'preloved') this.prelovedImages = previews;
            else this.donationImages = previews;
        },

        performSearch() {
            if (this.searchQuery.length < 2) {
                this.showCategoryModal = false;
                return;
            }
            this.showCategoryModal = true;
            this.isLoading = true;
            this.selectedCategory = 'Hasil Pencarian: ' + this.searchQuery;

            fetch(`/api/search?query=${this.searchQuery}`)
                .then(res => res.json())
                .then(data => {
                    this.categoryProducts = (data.products || []).map(p => {
                        if (typeof p.images === 'string') {
                            try { p.images = JSON.parse(p.images); } catch(e) { p.images = []; }
                        }
                        return p;
                    });
                })
                .finally(() => { this.isLoading = false; });
        }
    }">
        
        <div class="custom-header">
            <div class="logo-text">LooPin</div>
            
            <div class="search-container" style="position: relative;">
                <input type="text" x-model="searchQuery" @input.debounce.500ms="performSearch()" class="search-input" placeholder="Lookin' for something?">
                <i class="fas fa-search" style="position: absolute; right: 20px; top: 12px; color: #cbd5e0;"></i>
            </div>

            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="position: relative;">
                    <button @click="showPopover = !showPopover" style="background: #FF85B3; color: white; border: none; width: 38px; height: 38px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(255, 133, 179, 0.4);">
                        <i class="fas fa-plus" style="font-size: 18px;"></i>
                    </button>

                    <div x-show="showPopover" @click.outside="showPopover = false" x-transition x-cloak
                         style="position: absolute; top: 48px; right: -5px; width: 190px; background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); z-index: 100; padding: 10px; border: 1px solid #f5f5f5;">
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <div @click="showPopover = false; showPrelovedModal = true" style="background: #7392FF; color: white; padding: 10px; border-radius: 15px; cursor: pointer; display: flex; align-items: center; gap: 10px; font-size: 12px; font-weight: 700;">
                                <i class="fas fa-tag"></i> Barang Preloved
                            </div>
                            <div @click="showPopover = false; showDonationModal = true" style="background: #FF85B3; color: white; padding: 10px; border-radius: 15px; cursor: pointer; display: flex; align-items: center; gap: 10px; font-size: 12px; font-weight: 700;">
                                <i class="fas fa-heart"></i> Barang Donasi
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: center; position: relative; cursor: pointer; height: 38px;" @click="showWishlistModal = true">
                    <i class="fa-heart text-xl transition-all" 
                    :class="wishlist.length > 0 ? 'fas text-red-400' : 'far text-gray-400'"></i>
                    <template x-if="wishlist.length > 0">
                        <span x-text="wishlist.length" 
                            style="position: absolute; top: -5px; right: -12px; background: #FF85B3; color: white; font-size: 10px; padding: 2px 5px; border-radius: 50%; font-weight: 800; border: 2px solid white; line-height: 1;">
                        </span>
                    </template>
                </div> 

                 <div x-data="{ unreadCount: {{ \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count() }} }"
                style="display: flex; align-items: center; justify-content: center; position: relative; cursor: pointer; height: 38px;" 
                onclick="window.location.href='{{ route('chat.home')}}'">
                    <i class="far fa-comment-dots text-gray-400 hover:text-[#5066B3] text-xl transition-all"></i>
                    <template x-if="unreadCount > 0">
                        <span x-text="unreadCount" 
                            style="position: absolute; top: -5px; right: -12px; background: #5066B3; color: white; font-size: 10px; padding: 2px 6px; border-radius: 50%; font-weight: 800; border: 2px solid white; line-height: 1;">
                        </span>
                    </template>
                </div>
        
                <div style="position: relative; display: flex; align-items: center; gap: 10px; border-left: 1px solid #eee; padding-left: 15px; cursor: pointer;" 
                     @click="showProfileMenu = !showProfileMenu">
                    <span style="font-size: 13px; font-weight: 600; color: #4A5568;">{{ Auth::user()->name }}</span>
                    <div style="width: 35px; height: 35px; border-radius: 50%; background: #CBD5E0; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user text-white text-xs"></i>
                    </div>

                    <div x-show="showProfileMenu" @click.outside="showProfileMenu = false" x-transition x-cloak
                         style="position: absolute; top: 45px; right: 0; width: 150px; background: white; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); z-index: 110; padding: 8px; border: 1px solid #f0f0f0;">
                        <div style="display: flex; flex-direction: column; gap: 5px;">
                            <a href="{{ route('profile.dashboard') }}" style="text-decoration: none; color: #4A5568; padding: 10px; border-radius: 10px; font-size: 12px; font-weight: 600; display: flex; align-items: center; gap: 10px;">
                                <i class="fas fa-user-circle" style="color: #7392FF;"></i> Profile
                            </a>
                            <hr style="border: 0; border-top: 1px solid #eee; margin: 5px 0;">
                            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                @csrf
                                <button type="submit" style="width: 100%; text-align: left; background: none; border: none; color: #FF85B3; padding: 10px; border-radius: 10px; font-size: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 10px;">
                                    <i class="fas fa-sign-out-alt"></i> Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div> 
        </div> 

        <nav class="blue-nav">
            <a href="{{ route('dashboard') }}">Beranda</a>
            <a href="{{ route('kategori') }}">Kategori</a>
            <a href="{{ route('donasi.index') }}" class="active-donasi">Barang Donasi</a>
        </nav>

        <div class="charity-hero" style="display: flex; align-items: center; justify-content: space-between; padding: 40px 60px; background: #fdfeff; border-radius: 30px; margin: 20px 0; border: 1px solid #f0f0f0;">
            <div class="charity-text" style="flex: 1;">
                <h1 style="font-size: 45px; font-weight: 900; color: #2D3748; line-height: 1.1;">
                    Make someone's<br>life by <span style="color: #7392FF;">giving</span><br>of yours.
                </h1>
                <p style="color: #718096; margin: 20px 0; font-size: 16px;">Salurkan barang layak pakaimu untuk mereka yang lebih membutuhkan</p>
                <button @click="showDonationModal = true" style="background: #7392FF; color: white; padding: 14px 30px; border-radius: 50px; font-weight: 700; border: none; cursor: pointer; box-shadow: 0 10px 20px rgba(115, 146, 255, 0.2);">
                    Donate now
                </button>
            </div>
            <div style="flex: 1; display: flex; justify-content: flex-end;">
                <img src="{{ asset('img/icon.png') }}" alt="Icon Donasi" style="max-width: 400px; width: 100%; height: auto;">
            </div>
        </div>

        <div style="max-width: 1200px; margin: 50px auto;">
            <h3 style="font-weight: 800; font-size: 20px; margin-bottom: 20px;">Barang Tersedia</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px;">
                @forelse($products as $product)
                    <div class="card" style="background: white; border-radius: 20px; padding: 15px; border: 1px solid #eee;">
                        <img src="{{ asset('storage/' . $product->images[0]) }}" 
                             style="width: 100%; height: 150px; object-fit: cover; border-radius: 15px;">
                        <h4 style="margin: 10px 0 5px; font-weight: 700;">{{ $product->name }}</h4>
                        <p style="font-size: 12px; color: #777;">{{ Str::limit($product->description, 50) }}</p>
                        <div style="margin-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: #FF85B3; font-weight: 800;">GRATIS</span>
                            <button @click="openDetail(@js($product))" 
                                    style="background: #f0f0f0; border: none; padding: 5px 10px; border-radius: 8px; font-size: 11px; cursor: pointer;">
                                Detail
                            </button>
                        </div>
                    </div>
                @empty
                    <p>Belum ada barang donasi</p>
                @endforelse
            </div>
        </div>

        <div style="max-width: 1200px; margin: 60px auto 30px; padding: 0 20px;">
            <h3 style="font-weight: 800; font-size: 22px; color: #2D3748;">Laporan Penyaluran Resmi</h3>
            <p style="color: #A0AEC0; font-size: 14px;">Bukti nyata kebaikanmu telah sampai kepada mereka yang membutuhkan</p>
        </div>

        <div style="max-width: 1200px; margin: 0 auto 80px; padding: 0 20px; display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px;">
            @forelse($donationProofs as $proof)
                <div style="background: white; border-radius: 25px; overflow: hidden; border: 1px solid #f0f0f0; box-shadow: 0 10px 25px rgba(0,0,0,0.03);">
                    <div style="height: 200px; position: relative;">
                        <img src="{{ asset('storage/' . $proof->proof_image) }}" style="width: 100%; height: 100%; object-fit: cover;">
                        <div style="position: absolute; bottom: 15px; right: 15px; background: #FF85B3; color: white; padding: 5px 15px; border-radius: 50px; font-size: 11px; font-weight: 800;">
                            {{ \Carbon\Carbon::parse($proof->month_period)->format('M Y') }}
                        </div>
                    </div>
                    <div style="padding: 20px;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px;">
                            <i class="fas fa-heart" style="color: #FF85B3; font-size: 12px;"></i>
                            <span style="font-size: 12px; font-weight: 800; color: #7392FF; text-transform: uppercase; letter-spacing: 1px;">Official Report</span>
                        </div>
                        <p style="font-size: 14px; color: #4A5568; line-height: 1.6; margin: 0;">{{ $proof->notes }}</p>
                        <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #f7f7f7; display: flex; align-items: center; justify-content: space-between;">
                            <span style="font-size: 11px; color: #cbd5e0;">Status: <span style="color: #48bb78; font-weight: 700;">Distributed</span></span>
                            <i class="fas fa-certificate" style="color: #7392FF;"></i>
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; background: #fdfdfd; padding: 60px; border-radius: 30px; border: 2px dashed #eee; text-align: center;">
                    <i class="fas fa-images" style="font-size: 40px; color: #eee; margin-bottom: 15px;"></i>
                    <p style="color: #A0AEC0; font-weight: 600;">Belum ada laporan penyaluran yang diunggah.</p>
                </div>
            @endforelse
        </div>

        <div x-show="showPrelovedModal" x-transition x-cloak class="fixed inset-0 flex items-center justify-center p-4" style="background: rgba(0,0,0,0.4); backdrop-filter: blur(4px);">
            <div @click.outside="showPrelovedModal = false" class="bg-white rounded-[30px] w-full max-w-[400px] shadow-2xl overflow-hidden relative" style="max-height: 95vh; overflow-y: auto;">
                <div style="background: linear-gradient(135deg, #7392FF 0%, #8da8ff 100%); padding: 15px; text-align: center; color: white;">
                    <h3 style="font-size: 14px; font-weight: 800; margin: 0; letter-spacing: 1px;">JUAL PRELOVED</h3>
                    <button @click="showPrelovedModal = false" style="position: absolute; top: 12px; right: 15px; background: rgba(255,255,255,0.2); border: none; color: white; width: 22px; height: 22px; border-radius: 50%; cursor: pointer;"><i class="fas fa-times" style="font-size: 10px;"></i></button>
                </div>

                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" style="padding: 20px;">
                    @csrf
                    <input type="hidden" name="type" value="preloved">
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <div style="background: #f8faff; padding: 8px 12px; border-radius: 15px; border: 1px solid #edf2ff;">
                            <label style="font-size: 10px; font-weight: 800; color: #7392FF; text-transform: uppercase;">Nama Barang</label>
                            <input type="text" name="name" required style="width: 100%; border: none; background: transparent; outline: none; font-size: 13px; font-weight: 600;">
                        </div>
                        <div style="background: #f8faff; padding: 8px 12px; border-radius: 15px; border: 1px solid #edf2ff;">
                            <label style="font-size: 10px; font-weight: 800; color: #7392FF; text-transform: uppercase;">Kategori</label>
                            <select name="category" required style="width: 100%; border: none; background: transparent; outline: none; font-size: 13px; font-weight: 600; color: #4A5568;">
                                <option value="" disabled selected>Pilih Kategori</option>
                                <option value="Fashion">Fashion</option>
                                <option value="Electronic">Electronic</option>
                                <option value="Alat Rumah Tangga">Alat Rumah Tangga</option>
                                <option value="Buku">Buku</option>
                                <option value="Mainan">Mainan</option>
                                <option value="Hobi">Hobi & Kpop</option>
                                <option value="Olahraga">Olahraga</option>
                                <option value="Otomotif">Otomotif</option>
                                <option value="Seni">Musik & Seni</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div style="background: #f8faff; padding: 8px 12px; border-radius: 15px; border: 1px solid #edf2ff;">
                                <label style="font-size: 10px; font-weight: 800; color: #7392FF; text-transform: uppercase;">Harga</label>
                                <input type="number" name="price" required style="width: 100%; border: none; background: transparent; outline: none; font-size: 13px; font-weight: 600;">
                            </div>
                            <div style="background: #f8faff; padding: 8px 12px; border-radius: 15px; border: 1px solid #edf2ff;">
                                <label style="font-size: 10px; font-weight: 800; color: #7392FF; text-transform: uppercase;">Lama Pakai</label>
                                <input type="text" name="usage_duration" required style="width: 100%; border: none; background: transparent; outline: none; font-size: 13px; font-weight: 600;">
                            </div>
                        </div>
                        <div style="background: #f8faff; padding: 8px 12px; border-radius: 15px; border: 1px solid #edf2ff;">
                            <label style="font-size: 10px; font-weight: 800; color: #7392FF; text-transform: uppercase;">Foto Produk</label>
                            <input type="file" name="images[]" multiple @change="handleFileSelect($event, 'preloved')" style="font-size: 10px; width: 100%;">
                        </div>
                        <div style="background: #f8faff; padding: 8px 12px; border-radius: 15px; border: 1px solid #edf2ff;">
                            <label style="font-size: 10px; font-weight: 800; color: #7392FF; text-transform: uppercase;">Deskripsi</label>
                            <textarea name="description" rows="2" style="width: 100%; border: none; background: transparent; outline: none; font-size: 12px; resize: none;"></textarea>
                        </div>
                    </div>
                    <button type="submit" style="width: 100%; margin-top: 15px; padding: 12px; border-radius: 15px; background: #7392FF; color: white; font-weight: 800; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(115, 146, 255, 0.3);">UPLOAD BARANG</button>
                </form>
            </div>
        </div>

        <div x-show="showDonationModal" x-transition x-cloak class="fixed inset-0 flex items-center justify-center p-4" style="background: rgba(0,0,0,0.4); backdrop-filter: blur(4px); z-index: 99999;">
            <div @click.outside="showDonationModal = false" class="bg-white rounded-[30px] w-full max-w-[400px] shadow-2xl overflow-hidden relative" style="max-height: 95vh; overflow-y: auto;">
                <div style="background: linear-gradient(135deg, #FF85B3 0%, #ffabbd 100%); padding: 15px; text-align: center; color: white;">
                    <h3 style="font-size: 14px; font-weight: 800; margin: 0; letter-spacing: 1px;">DONASI BARANG</h3>
                    <button @click="showDonationModal = false" style="position: absolute; top: 12px; right: 15px; background: rgba(255,255,255,0.2); border: none; color: white; width: 22px; height: 22px; border-radius: 50%; cursor: pointer;"><i class="fas fa-times" style="font-size: 10px;"></i></button>
                </div>

                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" style="padding: 20px;">
                    @csrf
                    <input type="hidden" name="type" value="donation">
                    <input type="hidden" name="price" value="0">
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <div style="background: #fffafa; padding: 8px 12px; border-radius: 15px; border: 1px solid #fff0f5;">
                            <label style="font-size: 10px; font-weight: 800; color: #FF85B3;">NAMA BARANG</label>
                            <input type="text" name="name" required style="width: 100%; border: none; background: transparent; outline: none; font-size: 13px; font-weight: 600;">
                        </div>
                        <div style="background: #fffafa; padding: 8px 12px; border-radius: 15px; border: 1px solid #fff0f5;">
                            <label style="font-size: 10px; font-weight: 800; color: #FF85B3;">ALASAN DONASI</label>
                            <textarea name="description" rows="3" required placeholder="Ceritakan kenapa kamu ingin mendonasikan ini..." style="width: 100%; border: none; background: transparent; outline: none; font-size: 12px; resize: none;"></textarea>
                        </div>
                        <div style="background: #fffafa; padding: 8px 12px; border-radius: 15px; border: 1px solid #fff0f5;">
                            <label style="font-size: 10px; font-weight: 800; color: #FF85B3;">FOTO BARANG</label>
                            <input type="file" name="images[]" multiple @change="handleFileSelect($event, 'donation')" style="font-size: 10px; width: 100%;">
                        </div>
                    </div>
                    <button type="submit" style="width: 100%; margin-top: 15px; padding: 12px; border-radius: 15px; background: #FF85B3; color: white; font-weight: 800; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(255, 133, 179, 0.3);">KIRIM DONASI</button>
                </form>
            </div>
        </div>

        <div x-show="showCategoryModal" x-transition x-cloak 
             class="fixed inset-0 flex items-center justify-center p-4 modal-pencarian"
             style="background: rgba(0,0,0,0.5); backdrop-filter: blur(5px);">
            
            <div @click.outside="showCategoryModal = false" 
                 class="bg-white rounded-[30px] w-full max-w-4xl shadow-2xl overflow-hidden" 
                 style="max-height: 85vh; display: flex; flex-direction: column;">
                
                <div style="padding: 20px 30px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; background: #f8faff;">
                    <h2 style="font-size: 18px; font-weight: 800; color: #2D3748;" x-text="selectedCategory"></h2>
                    <button @click="showCategoryModal = false" style="background: none; border: none; font-size: 24px; color: #A0AEC0; cursor: pointer;">&times;</button>
                </div>

                <div style="padding: 25px; overflow-y: auto; background: #FBFCFF; flex-grow: 1;">
                     <div x-show="isLoading" style="text-align: center; padding: 50px 0;">
                        <i class="fas fa-circle-notch fa-spin" style="font-size: 30px; color: #7392FF;"></i>
                    </div>

                    <div x-show="!isLoading" style="display: flex; flex-direction: column; gap: 20px;">
                        <template x-for="product in categoryProducts" :key="product.id">
                            <div class="product-list-card"> 
                                <div class="product-img-wrapper">
                                    <img :src="product.images && product.images.length > 0 ? '/storage/' + product.images[0] : 'https://placehold.co/400x400?text=No+Image'">
                                </div>
                                
                                <div style="padding: 0 20px; flex-grow: 1;">
                                    <h4 x-text="product.name" style="font-size: 18px; font-weight: 800; color: #2D3748; margin: 0;"></h4>
                                    <div style="font-size: 20px; font-weight: 900; color: #7392FF;">
                                        <span x-text="product.price > 0 ? 'Rp' + Number(product.price).toLocaleString('id-ID') : 'GRATIS'"></span>
                                    </div>
                                </div>

                                <div style="display: flex; gap: 10px; align-items: center; padding-right: 10px;">
                                    <button @click.stop="openDetail(product)" 
                                            type="button" 
                                            class="action-btn-blue">
                                        <i class="fas fa-shopping-bag"></i>
                                    </button>

                                    <button @click.stop="toggleWishlist(product.id)" 
                                            type="button"
                                            class="action-btn-blue"
                                            style="border: none; width: 42px; height: 42px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center;"
                                            :style="wishlist.includes(product.id) ? 'background: #FFF0F3; color: #FF85B3;' : 'background: #f1f5f9; color: #cbd5e0;'">
                                        <i :class="wishlist.includes(product.id) ? 'fas fa-heart' : 'far fa-heart'"></i>
                                    </button>
                                </div>
                            </div>
                        </template>
                        
                        <div x-show="categoryProducts.length === 0" style="text-align: center; padding: 50px 0;">
                            <i class="fas fa-search" style="font-size: 40px; color: #edf2ff; margin-bottom: 15px;"></i>
                            <p style="color: #A0AEC0; font-weight: 600;">Opps! Barang tidak ditemukan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="showWishlistModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-90"
             x-transition:enter-end="opacity-100 scale-100"
             x-cloak 
             class="fixed inset-0 flex items-center justify-center p-4" 
             style="background: rgba(0,0,0,0.5); backdrop-filter: blur(5px); z-index: 999999;">
            
            <div @click.outside="showWishlistModal = false" 
                 class="bg-white rounded-[40px] w-full max-w-md shadow-2xl overflow-hidden" 
                 style="max-height: 80vh; display: flex; flex-direction: column; border: 1px solid #eee;">
                
                <div style="padding: 25px 30px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; background: #FFF5F8;">
                    <div>
                        <h2 style="font-size: 18px; font-weight: 800; color: #FF85B3; margin: 0;">Barang Impian</h2>
                        <p style="font-size: 11px; color: #FFB3CE; margin: 0; font-weight: 600;">DISIMPAN DI WISHLIST</p>
                    </div>
                    <button @click="showWishlistModal = false" style="background: #fff; border: none; width: 35px; height: 35px; border-radius: 50%; font-size: 18px; color: #FF85B3; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 10px rgba(255,133,179,0.2);">&times;</button>
                </div>

                <div style="padding: 20px; overflow-y: auto; flex: 1; background: #fafbff;">
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        @foreach(\App\Models\Product::all() as $item)
                        <template x-if="wishlist.includes({{ $item->id }})">
                            <div style="display: flex; gap: 15px; background: white; padding: 12px; border-radius: 25px; align-items: center; border: 1px solid #f0f0f0; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                                
                                <img src="{{ asset('storage/' . $item->images[0]) }}" style="width: 70px; height: 70px; border-radius: 18px; object-fit: cover;">
                                
                                <div style="flex: 1;">
                                    <h4 style="font-size: 14px; font-weight: 700; margin: 0; color: #2D3748;">{{ $item->name }}</h4>
                                    <p style="font-size: 14px; color: #7392FF; font-weight: 800; margin: 3px 0 0 0;">
                                        {{ $item->price > 0 ? 'Rp'.number_format($item->price, 0, ',', '.') : 'Gratis' }}
                                    </p>
                                </div>

                                <div style="display: flex; gap: 8px;">
                                    <button @click.stop="openDetail(@js($item))" 
                                            type="button"
                                            class="action-btn-blue">
                                        <i class="fas fa-shopping-bag" style="font-size: 12px;"></i>
                                    </button>

                                    <button @click.stop="toggleWishlist({{ $item->id }})" 
                                            type="button"
                                            style="border: none; background: #FFF0F3; color: #FF85B3; width: 35px; height: 35px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: 0.3s;">
                                        <i class="fas fa-trash-alt" style="font-size: 12px;"></i>
                                    </button>
                                </div>
                            </div>
                        </template>
                        @endforeach
                    </div>
                    
                     <div x-show="wishlist.length === 0" style="text-align: center; padding: 50px 20px;">
                        <div style="width: 80px; height: 80px; background: #f0f0f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                            <i class="far fa-heart" style="font-size: 30px; color: #ccc;"></i>
                        </div>
                        <h3 style="font-size: 15px; font-weight: 700; color: #A0AEC0;">Wishlist masih kosong</h3>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="showDetailModal" 
             x-cloak 
             class="fixed inset-0 flex items-center justify-center" 
             style="background: rgba(0,0,0,0.8); backdrop-filter: blur(8px); z-index: 99999999 !important; padding: 20px;">
            
            <div @click.outside="showDetailModal = false" 
                 style="background: white; width: 100%; max-width: 900px; border-radius: 30px; overflow: hidden; display: flex; flex-direction: row; align-items: stretch; min-height: 500px; max-height: 90vh; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
                
                 <div style="width: 45%; background: #F3F4F6; padding: 25px; display: flex; flex-direction: column; gap: 15px; border-right: 1px solid #eee;">
        
                <div style="width: 100%; aspect-ratio: 1/1; background: white; border-radius: 20px; overflow: hidden; border: 1px solid #ddd; position: relative;">
                    
                    <template x-if="selectedProduct.images && selectedProduct.images.length > 0">
                        <img :src="'/storage/' + selectedProduct.images[activeImageIndex]" 
                            class="transition-opacity duration-300 ease-in-out"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </template>
                    
                    <template x-if="!selectedProduct.images || selectedProduct.images.length === 0">
                        <img src="https://placehold.co/400x400?text=No+Image" style="width: 100%; height: 100%; object-fit: cover;">
                    </template>

                    <template x-if="selectedProduct.images && selectedProduct.images.length > 1">
                        <div>
                            <button @click="activeImageIndex = activeImageIndex === 0 ? selectedProduct.images.length - 1 : activeImageIndex - 1"
                                    style="position: absolute; top: 50%; left: 10px; transform: translateY(-50%); background: rgba(255,255,255,0.8); border: none; width: 35px; height: 35px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); hover:bg-white;">
                                <i class="fas fa-chevron-left" style="color: #333;"></i>
                            </button>

                            <button @click="activeImageIndex = activeImageIndex === selectedProduct.images.length - 1 ? 0 : activeImageIndex + 1"
                                    style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); background: rgba(255,255,255,0.8); border: none; width: 35px; height: 35px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); hover:bg-white;">
                                <i class="fas fa-chevron-right" style="color: #333;"></i>
                            </button>
                        </div>
                    </template>
                </div>

                <div style="display: flex; gap: 10px; overflow-x: auto; padding-top: 15px; padding-bottom: 5px;">
                    <template x-if="selectedProduct.images && selectedProduct.images.length > 1">
                        <div style="display: flex; gap: 10px; overflow-x: auto; padding-top: 15px; padding-bottom: 5px;">
                            <template x-for="(img, index) in selectedProduct.images" :key="index">
                                <div @click="activeImageIndex = index"
                                    style="width: 60px; height: 60px; flex-shrink: 0; border-radius: 12px; overflow: hidden; cursor: pointer; transition: all 0.2s;"
                                    :style="activeImageIndex === index ? 'border: 2px solid #5066B3; opacity: 1; transform: scale(0.95);' : 'border: 1px solid #eee; opacity: 0.6;'">
                                    
                                    <img :src="'/storage/' + img" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>

                <div style="width: 55%; padding: 40px; background: white; position: relative; display: flex; flex-direction: column; overflow-y: auto;">
                    <button @click="showDetailModal = false" style="position: absolute; top: 20px; right: 20px; background: #eee; border: none; width: 30px; height: 30px; border-radius: 50%; cursor: pointer;">✕</button>

                    <h2 x-text="selectedProduct.name" style="font-size: 24px; font-weight: 800; color: #111; margin: 0 0 5px 0;"></h2>
                    <p x-text="selectedProduct.price > 0 ? 'Rp ' + new Intl.NumberFormat('id-ID').format(selectedProduct.price) : 'Gratis'" 
                       style="font-size: 30px; font-weight: 900; color: #5066B3; margin: 0 0 20px 0;"></p>

                    <div style="display: flex; gap: 12px; margin-bottom: 25px;">
                    <template x-if="selectedProduct.price > 0">
                        <div style="display: flex; gap: 12px; width: 100%;">
                            <button @click="window.location.href='/chat/' + selectedProduct.user_id + '?product_id=' + selectedProduct.id" 
                                    style="flex: 1; background: #5066B3; color: white; border: none; padding: 16px; border-radius: 14px; font-weight: 700; cursor: pointer; transition: 0.3s; font-size: 15px;">
                                Chat Penjual
                            </button>

                            <button @click="toggleWishlist(selectedProduct.id)" 
                                    type="button"
                                    style="width: 55px; border: 1px solid #eee; background: white; border-radius: 14px; cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center;"
                                    :style="wishlist.includes(selectedProduct.id) ? 'color: #FF69B4; border-color: #FFB6C1; background: #FFF0F5;' : 'color: #ccc; border-color: #eee;'">
                                <i :class="wishlist.includes(selectedProduct.id) ? 'fas fa-heart' : 'far fa-heart'" style="font-size: 20px;"></i>
                            </button>
                        </div>
                    </template>

                    <template x-if="selectedProduct.price == 0">
                        <div style="width: 100%;">
                            <div style="background: #F0F4FF; color: #7392FF; padding: 15px; border-radius: 15px; text-align: center; font-size: 12px; font-weight: 800; border: 1px dashed #7392FF;">
                                <i class="fas fa-info-circle mr-2"></i> BARANG INI TERSEDIA UNTUK DONASI
                            </div>
                        </div>
                    </template>

                </div>

                    <div style="border-top: 1px solid #eee; padding-top: 20px;">
                        <h4 style="color: #5066B3; margin-bottom: 10px;">Detail Produk</h4>
                        <p x-text="selectedProduct.description" style="font-size: 14px; color: #555; line-height: 1.6;"></p>
                        
                        <div style="margin-top: 20px; background: #f9f9f9; padding: 15px; border-radius: 15px; font-size: 13px;">
                            <div style="display: flex; margin-bottom: 5px;">
                                <span style="width: 100px; color: #888;">Lama Pakai:</span>
                                <b x-text="selectedProduct.usage_duration || '-'"></b>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: auto; padding-top: 20px; display: flex; align-items: center; gap: 10px;">
                        <div style="width: 35px; height: 35px; background: #CBD5E0; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user text-white text-xs"></i>
                        </div>
                        <span x-text="selectedProduct.user ? selectedProduct.user.name : 'Penjual'" style="font-weight: bold; font-size: 14px;"></span>
                    </div>
                </div>
            </div>
        </div>

    </div> <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const swiper = new Swiper('.hero-swiper', {
                loop: true,
                autoplay: { delay: 3000 },
                pagination: { el: '.swiper-pagination', clickable: true },
                navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
            });
        });
    </script>
</x-app-layout>